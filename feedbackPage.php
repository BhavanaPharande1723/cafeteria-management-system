
<?php
include 'cafeteria_db.php';
?><?php
session_start();


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cafeteria_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


mysqli_query($conn, "CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100),
    food_item VARCHAR(100),
    rating INT,
    message TEXT,
    feedback_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");


$success_msg = "";
$error_msg = "";
if (isset($_POST['submit'])) {
    $student_name = mysqli_real_escape_string($conn, $_POST['name']);
    $food_item = mysqli_real_escape_string($conn, $_POST['food']);
    $rating = intval($_POST['rating']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if ($student_name == "" || $food_item == "" || $message == "" || $rating == 0) {
        $error_msg = "Please fill all fields and give a rating.";
    } else {
        $sql = "INSERT INTO feedback (student_name, food_item, rating, message)
                VALUES ('$student_name', '$food_item', $rating, '$message')";
        if (mysqli_query($conn, $sql)) {
            $success_msg = "Thank you for your feedback!";
        } else {
            $error_msg = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Cafeteria Feedback</title>
<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}
body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#ff7e5f,#feb47b);
}
.container{
width:400px;
background:rgba(255,255,255,0.2);
backdrop-filter:blur(10px);
padding:30px;
border-radius:15px;
text-align:center;
color:white;
box-shadow:0 8px 20px rgba(0,0,0,0.2);
}
h2{margin-bottom:20px;}
input, textarea{
width:100%;
padding:10px;
margin:10px 0;
border:none;
border-radius:6px;
outline:none;
}
textarea{height:90px;resize:none;}
.rating{font-size:28px;margin:10px 0;}
.star{cursor:pointer;color:#ddd;transition:0.3s;}
.star:hover,.star.active{color:gold;transform:scale(1.2);}
button{
width:100%;
padding:12px;
background:tomato;
border:none;
color:white;
font-size:16px;
border-radius:6px;
cursor:pointer;
margin-top:10px;
transition:0.3s;
}
button:hover{background:#ff3d3d;}
.error{color:red;margin:10px 0;}
.success{color:green;margin:10px 0;}
</style>
</head>
<body>

<div class="container">
<h2>Cafeteria Feedback</h2>

<?php 
if($error_msg) echo "<p class='error'>$error_msg</p>"; 
if($success_msg) echo "<p class='success'>$success_msg</p>"; 
?>

<form method="POST">
<label>Your Name:</label>
<input type="text" name="name" placeholder="Your Name" required>

<label>Food Item:</label>
<input type="text" name="food" placeholder="Food Item" required>


<div class="rating">
<span class="star" onclick="setRating(1)">★</span>
<span class="star" onclick="setRating(2)">★</span>
<span class="star" onclick="setRating(3)">★</span>
<span class="star" onclick="setRating(4)">★</span>
<span class="star" onclick="setRating(5)">★</span>
</div>
<p>Rating: <span id="rating">0</span>/5</p>
<input type="hidden" name="rating" id="ratingInput" value="0">

<textarea name="message" placeholder="Write your feedback..." required></textarea>

<button type="submit" name="submit">Submit Feedback</button>
</form>
</div>

<script>
let ratingValue = 0;
function setRating(value){
    ratingValue = value;
    document.getElementById("rating").innerText = value;
    document.getElementById("ratingInput").value = value;

    let stars = document.querySelectorAll(".star");
    stars.forEach((star,index)=>{
        star.classList.toggle("active", index < value);
    });
}
</script>

</body>
</html>