<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Insights</title>
    <style>
        body { font-family: Arial; background: #f7f7f7; margin: 40px; }
        h2, h3 { text-align: center; }
        table { width: 60%; margin: 20px auto; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background: #9b59b6; color: white; }
        a { display: block; width: 200px; margin: 20px auto; text-align: center;
            background: #3498db; color: white; text-decoration: none; padding: 10px;
            border-radius: 5px; }
    </style>
</head>
<body>

<h2> Student Insights (Using SQL Subqueries)</h2>
<a href="index.php">⬅ Back to Students</a>

<?php
$highest = $conn->query("
SELECT * FROM students 
WHERE year_level = (SELECT MAX(year_level) FROM students)
");

$course_avg = $conn->query("
SELECT course, COUNT(*) AS total_students
FROM students
GROUP BY course
HAVING COUNT(*) > (
    SELECT AVG(course_count)
    FROM (
        SELECT COUNT(*) AS course_count
        FROM students
        GROUP BY course
    ) AS avg_courses
);
");

$above_avg = $conn->query("
SELECT * FROM students
WHERE year_level > (
    SELECT AVG(year_level) FROM students
);
");
?>

<h3> Students in the Highest Year Level</h3>
<table>
<tr><th>Student ID</th><th>Name</th><th>Course</th><th>Year Level</th></tr>
<?php
if ($highest->num_rows > 0) {
    while($row = $highest->fetch_assoc()) {
        echo "<tr>
                <td>{$row['student_id']}</td>
                <td>{$row['full_name']}</td>
                <td>{$row['course']}</td>
                <td>{$row['year_level']}</td>
              </tr>";
    }
}
?>
</table>

<h3> Courses with Above-Average Enrollment</h3>
<table>
<tr><th>Course</th><th>Total Students</th></tr>
<?php
if ($course_avg->num_rows > 0) {
    while($row = $course_avg->fetch_assoc()) {
        echo "<tr><td>{$row['course']}</td><td>{$row['total_students']}</td></tr>";
    }
}
?>
</table>

<h3> Students Above Average Year Level</h3>
<table>
<tr><th>Student ID</th><th>Name</th><th>Course</th><th>Year Level</th></tr>
<?php
if ($above_avg->num_rows > 0) {
    while($row = $above_avg->fetch_assoc()) {
        echo "<tr>
                <td>{$row['student_id']}</td>
                <td>{$row['full_name']}</td>
                <td>{$row['course']}</td>
                <td>{$row['year_level']}</td>
              </tr>";
    }
}
$conn->close();
?>
</table>

</body>
</html>