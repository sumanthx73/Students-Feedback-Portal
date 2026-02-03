
<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
include('../includes/db.php');
include('../includes/functions.php');

$student_id = $_SESSION['student_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $faculty_id = $_POST['faculty_id'];
    $q1 = $_POST['q1'];
    $q2 = $_POST['q2'];
    $q3 = $_POST['q3'];
    $q4 = $_POST['q4'];
    $q5 = $_POST['q5'];
    $comments = sanitizeInput($_POST['comments']);

    $stmt = $conn->prepare("INSERT INTO feedback (student_id, faculty_id, q1, q2, q3, q4, q5, comments) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiiiiis", $student_id, $faculty_id, $q1, $q2, $q3, $q4, $q5, $comments);
    $stmt->execute();
    echo "Feedback submitted successfully.";
}
?>

<form method="POST">
    Faculty ID: <input type="number" name="faculty_id" required><br>
    Q1: <input type="number" name="q1" min="1" max="5" required><br>
    Q2: <input type="number" name="q2" min="1" max="5" required><br>
    Q3: <input type="number" name="q3" min="1" max="5" required><br>
    Q4: <input type="number" name="q4" min="1" max="5" required><br>
    Q5: <input type="number" name="q5" min="1" max="5" required><br>
    Comments: <textarea name="comments"></textarea><br>
    <button type="submit">Submit Feedback</button>
</form>
