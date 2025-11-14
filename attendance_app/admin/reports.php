<?php 
// This page is for viewing and exporting data.
session_start();
require 'admin_nav.php'; // Include the navigation/session check
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reports</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="container">
        <h2>Reports & Data</h2>

        <div class="card">
            <h3>Export Attendance</h3>
            <p>Select a course to export all attendance records as a CSV (Excel) file.</p>
            <label for="courseExportSelect">Select Course:</label>
            <select id="courseExportSelect" class="styled-select">
                <option value="">Loading courses...</option>
            </select>
            <button id="exportButton">Export as CSV</button>
        </div>

        <div class="card">
            <h3>View Records</h3>
            <label for="courseViewSelect">View Course:</label>
            <select id="courseViewSelect" class="styled-select"></select>
            <label for="studentViewSelect">View Student:</label>
            <select id="studentViewSelect" class="styled-select"></select>
            <button id="searchButton">Search Records</button>
            <div id="resultsTableContainer"></div>
        </div>
    </div>
    
    <script src="reports.js"></script>
</body>
</html>