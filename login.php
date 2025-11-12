<?php
require_once 'includes/header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email = trim($_POST['email']);
  $pass = $_POST['password'];
  $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
  $stmt->bind_param('s',$email); $stmt->execute();
  $user = $stmt->get_result()->fetch_assoc();
  if($user && password_verify($pass, $user['password'])){
    $_SESSION['user_id'] = $user['id'];
    header('Location: dashboard.php'); exit;
  } else {
    $err = 'Invalid credentials';
  }
}
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card p-3">
      <h4>User Login</h4>
      <?php if(!empty($err)): ?><div class="alert alert-danger"><?php echo $err;?></div><?php endif; ?>
      <form method="post">
        <input class="form-control mb-2" name="email" placeholder="Email" required>
        <input type="password" class="form-control mb-2" name="password" placeholder="Password" required>
        <button class="btn btn-primary w-100">Login</button>
      </form>
      <div class="mt-3 text-center"><a href="register.php">Register</a></div>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>