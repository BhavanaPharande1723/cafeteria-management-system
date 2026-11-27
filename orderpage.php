<?php
session_start();
include 'cafeteriaproject_db.php';

if(!isset($_SESSION['user_id'])){
header("Location: homePage.php");
exit();
}

$student_email = $_SESSION['user_email'];


if(!isset($_POST['order_food']) && !isset($_POST['confirm_order'])){
$_SESSION['cart'] = [];
}


if(!isset($_SESSION['cart'])){
$_SESSION['cart'] = [];
}


if(isset($_POST['order_food'])){

$name = $_POST['food_name'];
$price = $_POST['food_price'];

$_SESSION['cart'][] = [
"name"=>$name,
"price"=>$price
];

}


if(isset($_POST['confirm_order'])){

foreach($_SESSION['cart'] as $item){

$name = $item['name'];
$price = $item['price'];

$stmt = mysqli_prepare($conn,"INSERT INTO orders(student_email,item_name,quantity,total_price,status) VALUES(?,?,1,?,'Preparing')");
mysqli_stmt_bind_param($stmt,"ssi",$student_email,$name,$price);
mysqli_stmt_execute($stmt);

}


unset($_SESSION['cart']);

echo "<script>alert('Order placed successfully'); window.location='studentdashboard.php';</script>";

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Page</title>

<style>

body{
font-family:Arial;
background:#f5f5f5;
text-align:center;
}

.header{
background:tomato;
color:white;
padding:20px;
font-size:60px;
}

.cart{
background:white;
width:700px;
margin:40px auto;
padding:30px;
border-radius:10px;
font-size:35px;
}

button{
font-size:35px;
padding:10px 20px;
background:green;
color:white;
border:none;
cursor:pointer;
margin-top:20px;
}

</style>
</head>

<body>

<div class="header">
Your Cart
</div>

<div class="cart">

<h3>Selected Items</h3>

<?php

$total = 0;

if(!empty($_SESSION['cart'])){

foreach($_SESSION['cart'] as $item){

echo $item['name']." = ₹".$item['price']."<br>";
$total += $item['price'];

}

}else{

echo "Cart Empty";

}

?>

<p><b>Total ₹ <?php echo $total; ?></b></p>

<form method="POST" action="payment.php">
<button type="submit" name="confirm_order">Confirm Order</button>
</form>

<br>

<a href="studentdashboard.php">
<button>Add More Items</button>
</a>

</div>

</body>
</html>