<?php
require_once 'includes/header.php';
$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: dashboard.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM books WHERE id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
if (!$book) { echo "<div class='alert alert-danger m-5'>Book not found!</div>"; exit; }
?>

<div class="container my-5">
  <div class="card shadow-lg p-4">
    <h2 class="fw-bold mb-3"><?php echo htmlspecialchars($book['title']); ?></h2>
    <h5 class="text-muted mb-2">By <?php echo htmlspecialchars($book['author']); ?></h5>
    <span class="badge bg-primary mb-3"><?php echo htmlspecialchars($book['genre']); ?></span>
    <p class="mb-4"><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>

    <?php if (!empty($book['file_path']) && file_exists($book['file_path'])): ?>
      <div class="ratio ratio-16x9 mb-3">
        <iframe src="<?php echo htmlspecialchars($book['file_path']); ?>#toolbar=0"
                width="100%" height="600" style="border:1px solid #ccc; border-radius:8px;"></iframe>
      </div>
    <?php else: ?>
      <div class="alert alert-warning">No PDF file available for this book.</div>
    <?php endif; ?>

    <a href="dashboard.php" class="btn btn-secondary mt-2">Back</a>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
