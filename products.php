<?php
$connection = new mysqli("localhost","root","","warranty_system");

if ($connection->connect_error) {
    die("Connection failed");
}

$phone = "";

if(isset($_GET['phone'])){
    $phone = $_GET['phone'];
}

$sql = "SELECT p.product_name, p.brand, pu.purchase_date, w.end_date
        FROM customer c
        JOIN purchase pu ON c.customer_id = pu.customer_id
        JOIN product p ON pu.product_id = p.product_id
        JOIN warranty w ON pu.purchase_id = w.purchase_id
        WHERE c.phone = '$phone'";

$result = $connection->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Product Warranty</title>

<link rel="stylesheet" href="style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="icon" type="image/png" href="favicon.png">
<link rel="icon" href="warranty image.jpeg">

</head>

<body>

<header class="navbar">
<div>
<a href="index.php"><img src="warranty image.jpeg" alt="error"></a>
</div>

<ul class="menu">
<li><a href="registration.php">Registration</a></li>
<li><a href="products.php">Check your Products</a></li>
<li><a href="about.php">About Us</a></li>
<li><a href="tel:+916302336319">Contact us</a></li>
</ul>
</header>

<div class="container mt-5">

<h2>Check Your Registered Products</h2>

<form method="GET">

<input type="text" name="phone" class="form-control" placeholder="Enter Phone Number">

<br>

<button type="submit" class="btn btn-primary">Search</button>

</form>

<br><br>

<table class="table table-bordered">

<thead>
<tr>
<th>Product Name</th>
<th>Brand</th>
<th>Purchase Date</th>
<th>Warranty End</th>
</tr>
</thead>

<tbody>

<?php

if(isset($_GET['phone'])){

if($result->num_rows > 0){

while($row = $result->fetch_assoc()){

echo "<tr>";
echo "<td>".$row['product_name']."</td>";
echo "<td>".$row['brand']."</td>";
echo "<td>".$row['purchase_date']."</td>";
echo "<td>".$row['end_date']."</td>";
echo "</tr>";

}

}else{

echo "<tr><td colspan='4'>No products found</td></tr>";

}

}

?>

</tbody>
</table>

</div>

<footer>
<h5>Contact Us: 1800200300</h5>

<a href="registration.php">
<img src="warranty image.jpeg" style="height: 100px;" alt="error">
</a>

<div>
<input type="text" style="background-color: white; opacity: 50%;" placeholder="Write an review">
<button type="submit" style="padding: 10px; border-radius: 5px; background-color: white;">Submit</button>
</div>

<p style="text-align: center; padding: 0px 30px 0px 30px;">
©️ 2025 Warranty Digital Private Limited. All Rights Reserved.
</p>

</footer>

</body>
</html>