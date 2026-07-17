<?php
include "config.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Accommodation</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            Student Accommodation
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="signup.php">Sign Up</a>
                </li>

            </ul>

        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="bg-light py-5">
    <div class="container text-center">

        <h1 class="display-4 fw-bold">
            Find Your Perfect Student PG
        </h1>

        <p class="lead">
            Comfortable • Affordable • Verified Accommodation
        </p>

        <a href="#" class="btn btn-primary btn-lg mt-3">
            Explore Properties
        </a>

    </div>
</section>
<!-- Search Filters -->
<section class="container my-5">

    <div class="row">

        <div class="col-md-4 mb-3">
            <input type="text" class="form-control" placeholder="Search City">
        </div>

        <div class="col-md-4 mb-3">
            <select class="form-select">
                <option selected>Select Gender</option>
                <option>Boys</option>
                <option>Girls</option>
                <option>Unisex</option>
            </select>
        </div>

        <div class="col-md-4 mb-3">
            <select class="form-select">
                <option selected>Budget</option>
                <option>Below ₹5000</option>
                <option>₹5000 - ₹8000</option>
                <option>Above ₹8000</option>
            </select>
        </div>

    </div>

</section>
<!-- Featured Properties -->
<section class="container my-5">

    <h2 class="text-center mb-4">Featured PGs</h2>

    <div class="row">

        <!-- Property 1 -->
        <div class="col-md-4 mb-4">
            <div class="card shadow">

                <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=600"
                     class="card-img-top"
                     alt="PG">

                <div class="card-body">

                    <h5 class="card-title">Green Valley PG</h5>

                    <p><strong>City:</strong> Ranchi</p>

                    <p><strong>Price:</strong> ₹6000 / Month</p>

                    <p><strong>For:</strong> Boys</p>

                    <a href="property.php" class="btn btn-primary">
                        View Details
                    </a>

                </div>

            </div>
        </div>

        <!-- Property 2 -->
        <div class="col-md-4 mb-4">
            <div class="card shadow">

                <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=600"
                     class="card-img-top"
                     alt="PG">

                <div class="card-body">

                    <h5 class="card-title">City Comfort PG</h5>

                    <p><strong>City:</strong> Mumbai</p>

                    <p><strong>Price:</strong> ₹8500 / Month</p>

                    <p><strong>For:</strong> Girls</p>

                    <a href="property.php" class="btn btn-primary">
                        View Details
                    </a>

                </div>

            </div>
        </div>

        <!-- Property 3 -->
        <div class="col-md-4 mb-4">
            <div class="card shadow">

                <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=600"
                     class="card-img-top"
                     alt="PG">

                <div class="card-body">

                    <h5 class="card-title">Student Hub PG</h5>

                    <p><strong>City:</strong> Bengaluru</p>

                    <p><strong>Price:</strong> ₹7500 / Month</p>

                    <p><strong>For:</strong> Unisex</p>

                    <a href="property.php" class="btn btn-primary">
                        View Details
                    </a>

                </div>

            </div>
        </div>

    </div>

</section>
<!-- Footer -->
<footer class="bg-dark text-white text-center py-4 mt-5">

    <div class="container">

        <h5>Student Accommodation</h5>

        <p>Find your perfect student home with comfort and affordability.</p>

        <p class="mb-0">
            © 2026 Student Accommodation. All Rights Reserved.
        </p>

    </div>

</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>