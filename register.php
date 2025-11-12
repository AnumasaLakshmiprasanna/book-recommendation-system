<?php
require_once 'includes/header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $pass = $_POST['password'];
  $genres = isset($_POST['genres']) ? $_POST['genres'] : [];
  $fav = implode(',', array_map('trim',$genres));
  $exists = $conn->prepare("SELECT id FROM users WHERE email=?");
  $exists->bind_param('s',$email); $exists->execute();
  if($exists->get_result()->num_rows>0){ $err='Email exists'; }
  else {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name,email,password,favorite_genres) VALUES (?,?,?,?)");
    $stmt->bind_param('ssss',$name,$email,$hash,$fav); $stmt->execute();
    header('Location: login.php'); exit;
  }
}
$genresList = $conn->query("SELECT * FROM genres ORDER BY name")->fetch_all(MYSQLI_ASSOC);
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-3">
      <h4>Create an account</h4>
      <?php if(!empty($err)): ?><div class="alert alert-danger"><?php echo $err;?></div><?php endif; ?>
      <form method="post">
        <input class="form-control mb-2" name="name" placeholder="Full name" required>
        <input type="email" class="form-control mb-2" name="email" placeholder="Email" required>
        <input type="password" class="form-control mb-2" name="password" placeholder="Password" required>
        <div class="mb-2">
          <label>Select favorite genres (optional)</label>
          <div class="d-flex flex-wrap">
            <?php foreach($genresList as $g): ?>
              <div class="form-check me-3">
                <input class="form-check-input" type="checkbox" name="genres[]" value="<?php echo $g['name'];?>" id="g<?php echo $g['id'];?>">
                <label class="form-check-label" for="g<?php echo $g['id'];?>"><?php echo $g['name'];?></label>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <button class="btn btn-primary w-100">Register</button>
      </form>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>