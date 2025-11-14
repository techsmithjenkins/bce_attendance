// This script is ONLY for the reports page (reports.php)

document.addEventListener('DOMContentLoaded', () => {
    
    // --- Get all our elements ---
    const courseExportSelect = document.getElementById('courseExportSelect');
    const exportButton = document.getElementById('exportButton');
    const courseViewSelect = document.getElementById('courseViewSelect');
    const studentViewSelect = document.getElementById('studentViewSelect');
    const searchButton = document.getElementById('searchButton');
    const resultsTableContainer = document.getElementById('resultsTableContainer');
    
    const API_URL = '../api/admin_api.php';

    // --- 1. Load Courses for Dropdowns ---
    async function loadCoursesForDropdowns() {
        try {
            const response = await fetch(`${API_URL}?action=getAllCourses`);
            const courses = await response.json();
            
            courseExportSelect.innerHTML = '<option value="">Select a course...</option>';
            courseViewSelect.innerHTML = '<option value="">All Courses</option>';

            courses.forEach(course => {
                courseExportSelect.appendChild(new Option(course.course_name, course.id));
                courseViewSelect.appendChild(new Option(course.course_name, course.id));
            });
        } catch (error) {
            console.error('Error loading courses:', error);
        }
    }

    // --- 2. Load Students for Dropdown ---
    async function loadStudentsForDropdown() {
        try {
            const response = await fetch('../api/get_students.php'); // Uses the public API
            const students = await response.json();
            
            studentViewSelect.innerHTML = '<option value="">All Students</option>';
            students.forEach(student => {
                studentViewSelect.appendChild(new Option(`${student.name} (${student.index_number})`, student.id));
            });
        } catch (error) {
            console.error('Error loading students:', error);
        }
    }
    
    // --- 3. Export Button Click ---
    exportButton.addEventListener('click', () => {
        const courseId = courseExportSelect.value;
        if (!courseId) {
            alert('Please select a course to export.');
            return;
        }
        window.open(`${API_URL}?action=exportCsv&courseId=${courseId}`, '_blank');
    });

    // --- 4. Search Button Click ---
    searchButton.addEventListener('click', async () => {
        const courseId = courseViewSelect.value || '';
        const studentId = studentViewSelect.value || '';

        try {
            const query = new URLSearchParams({
                action: 'searchRecords',
                courseId: courseId,
                studentId: studentId
            });
            const response = await fetch(`${API_URL}?${query}`);
            const records = await response.json();
            
            if (records.length === 0) {
                resultsTableContainer.innerHTML = '<p>No records found.</p>';
                return;
            }

            let table = '<table><thead><tr><th>Student</th><th>Course</th><th>Timestamp</th><th>IP Address</th></tr></thead><tbody>';
            records.forEach(record => {
                table += `<tr>
                    <td>${record.student_name}</td>
                    <td>${record.course_name}</td>
                    <td>${record.timestamp}</td>
                    <td>${record.ip_address}</td>
                </tr>`;
            });
            table += '</tbody></table>';
            resultsTableContainer.innerHTML = table;
            
        } catch (error) {
            console.error('Error searching records:', error);
            resultsTableContainer.innerHTML = '<p>Error loading records.</p>';
        }
    });

    // --- Load all data on page start ---
    loadCoursesForDropdowns();
    loadStudentsForDropdown();
});