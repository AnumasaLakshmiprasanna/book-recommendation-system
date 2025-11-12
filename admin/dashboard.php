<?php
require_once '../includes/header.php';
if(empty($_SESSION['admin'])){ header('Location: login.php'); exit; }
$books = $conn->query("SELECT * FROM books ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Admin - Manage Books</h3>
  <div>
    <a class="btn btn-success" href="add_book.php">Add Book</a>
    <a class="btn btn-danger" href="logout.php">Logout</a>
  </div>
</div>
<table class="table">
<thead><tr><th>ID</th><th>Title</th><th>Author</th><th>Genre</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach($books as $b): ?>
<tr>
<td><?php echo $b['id'];?></td>
<td><?php echo htmlspecialchars($b['title']);?></td>
<td><?php echo htmlspecialchars($b['author']);?></td>
<td><?php echo htmlspecialchars($b['genre']);?></td>
<td>
  <a href="edit_book.php?id=<?php echo $b['id'];?>">Edit</a> | 
  <a href="delete_book.php?id=<?php echo $b['id'];?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php require_once '../includes/footer.php'; ?>