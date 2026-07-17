<?php
include "config.php";

$message = "";

if(isset($_POST['signup']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users(name,email,password,phone)
            VALUES('$name','$email','$password','$phone')";

    if(mysqli_query($conn,$sql))
    {
        $message = "Registration Successful!";
    }
    else
    {
        $message = "Something went wrong!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Sign Up</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow p-4">

<h2 class="text-center mb-4">
Create Your Account
</h2>

<?php
if($message!="")
{
    echo "<div class='alert alert-success'>$message</div>";
}
?>

<form method="POST">
    <div class="mb-3">
    <label class="form-label">Full Name</label>
    <input type="text" class="form-control" name="name" placeholder="Enter your full name" required>
</div>

<div class="mb-3">
    <label class="form-label">Email Address</label>
    <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
</div>

<div class="mb-3">
    <label class="form-label">Phone Number</label>
    <input type="text" class="form-control" name="phone" placeholder="Enter your phone number" required>
</div>

<div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" class="form-control" name="password" placeholder="Create a password" required>
</div>

<div class="d-grid">
    <button type="submit" name="signup" class="btn btn-primary">
        Sign Up
    </button>
</div>

<div class="text-center mt-3">
    Already have an account?
    <a href="login.php">Login</a>
</div>

</form>

</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>