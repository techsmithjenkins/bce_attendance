document.addEventListener('DOMContentLoaded', () => {
    
    // Get the elements we need
    const searchInput = document.getElementById('studentSearch');
    const tableBody = document.getElementById('studentTableBody');
    const allRows = Array.from(tableBody.getElementsByTagName('tr'));
    
    // Find the "No students found" row
    const noStudentsRow = document.getElementById('noStudentsRow');
    const originalNoStudentsText = noStudentsRow ? noStudentsRow.cells[0].textContent : '';

    searchInput.addEventListener('keyup', () => {
        const searchTerm = searchInput.value.toLowerCase();
        let visibleRows = 0;

        allRows.forEach(row => {
            // Don't filter the "No students" row itself
            if (row.id === 'noStudentsRow') {
                return; // Skip this row
            }

            // Get the text of the row (index number + name)
            const rowText = row.textContent.toLowerCase();
            
            // If the row text includes the search term, show it
            if (rowText.includes(searchTerm)) {
                row.style.display = ''; // Show the row
                visibleRows++;
            } else {
                // Otherwise, hide it
                row.style.display = 'none';
            }
        });

        // Now, handle the "No students" message
        if (noStudentsRow) {
            if (visibleRows === 0) {
                // If no rows are visible, show the message
                noStudentsRow.style.display = '';
                // Change text to reflect search
                noStudentsRow.cells[0].textContent = 'No students match your search.';
            } else {
                // If rows are visible, hide the message
                noStudentsRow.style.display = 'none';
            }
        }
    });
});