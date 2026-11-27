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
$order_result = mysqli_query($conn, "SELECT * FROM orders WHERE student_email='$student_email' ORDER BY order_date DESC LIMIT 1");
$order = mysqli_fetch_assoc($order_result);

if($order){
    $item_name = $order['item_name'];
    $order_id = $order['id'];
    $status = $order['status'];

    $queue_result = mysqli_query($conn, "SELECT COUNT(*) as position FROM orders WHERE status!='Completed' AND id<$order_id");
    $queue_data = mysqli_fetch_assoc($queue_result);
    $queue_position = $queue_data['position'];
} else {
    $order_id = $item_name = $status = "N/A";
    $queue_position = 0;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Status</title>
<style>
body{
font-family:Arial;
margin-left:600px;
margin-right:600px;
margin-top:100px;
margin-bottom:100px;
background:#f4f4f4;
font-size:50px;
}
.header{
background:tomato;
color:white;
text-align:center;
padding:15px;
font-size:80px;
height:100px;
}
.container{
width:2000px;
height:1000px;
margin:40px auto;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 5px 10px rgba(0,0,0,0.1);
text-align:center;
}
.status{
margin-top:20px;
padding:20px;
background:#fafafa;
border-radius:8px;
border:1px solid #ddd;
}
.queue{
margin-top:20px;
font-size:50px;
color:tomato;
}
button{
margin-top:20px;
padding:10px 20px;
background:tomato;
color:white;
border:none;
cursor:pointer;
border-radius:5px;
font-size:50px;
}
</style>
</head>

<body>

<div class="header">
Order Status & Queue
</div>

<div class="container">

<h2>Your Latest Order</h2>

<div class="status">
<p><b>Order ID:</b> <?php echo $order_id; ?></p>
<p><b>Food Item:</b> <?php echo $item_name; ?></p>
<p><b>Status:</b> <span id="status"><?php echo $status; ?></span></p>
</div>

<div class="queue">
<p>Queue Position: <span id="queue"><?php echo $queue_position; ?></span></p>
</div>

<button onclick="updateStatus()">Refresh Status</button>

</div>

<script>
function updateStatus(){
    let statusElem = document.getElementById("status");
    let queueElem = document.getElementById("queue");

    let currentQueue = parseInt(queueElem.innerText);
    let currentStatus = statusElem.innerText;

    if(currentQueue > 0){
        queueElem.innerText = currentQueue - 1;
    }

    if(currentQueue === 1){
        statusElem.innerText = "Ready";
    }
}
</script>

</body>
</html>