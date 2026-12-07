<form id="adminBulkDeleteForm" class="admin-bulk-delete"
    action="{{ route('admin.bulk-delete', ['resource' => $resource]) }}" method="POST">
    @csrf
    @method('DELETE')
    <div class="admin-bulk-delete-copy">
        <span class="admin-bulk-delete-icon" aria-hidden="true">
            <i class="fa-solid fa-trash-can"></i>
        </span>
        <div>
            <strong>Delete all records</strong>
            <span>{{ \Illuminate\Support\Str::headline($resource) }}</span>
        </div>
    </div>
    <div class="admin-bulk-delete-actions">
        <button type="submit" name="delete_all" value="1" class="admin-bulk-delete-all">
            <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
            <span>Delete all</span>
        </button>
    </div>
</form>

<style>
    .admin-bulk-delete {
        align-items: center;
        background: #fff;
        border: 1px solid #fee2e2;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(127, 29, 29, 0.06);
        color: #7f1d1d;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        justify-content: space-between;
        margin: 0 0 16px;
        padding: 10px 12px 10px 10px;
    }

    .admin-bulk-delete-copy {
        align-items: center;
        display: flex;
        gap: 10px;
        min-width: 0;
    }

    .admin-bulk-delete-copy>div {
        display: grid;
        gap: 1px;
    }

    .admin-bulk-delete-copy strong {
        color: #991b1b;
        font-size: 14px;
        line-height: 1.3;
    }

    .admin-bulk-delete-copy span {
        color: #64748b;
        font-size: 12px;
    }

    .admin-bulk-delete-icon {
        align-items: center;
        background: #fef2f2;
        border-radius: 9px;
        color: #dc2626;
        display: inline-flex;
        height: 38px;
        justify-content: center;
        width: 38px;
    }

    .admin-bulk-delete-icon i {
        color: inherit;
        font-size: 15px;
    }

    .admin-bulk-delete-actions {
        align-items: center;
        display: flex;
    }

    .admin-bulk-delete button {
        align-items: center;
        border: 0;
        border-radius: 8px;
        color: #fff;
        cursor: pointer;
        display: inline-flex;
        font-weight: 700;
        gap: 7px;
        padding: 9px 14px;
    }

    .admin-bulk-delete-all {
        background: #b91c1c;
        box-shadow: 0 2px 5px rgba(185, 28, 28, 0.18);
        transition: background 160ms ease, box-shadow 160ms ease, transform 160ms ease;
    }

    .admin-bulk-delete-all:hover {
        background: #991b1b;
        box-shadow: 0 4px 10px rgba(153, 27, 27, 0.22);
        transform: translateY(-1px);
    }

    .admin-bulk-delete-all:focus-visible {
        outline: 3px solid rgba(239, 68, 68, 0.25);
        outline-offset: 2px;
    }

    @media (max-width: 640px) {
        .admin-bulk-delete {
            align-items: stretch;
        }

        .admin-bulk-delete-actions,
        .admin-bulk-delete-all {
            width: 100%;
        }

        .admin-bulk-delete-all {
            justify-content: center;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('adminBulkDeleteForm');
        if (!form) return;

        const resource = @json($resource);
        form.addEventListener('submit', function(event) {
            if (event.submitter && event.submitter.name === 'delete_all') {
                if (!window.confirm('Delete every safely deletable ' + resource +
                        ' record? Linked records will be kept.')) {
                    event.preventDefault();
                }
            }
        });
    });
</script>
