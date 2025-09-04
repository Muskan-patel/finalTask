<?php
include('../includes/config.php');
include('../includes/auth.php');
include('../includes/header.php');

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Get student ID from URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
} else {
    die("No student ID provided.");
}

// Fetch student data
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
if (!$result || mysqli_num_rows($result) == 0) {
    die("Student not found.");
}
$student = mysqli_fetch_assoc($result);

// Handle form submission
if (isset($_POST['update'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    if (empty($full_name) || empty($email)) {
        $error = "All fields are required.";
    } else {
        $sql = "UPDATE students SET full_name='$full_name', email='$email' WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            header("Location: students.php"); // Redirect back to student list
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <style>
        body { font-family: Arial;  background: linear-gradient(135deg, #74ebd5, #ACB6E5); padding: 20px; }
        h2 { text-align: center; }
        form { max-width: 400px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
        input[type="text"], input[type="email"] { width: 100%; padding: 10px; margin: 8px 0; border-radius: 4px; border: 1px solid #ccc; }
        input[type="submit"] { background: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        input[type="submit"]:hover { background: #218838; }
        .error { color: red; text-align: center; }
    </style>
</head>
<body>

<h2>Edit Student</h2>

<?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>

<form method="POST" action="">
    <label>Full Name:</label><br>
    <input type="text" name="full_name" value="<?php echo htmlspecialchars($student['full_name']); ?>" required><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required><br><br>

    <input type="submit" name="update" value="Update Student">
</form>

</body>
</html>

