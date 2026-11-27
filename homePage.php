<?php
include 'cafeteriaproject_db.php';
session_start();

$signin_error = "";
$signup_error = "";
$signup_success = "";


if(isset($_POST['signin'])){
    $email = $_POST['signin_email'];
    $password_input = $_POST['signin_password'];

    $query = "SELECT * FROM users WHERE email=? LIMIT 1";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if($row = mysqli_fetch_assoc($result)){
        
        if(password_verify($password_input, $row['password'])){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_email'] = $row['email'];

            header("Location: studentDashboard.php");
            exit;
        } else {
            $signin_error = "Incorrect password!";
        }
    } else {
        $signin_error = "Email not found!";
    }
}


if(isset($_POST['signup'])){
    $name = $_POST['signup_name'];
    $email = $_POST['signup_email'];
    $password_input = $_POST['signup_password'];
    $confirm_password = $_POST['signup_confirm_password'];

    if($password_input !== $confirm_password){
        $signup_error = "Passwords do not match!";
    } else {
        $check = "SELECT * FROM users WHERE email=? LIMIT 1";
        $stmt = mysqli_prepare($conn, $check);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($result) > 0){
            $signup_error = "Email already registered!";
        } else {
            $hashed = password_hash($password_input, PASSWORD_DEFAULT);
            $insert = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $insert);
            mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashed);

            if(mysqli_stmt_execute($stmt)){
                $signup_success = "Account created successfully! You can now login.";
            } else{
                $signup_error = "Insert failed: ".mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Cafeteria Food Portal</title>
<style>

body{
font-family: Arial;
margin-left:600px;
margin-right:600px;
margin-top:100px;
margin-bottom:100px;
}

nav{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 40px;
background:white;
font-size:100px;
}

.logo{
color:tomato;
}

nav ul{
display:flex;
list-style:none;
gap:25px;
font-size:50px;
}

nav ul a{
text-decoration:none;
color:black;
}

nav button{
padding:8px 15px;
font-size:50px;
background:white;
}

.hero{
background:orange;
color:white;
padding:80px;
border-radius:15px;
margin:30px;
font-size:50px;
}

.hero h1{
font-size:100px;
}

.hero button{
padding:12px 20px;
border:none;
border-radius:20px;
margin-top:20px;
font-size:90px;
}

.hero img{
width:100%;
height:1200px;
border-radius:10px;
}

.menu{
text-align:center;
font-size:80px;

}

.food-container{
display:flex;
justify-content:center;
gap:30px;
margin-top:20px;
font-size:50px;
flex-wrap:wrap;
}

.food{
border:1px solid grey;
padding:20px;
border-radius:10px;
width:700px;
height:1000px;
}

.food img{
width:100%;
height:600px;
object-fit:cover;
border-radius:5px;
margin-bottom:10px;
}

.popup{
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.5);
justify-content:center;
align-items:center;
}

.popup-content{
background:white;
padding:30px;
border-radius:10px;
width:1500px;
height:1500px;
text-align:center;
font-size:50px;
}

.popup-content input{
width:100%;
padding:10px;
margin:10px 0;
font-size:50px;
}

.popup-content button{
font-size:50px;
background:tomato;
color:white;
border:none;
padding:10px;
}

.close{
float:right;
font-size:50px;
cursor:pointer;
}

</style>
</head>
<body>


<nav>
    <h2 class="logo">MessFood</h2>
    <a href="orderStatusPage.php" >Check Current Order</a>
    <button onclick="openSignIn()">Sign in</button>
</nav>


<section class="hero">
<div class="hero-text">
<h1>Order Your Favourite Mess Food</h1>
<p>Check today's cafeteria menu and order your food easily from the portal.</p>
<button onclick="window.location.href='studentDashboard.php'">View Menu</button>
</div>
<br>
<img src="dish.jpeg" alt="Food Dish">
</section>
<section class="menu">

<h2>Today's Special Menu</h2>

<div class="food-container">

<div class="food">
<img src="veg thali.jpeg">
<h3>Veg Thali</h3>
<p>₹80</p>
</div>

<div class="food">
<img src="Pizza.jpeg">
<h3>Pizza</h3>
<p>₹80</p>
</div>

<div class="food">
<img src="dosa.jpeg">
<h3>Dosa</h3>
<p>₹60</p>
</div>

<div class="food">
<img src="Veg Biryani.jpeg">
<h3>Veg Biryani</h3>
<p>₹80</p>
</div>

</div>

</section>


<div id="signInPopup" class="popup">
<div class="popup-content">
<span class="close" onclick="closeSignIn()">&times;</span>
<h2>Sign in</h2>
<?php if(isset($signin_error)) { echo "<p style='color:red;'>$signin_error</p>"; } ?>
<form method="POST">
<label>Email :</label>
<input type="email" name="signin_email" placeholder="Enter email" required>
<br>
<label>Password :</label>
<input type="password" name="signin_password" placeholder="Enter Password" required>
<br><br>
<button type="submit" name="signin" class="create">Login</button>
</form>
<p>Create new account? <a href="#" onclick="openSignUp()">Click here</a></p>
</div>
</div>


<div id="signUpPopup" class="popup">
<div class="popup-content">
<span class="close" onclick="closeSignUp()">&times;</span>
<h2>Sign Up</h2>
<?php if(isset($signup_error)) { echo "<p style='color:red;'>$signup_error</p>"; } ?>
<?php if(isset($signup_success)) { echo "<p style='color:green;'>$signup_success</p>"; } ?>
<form method="POST">
<label>Name :</label>
<input type="text" name="signup_name" placeholder="Enter Name" required>
<br>
<label>Email :</label>
<input type="email" name="signup_email" placeholder="Enter email" required>
<br>
<label>Password :</label>
<input type="password" name="signup_password" placeholder="Enter Password" required>
<br>
<label>Confirm Password :</label>
<input type="password" name="signup_confirm_password" placeholder="Enter Password" required>
<br><br>
<button type="submit" name="signup" class="create">Submit</button>
</form>
<p>Already have account? <a href="#" onclick="openSignIn()">Sign In</a></p>
</div>
</div>

<script>

function orderFood(food){
alert(food + " ordered successfully!");
}
function openSignIn(){ document.getElementById("signInPopup").style.display="flex"; }
function closeSignIn(){ document.getElementById("signInPopup").style.display="none"; }
function openSignUp(){ document.getElementById("signUpPopup").style.display="flex"; }
function closeSignUp(){ document.getElementById("signUpPopup").style.display="none"; }
</script>

</body>
</html>