<?php
include 'cafeteria_db.php';
?>
<?php
session_start();


if(!isset($_SESSION['user_id'])){
    header("Location: homePage.php");
    exit;
}


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cafeteria_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}


$student_email = $_SESSION['user_email'];
$order_result = mysqli_query($conn, "SELECT * FROM orders WHERE student_email='$student_email' ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Order History</title>
<style>
body{font-family:Arial;background:#f5f5f5;margin:0;}
.header{background:tomato;color:white;padding:20px;text-align:center;font-size:40px;}
.container{width:80%;margin:auto;margin-top:40px;}
table{width:100%;border-collapse:collapse;background:white;box-shadow:0 5px 10px rgba(0,0,0,0.1);}
th,td{padding:15px;text-align:center;border-bottom:1px solid #ddd;}
th{background:tomato;color:white;}
.preparing{color:orange;font-weight:bold;}
.ready{color:green;font-weight:bold;}
.completed{color:blue;font-weight:bold;}
.feedbackBtn{background:green;color:white;border:none;padding:8px 15px;cursor:pointer;border-radius:5px;}
.feedbackBtn:hover{background:darkgreen;}
</style>
</head>

<body>

<div class="header">
Order History
</div>

<div class="container">

<table>
<tr>
<th>Order ID</th>
<th>Food Item</th>
<th>Quantity</th>
<th>Total Price</th>
<th>Status</th>
<th>Feedback</th>
</tr>

<?php while($order = mysqli_fetch_assoc($order_result)) { 
    $status_class = strtolower($order['status']); 
?>
<tr>
<td><?php echo $order['id']; ?></td>
<td><?php echo $order['item_name']; ?></td>
<td><?php echo $order['quantity']; ?></td>
<td>₹<?php echo $order['total_price']; ?></td>
<td class="<?php echo $status_class; ?>"><?php echo $order['status']; ?></td>
<td>
<?php if($order['status']=='Completed'){ ?>
    <form action="feedback.php" method="POST">
        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
        <button type="submit" class="feedbackBtn">Give Feedback</button>
    </form>
<?php } else { echo "-"; } ?>
</td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>