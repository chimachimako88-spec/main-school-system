
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('userSearch');
    const roleFilter = document.getElementById('roleFilter');
    const statusFilter = document.getElementById('statusFilter');
    const resetButton = document.getElementById('resetUserFilters');

    const tableBody = document.getElementById('usersTableBody');
    const pagination = document.getElementById('usersPagination');
    const visibleCount = document.getElementById('visibleUsersCount');
    const footerText = document.getElementById('usersFooterText');

    if (!searchInput || !roleFilter || !statusFilter || !tableBody) {
        return;
    }

    let debounceTimer;
    let activeController = null;

    function loadUsers(page = 1) {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(async function () {
            if (activeController) {
                activeController.abort();
            }

            activeController = new AbortController();

            const params = new URLSearchParams({
                search: searchInput.value.trim(),
                role: roleFilter.value,
                status: statusFilter.value,
                page: String(page)
            });

            visibleCount.textContent = 'Loading users...';

            try {
                const response = await fetch(
                    `${@json(route('admin.users.index'))}?${params.toString()}`,
                    {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        signal: activeController.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Unable to load users.');
                }

                const data = await response.json();

                tableBody.innerHTML = data.html;
                pagination.innerHTML = data.pagination;

                visibleCount.textContent =
                    `Showing ${data.from ?? 0}–${data.to ?? 0} of ${data.total} users`;

                if (footerText) {
                    footerText.textContent =
                        `Showing ${data.from ?? 0} to ${data.to ?? 0} of ${data.total} users`;
                }

                pagination.hidden = data.last_page <= 1;

                // Keep the browser URL in sync without reloading the page.
                const url = new URL(window.location.href);

                ['search', 'role', 'status', 'page'].forEach(key => {
                    url.searchParams.delete(key);
                });

                if (searchInput.value.trim()) {
                    url.searchParams.set('search', searchInput.value.trim());
                }

                if (roleFilter.value) {
                    url.searchParams.set('role', roleFilter.value);
                }

                if (statusFilter.value) {
                    url.searchParams.set('status', statusFilter.value);
                }

                if (page > 1) {
                    url.searchParams.set('page', page);
                }

                window.history.replaceState({}, '', url);

            } catch (error) {
                if (error.name === 'AbortError') return;

                visibleCount.textContent = 'Failed to load users. Please try again.';
                console.error(error);
            }
        }, 300);
    }

    searchInput.addEventListener('input', () => loadUsers(1));
    roleFilter.addEventListener('change', () => loadUsers(1));
    statusFilter.addEventListener('change', () => loadUsers(1));

    resetButton?.addEventListener('click', function () {
        searchInput.value = '';
        roleFilter.value = '';
        statusFilter.value = '';
        loadUsers(1);
    });

    // AJAX pagination: handle clicks on Laravel pagination links.
    pagination?.addEventListener('click', function (event) {
        const link = event.target.closest('a');

        if (!link) return;

        const linkUrl = new URL(link.href, window.location.origin);
        const page = Number(linkUrl.searchParams.get('page') || 1);

        if (!Number.isFinite(page) || page < 1) return;

        event.preventDefault();
        loadUsers(page);
    });
});
</script>
