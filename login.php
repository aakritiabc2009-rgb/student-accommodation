<?php
session_start();

include "config.php";

$message = "";

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0)
    {
         $_SESSION['email'] = $email;
         
        header("Location: profile.php");
        exit();
    }
    else
    {
        $message = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow p-4">

<h2 class="text-center mb-4">
Login
</h2>

<?php
if($message!="")
{
echo "<div class='alert alert-danger'>$message</div>";
}
?>

<form method="POST">
    <div class="mb-3">

<label class="form-label">Email</label>

<input type="email" name="email" class="form-control" placeholder="Enter Email" required>

</div>


<div class="mb-3">

<label class="form-label">Password</label>

<input type="password" name="password" class="form-control" placeholder="Enter Password" required>

</div>


<button type="submit" name="login" class="btn btn-primary w-100">
Login
</button>


<p class="text-center mt-3">

Don't have an account?

<a href="signup.php">
Signup
</a>

</p>


</form>

</div>

</div>

</div>

</div>


</body>

</html>