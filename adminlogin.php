<?php
include 'cafeteria_db.php';
?>
<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cafeteria_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle Login
if (isset($_POST['login'])) {
    $admin_username = mysqli_real_escape_string($conn, $_POST['username']);
    $admin_password = mysqli_real_escape_string($conn, $_POST['password']);

    $result = mysqli_query($conn, "SELECT * FROM admins WHERE username='$admin_username' AND password='$admin_password'");

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['admin_username'] = $admin_username;
        header("Location: adminDashboard.php");
        exit;
    } else {
        $login_error = "Invalid username or password!";
    }
}

// Handle Registration
if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['reg_name']);
    $email = mysqli_real_escape_string($conn, $_POST['reg_email']);
    $password = mysqli_real_escape_string($conn, $_POST['reg_password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['reg_confirm_password']);

    if ($password !== $confirm_password) {
        $register_error = "Passwords do not match!";
    } else {
        // Optional: check if username already exists
        $check = mysqli_query($conn, "SELECT * FROM admins WHERE username='$name'");
        if (mysqli_num_rows($check) > 0) {
            $register_error = "Username already exists!";
        } else {
            mysqli_query($conn, "INSERT INTO admins (username, password) VALUES ('$name', '$password')");
            $register_success = "Admin registered successfully! You can login now.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body{
font-family: Arial;
background:#f4f4f4;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}
.container{
background:white;
padding:30px;
width:350px;
border-radius:10px;
box-shadow:0 0 10px gray;
text-align:center;
}
h2{color:tomato;}
input{
width:100%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}
button{
width:100%;
padding:10px;
background:tomato;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}
a{color:tomato;cursor:pointer;text-decoration:none;}
.error{color:red;margin:10px 0;}
.success{color:green;margin:10px 0;}
</style>
</head>
<body>

<div class="container" id="loginBox" <?php if(isset($_POST['register'])) echo 'style="display:none;"'; ?>>

<h2>Admin Login</h2>

<?php if(isset($login_error)) echo "<p class='error'>$login_error</p>"; ?>

<form method="POST">
<input type="text" name="username" placeholder="Admin Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login</button>
</form>

<p>Don't have account? <a onclick="showRegister()">Register</a></p>

</div>


<div class="container" id="registerBox" <?php if(!isset($_POST['register'])) echo 'style="display:none;"'; ?>>

<h2>Admin Registration</h2>

<?php 
if(isset($register_error)) echo "<p class='error'>$register_error</p>"; 
if(isset($register_success)) echo "<p class='success'>$register_success</p>";
?>

<form method="POST">
<input type="text" name="reg_name" placeholder="Admin Name" required>
<input type="email" name="reg_email" placeholder="Email" required>
<input type="password" name="reg_password" placeholder="Password" required>
<input type="password" name="reg_confirm_password" placeholder="Confirm Password" required>
<button type="submit" name="register">Register</button>
</form>

<p>Already have account? <a onclick="showLogin()">Login</a></p>

</div>

<script>
function showRegister(){
document.getElementById("loginBox").style.display="none";
document.getElementById("registerBox").style.display="block";
}
function showLogin(){
document.getElementById("loginBox").style.display="block";
document.getElementById("registerBox").style.display="none";
}
</script>

</body>
</html>