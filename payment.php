<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "Trupti@2006";
$dbname = "cafeteriaproject_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_query($conn,"CREATE TABLE IF NOT EXISTS payments(
id INT AUTO_INCREMENT PRIMARY KEY,
student_name VARCHAR(100),
total_amount DECIMAL(10,2),
payment_method VARCHAR(50),
payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$success_msg = "";
$error_msg = "";

if(isset($_POST['submit'])){

$student_name = mysqli_real_escape_string($conn,$_POST['name']);
$payment_method = mysqli_real_escape_string($conn,$_POST['payment']);
$total_amount = floatval($_POST['total']);

if($student_name=="" || $payment_method=="" || $total_amount<=0){
$error_msg="Please fill all fields";
}
else{

$sql="INSERT INTO payments(student_name,total_amount,payment_method)
VALUES('$student_name','$total_amount','$payment_method')";

if(mysqli_query($conn,$sql)){
$success_msg="Payment Successful! Order Placed.";
}
else{
$error_msg="Database Error: ".mysqli_error($conn);
}

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Cafeteria Payment</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
font-size:50px;
}

.payment-container{
background:white;
padding:30px;
width:2000px;
height:1000px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
text-align:center;
margin-bottom:20px;
}

.total{
font-size:50px;
margin-bottom:15px;
text-align:center;
}

.payment-method{
margin:15px 0;
}

.payment-method label{
display:block;
padding:10px;
background:#f1f1f1;
margin-bottom:10px;
border-radius:5px;
cursor:pointer;
}

button{
width:100%;
height:100px;
padding:12px;
background:#28a745;
border:none;
color:white;
font-size:50px;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#218838;
}

.success{
text-align:center;
color:green;
margin-top:15px;
font-weight:bold;
}

.error{
text-align:center;
color:red;
margin-top:15px;
font-weight:bold;
}

input[type=text]{
width:100%;
padding:10px;
margin-bottom:10px;
margin-right:10px;
border:1px solid #ccc;
border-radius:5px;
font-size:50px;
}
input[type=radio]{
transform:scale(4);
margin-right:15px;
margin-bottom:6px;
}

</style>

</head>

<body>

<div class="payment-container">

<h2>Payment</h2>

<?php
if($error_msg!=""){
echo "<p class='error'>$error_msg</p>";
}

if($success_msg!=""){
echo "<p class='success'>$success_msg</p>";
}
?>

<form method="POST">

<label>Your Name</label>
<input type="text" name="name" placeholder="Enter Name" required>


<input type="hidden" name="total" value="120">

<div class="payment-method">

<label>
<input type="radio" name="payment" value="UPI" required>
Pay with UPI
</label>

<label>
<input type="radio" name="payment" value="Card">
Debit / Credit Card
</label>

<label>
<input type="radio" name="payment" value="Cash">
Cash on Pickup
</label>

</div>

<button type="submit" name="submit">Pay Now</button>

</form>

</div>

</body>
</html>