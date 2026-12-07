<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\EventStatus;
use App\Http\Requests\EventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * Get the authenticated user's role.
     */
    private function currentRole(): string
    {
        $role = Auth::user()?->role;

        return $role instanceof \BackedEnum
            ? strtolower($role->value)
            : strtolower((string) $role);
    }

    /**
     * Check whether the current user can manage events.
     */
    private function authorizeManagement(): void
    {
        abort_unless(
            $this->currentRole() === 'admin',
            403,
            'You are not authorized to manage school events.'
        );
    }

    /**
     * Get the appropriate event view.
     *
     * Uses role-specific views when available,
     * otherwise falls back to the admin event views.
     */
    private function eventView(string $page): string
    {
        $roleView = $this->currentRole().'.events.'.$page;
        $adminView = 'admin.events.'.$page;

        return view()->exists($roleView) ? $roleView : $adminView;
    }

    /**
     * Get the appropriate event index route.
     */
    private function eventIndexRoute(): string
    {
        $roleRoute = $this->currentRole().'.events.index';

        return Route::has($roleRoute)
            ? $roleRoute
            : 'admin.events.index';
    }

    /**
     * Display all school events.
     *
     * Accessible by:
     * Admin, Accountant, Staff, Teacher and Parent.
     */
    public function index(Request $request): View
    {
        $query = Event::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $events = $query
            ->latest('event_date')
            ->paginateForIndex(15)
            ->withQueryString();

        return view($this->eventView('index'), [
            'events' => $events,
            'totalEvents' => Event::count(),
            'upcomingEvents' => Event::upcoming()->count(),

            'todayEvents' => Event::whereDate('event_date', today())->count(),

            'completedEvents' => Event::where(
                'status',
                EventStatus::Completed
            )->count(),

            'currentRole' => $this->currentRole(),
            'canManageEvents' => $this->currentRole() === 'admin',
        ]);
    }

    /**
     * Show the event creation form.
     * Admin only.
     */
    public function create(): View
    {
        $this->authorizeManagement();

        return view($this->eventView('create'));
    }

    /**
     * Store a new school event.
     * Admin only.
     */
    public function store(EventRequest $request): RedirectResponse
    {
        $this->authorizeManagement();

        Event::create($request->validated());

        return redirect()
            ->route($this->eventIndexRoute())
            ->with('success', 'School event created successfully.');
    }

    /**
     * Display a specific school event.
     *
     * Accessible by all five roles.
     */
    public function show(Event $event): View
    {
        return view(
            $this->eventView('show'),
            [
                'event' => $event,
                'currentRole' => $this->currentRole(),
                'canManageEvents' => $this->currentRole() === 'admin',
            ]
        );
    }

    /**
     * Show the event editing form.
     * Admin only.
     */
    public function edit(Event $event): View
    {
        $this->authorizeManagement();

        return view(
            $this->eventView('edit'),
            compact('event')
        );
    }

    /**
     * Update an existing school event.
     * Admin only.
     */
    public function update(
        EventRequest $request,
        Event $event
    ): RedirectResponse {
        $this->authorizeManagement();

        $event->update($request->validated());

        return redirect()
            ->route($this->eventIndexRoute())
            ->with('success', 'School event updated successfully.');
    }

    /**
     * Delete a school event.
     * Admin only.
     */
    public function destroy(Event $event): RedirectResponse
    {
        $this->authorizeManagement();

        $event->delete();

        return redirect()
            ->route($this->eventIndexRoute())
            ->with('success', 'School event deleted successfully.');
    }
}
