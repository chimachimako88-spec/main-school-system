document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-user-account-select]').forEach(function (select) {
        const form = select.form;
        let previousAccountId = select.value;

        if (!form) {
            return;
        }

        const fields = {
            first_name: 'firstName',
            last_name: 'lastName',
            gender: 'gender',
            date_of_birth: 'dateOfBirth',
            email: 'email',
            phone_number: 'phoneNumber'
        };

        const enrollmentFields = {
            admission_date: 'admissionDate',
            country_of_origin: 'countryOfOrigin',
            place_of_birth: 'placeOfBirth',
            section: 'section',
            previous_school: 'previousSchool',
            admission_id: 'admissionId',
            student_enrollment_id: 'studentEnrollmentId'
        };

        function syncAccountFields() {
            const option = select.selectedOptions[0];
            const hasAccount = Boolean(select.value);
            const accountChanged = select.value !== previousAccountId;

            Object.entries(fields).forEach(function ([field, dataKey]) {
                const input = form.querySelector('[data-user-field="' + field + '"]');

                if (!input) {
                    return;
                }

                const value = hasAccount ? option.dataset[dataKey] || '' : '';

                if (value || accountChanged) {
                    input.value = value;
                }

                input.disabled = Boolean(value);
                input.readOnly = Boolean(value) && input.tagName !== 'SELECT';
            });

            const academicYear = form.querySelector('[data-user-enrollment-field="academic_year_id"]');
            const classSelect = form.querySelector('[data-user-enrollment-field="school_class_id"]');
            const academicYearValue = hasAccount ? option.dataset.academicYearId || '' : '';
            const classValue = hasAccount ? option.dataset.schoolClassId || '' : '';

            if (academicYear && (academicYearValue || accountChanged)) {
                academicYear.value = academicYearValue;
                academicYear.dispatchEvent(new Event('change', { bubbles: true }));
            }

            if (classSelect && (classValue || accountChanged)) {
                classSelect.value = classValue;
                classSelect.dispatchEvent(new Event('change', { bubbles: true }));
            }

            Object.entries(enrollmentFields).forEach(function ([field, dataKey]) {
                const input = form.querySelector('[data-user-enrollment-field="' + field + '"]');

                if (!input) {
                    return;
                }

                const value = hasAccount ? option.dataset[dataKey] || '' : '';

                if (value || accountChanged || input.type === 'hidden') {
                    input.value = value;
                }
            });

            previousAccountId = select.value;
        }

        select.addEventListener('change', syncAccountFields);
        syncAccountFields();
    });
});
