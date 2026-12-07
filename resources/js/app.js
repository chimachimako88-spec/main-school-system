import './bootstrap';

if (document.body?.dataset.academicYearCreate === 'enabled') {
    document.querySelectorAll('select[name="academic_year_id"]').forEach((select) => {
        const availableYears = Array.from(select.options).filter((option) =>
            option.value !== '' && !option.disabled
        );

        if (!select.multiple && availableYears.length === 1) {
            select.value = availableYears[0].value;
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });
}

if (document.body?.dataset.realtime === 'enabled') {
    import('./realtime').catch((error) => {
        console.error('Unable to initialize realtime updates.', error);
    });
}
