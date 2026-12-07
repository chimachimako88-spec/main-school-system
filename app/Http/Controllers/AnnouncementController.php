<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\AnnouncementStatus;
use App\Enums\UserRole;
use App\Http\Requests\StoreAnnouncementRequest;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Announcements:
 *   the admin publishes directly when creating (or saves a draft),
 *   other authors (accountant, staff, teacher) write drafts and submit them for approval,
 *   the admin approves (publishes) or rejects submitted announcements,
 *   everyone logged in reads the feed meant for their role.
 *
 * Routes:
 *   feed                         -> ['auth.active']
 *   everything else except
 *   approve/reject               -> ['auth.active', 'role:admin,accountant,staff,teacher']
 *   approve / reject             -> ['auth.active', 'role:admin']
 */
class AnnouncementController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Feed: what the logged-in user should read (all roles)
    |--------------------------------------------------------------------------
    */

    public function feed(Request $request): View
    {
        $user = $request->user();
        $announcements = Announcement::query()
            ->active()
            ->forAudience($user->role->value)
            ->with('creator')
            ->latest('publish_date')
            ->latest('id')
            ->paginateForIndex(10);

        $layout = $user->role === UserRole::Accountant
            ? 'layouts.accountants'
            : 'layouts.'.$user->role->value;

        return view('announcements.feed', [
            'announcements' => $announcements,
            'layout' => $layout,
            'audienceLabel' => strtolower($user->role->label()),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Management: authors and admin
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        $user = $request->user();
        $status = AnnouncementStatus::tryFrom((string) $request->query('status'));
        $search = trim((string) $request->query('search'));

        $announcements = Announcement::query()
            ->with('creator')
            // Admins see everything. Other authors only see their own.
            ->when(! $user->isAdmin(), fn ($q) => $q->where('created_by', $user->id))
            ->when($status, fn ($q) => $q->withStatus($status))
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->latest('id')
            ->paginateForIndex(15)
            ->withQueryString();

        return view('admin.announcements.index', [
            'announcements' => $announcements,
            'statuses' => AnnouncementStatus::cases(),
            'filters' => [
                'search' => $search,
                'status' => $status?->value,
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.announcements.create', $this->formData());
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $user = $request->user();

        // Never taken from the form, so nobody can post as someone else
        $data['created_by'] = $user->id;

        $saveAsDraft = $request->boolean('save_as_draft');

        if ($saveAsDraft) {
            // Private until it is published later.
            $data['status'] = AnnouncementStatus::Draft;
            $message = 'The announcement has been saved as a draft.';
        } elseif ($user->isAdmin()) {
            // The admin publishes directly: live today, or scheduled for a future publish date.
            $publishDate = ! empty($data['publish_date']) ? Carbon::parse($data['publish_date']) : null;
            $future = $publishDate !== null && $publishDate->isFuture();

            $data['publish_date'] = $publishDate?->toDateString() ?? today()->toDateString();
            $data['status'] = $future ? AnnouncementStatus::Scheduled : AnnouncementStatus::Published;
            $message = $future
                ? 'The announcement has been scheduled.'
                : 'The announcement has been published.';
        } else {
            // Other authors still need the admin's approval before it goes live.
            $data['status'] = AnnouncementStatus::Pending;
            $message = 'The announcement has been submitted for approval.';
        }

        $announcement = Announcement::create($data);

        return redirect()
            ->route('admin.announcements.show', $announcement)
            ->with('status', $message);
    }

    public function show(Request $request, Announcement $announcement): View
    {
        abort_unless($this->canView($request->user(), $announcement), 403);

        $announcement->load('creator');

        return view('admin.announcements.show', ['announcement' => $announcement]);
    }

    public function edit(Request $request, Announcement $announcement): View
    {
        abort_unless($this->canManage($request->user(), $announcement), 403);

        return view('admin.announcements.edit', ['announcement' => $announcement] + $this->formData());
    }

    public function update(StoreAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        abort_unless($this->canManage($request->user(), $announcement), 403);

        // created_by is never changed on update
        $announcement->update($request->validated());

        return redirect()
            ->route('admin.announcements.show', $announcement)
            ->with('status', 'The announcement has been updated.');
    }

    public function destroy(Request $request, Announcement $announcement): RedirectResponse
    {
        abort_unless($this->canManage($request->user(), $announcement), 403);

        $announcement->delete();

        return redirect()
            ->route('admin.announcements.index')
            ->with('status', 'The announcement has been deleted.');
    }

    /*
    |--------------------------------------------------------------------------
    | Admin review
    |--------------------------------------------------------------------------
    */

    /**
     * Approve a pending announcement. It goes live today,
     * or is scheduled when its publish date is in the future.
     */
    public function approve(Announcement $announcement): RedirectResponse
    {
        if ($announcement->status !== AnnouncementStatus::Pending) {
            return back()->withErrors(['announcement' => 'Only pending announcements can be approved.']);
        }

        $future = $announcement->publish_date !== null && $announcement->publish_date->isFuture();

        $announcement->update([
            'status' => $future ? AnnouncementStatus::Scheduled : AnnouncementStatus::Published,
        ]);

        return back()->with('status', $future
            ? 'The announcement has been approved and scheduled.'
            : 'The announcement has been approved and published.');
    }

    public function reject(Announcement $announcement): RedirectResponse
    {
        if ($announcement->status !== AnnouncementStatus::Pending) {
            return back()->withErrors(['announcement' => 'Only pending announcements can be rejected.']);
        }

        $announcement->update(['status' => AnnouncementStatus::Rejected]);

        return back()->with('status', 'The announcement has been rejected.');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    /** Admin sees all. Authors see their own. */
    private function canView(User $user, Announcement $announcement): bool
    {
        return $user->isAdmin() || $announcement->created_by === $user->id;
    }

    /**
     * Admin can change anything. Other authors can only change their own
     * announcements while they are still a draft, pending or rejected.
     */
    private function canManage(User $user, Announcement $announcement): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $announcement->created_by === $user->id
            && in_array($announcement->status, [
                AnnouncementStatus::Draft,
                AnnouncementStatus::Pending,
                AnnouncementStatus::Rejected,
            ], true);
    }

    private function formData(): array
    {
        return [
            'audiences' => ['all' => 'Everyone'] + collect(UserRole::cases())
                ->mapWithKeys(fn (UserRole $role) => [$role->value => $role->label()])
                ->all(),
            'statuses' => AnnouncementStatus::cases(),
        ];
    }
}
