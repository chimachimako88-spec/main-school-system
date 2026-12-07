(() => {
    'use strict';

    let liveSearchStatusId = 0;

    const ready = (callback) => {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', callback, { once: true });
        } else {
            callback();
        }
    };

    const normalize = (value) => String(value || '').trim().toLowerCase();

    /* =====================================================
       NAVIGATION SKELETON
       Shows a skeleton view (and a thin progress bar) as soon as an
       internal link is clicked, while the server processes the request.
       Opt out of a single link with: data-no-skeleton
    ===================================================== */

    const SKELETON_STYLE_ID = 'school-ui-skeleton-style';
    const SKELETON_TIMEOUT = 20000; // safety: remove the skeleton if no navigation happens

    const SKELETON_CSS = `
        .sk-progress {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 99999;
            width: 0;
            height: 3px;
            background: #2563eb;
            box-shadow: 0 0 8px rgba(37, 99, 235, .55);
            animation: sk-progress 12s cubic-bezier(.1, .6, .2, 1) forwards;
        }

        @keyframes sk-progress {
            0% { width: 0; }
            20% { width: 35%; }
            60% { width: 70%; }
            100% { width: 92%; }
        }

        .skeleton-active > :not(.sk-view) {
            display: none !important;
        }

        .sk-view {
            --sk-base: #e5e7eb;
            --sk-shine: #f3f4f6;
            --sk-card: #ffffff;
            --sk-border: #e5e7eb;
            display: block;
            width: 100%;
            padding: 25px;
        }

        body.dark .sk-view {
            --sk-base: #2a2f37;
            --sk-shine: #373d48;
            --sk-card: #1b1f24;
            --sk-border: #2c323b;
        }

        .sk-view *,
        .sk-view *::before,
        .sk-view *::after {
            box-sizing: border-box;
        }

        .sk-sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .sk {
            display: block;
            border-radius: 8px;
            background: linear-gradient(90deg, var(--sk-base) 25%, var(--sk-shine) 37%, var(--sk-base) 63%);
            background-size: 400% 100%;
            animation: sk-shimmer 1.4s ease infinite;
        }

        .sk-round { border-radius: 50%; }

        @keyframes sk-shimmer {
            0% { background-position: 100% 50%; }
            100% { background-position: 0 50%; }
        }

        .sk-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 26px;
        }

        .sk-head-text {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .sk-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 25px;
        }

        .sk-card,
        .sk-panel {
            background: var(--sk-card);
            border: 1px solid var(--sk-border);
            border-radius: 12px;
        }

        .sk-card {
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding: 20px;
        }

        .sk-panel {
            padding: 20px;
            margin-bottom: 20px;
        }

        .sk-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 11px;
            margin-bottom: 20px;
        }

        .sk-row {
            display: grid;
            grid-template-columns: 1.1fr 2fr 1fr 1fr 1fr .8fr;
            align-items: center;
            gap: 18px;
            padding: 15px 0;
            border-top: 1px solid var(--sk-border);
        }

        .sk-student {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sk-student > span:last-child {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 7px;
        }

        .sk-layout {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(240px, 1fr);
            gap: 22px;
            align-items: start;
        }

        .sk-fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .sk-field {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .sk-charts {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(240px, 1fr);
            gap: 16px;
        }

        @media (max-width: 1100px) {
            .sk-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 900px) {
            .sk-layout,
            .sk-charts { grid-template-columns: 1fr; }
        }

        @media (max-width: 650px) {
            .sk-view { padding: 14px; }
            .sk-head { align-items: flex-start; flex-direction: column; }
            .sk-fields { grid-template-columns: 1fr; }
            .sk-row { grid-template-columns: 1.4fr 1fr; }
            .sk-row > :nth-child(n + 3) { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            .sk,
            .sk-progress { animation: none; }
            .sk-progress { width: 70%; }
        }
    `;

    const make = (tag, className, children = []) => {
        const node = document.createElement(tag);
        if (className) {
            node.className = className;
        }
        children.forEach((child) => node.append(child));
        return node;
    };

    // A grey placeholder block.
    const bone = (width, height, extra = '') => {
        const node = make('span', `sk ${extra}`.trim());
        node.style.width = width;
        node.style.height = height;
        return node;
    };

    const skeletonHeader = () => make('div', 'sk-head', [
        make('div', 'sk-head-text', [bone('120px', '10px'), bone('220px', '26px'), bone('300px', '12px')]),
        bone('140px', '40px'),
    ]);

    const skeletonStats = (count) => make(
        'div',
        'sk-stats',
        Array.from({ length: count }, () => make('div', 'sk-card', [
            bone('45%', '11px'),
            bone('70%', '24px'),
            bone('55%', '10px'),
        ])),
    );

    const skeletonTable = () => {
        const toolbar = make('div', 'sk-toolbar', [
            bone('260px', '40px'),
            bone('140px', '40px'),
            bone('140px', '40px'),
            bone('140px', '40px'),
            bone('110px', '40px'),
        ]);

        const rows = Array.from({ length: 8 }, () => make('div', 'sk-row', [
            bone('70%', '12px'),
            make('div', 'sk-student', [
                bone('34px', '34px', 'sk-round'),
                make('span', '', [bone('75%', '11px'), bone('45%', '9px')]),
            ]),
            bone('65%', '12px'),
            bone('60%', '12px'),
            bone('55%', '12px'),
            bone('70px', '24px'),
        ]));

        return make('div', 'sk-panel', [bone('180px', '18px'), make('div', '', []), toolbar, ...rows]);
    };

    const skeletonFormCard = (fieldCount) => make('div', 'sk-panel', [
        bone('200px', '16px'),
        make('div', '', [bone('1px', '16px')]),
        make(
            'div',
            'sk-fields',
            Array.from({ length: fieldCount }, () => make('div', 'sk-field', [
                bone('35%', '11px'),
                bone('100%', '42px'),
            ])),
        ),
    ]);

    const skeletonViews = {
        // Lists, tables and detail pages.
        table: () => [skeletonHeader(), skeletonStats(4), skeletonTable()],

        // Create and edit pages.
        form: () => [
            skeletonHeader(),
            make('div', 'sk-layout', [
                make('div', '', [skeletonFormCard(6), skeletonFormCard(4)]),
                make('div', 'sk-card', [
                    bone('50%', '16px'),
                    bone('100%', '12px'),
                    bone('100%', '12px'),
                    bone('100%', '12px'),
                    bone('100%', '12px'),
                    bone('60%', '22px'),
                ]),
            ]),
        ],

        // Dashboard.
        dashboard: () => [
            skeletonHeader(),
            skeletonStats(4),
            skeletonStats(4),
            make('div', 'sk-charts', [
                make('div', 'sk-panel', [bone('40%', '16px'), bone('100%', '260px')]),
                make('div', 'sk-panel', [bone('50%', '16px'), bone('170px', '170px', 'sk-round')]),
            ]),
        ],
    };

    const pickSkeleton = (url) => {
        const path = url.pathname.replace(/\/+$/, '');

        if (/\/(create|edit)$/i.test(path)) {
            return 'form';
        }

        if (/\/dashboard$/i.test(path)) {
            return 'dashboard';
        }

        return 'table';
    };

    // Links that open a file or download something never replace the page, so no skeleton.
    const FILE_LINK = /\.(pdf|zip|rar|xlsx?|csv|docx?|pptx?|png|jpe?g|gif|webp|svg)$/i;
    const ACTION_LINK = /\/(download|export|print)(\/|$)/i;

    const shouldSkipSkeleton = (event, link) => {
        if (
            event.defaultPrevented
            || event.button !== 0
            || event.metaKey
            || event.ctrlKey
            || event.shiftKey
            || event.altKey
        ) {
            return true;
        }

        if (
            (link.target && link.target !== '_self')
            || link.hasAttribute('download')
            || link.dataset.noSkeleton !== undefined
            || link.matches('[data-modal-open], [data-mobile-menu-toggle], [data-bs-toggle], [data-toggle], [role="button"]')
        ) {
            return true;
        }

        const href = link.getAttribute('href');

        if (!href || href.startsWith('#') || /^(javascript|mailto|tel):/i.test(href)) {
            return true;
        }

        let url;

        try {
            url = new URL(link.href, window.location.href);
        } catch (error) {
            return true;
        }

        if (url.origin !== window.location.origin) {
            return true;
        }

        // Same page with only a different #hash: nothing to load.
        if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) {
            return true;
        }

        return FILE_LINK.test(url.pathname) || ACTION_LINK.test(url.pathname);
    };

    const setupNavigationSkeleton = () => {
        const main = document.getElementById('main') || document.querySelector('main.main');

        if (!main) {
            return;
        }

        if (!document.getElementById(SKELETON_STYLE_ID)) {
            const style = document.createElement('style');
            style.id = SKELETON_STYLE_ID;
            style.textContent = SKELETON_CSS;
            document.head.append(style);
        }

        let view = null;
        let progress = null;
        let busyLink = null;
        let timer;

        const hideSkeleton = () => {
            window.clearTimeout(timer);
            view?.remove();
            progress?.remove();
            view = null;
            progress = null;

            main.classList.remove('skeleton-active');
            main.removeAttribute('aria-busy');

            if (busyLink) {
                busyLink.removeAttribute('aria-busy');
                busyLink = null;
            }
        };

        const showSkeleton = (link) => {
            if (view) {
                return;
            }

            const url = new URL(link.href, window.location.href);
            const variant = skeletonViews[pickSkeleton(url)];

            const label = make('span', 'sk-sr-only');
            label.textContent = 'Loading page…';

            view = make('div', 'sk-view', [label, ...variant()]);
            view.setAttribute('role', 'status');
            view.setAttribute('aria-live', 'polite');

            progress = make('div', 'sk-progress');

            main.classList.add('skeleton-active');
            main.setAttribute('aria-busy', 'true');
            main.append(view);
            document.body.append(progress);

            main.scrollTop = 0;
            window.scrollTo({ top: 0 });

            link.setAttribute('aria-busy', 'true');
            busyLink = link;

            // If the navigation never happens (cancelled, blocked), do not leave the skeleton stuck.
            timer = window.setTimeout(hideSkeleton, SKELETON_TIMEOUT);
        };

        document.addEventListener('click', (event) => {
            const link = event.target instanceof Element ? event.target.closest('a[href]') : null;

            if (!link || shouldSkipSkeleton(event, link)) {
                return;
            }

            showSkeleton(link);
        });

        // Coming back with the browser's back button can restore the old page with the skeleton still on it.
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                hideSkeleton();
            }
        });
    };

    /* =====================================================
       TABLE AND LIVE SEARCH
    ===================================================== */

    const filterTable = (input) => {
        const table = input.closest('[data-search-table]')?.querySelector('table')
            || document.querySelector(input.dataset.searchTable || 'table');

        if (!table) {
            return;
        }

        const query = normalize(input.value);
        table.querySelectorAll('tbody tr').forEach((row) => {
            row.hidden = query !== '' && !normalize(row.textContent).includes(query);
        });
    };

    const setupLiveSearch = (input) => {
        const form = input.form;
        if (
            !form
            || form.method.toLowerCase() !== 'get'
            || !['search', 'q'].includes(input.name)
            || input.dataset.noAutoSearch !== undefined
        ) {
            return;
        }

        form.setAttribute('role', form.getAttribute('role') || 'search');

        const status = document.createElement('span');
        status.id = `live-search-status-${++liveSearchStatusId}`;
        status.setAttribute('role', 'status');
        status.setAttribute('aria-live', 'polite');
        status.style.cssText = 'position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0';
        input.insertAdjacentElement('afterend', status);

        const describedBy = input.getAttribute('aria-describedby');
        input.setAttribute('aria-describedby', [describedBy, status.id].filter(Boolean).join(' '));

        let timeout;
        input.addEventListener('input', (event) => {
            window.clearTimeout(timeout);
            if (event.isComposing) {
                return;
            }

            const query = input.value.trim();
            const minimumLength = Math.max(0, input.minLength);

            if (query.length > 0 && query.length < minimumLength) {
                status.textContent = `Enter at least ${minimumLength} characters to search.`;
                return;
            }

            if (input.name === 'q' && query.length === 0) {
                status.textContent = '';
                return;
            }

            status.textContent = 'Updating search results...';
            timeout = window.setTimeout(() => {
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            }, 400);
        });

        form.addEventListener('submit', () => {
            window.clearTimeout(timeout);
            status.textContent = 'Searching…';
        });
    };

    const updateNumber = (element) => {
        const sourceSelector = element.dataset.calculateFrom;
        const source = sourceSelector ? document.querySelector(sourceSelector) : null;
        const values = source
            ? [source]
            : document.querySelectorAll(element.dataset.calculateInputs || '[data-calculate-value]');
        const total = Array.from(values).reduce((sum, input) => sum + (Number(input.value) || 0), 0);
        const decimals = Number(element.dataset.decimals || 2);

        element.textContent = total.toLocaleString(undefined, {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        });
    };

    const closeModal = (modal) => {
        modal.hidden = true;
        modal.classList.remove('is-open', 'open', 'active');
    };

    const SIDEBAR_STATE_KEY = 'school-ui-sidebar-open';
    const SIDEBAR_SELECTOR = '#navBar, .navBar, #sidebar, .sidebar';
    const SIDEBAR_LINK_SELECTOR = '#navBar a[href], .navBar a[href], #sidebar a[href], .sidebar a[href]';

    const saveSidebarState = (isOpen) => {
        try {
            window.localStorage.setItem(SIDEBAR_STATE_KEY, isOpen ? 'true' : 'false');
        } catch (error) {
            console.error('Unable to save sidebar state.', error);
        }
    };

    const setupSidebarPersistence = () => {
        let savedState = null;

        try {
            savedState = window.localStorage.getItem(SIDEBAR_STATE_KEY);
        } catch (error) {
            console.error('Unable to restore sidebar state.', error);
        }

        if (savedState !== null) {
            document.querySelectorAll(SIDEBAR_SELECTOR).forEach((sidebar) => {
                sidebar.classList.toggle('show', savedState === 'true');
                sidebar.classList.toggle('is-open', savedState === 'true');
            });
        }

        document.addEventListener('click', (event) => {
            const target = event.target instanceof Element ? event.target : null;
            if (!target) {
                return;
            }

            if (target.closest(SIDEBAR_LINK_SELECTOR)) {
                saveSidebarState(true);
            }

            if (target.closest('[data-mobile-menu-toggle], #mobileMenu, #menuToggle, .mobile-menu, [onclick*="toggleSidebar"]')) {
                window.setTimeout(() => {
                    const isOpen = Array.from(document.querySelectorAll(SIDEBAR_SELECTOR))
                        .some((sidebar) => sidebar.classList.contains('show') || sidebar.classList.contains('is-open'));
                    saveSidebarState(isOpen);
                }, 0);
            }
        });
    };

    ready(() => {
        setupSidebarPersistence();
        setupNavigationSkeleton();

        if (new URLSearchParams(window.location.search).get('per_page') === 'all') {
            document.querySelectorAll('form[method]').forEach((form) => {
                if (
                    form.method.toLowerCase() !== 'get'
                    || form.querySelector('input[name="q"]')
                    || form.querySelector('input[name="per_page"]')
                ) {
                    return;
                }

                const perPage = document.createElement('input');
                perPage.type = 'hidden';
                perPage.name = 'per_page';
                perPage.value = 'all';
                form.append(perPage);
            });
        }

        const viewToggle = document.querySelector('.index-view-toggle');
        if (
            viewToggle
            && new URLSearchParams(window.location.search).get('per_page') !== 'all'
            && !document.querySelector('nav[role="navigation"], .pagination, .pagination-wrapper')
        ) {
            viewToggle.hidden = true;
        }

        document.querySelectorAll('[data-mobile-menu-toggle]').forEach((toggle) => {
            toggle.addEventListener('click', () => {
                const selector = toggle.dataset.mobileMenuToggle;
                const menu = document.querySelector(selector || '#navBar, #sidebar, .sidebar');
                menu?.classList.toggle('show');
                menu?.classList.toggle('is-open');
            });
        });

        document.querySelectorAll('input[name="search"], input[name="q"]').forEach(setupLiveSearch);

        document.querySelectorAll('input[type="search"][data-search-table]').forEach((input) => {
            input.addEventListener('input', () => filterTable(input));
        });

        document.querySelectorAll('[data-filter-target]').forEach((control) => {
            control.addEventListener('input', () => {
                const target = document.querySelector(control.dataset.filterTarget);
                const query = normalize(control.value);
                target?.querySelectorAll('[data-filter-item], .notification-item, tbody tr').forEach((item) => {
                    item.hidden = query !== '' && !normalize(item.textContent).includes(query);
                });
            });
        });

        document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const modal = document.querySelector(trigger.dataset.modalOpen);
                if (modal) {
                    modal.hidden = false;
                    modal.classList.add('is-open');
                }
            });
        });

        document.querySelectorAll('[data-modal-close]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const modal = trigger.closest('[role="dialog"], .modal') || document.querySelector(trigger.dataset.modalClose);
                if (modal) {
                    closeModal(modal);
                }
            });
        });

        document.querySelectorAll('[data-calculate-total]').forEach((total) => {
            const form = total.closest('form, [data-calculation-scope]') || document;
            form.querySelectorAll('input[type="number"], select[data-calculate-value]').forEach((input) => {
                input.addEventListener('input', () => updateNumber(total));
            });
            updateNumber(total);
        });

        document.querySelectorAll('form[data-confirm]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (!window.confirm(form.dataset.confirm)) {
                    event.preventDefault();
                }
            });
        });
    });
})();