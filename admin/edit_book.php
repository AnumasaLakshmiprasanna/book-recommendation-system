<?php
require_once '../includes/header.php';

// Ensure only admin can access this page
if (empty($_SESSION['admin'])) {
  header('Location: login.php');
  exit;
}

$id = intval($_GET['id'] ?? 0);
if (!$id) {
  header('Location: dashboard.php');
  exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title']);
  $author = trim($_POST['author']);
  $genre = trim($_POST['genre']);
  $description = trim($_POST['description']);

  // Get the old file path (if any)
  $stmt = $conn->prepare("SELECT file_path FROM books WHERE id=?");
  $stmt->bind_param('i', $id);
  $stmt->execute();
  $bk = $stmt->get_result()->fetch_assoc();
  $file_path = $bk['file_path'];

  // Handle file upload
  if (isset($_FILES['book_file']) && $_FILES['book_file']['error'] === UPLOAD_ERR_OK) {
    $tmp = $_FILES['book_file']['tmp_name'];
    $mime = mime_content_type($tmp);

    // Allow only PDF uploads
    if ($mime === 'application/pdf') {
      $uploads_dir = __DIR__ . '/../uploads/' . $genre;
      if (!is_dir($uploads_dir)) mkdir($uploads_dir, 0755, true);

      $filename = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/', '_', $_FILES['book_file']['name']);
      $destination = $uploads_dir . '/' . $filename;

      // Move the uploaded file
      if (move_uploaded_file($tmp, $destination)) {
        // Delete old file if it exists
        if (!empty($file_path) && file_exists(__DIR__ . '/../' . $file_path)) {
          unlink(__DIR__ . '/../' . $file_path);
        }

        // Update new file path
        $file_path = 'uploads/' . $genre . '/' . $filename;
      }
    }
  }

  // Update book record
  $stmt = $conn->prepare("UPDATE books SET title=?, author=?, genre=?, description=?, file_path=? WHERE id=?");
  $stmt->bind_param('sssssi', $title, $author, $genre, $description, $file_path, $id);
  $stmt->execute();

  // Redirect with success message
  header('Location: edit_book.php?id=' . $id . '&success=1');
  exit;
}

// Fetch current book info
$stmt = $conn->prepare("SELECT * FROM books WHERE id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
if (!$book) {
  echo "<div class='alert alert-danger text-center mt-5'>Book not found!</div>";
  require_once '../includes/footer.php';
  exit;
}

// Fetch genres
$genres = $conn->query("SELECT * FROM genres ORDER BY name")->fetch_all(MYSQLI_ASSOC);
?>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-8">

      <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          ✅ Book details have been successfully updated!
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <div class="card shadow p-4">
        <h4 class="mb-4 text-primary fw-bold">Edit Book</h4>
        <form method="post" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input class="form-control" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Author</label>
            <input class="form-control" name="author" value="<?php echo htmlspecialchars($book['author']); ?>">
          </div>

          <div class="mb-3">
            <label class="form-label">Genre</label>
            <select class="form-select" name="genre">
              <?php foreach ($genres as $g): ?>
                <option value="<?php echo $g['name']; ?>" <?php if ($book['genre'] == $g['name']) echo 'selected'; ?>>
                  <?php echo $g['name']; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="4"><?php echo htmlspecialchars($book['description']); ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Replace PDF (optional)</label>
            <input type="file" name="book_file" accept="application/pdf" class="form-control">
          </div>

          <?php if (!empty($book['file_path'])): ?>
            <p>📘 Current file:
              <a href="../<?php echo htmlspecialchars($book['file_path']); ?>" target="_blank">
                View PDF
              </a>
            </p>
          <?php endif; ?>

          <button class="btn btn-primary px-4">Save</button>
          <a href="dashboard.php" class="btn btn-secondary ms-2">Back</a>
        </form>
      </div>

    </div>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
