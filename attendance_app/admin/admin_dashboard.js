// This script is ONLY for the main dashboard page (index.php)

document.addEventListener('DOMContentLoaded', () => {
    
    // Get all our elements
    const qrCanvas = document.getElementById('qrCanvas');
    const linkText = document.getElementById('linkText');
    const courseStatusContainer = document.getElementById('courseStatusContainer');
    
    const API_URL = '../api/admin_api.php';

    // --- 1. Load Today's Link and QR Code ---
    async function loadDynamicLink() {
        try {
            // This API endpoint will give us the server's local IP
            const response = await fetch(`${API_URL}?action=getServerIP`);
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            const data = await response.json();
            
            // This is the full URL the student will visit
            const url = `http://${data.ip}/attendance_app/`; // Assumes your folder is at the root of htdocs
            linkText.textContent = url;
            
            // Use the qrcode library to draw the URL into the <canvas>
            QRCode.toCanvas(qrCanvas, url, { width: 250 }, (error) => {
                if (error) console.error(error);
            });
        } catch (error) {
            console.error('Error fetching server IP:', error);
            linkText.textContent = 'Error loading link. Is XAMPP running?';
        }
    }

    // --- 2. Load Course Status Management ---
    async function loadCourseManagement() {
        try {
            const response = await fetch(`${API_URL}?action=getAllCourses`);
            if (!response.ok) throw new Error('Failed to fetch courses');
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

    // --- 3. Handle the Toggle Button Click ---
    async function toggleCourseStatus(event) {
        const btn = event.target;
        const courseId = btn.dataset.id;

        try {
            const formData = new FormData();
            formData.append('action', 'toggleCourse');
            formData.append('courseId', courseId);

            const response = await fetch(API_URL, {
                method: 'POST',
                body: formData
            });

            if (!response.ok) throw new Error('Failed to toggle status');

            // Refresh the list to show the new status
            loadCourseManagement();
            
        } catch (error) {
            console.error('Error toggling course:', error);
            alert('Failed to update course status.');
        }
    }

    // --- Load all data on page start ---
    loadDynamicLink();
    loadCourseManagement(); 
});