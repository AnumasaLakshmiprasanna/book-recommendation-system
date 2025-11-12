<?php
require_once 'includes/header.php';
if(empty($_SESSION['user_id'])){ header('Location: login.php'); exit; }
$user_id = $_SESSION['user_id'];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $name = trim($_POST['name']);
  $genres = isset($_POST['genres']) ? $_POST['genres'] : [];
  $fav = implode(',', array_map('trim', $genres));
  $stmt = $conn->prepare("UPDATE users SET name=?, favorite_genres=? WHERE id=?");
  $stmt->bind_param('ssi', $name, $fav, $user_id);
  $stmt->execute();
  $msg = "Profile updated.";
}
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?"); $stmt->bind_param('i', $user_id); $stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$genresList = $conn->query("SELECT * FROM genres ORDER BY name")->fetch_all(MYSQLI_ASSOC);
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <?php if(!empty($msg)): ?><div class="alert alert-success"><?php echo $msg;?></div><?php endif; ?>
    <div class="card p-3">
      <h4>Profile</h4>
      <form method="post">
        <div class="mb-2">
          <label>Name</label>
          <input class="form-control" name="name" value="<?php echo htmlspecialchars($user['name']);?>" required>
        </div>
        <div class="mb-2">
          <label>Favorite Genres</label>
          <div class="d-flex flex-wrap">
            <?php
              $selected = array_filter(array_map('trim', explode(',', $user['favorite_genres'] ?? '')));
            ?>
            <?php foreach($genresList as $g): ?>
              <div class="form-check me-3">
                <input class="form-check-input" type="checkbox" name="genres[]" value="<?php echo $g['name'];?>" id="g<?php echo $g['id']; ?>"
                  <?php if(in_array($g['name'],$selected)) echo 'checked'; ?>>
                <label class="form-check-label" for="g<?php echo $g['id'];?>"><?php echo $g['name'];?></label>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <button class="btn btn-primary">Save</button>
      </form>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>