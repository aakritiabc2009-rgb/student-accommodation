<?php
include "config.php";

session_start();

if(!isset($_SESSION['email']))
{
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn,$sql);

$user = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>


<body class="bg-light">


<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">


<div class="card shadow p-4">


<h2 class="text-center mb-4">
Welcome <?php echo $user['name']; ?> 👋
</h2>


<p>
<b>Name:</b> 
<?php echo $user['name']; ?>
</p>


<p>
<b>Email:</b>
<?php echo $user['email']; ?>
</p>


<p>
<b>Phone:</b>
<?php echo $user['phone']; ?>
</p>


<a href="logout.php" class="btn btn-danger w-100">
Logout
</a>


</div>


</div>

</div>

</div>


</body>

</html>