document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('attendanceForm');
    const yearSelect = document.getElementById('academic_year_id');
    const classSelect = document.getElementById('school_class_id');
    const summary = document.getElementById('studentSummary');
    const emptyRow = document.getElementById('emptyStudentRow');
    const emptyMessage = document.getElementById('emptyStudentMessage');
    const markAllPresentButton = document.getElementById('markAllPresent');

    const studentRows = Array.from(
        document.querySelectorAll('#studentsTable tbody tr[data-class-id]')
    );

    if (!form || !yearSelect || !classSelect) {
        console.error('Attendance form elements could not be found.');
        return;
    }

    function updateStudents() {
        const yearId = yearSelect.value;
        const classId = classSelect.value;
        let visibleCount = 0;

        studentRows.forEach(function (row) {
            const matches =
                yearId !== '' &&
                classId !== '' &&
                row.dataset.academicYearId === yearId &&
                row.dataset.classId === classId;

            row.hidden = !matches;

            row.querySelectorAll('input').forEach(function (input) {
                input.disabled = !matches;
            });

            if (matches) {
                visibleCount++;

                const numberCell = row.querySelector('.row-number');

                if (numberCell) {
                    numberCell.textContent = visibleCount;
                }
            }
        });

        if (emptyRow) {
            emptyRow.hidden = visibleCount > 0;
        }

        if (summary) {
            if (!yearId || !classId) {
                summary.textContent =
                    'Select an academic year and class to display students.';
            } else {
                summary.textContent =
                    visibleCount + ' student(s) found.';
            }
        }

        if (emptyMessage) {
            if (!yearId || !classId) {
                emptyMessage.textContent =
                    'Select an academic year and class to display students.';
            } else {
                emptyMessage.textContent =
                    'No students are enrolled in the selected class and academic year.';
            }
        }
    }

    function setStudentStatus(row, status) {
        const statusInput = row.querySelector('.attendance-status');

        if (!statusInput) {
            return;
        }

        statusInput.value = status;

        row.querySelectorAll('.attendance-status-btn').forEach(function (button) {
            const active = button.dataset.status === status;

            button.classList.remove(
                'active-present',
                'active-absent',
                'active-late',
                'active-excused'
            );

            button.setAttribute('aria-pressed', active ? 'true' : 'false');

            if (active) {
                button.classList.add('active-' + status);
            }
        });
    }

    document.querySelectorAll('.attendance-status-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            const row = button.closest('tr');

            if (!row || row.hidden) {
                return;
            }

            setStudentStatus(row, button.dataset.status);
        });
    });

    yearSelect.addEventListener('change', updateStudents);
    classSelect.addEventListener('change', updateStudents);

    if (markAllPresentButton) {
        markAllPresentButton.addEventListener('click', function () {
            studentRows.forEach(function (row) {
                if (!row.hidden) {
                    setStudentStatus(row, 'present');
                }
            });
        });
    }

    form.addEventListener('submit', function (event) {
        updateStudents();

        const visibleRows = studentRows.filter(function (row) {
            return !row.hidden;
        });

        if (!yearSelect.value || !classSelect.value) {
            event.preventDefault();
            alert('Please select an academic year and class.');
            return;
        }

        if (visibleRows.length === 0) {
            event.preventDefault();
            alert('No students were found for the selected class and academic year.');
            return;
        }

        visibleRows.forEach(function (row) {
            row.querySelectorAll('input').forEach(function (input) {
                input.disabled = false;
            });
        });
    });

    updateStudents();
});