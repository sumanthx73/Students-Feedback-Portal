
<?php
session_start();
include('../includes/db.php');

$result = $conn->query("SELECT faculty.name, AVG(q1) as avg_q1, AVG(q2) as avg_q2, AVG(q3) as avg_q3, AVG(q4) as avg_q4, AVG(q5) as avg_q5
                        FROM feedback
                        JOIN faculty ON feedback.faculty_id = faculty.id
                        GROUP BY faculty_id");

echo "<table border='1'>
<tr><th>Faculty</th><th>Q1</th><th>Q2</th><th>Q3</th><th>Q4</th><th>Q5</th></tr>";
while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['avg_q1']}</td>
        <td>{$row['avg_q2']}</td>
        <td>{$row['avg_q3']}</td>
        <td>{$row['avg_q4']}</td>
        <td>{$row['avg_q5']}</td>
    </tr>";
}
echo "</table>";
?>
