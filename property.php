<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Properties</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>


<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand fw-bold" href="index.php">
Student Accommodation
</a>

<div>
<a class="btn btn-light me-2" href="login.php">
Login
</a>

<a class="btn btn-light" href="signup.php">
Signup
</a>
</div>

</div>

</nav>


<div class="container mt-5">

<h1 class="text-center mb-4">
All Properties 🏠
</h1>
<input type="text" id="search" class="form-control mb-4" placeholder="Search Property">

<div id="propertyData"></div>


<div class="row">


<div class="col-md-4">

<div class="card shadow p-3">

<h3>Single Room</h3>

<p>📍 Ranchi</p>

<p>💰 Rent: ₹5000/month</p>

<p>🛏 Fully Furnished Room</p>

<a href="details.php" class="btn btn-primary">
View Details
</a>

</div>

</div>



<div class="col-md-4 mb-4">

<div class="card shadow p-3">

<h3>Shared Room</h3>

<p>📍 Near University</p>

<p>💰 Rent: ₹3000/month</p>

<p>🛏 2 Sharing</p>

<a href="details.php" class="btn btn-primary">
View Details
</a>



</div>

</div>



<div class="col-md-4">

<div class="card shadow p-3">

<h3>Hostel Room</h3>

<p>📍 City Center</p>

<p>💰 Rent: ₹4000/month</p>

<p>🛏 Student Friendly</p>

<a href="details.php" class="btn btn-primary">
View Details
</a>


</div>

</div>


</div>


</div>
<script>
function loadProperties(){

let search = document.getElementById("search").value;

let xhr = new XMLHttpRequest();

xhr.open("POST","search.php",true);

xhr.setRequestHeader("Content-type","application/x-www-form-urlencoded");

xhr.onload=function(){

document.getElementById("propertyData").innerHTML=this.responseText;

}

xhr.send("search="+search);

}

document.getElementById("search").addEventListener("keyup",loadProperties);

</script>

</body>

</html>