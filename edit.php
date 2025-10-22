<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <style>
        body { font-family: Arial; background: #f7f7f7; text-align: center; }
        form { background: #fff; padding: 20px; width: 300px; margin: 50px auto; border-radius: 10px; }
        input { width: 90%; padding: 8px; margin: 5px; }
        button { background: #f1c40f; border: none; padding: 10px; width: 95%; border-radius: 5px; }
    </style>
</head>
<body>
<h2>Edit Student</h2>

<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE student_id='$id'");
$row = $result->fetch_assoc();
?>

<form method="POST">
    <input type="text" name="student_id" value="<?php echo $row['student_id']; ?>" readonly><br>
    <input type="text" name="full_name" value="<?php echo $row['full_name']; ?>" required><br>
    <input type="text" name="course" value="<?php echo $row['course']; ?>"><br>
    <input type="number" name="year_level" value="<?php echo $row['year_level']; ?>"><br>
    <input type="text" name="contact_no" value="<?php echo $row['contact_no']; ?>"><br>
    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $full_name = $_POST['full_name'];
    $course = $_POST['course'];
    $year_level = $_POST['year_level'];
    $contact_no = $_POST['contact_no'];

    $sql = "UPDATE students SET
            full_name='$full_name',
            course='$course',
            year_level='$year_level',
            contact_no='$contact_no'
            WHERE student_id='$id'";

    if ($conn->query($sql)) {
        echo "<p style='color:green;'> Updated successfully!</p>";
        header("Refresh:1; url=index.php");
    } else {
        echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}
?>
</body>
</html>