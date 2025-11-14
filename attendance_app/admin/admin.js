// This script only runs if the user is logged in
// (because it's only included in the "dashboard" part of index.php)

document.addEventListener('DOMContentLoaded', () => {
    
    // --- Get all our elements ---
    const qrCanvas = document.getElementById('qrCanvas');
    const linkText = document.getElementById('linkText');
    const courseStatusContainer = document.getElementById('courseStatusContainer');
    const courseExportSelect = document.getElementById('courseExportSelect');
    const exportButton = document.getElementById('exportButton');
    const courseViewSelect = document.getElementById('courseViewSelect');
    const studentViewSelect = document.getElementById('studentViewSelect');
    const searchButton = document.getElementById('searchButton');
    const resultsTableContainer = document.getElementById('resultsTableContainer');
    
    // This is the single API endpoint for all admin data
    const API_URL = '../api/admin_api.php';

    // --- 1. Load Today's Link and QR Code ---
    async function loadDynamicLink() {
        try {
            const response = await fetch(`${API_URL}?action=getServerIP`);
            const data = await response.json();
            
            // Note: 0.0.0.0 is what the server listens on, 
            // but the actual link is the server's local IP.
            const url = `http://${data.ip}:${data.port}`;
            linkText.textContent = url;
            
            // Use the qrcode library to draw the QR code
            QRCode.toCanvas(qrCanvas, url, { width: 250 }, (error) => {
                if (error) console.error(error);
            });
        } catch (error) {
            console.error('Error fetching server IP:', error);
            linkText.textContent = 'Error loading link.';
        }
    }

    // --- 2. Load Courses for Dropdowns ---
    async function loadCoursesForDropdowns() {
        try {
            // This API gets ALL courses, not just active ones
            const response = await fetch(`${API_URL}?action=getAllCourses`);
            const courses = await response.json();
            
            // Clear existing options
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

    // --- 3. Load Students for Dropdown ---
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

    // --- 4. Load Course Status Management ---
    async function loadCourseManagement() {
        try {
            const response = await fetch(`${API_URL}?action=getAllCourses`);
            const courses = await response.json();
            
            courseStatusContainer.innerHTML = ''; // Clear old data

            courses.forEach(course => {
                const courseEl = document.createElement('div');
                courseEl.className = 'course-toggle';
                courseEl.innerHTML = `
                    <span>${course.course_name}</span>
                    <button class="toggle-btn ${course.is_active == 1 ? 'active' : ''}" data-id="${course.id}">
                        ${course.is_active == 1 ? 'OPEN' : 'CLOSED'}
                    </button>
                `;
                courseStatusContainer.appendChild(courseEl);
            });

            // Add click listeners to all new toggle buttons
            courseStatusContainer.querySelectorAll('.toggle-btn').forEach(btn => {
                btn.addEventListener('click', toggleCourseStatus);
            });

        } catch (error) {
            console.error('Error loading courses for admin:', error);
        }
    }

    // --- 5. Handle the Toggle Button Click ---
    async function toggleCourseStatus(event) {
        const btn = event.target;
        const courseId = btn.dataset.id;

        try {
            const formData = new FormData();
            formData.append('action', 'toggleCourse');
            formData.append('courseId', courseId);

            await fetch(API_URL, {
                method: 'POST',
                body: formData
            });

            // Refresh the list to show the new status
            loadCourseManagement();
            
        } catch (error) {
            console.error('Error toggling course:', error);
            alert('Failed to update course status.');
        }
    }
    
    // --- 6. Export Button Click ---
    exportButton.addEventListener('click', () => {
        const courseId = courseExportSelect.value;
        if (!courseId) {
            alert('Please select a course to export.');
            return;
        }
        // Trigger the download by opening the API URL in a new window
        // This includes the action parameter
        window.open(`${API_URL}?action=exportCsv&courseId=${courseId}`, '_blank');
    });

    // --- 7. Search Button Click ---
    searchButton.addEventListener('click', async () => {
        const courseId = courseViewSelect.value || '';
        const studentId = studentViewSelect.value || '';

        try {
            // Build the query URL
            const query = new URLSearchParams({
                action: 'searchRecords',
                courseId: courseId,
                studentId: studentId
            });
            const response = await fetch(`${API_URL}?${query}`);
            const records = await response.json();
            
            // Build and display the results table
            if (records.length === 0) {
                resultsTableContainer.innerHTML = '<p>No records found.</p>';
                return;
            }

            let table = '<table><tr><th>Student</th><th>Course</th><th>Timestamp</th><th>IP Address</th></tr>';
            records.forEach(record => {
                table += `<tr>
                    <td>${record.student_name}</td>
                    <td>${record.course_name}</td>
                    <td>${record.timestamp}</td>
                    <td>${record.ip_address}</td>
                </tr>`;
            });
            table += '</table>';
            resultsTableContainer.innerHTML = table;
            
        } catch (error) {
            console.error('Error searching records:', error);
            resultsTableContainer.innerHTML = '<p>Error loading records.</p>';
        }
    });


    // --- Load all data on page start ---
    loadDynamicLink();
    loadCoursesForDropdowns();
    loadStudentsForDropdown();
    loadCourseManagement(); 
});