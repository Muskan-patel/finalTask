<?php
include '../includes/config.php';
include '../includes/auth.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
</head>
<body>
    <h1>Contact Us</h1>
    <form action="contact_process.php" method="post">
        <label>Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Message:</label>
        <textarea name="message" required></textarea><br><br>

        <button type="submit">Send Message</button>
    </form>
    <p>Email: info@example.com</p>
    <p>Phone: +91 1234567890</p>
</body>
</html>
