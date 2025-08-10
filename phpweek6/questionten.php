<!DOCTYPE html>
<html>
<head>
	<title>Login form</title>
</head>
<body>
<?php
session_start();
if(isset($_POST['username']) && isset($_POST['password'])) {
    if($_POST['username'] === 'myusername' && $_POST['password'] === 'mypassword') {
        $_SESSION['loggedin'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        echo "Invalid username or password";
    }
}
?>
<form method="post" action="">
    <label for="username">Username:</label>
    <input type="text" name="username" id="username">
    <br>
    <label for="password">Password:</label>
    <input type="password" name="password" id="password">
    <br>
    <input type="submit" value="Login">
</form>
?>
</body>
</html>