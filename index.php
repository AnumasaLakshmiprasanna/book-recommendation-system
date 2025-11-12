<?php require_once 'includes/header.php'; ?>
<div class="d-flex justify-content-center align-items-center" style="min-height:80vh;">
  <div class="text-center">
    <div class="p-5 rounded-4 shadow-lg" 
         style="background: linear-gradient(135deg, #2563eb, #7c3aed); color: #fff; max-width: 600px; margin: auto;">
      <h1 class="fw-bold mb-3">Book Recommendation System</h1>
      <p class="mb-4">Discover books tailored to your interests.</p>
      <?php if(empty($_SESSION['user_id'])): ?>
        <a href="login.php" class="btn btn-outline-light btn-lg me-2">User Login</a>
        <a href="admin/login.php" class="btn btn-light btn-lg text-primary">Admin Login</a>
      <?php else: ?>
        <a href="dashboard.php" class="btn btn-light btn-lg text-primary">Go to Dashboard</a>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
