<?php
require_once 'includes/header.php';
if(empty($_SESSION['user_id'])){ header('Location: login.php'); exit; }
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?"); $stmt->bind_param('i',$user_id); $stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$fav_list = [];
if(!empty($user['favorite_genres'])){ $fav_list = array_map('trim', explode(',', $user['favorite_genres'])); }
$recommended = [];
if($fav_list){
  $placeholders = implode(',', array_fill(0, count($fav_list), '?'));
  $types = str_repeat('s', count($fav_list));
  $sql = "SELECT * FROM books WHERE genre IN ($placeholders) ORDER BY id DESC LIMIT 12";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param($types, ...$fav_list);
  $stmt->execute();
  $recommended = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
$allBooks = $conn->query("SELECT id,title,author,genre FROM books ORDER BY id DESC LIMIT 12")->fetch_all(MYSQLI_ASSOC);
?>
<div class="row">
  <div class="col-md-3">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Welcome, <?php echo htmlspecialchars($user['name']);?></h5>
        <p><?php echo htmlspecialchars($user['email']);?></p>
        <p><strong>Your favorite genres:</strong><br><?php echo htmlspecialchars($user['favorite_genres'] ?: 'Not set'); ?></p>
        <a class="btn btn-outline-primary btn-sm" href="profile.php">Edit Profile</a>
      </div>
    </div>
  </div>
  <div class="col-md-9">
    <h4>Recommended for you</h4>
    <div class="row mb-3">
      <?php if($recommended): foreach($recommended as $book): ?>
      <div class="col-md-6 mb-3">
        <div class="card">
          <div class="card-body">
            <h5><?php echo htmlspecialchars($book['title']);?></h5>
            <p class="text-muted"><?php echo htmlspecialchars($book['author']);?> • <?php echo htmlspecialchars($book['genre']);?></p>
            <p class="text-truncate"><?php echo htmlspecialchars($book['description']);?></p>
            <a href="book_detail.php?id=<?php echo $book['id'];?>" class="btn btn-primary btn-sm">Read</a>
          </div>
        </div>
      </div>
      <?php endforeach; else: ?>
        <div class="col-12"><p>No recommendations. Please set your favorite genres in Profile.</p></div>
      <?php endif; ?>
    </div>
    <h4>Latest Books</h4>
    <div class="row">
      <?php foreach($allBooks as $b): ?>
        <div class="col-md-4 mb-2">
          <div class="card p-2">
            <h6><?php echo htmlspecialchars($b['title']);?></h6>
            <small class="text-muted"><?php echo htmlspecialchars($b['author']);?></small><br>
            <a href="book_detail.php?id=<?php echo $b['id'];?>" class="stretched-link"></a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>