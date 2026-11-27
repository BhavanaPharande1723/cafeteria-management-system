<?php
include 'cafeteriaproject_db.php';
?>
<?php
session_start();


if(!isset($_SESSION['admin_id'])){
    header("Location: adminLogin.php");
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


if(isset($_POST['add_food'])){
    $food_name = $_POST['food_name'];
    $food_price = $_POST['food_price'];

    $stmt = mysqli_prepare($conn, "INSERT INTO menu_items (name, price) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "sd", $food_name, $food_price);
    mysqli_stmt_execute($stmt);
}


if(isset($_GET['delete_food'])){
    $food_id = $_GET['delete_food'];
    $stmt = mysqli_prepare($conn, "DELETE FROM menu_items WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $food_id);
    mysqli_stmt_execute($stmt);
}


if(isset($_POST['change_status'])){
    $order_id = $_POST['order_id'];
    $new_status = $_POST['new_status'];

    $stmt = mysqli_prepare($conn, "UPDATE orders SET status=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "si", $new_status, $order_id);
    mysqli_stmt_execute($stmt);
}


$menu_result = mysqli_query($conn, "SELECT * FROM menu_items");


$orders_result = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_date DESC");

?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>
body{font-family: Arial;margin-left:600px;margin-right:600px;margin-top:100px;margin-bottom:100px;}
.header{background:tomato;color:white;padding:15px;text-align:center;font-size:50px;}
.main{margin-left:220px;padding:20px;}
.card{background:white;padding:20px;margin-bottom:20px;border-radius:8px;font-size:50px;}
input{font-size:50px;}
button{font-size:50px;padding:6px 12px;border:none;background:tomato;color:white;cursor:pointer;}
table{width:100%;border-collapse:collapse;font-size:50px;}
table, th, td{border:1px solid #ddd;}
th, td{padding:10px;text-align:center;}
</style>
</head>
<body>

<div class="header">
<h1>Cafeteria Admin Dashboard</h1>
</div>

<div class="main">


<div class="card">
<h2>Dashboard</h2>
<p>Total Orders: <?php echo mysqli_num_rows($orders_result); ?></p>
<p>Total Menu Items: <?php echo mysqli_num_rows($menu_result); ?></p>
</div>


<div class="card">
<h2>Add Menu Item</h2>
<form method="POST">
<label>Food Name</label><br>
<input type="text" name="food_name" required><br><br>
<label>Price</label><br>
<input type="number" step="0.01" name="food_price" required><br><br>
<button type="submit" name="add_food">Add Food</button>
</form>
</div>


<div class="card">
<h2>Menu List</h2>
<table>
<tr><th>Food Name</th><th>Price</th><th>Action</th></tr>
<?php while($row = mysqli_fetch_assoc($menu_result)){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['price']; ?></td>
<td><a href="?delete_food=<?php echo $row['id']; ?>"><button>Delete</button></a></td>
</tr>
<?php } ?>
</table>
</div>


<div class="card">
<h2>Orders</h2>
<table>
<tr><th>Order ID</th><th>Student Email</th><th>Food Item</th><th>Quantity</th><th>Total Price</th><th>Status</th><th>Action</th></tr>
<?php while($order = mysqli_fetch_assoc($orders_result)){ ?>
<tr>
<td><?php echo $order['id']; ?></td>
<td><?php echo $order['student_email']; ?></td>
<td><?php echo $order['item_name']; ?></td>
<td><?php echo $order['quantity']; ?></td>
<td><?php echo $order['total_price']; ?></td>
<td><?php echo $order['status']; ?></td>
<td>
<form method="POST">
<input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
<select name="new_status">
<option value="Preparing" <?php if($order['status']=='Preparing') echo 'selected'; ?>>Preparing</option>
<option value="Ready" <?php if($order['status']=='Ready') echo 'selected'; ?>>Ready</option>
<option value="Completed" <?php if($order['status']=='Completed') echo 'selected'; ?>>Completed</option>
</select>
<button type="submit" name="change_status">Change Status</button>
</form>
</td>
</tr>
<?php } ?>
</table>
</div>

</div>
</body>
</html>