<?php
if (session_status() == PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Book Recommendation System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/book_recommendation_php_final_v2/assets/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold text-white" href="https://bookrecommendation.page.gd/index.php">📚 BookRec</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link <?php if(basename($_SERVER['PHP_SELF'])=='index.php') echo 'active'; ?>" href="https://bookrecommendation.page.gd/">Home</a>
        </li>

        <?php if(!empty($_SESSION['user_id'])): ?>
          <li class="nav-item">
            <a class="nav-link <?php if(basename($_SERVER['PHP_SELF'])=='dashboard.php') echo 'active'; ?>" href="https://bookrecommendation.page.gd/dashboard.php">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php if(basename($_SERVER['PHP_SELF'])=='profile.php') echo 'active'; ?>" href="/book_recommendation_php_final_v2/profile.php">Profile</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/book_recommendation_php_final_v2/logout.php">Logout</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="/book_recommendation_php_final_v2/login.php">Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/book_recommendation_php_final_v2/register.php">Register</a>
          </li>
        <?php endif; ?>

        <li class="nav-item">
          <a class="nav-link <?php if(strpos($_SERVER['PHP_SELF'], 'admin') !== false) echo 'active'; ?>" href="/book_recommendation_php_final_v2/admin/login.php">Admin</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">
