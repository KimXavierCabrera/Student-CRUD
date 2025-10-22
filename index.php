<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD</title>
    <style>
        body { font-family: Arial; background: #f7f7f7; margin: 40px; }
        table { width: 80%; margin: 0 auto; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background: #3498db; color: white; }
        a { text-decoration: none; padding: 5px 10px; border-radius: 5px; }
        .add-btn { background: #2ecc71; color: white; }
        .edit-btn { background: #f1c40f; color: black; }
        .del-btn { background: #e74c3c; color: white; }
        .insights-btn { background: #9b59b6; color: white; }
    </style>
</head>
<body>

<h2 align="center"> Student Records</h2>
<p align="center">
    <a href="add.php" class="add-btn"> Add Student</a>
    <a href="insights.php" class="insights-btn"> View Insights</a>
</p>

<table>
    <tr>
        <th>Student ID</th>
        <th>Full Name</th>
        <th>Course</th>
        <th>Year Level</th>
        <th>Contact No</th>
        <th>Actions</th>
    </tr>

<?php
$result = $conn->query("SELECT * FROM students");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['student_id']}</td>
                <td>{$row['full_name']}</td>
                <td>{$row['course']}</td>
                <td>{$row['year_level']}</td>
                <td>{$row['contact_no']}</td>
                <td>
                    <a href='edit.php?id={$row['student_id']}' class='edit-btn'> Edit</a>
                    <a href='delete.php?id={$row['student_id']}' class='del-btn' onclick='return confirm(\"Are you sure?\")'> Delete</a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No records found</td></tr>";
}
$conn->close();
?>
</table>
</body>
</html>