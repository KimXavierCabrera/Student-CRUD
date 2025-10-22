<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <style>
        body { font-family: Arial; background: #f7f7f7; text-align: center; }
        form { background: #fff; padding: 20px; width: 300px; margin: 50px auto; border-radius: 10px; }
        input { width: 90%; padding: 8px; margin: 5px; }
        button { background: #2ecc71; color: white; border: none; padding: 10px; width: 95%; border-radius: 5px; }
    </style>
</head>
<body>
<h2>Add New Student</h2>
<form method="POST">
    <input type="text" name="student_id" placeholder="Student ID (e.g. 24-006)" required><br>
    <input type="text" name="full_name" placeholder="Full Name" required><br>
    <input type="text" name="course" placeholder="Course"><br>
    <input type="number" name="year_level" placeholder="Year Level"><br>
    <input type="text" name="contact_no" placeholder="Contact Number"><br>
    <button type="submit" name="save">Save</button>
</form>

<?php
if (isset($_POST['save'])) {
    $student_id = $_POST['student_id'];
    $full_name = $_POST['full_name'];
    $course = $_POST['course'];
    $year_level = $_POST['year_level'];
    $contact_no = $_POST['contact_no'];

    $sql = "INSERT INTO students (student_id, full_name, course, year_level, contact_no)
            VALUES ('$student_id', '$full_name', '$course', '$year_level', '$contact_no')";

    if ($conn->query($sql)) {
        echo "<p style='color:green;'>Student added successfully!</p>";
        header("Refresh:1; url=index.php");
    } else {
        echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}
?>
</body>
</html>