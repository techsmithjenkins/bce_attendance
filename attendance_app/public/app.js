document.addEventListener('DOMContentLoaded', () => {
   
    // --- Get all our elements ---
    const checkinForm = document.getElementById('checkinForm');
    const courseSelect = document.getElementById('courseSelect');
    const studentSelect = document.getElementById('studentSelect');
    const messageEl = document.getElementById('message');
    
    // --- 1. Load Students ---
    async function loadStudents() {
        try {
            // Try relative path first
            const response = await fetch('../api/get_students.php');
            
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            
            const students = await response.json();
            
            console.log('Students loaded:', students); // Debug log
           
            studentSelect.innerHTML = '<option value="">Search by name or index...</option>';
            
            if (students.length === 0) {
                studentSelect.innerHTML = '<option value="">No students found</option>';
                return;
            }
            
            students.forEach(student => {
                const option = document.createElement('option');
                option.value = student.id;
                option.textContent = `${student.name} (${student.index_number})`;
                studentSelect.appendChild(option);
            });
            
            // Check if jQuery and Select2 are loaded
            if (typeof $ !== 'undefined' && $.fn.select2) {
                $(studentSelect).select2({
                    placeholder: 'Search by name or index...',
                    allowClear: true
                });
            } else {
                console.warn('Select2 not loaded, using standard dropdown');
            }
           
        } catch (error) {
            console.error('Error loading students:', error);
            messageEl.textContent = 'Error loading students. Check console for details.';
            messageEl.style.color = 'red';
            studentSelect.innerHTML = '<option value="">Error loading students</option>';
        }
    }
    
    // --- 2. Load Courses ---
    async function loadCourses() {
        try {
            // Try relative path first
            const response = await fetch('../api/get_courses.php');
            
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            
            const courses = await response.json();
            
            console.log('Courses loaded:', courses); // Debug log
           
            courseSelect.innerHTML = '<option value="">Select a course...</option>';
            
            if (courses.length === 0) {
                courseSelect.innerHTML = '<option value="">No courses are open</option>';
                return;
            }
            
            courses.forEach(course => {
                const option = document.createElement('option');
                option.value = course.id;
                option.textContent = course.course_name;
                courseSelect.appendChild(option);
            });
           
        } catch (error) {
            console.error('Error loading courses:', error);
            messageEl.textContent = 'Error loading courses. Check console for details.';
            messageEl.style.color = 'red';
            courseSelect.innerHTML = '<option value="">Error loading courses</option>';
        }
    }
   
    // --- 3. Check In Function ---
    async function checkIn() {
        const studentId = studentSelect.value;
        const courseId = courseSelect.value;
       
        if (!studentId || !courseId) {
            messageEl.textContent = 'Please select both your name and a course.';
            messageEl.style.color = 'red';
            return;
        }
        
        try {
            const response = await fetch('../api/checkin.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ studentId: studentId, courseId: courseId })
            });
            
            const result = await response.json();
            
            if (response.ok) {
                messageEl.textContent = result.message;
                messageEl.style.color = 'green';
               
                // Reset the standard dropdown
                courseSelect.selectedIndex = 0;
                
                // Reset the Select2 dropdown if it's initialized
                if (typeof $ !== 'undefined' && $.fn.select2 && $(studentSelect).hasClass('select2-hidden-accessible')) {
                    $(studentSelect).val('').trigger('change');
                } else {
                    studentSelect.selectedIndex = 0;
                }
               
            } else {
                messageEl.textContent = `Error: ${result.message}`;
                messageEl.style.color = 'red';
            }
           
        } catch (error) {
            console.error('Error:', error);
            messageEl.textContent = 'Error connecting to server. Are you on the right Wi-Fi?';
            messageEl.style.color = 'red';
        }
    }
    
    // --- Attach form submit listener ---
    checkinForm.addEventListener('submit', (event) => {
        event.preventDefault();
        checkIn();
    });
    
    // --- Load the data when the page opens ---
    console.log('Starting to load data...'); // Debug log
    loadStudents();
    loadCourses();
});