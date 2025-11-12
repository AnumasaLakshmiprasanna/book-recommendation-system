<?php
require_once '../includes/header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $u = $_POST['username']; $p = $_POST['password'];
  if($u==='admin' && $p==='admin123'){ $_SESSION['admin'] = true; header('Location: dashboard.php'); exit; }
  else $err='Invalid admin credentials';
}
?>
<div class="row justify-content-center"><div class="col-md-4"><div class="card p-3">
<h4>Admin Login</h4>
<?php if(!empty($err)): ?><div class="alert alert-danger"><?php echo $err;?></div><?php endif; ?>
<form method="post">
<input class="form-control mb-2" name="username" required>
<input class="form-control mb-2" name="password" type="password" required>
<button class="btn btn-primary w-100">Login</button>
</form>
</div></div></div>
<?php require_once '../includes/footer.php'; ?>