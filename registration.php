<?php
$connection = new mysqli("localhost","root","","warranty_system");

if ($connection->connect_error) {
    die("Connection failed");
}

if(isset($_POST['submit'])){

$name = $_POST['name'];
$phone = $_POST['countryCode'] . $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];

$product_name = $_POST['product_name'];
$brand = $_POST['brand'];
$serial = $_POST['serial'];

$invoice = $_POST['invoice'];
$purchase_date = $_POST['purchase_date'];

$connection->query("INSERT INTO customer(name,phone,email,address)
VALUES('$name','$phone','$email','$address')");

$customer_id = $connection->insert_id;

$connection->query("INSERT INTO product(product_name,brand,warranty_years)
VALUES('$product_name','$brand',1)");

$product_id = $connection->insert_id;

$connection->query("INSERT INTO purchase(customer_id,product_id,purchase_date,invoice_no,serial_no)
VALUES('$customer_id','$product_id','$purchase_date','$invoice','$serial')");

$purchase_id = $connection->insert_id;

$connection->query("INSERT INTO warranty(purchase_id,start_date,end_date,status)
VALUES('$purchase_id','$purchase_date',DATE_ADD('$purchase_date',INTERVAL 1 YEAR),'Active')");

echo "<script>alert('Product Registered Successfully');</script>";
}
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

<form method="POST">

<header class="navbar">

<div>
<a href="index.php">
<img src="warranty image.jpeg" alt="error">
</a>
</div>

<ul class="menu">
<li><a href="registration.php">Registration</a></li>
<li><a href="products.php">Check your Products</a></li>
<li><a href="about.php">About Us</a></li>
<li><a href="tel:+916302336319">Contact us</a></li>
</ul>

</header>


<div style="background-image:url(IMG_8059.jpg); background-size:cover; background-repeat:no-repeat; min-height:100px; margin:0px;">

<h3 style="color:red; padding:50px;">Warranty Registration</h3>

<h4>Customer details</h4>

<div style="display:flex; justify-content:space-around; margin-left:50px; flex-wrap:wrap;">

<div style="padding:20px;">
<input type="text" name="name" placeholder="Enter your name" required>
</div>

<div style="padding:20px;">

<select name="countryCode" id="countryCode" style="padding:12px 12px 12px 12px 1px;border-radius:5px; width:70px">
<option value="+91" selected>+91</option>
</select>

<input type="number"
name="phone"
placeholder="Enter your phone number"
style="width:425px;"
required>

</div>

<div style="padding:20px;">
<input type="email" name="email" placeholder="Enter email" required>
</div>

<div style="padding:20px;">
<input type="text" name="address" placeholder="Enter address" required>
</div>

</div>


<h4>Product details</h4>

<div style="display:flex; justify-content:space-around; margin-left:50px; flex-wrap:wrap;">

<div style="padding:20px;">
<input type="text" name="product_name" placeholder="Enter product name" required>
</div>

<div style="padding:20px;">
<input type="text" name="brand" placeholder="Enter brand name" required>
</div>

<div style="padding:20px;">
<input type="text" placeholder="Product Id">
</div>

<div style="padding:20px;">
<input type="text" name="serial" placeholder="Serial number" required>
</div>

</div>


<h4>Purchase details</h4>

<div style="display:flex; justify-content:space-around; margin-left:50px; flex-wrap:wrap; padding-bottom:10%;">

<div style="padding:20px;">
<input type="text" name="invoice" placeholder="Enter invoice number" required>
</div>

<div style="padding:20px;">
<input type="date" name="purchase_date" required>
</div>

</div>


<div style="text-align:center; padding-bottom:40px;">
<button type="submit" name="submit" class="btn btn-success">
Register Product
</button>
</div>

</div>


<footer>

<h5>Contact Us: 1800200300</h5>

<a href="registration.php">
<img src="warranty image.jpeg" style="height:100px;" alt="error">
</a>

<div>
<input type="text" style="background-color:white; opacity:50%;" placeholder="Write an review">
<button type="submit" style="padding:10px; border-radius:5px; background-color:white;">Submit</button>
</div>

<p style="text-align:center; padding:0px 30px;">
©️ 2025 Warranty Digital Private Limited. All Rights Reserved.
</p>

</footer>

</form>


<script>

const dropdown = document.getElementById("countryCode");

fetch("https://countriesnow.space/api/v0.1/countries/codes")

.then(response => response.json())

.then(result => {

const countries = result.data;

countries.forEach(country => {

if(country.dial_code !== "+91"){

let option = document.createElement("option");

option.value = country.dial_code;

option.text = country.dial_code;

dropdown.appendChild(option);

}

});

})

.catch(error => {

console.log("API failed. Default +91 remains.");

});

</script>

</body>
</html>