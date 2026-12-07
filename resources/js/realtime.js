import './echo';

const submitGuardKey = 'app-realtime-submit-guard';
const refreshDelay = 600;
let refreshTimer;
let refreshPending = false;
let formSubmitting = false;
let updateNotice;

const hasUnsavedChanges = () => Array.from(document.forms).some((form) =>
    Array.from(form.elements).some((control) => {
        if (control.disabled) {
            return false;
        }

        if (control.type === 'checkbox' || control.type === 'radio') {
            return control.checked !== control.defaultChecked;
        }

        if (control.type === 'file') {
            return control.files?.length > 0;
        }

        if (control.tagName === 'SELECT') {
            return Array.from(control.options).some((option) => option.selected !== option.defaultSelected);
        }

        if (['button', 'submit', 'reset', 'hidden', 'image'].includes(control.type)) {
            return false;
        }

        return 'defaultValue' in control && control.value !== control.defaultValue;
    })
) || document.querySelector('[contenteditable="true"][data-live-edit-dirty="true"]') !== null;

const showUpdateNotice = () => {
    if (updateNotice) {
        return;
    }

    updateNotice = document.createElement('div');
    updateNotice.setAttribute('role', 'status');
    updateNotice.textContent = 'New data is available. Finish editing to load the latest updates.';
    Object.assign(updateNotice.style, {
        position: 'fixed',
        top: '16px',
        left: '50%',
        transform: 'translateX(-50%)',
        zIndex: '100000',
        maxWidth: 'calc(100vw - 32px)',
        padding: '12px 18px',
        borderRadius: '8px',
        background: '#1f2937',
        color: '#ffffff',
        boxShadow: '0 4px 14px rgba(0, 0, 0, .2)',
        font: '500 14px/1.4 sans-serif',
    });
    document.body.append(updateNotice);
};

const hideUpdateNotice = () => {
    updateNotice?.remove();
    updateNotice = null;
};

const shouldIgnoreRecentSubmit = () => {
    try {
        const ignoreUntil = Number(window.sessionStorage.getItem(submitGuardKey) || 0);

        if (ignoreUntil > Date.now()) {
            return true;
        }

        if (ignoreUntil > 0) {
            window.sessionStorage.removeItem(submitGuardKey);
        }
    } catch (error) {
        console.error('Unable to read realtime form state.', error);
    }

    return false;
};

const refreshIfSafe = () => {
    if (!refreshPending) {
        return;
    }

    if (document.visibilityState === 'hidden' || formSubmitting || hasUnsavedChanges()) {
        showUpdateNotice();
        return;
    }

    refreshPending = false;
    hideUpdateNotice();
    window.location.reload();
};

const queueRefresh = () => {
    refreshPending = true;
    window.clearTimeout(refreshTimer);
    refreshTimer = window.setTimeout(refreshIfSafe, refreshDelay);
};

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || form.method.toLowerCase() === 'get' || event.defaultPrevented) {
        return;
    }

    formSubmitting = true;

    try {
        window.sessionStorage.setItem(submitGuardKey, String(Date.now() + 3000));
    } catch (error) {
        console.error('Unable to preserve realtime form state.', error);
    }
}, true);

document.addEventListener('input', (event) => {
    if (event.target instanceof Element && event.target.matches('[contenteditable="true"]')) {
        event.target.dataset.liveEditDirty = 'true';
    }
});

document.addEventListener('reset', () => {
    window.setTimeout(refreshIfSafe, 0);
});

document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'visible' && refreshPending) {
        refreshIfSafe();
    }
});

document.addEventListener('input', () => {
    if (refreshPending && !hasUnsavedChanges()) {
        queueRefresh();
    }
});

document.addEventListener('change', () => {
    if (refreshPending && !hasUnsavedChanges()) {
        queueRefresh();
    }
});

window.Echo.private('app-updates').listen('.app.data.changed', () => {
    if (!shouldIgnoreRecentSubmit()) {
        queueRefresh();
    }
});
