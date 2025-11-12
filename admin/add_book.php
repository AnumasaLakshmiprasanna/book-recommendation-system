<?php
require_once '../includes/header.php';
if(empty($_SESSION['admin'])){ header('Location: login.php'); exit; }
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $title = trim($_POST['title']);
  $author = trim($_POST['author']);
  $genre = trim($_POST['genre']);
  $description = trim($_POST['description']);
  $file_path = NULL;
  if(isset($_FILES['book_file']) && $_FILES['book_file']['error'] === UPLOAD_ERR_OK){
    $allowed = ['application/pdf'];
    $tmp = $_FILES['book_file']['tmp_name'];
    $mime = mime_content_type($tmp);
    if(in_array($mime, $allowed)){
      $uploads_dir = __DIR__ . '/../uploads';
      if(!is_dir($uploads_dir)) mkdir($uploads_dir, 0755, true);
      $filename = time().'_'.preg_replace('/[^A-Za-z0-9_.-]/','_', $_FILES['book_file']['name']);
      $destination = $uploads_dir . '/' . $filename;
      if(move_uploaded_file($tmp, $destination)){
        $file_path = 'uploads/'.$filename;
      } else { $error = "Upload failed."; }
    } else { $error = "Only PDF allowed."; }
  }
  if(empty($error)){
    $stmt = $conn->prepare("INSERT INTO books (title, author, genre, description, file_path) VALUES (?,?,?,?,?)");
    $stmt->bind_param('sssss', $title, $author, $genre, $description, $file_path);
    $stmt->execute();
    header('Location: dashboard.php'); exit;
  }
}
$genres = $conn->query("SELECT * FROM genres ORDER BY name")->fetch_all(MYSQLI_ASSOC);
?>
<div class="row justify-content-center"><div class="col-md-8">
<?php if(!empty($error)): ?><div class="alert alert-danger"><?php echo $error;?></div><?php endif; ?>
<div class="card p-3"><h4>Add Book</h4>
<form method="post" enctype="multipart/form-data">
  <input class="form-control mb-2" name="title" placeholder="Title" required>
  <input class="form-control mb-2" name="author" placeholder="Author">
  <select class="form-select mb-2" name="genre" required>
    <?php foreach($genres as $g): ?><option value="<?php echo $g['name'];?>"><?php echo $g['name'];?></option><?php endforeach; ?>
  </select>
  <textarea class="form-control mb-2" name="description" rows="4" placeholder="Description"></textarea>
  <div class="mb-2"><label>Upload PDF (read-only)</label><input type="file" name="book_file" accept="application/pdf" class="form-control"></div>
  <button class="btn btn-success">Add Book</button>
</form>
</div></div></div>
<?php require_once '../includes/footer.php'; ?>