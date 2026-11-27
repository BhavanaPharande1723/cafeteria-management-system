<?php
session_start();
include 'cafeteriaproject_db.php';


if(!isset($_SESSION['user_id']) || !isset($_SESSION['user_email']) || !isset($_SESSION['user_name'])){
    header("Location: homePage.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];


$menu_items = [
["name"=>"Veg Thali","price"=>80,"img"=>"veg thali.jpeg"],
["name"=>"Pizza","price"=>80,"img"=>"Pizza.JPEG"],
["name"=>"Dosa","price"=>60,"img"=>"dosa.jpeg"],
["name"=>"Veg Biryani","price"=>80,"img"=>"Veg Biryani.jpeg"],
["name"=>"Tea","price"=>10,"img"=>"tea.jpeg"],
["name"=>"Coffee","price"=>15,"img"=>"coffee.jpeg"],
["name"=>"Cold Coffee","price"=>20,"img"=>"cold coffee.jpeg"],
["name"=>"Juice","price"=>25,"img"=>"juice.jpeg"],
["name"=>"Poha","price"=>25,"img"=>"poha.jpeg"],
["name"=>"Idli","price"=>40,"img"=>"idli.jpeg"],
["name"=>"Burger","price"=>90,"img"=>"Burger.jpeg"],
["name"=>"Sandwich","price"=>20,"img"=>"Sandwich.jpeg"],
["name"=>"French Fries","price"=>50,"img"=>"French Fries.jpeg"]
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>

<style>

body{
margin-left:600px;
margin-right:600px;
margin-top:100px;
margin-bottom:100px;
font-family:Arial;
background:#f3f3f3;
font-size:50px;
}

.header{
background:linear-gradient(45deg,tomato,orange);
color:white;
padding:20px;
text-align:center;
font-size:80px;
}

.main{
margin-left:240px;
margin-right:240px;
padding:25px;
}

.welcome{
font-size:50px;
margin-bottom:20px;
}

.menu{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 5px 10px rgba(0,0,0,0.1);
}

.food-container{
display:flex;
justify-content:center;
gap:30px;
margin-top:20px;
flex-wrap:wrap;
}

.food{
border:1px solid grey;
padding:20px;
border-radius:10px;
width:700px;
height:1000px;
text-align:center;
}

.food img{
width:100%;
height:600px;
object-fit:cover;
border-radius:5px;
margin-bottom:10px;
}

.food button{
background:tomato;
color:white;
border:none;
width:100%;
padding:8px 15px;
margin-top:10px;
font-size:50px;
cursor:pointer;
}

.food:hover{
box-shadow:0 5px 10px rgba(0,0,0,0.2);
}

</style>
</head>

<body>

<div class="header">
Cafeteria Student Dashboard
</div>

<br>

<div class="main">

<div class="welcome">
Hello <?php echo htmlspecialchars($user_name); ?> 👋 Welcome to the Cafeteria Portal
</div>

<div class="menu">

<h2>Today's Special Menu</h2>

<div class="food-container">

<?php foreach($menu_items as $item): ?>

<div class="food">

<img src="<?php echo $item['img']; ?>" alt="<?php echo $item['name']; ?>">

<h3><?php echo $item['name']; ?></h3>

<p>₹<?php echo $item['price']; ?></p>

<form method="POST" action="orderpage.php">

<input type="hidden" name="food_name" value="<?php echo $item['name']; ?>">

<input type="hidden" name="food_price" value="<?php echo $item['price']; ?>">

<button type="submit" name="order_food">
Order
</button>

</form>

</div>

<?php endforeach; ?>

</div>
</div>
</div>

</body>
</html>