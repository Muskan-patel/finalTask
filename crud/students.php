<?php

include('../includes/config.php');
include('../includes/auth.php');
include('../includes/header.php');


if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}


if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $del_sql = "DELETE FROM students WHERE id=$id";
    mysqli_query($conn, $del_sql);
    header("Location: students.php"); 
    exit();
}


$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Students List</title>
    <style>
        body { font-family: Arial; padding: 20px;  background: linear-gradient(135deg, #74ebd5, #ACB6E5); }
        h2 { text-align: center; }
        table { width: 80%; margin: auto; border-collapse: collapse; background: #fff; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #007bff; color: white; }
        a { text-decoration: none; padding: 5px 10px; border-radius: 4px; color: white; }
        .edit { background: #28a745; }
        .delete { background: #dc3545; }
        a:hover { opacity: 0.8; }
        .add-btn { display: block; width: 150px; margin: 20px auto; text-align: center; background: #17a2b8; }
    </style>
</head>
<body>

<h2>Students List</h2>

<a class="add-btn" href="add.php">+ Add New Student</a>

<table>
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>
    <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td>
                 <a class="edit" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                 <a class="delete" href="students.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
        </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="4">No students found.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>
