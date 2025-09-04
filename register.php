<?php 
include 'includes/config.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = md5($_POST['password']); // for demo, better use password_hash()

    $sql = "INSERT INTO users (username, email, password) VALUES ('$username','$email','$password')";
    if(mysqli_query($conn, $sql)){
        header("Location: login.php");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<?php include 'includes/header.php'; ?>
<h2>Register</h2>
<form method="POST">
  <label>Username:</label><br>
  <input type="text" name="username" required><br>
  <label>Email:</label><br>
  <input type="email" name="email" required><br>
  <label>Password:</label><br>
  <input type="password" name="password" required><br><br>
  <button type="submit">Register</button>
</form>
<p style="color:red;"><?php if(isset($error)) echo $error; ?></p>
<?php include 'includes/footer.php'; ?>
