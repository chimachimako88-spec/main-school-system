@extends('layouts.admin')

@section('title', 'Announcements')


<style>
    .announcement-page {
        padding: 30px;
        color: #1f2937;
    }

    .announcement-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .announcement-header h1 {
        font-size: 27px;
        color: #111827;
        margin-bottom: 6px;
    }

    .announcement-header p {
        color: #6b7280;
        font-size: 14px;
    }

    .announcement-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        text-decoration: none;
        border: none;
        cursor: pointer;
        padding: 12px 18px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
    }

    .announcement-btn-primary {
        background: #2563eb;
        color: #fff;
    }

    .announcement-btn-primary:hover {
        background: #1d4ed8;
    }

    .announcement-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .announcement-stat-card {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
    }

    .announcement-stat-card span {
        color: #6b7280;
        font-size: 13px;
    }

    .announcement-stat-card h2 {
        margin-top: 8px;
        font-size: 25px;
        color: #111827;
    }

    .announcement-content-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
    }

    .announcement-toolbar {
        padding: 18px;
        display: flex;
        justify-content: space-between;
        gap: 15px;
        border-bottom: 1px solid #e5e7eb;
    }

    .announcement-search {
        width: 300px;
        max-width: 100%;
        padding: 11px 14px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        outline: none;
    }

    .announcement-filter {
        padding: 11px 14px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        background: #fff;
        cursor: pointer;
    }

    .announcement-search:focus,
    .announcement-filter:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
    }

    .announcement-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .announcement-table {
        width: 100%;
        border-collapse: collapse;
    }

    .announcement-table th,
    .announcement-table td {
        padding: 16px 18px;
        text-align: left;
        border-bottom: 1px solid #eef0f3;
        font-size: 14px;
        vertical-align: middle;
    }

    .announcement-table th {
        background: #f9fafb;
        color: #6b7280;
        font-size: 12px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .announcement-table td strong {
        color: #111827;
    }

    .announcement-table td small {
        display: inline-block;
        margin-top: 5px;
        color: #6b7280;
        max-width: 300px;
    }

    .announcement-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .announcement-badge.published {
        background: #dcfce7;
        color: #166534;
    }

    .announcement-badge.draft,
    .announcement-badge.pending {
        background: #fef3c7;
        color: #92400e;
    }

    .announcement-badge.rejected,
    .announcement-badge.expired {
        background: #fee2e2;
        color: #991b1b;
    }

    .announcement-badge.scheduled {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .announcement-actions {
        display: flex;
        gap: 7px;
        flex-wrap: wrap;
    }

    .announcement-action {
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        padding: 7px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        border: none;
    }

    .announcement-action.view {
        background: #eff6ff;
        color: #2563eb;
    }

    .announcement-action.edit {
        background: #fef3c7;
        color: #92400e;
    }

    .announcement-action.delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .announcement-action:hover {
        opacity: .8;
    }

    .announcement-empty {
        text-align: center;
        padding: 35px;
        color: #6b7280;
    }

    .announcement-pagination {
        padding: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        color: #6b7280;
        font-size: 13px;
    }

    .announcement-pagination nav p {
        margin: 0;
    }

    .announcement-alert {
        padding: 13px 16px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .announcement-alert-success {
        background: #dcfce7;
        border: 1px solid #bbf7d0;
        color: #166534;
    }

    .announcement-alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .announcement-modal {
        position: fixed;
        inset: 0;
        background: rgb(0 0 0 / 45%);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 20px;
    }

    .announcement-modal.show {
        display: flex;
    }

    .announcement-modal-box {
        width: 420px;
        max-width: 100%;
        background: #fff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 20px 50px rgb(0 0 0 / 20%);
    }

    .announcement-modal-box h3 {
        color: #111827;
        margin-bottom: 10px;
        font-size: 20px;
    }

    .announcement-modal-box p {
        color: #6b7280;
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .announcement-modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .announcement-cancel {
        background: #f3f4f6;
        color: #374151;
    }

    .announcement-confirm-delete {
        background: #dc2626;
        color: #fff;
    }

    @media (max-width: 900px) {
        .announcement-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .announcement-table {
            min-width: 900px;
        }
    }

    @media (max-width: 600px) {
        .announcement-page {
            padding: 18px;
        }

        .announcement-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .announcement-stats {
            grid-template-columns: 1fr;
        }

        .announcement-toolbar {
            flex-direction: column;
        }

        .announcement-search {
            width: 100%;
        }

        .announcement-pagination {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>


@section('content')

    @php
        $totalAnnouncements = \App\Models\Announcement::query()
            ->when(!auth()->user()->isAdmin(), function ($query) {
                $query->where('created_by', auth()->id());
            })
            ->count();

        $publishedAnnouncements = \App\Models\Announcement::query()
            ->when(!auth()->user()->isAdmin(), function ($query) {
                $query->where('created_by', auth()->id());
            })
            ->where('status', \App\Enums\AnnouncementStatus::Published->value)
            ->count();

        $draftAnnouncements = \App\Models\Announcement::query()
            ->when(!auth()->user()->isAdmin(), function ($query) {
                $query->where('created_by', auth()->id());
            })
            ->where('status', \App\Enums\AnnouncementStatus::Draft->value)
            ->count();

        $expiredAnnouncements = \App\Models\Announcement::query()
            ->when(!auth()->user()->isAdmin(), function ($query) {
                $query->where('created_by', auth()->id());
            })
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<', now()->toDateString())
            ->where('status', \App\Enums\AnnouncementStatus::Published->value)
            ->count();
    @endphp

    <div class="announcement-page">

        <div class="announcement-header">
            <div>
                <h1>Announcements</h1>
                <p>Manage school announcements and important notices.</p>
            </div>

            <a href="{{ route('admin.announcements.create') }}" class="announcement-btn announcement-btn-primary">
                + Create Announcement
            </a>
        </div>

        @if (session('status'))
            <div class="announcement-alert announcement-alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->has('announcement'))
            <div class="announcement-alert announcement-alert-error">
                {{ $errors->first('announcement') }}
            </div>
        @endif

        {{-- Statistics --}}
        <div class="announcement-stats">

            <div class="announcement-stat-card">
                <span>Total Announcements</span>
                <h2>{{ $totalAnnouncements }}</h2>
            </div>

            <div class="announcement-stat-card">
                <span>Published</span>
                <h2>{{ $publishedAnnouncements }}</h2>
            </div>

            <div class="announcement-stat-card">
                <span>Drafts</span>
                <h2>{{ $draftAnnouncements }}</h2>
            </div>

            <div class="announcement-stat-card">
                <span>Expired</span>
                <h2>{{ $expiredAnnouncements }}</h2>
            </div>

        </div>

        <div class="announcement-content-card">

            {{-- Search and filter --}}
            <form action="{{ route('admin.announcements.index') }}" method="GET" class="announcement-toolbar"
                id="announcementFilterForm">
                <input type="search" name="search" id="searchAnnouncement" class="announcement-search"
                    value="{{ $filters['search'] ?? '' }}" placeholder="Search announcements..."
                    aria-label="Search announcements">

                <select name="status" id="statusFilter" class="announcement-filter" aria-label="Filter by status">
                    <option value="">All Statuses</option>

                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>
                            {{ $status->label ?? str_replace('_', ' ', ucfirst($status->value)) }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="announcement-btn announcement-btn-primary">
                    Search
                </button>

                <a href="{{ route('admin.announcements.index') }}" class="announcement-btn announcement-cancel">
                    Reset
                </a>
            </form>

            {{-- Announcements table --}}
            <div class="announcement-table-wrapper">
                <table class="announcement-table">

                    <thead>
                        <tr>

                            <th>Announcement</th>
                            <th>Audience</th>
                            <th>Publish Date</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($announcements as $announcement)
                            @php
                                $statusValue =
                                    $announcement->status instanceof \BackedEnum
                                        ? $announcement->status->value
                                        : (string) $announcement->status;

                                $audienceValue =
                                    $announcement->audience instanceof \BackedEnum
                                        ? $announcement->audience->value
                                        : (string) $announcement->audience;

                                $audienceLabel =
                                    $audiences[$audienceValue] ?? ucfirst(str_replace('_', ' ', $audienceValue));

                                $isExpired =
                                    $announcement->expiry_date !== null && $announcement->expiry_date->isPast();

                                $displayStatus = $isExpired && $statusValue === 'published' ? 'expired' : $statusValue;
                            @endphp

                            <tr>
                                <td>
                                    <strong>{{ $announcement->title }}</strong>
                                    <br>
                                    <small>
                                        {{ \Illuminate\Support\Str::limit(strip_tags($announcement->message), 100) }}
                                    </small>
                                </td>

                                <td>{{ $audienceLabel }}</td>

                                <td>
                                    {{ $announcement->publish_date?->format('d M Y') ?? 'Not scheduled' }}
                                </td>

                                <td>
                                    {{ $announcement->expiry_date?->format('d M Y') ?? 'No expiry' }}
                                </td>

                                <td>
                                    <span class="announcement-badge {{ strtolower($displayStatus) }}">
                                        {{ ucfirst(str_replace('_', ' ', $displayStatus)) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="announcement-actions">

                                        <a href="{{ route('admin.announcements.show', $announcement) }}"
                                            class="announcement-action view">
                                            View
                                        </a>

                                        @if (auth()->user()->isAdmin() ||
                                                ($announcement->created_by === auth()->id() && in_array($statusValue, ['draft', 'pending', 'rejected'], true)))
                                            <a href="{{ route('admin.announcements.edit', $announcement) }}"
                                                class="announcement-action edit">
                                                Edit
                                            </a>
                                        @endif

                                        @if (auth()->user()->isAdmin() ||
                                                ($announcement->created_by === auth()->id() && in_array($statusValue, ['draft', 'pending', 'rejected'], true)))
                                            <button type="button" class="announcement-action delete"
                                                data-delete-url="{{ route('admin.announcements.destroy', $announcement) }}"
                                                data-delete-title="{{ $announcement->title }}">
                                                Delete
                                            </button>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="announcement-empty">
                                    No announcements found.
                                    @if (!empty($filters['search']) || !empty($filters['status']))
                                        Try changing your search or filter.
                                    @else
                                        Create your first announcement to get started.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Laravel pagination --}}
            <div class="announcement-pagination">
                <span>
                    Showing {{ $announcements->firstItem() ?? 0 }}
                    to {{ $announcements->lastItem() ?? 0 }}
                    of {{ $announcements->total() }} announcements
                </span>

                <div>
                    {{ $announcements->withQueryString()->links() }}
                </div>
            </div>

        </div>
    </div>

    {{-- Delete confirmation modal --}}
    <div class="announcement-modal" id="deleteModal" aria-hidden="true">
        <div class="announcement-modal-box" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">

            <h3 id="deleteModalTitle">Delete Announcement</h3>

            <p id="deleteMessage">
                Are you sure you want to delete this announcement?
            </p>

            <div class="announcement-modal-actions">
                <button type="button" class="announcement-btn announcement-cancel" id="cancelDelete">
                    Cancel
                </button>

                <button type="button" class="announcement-btn announcement-confirm-delete" id="confirmDelete">
                    Delete
                </button>
            </div>
        </div>
    </div>

    {{-- Separate DELETE form --}}
    <form id="deleteAnnouncementForm" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const deleteModal = document.getElementById('deleteModal');
                const deleteMessage = document.getElementById('deleteMessage');
                const cancelDelete = document.getElementById('cancelDelete');
                const confirmDelete = document.getElementById('confirmDelete');
                const deleteForm = document.getElementById('deleteAnnouncementForm');

                let deleteUrl = null;

                document.querySelectorAll('.announcement-action.delete').forEach(function(button) {
                    button.addEventListener('click', function() {
                        deleteUrl = button.dataset.deleteUrl;

                        deleteMessage.textContent =
                            `Are you sure you want to delete "${button.dataset.deleteTitle}"? This action cannot be undone.`;

                        deleteModal.classList.add('show');
                        deleteModal.setAttribute('aria-hidden', 'false');
                        cancelDelete.focus();
                    });
                });

                function closeDeleteModal() {
                    deleteUrl = null;
                    deleteModal.classList.remove('show');
                    deleteModal.setAttribute('aria-hidden', 'true');
                }

                cancelDelete.addEventListener('click', closeDeleteModal);

                deleteModal.addEventListener('click', function(event) {
                    if (event.target === deleteModal) {
                        closeDeleteModal();
                    }
                });

                document.addEventListener('keydown', function(event) {
                    if (event.key === 'Escape' && deleteModal.classList.contains('show')) {
                        closeDeleteModal();
                    }
                });

                confirmDelete.addEventListener('click', function() {
                    if (!deleteUrl) {
                        return;
                    }

                    deleteForm.action = deleteUrl;
                    deleteForm.submit();
                });

                // Submit filters automatically when a status is selected.
                document.getElementById('statusFilter').addEventListener('change', function() {
                    document.getElementById('announcementFilterForm').submit();
                });
            });
        </script>
    @endpush

@endsection
