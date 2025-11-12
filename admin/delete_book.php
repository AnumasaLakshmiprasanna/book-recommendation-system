<?php
require_once '../includes/header.php';
if(empty($_SESSION['admin'])){ header('Location: login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
if($id){
  $stmt = $conn->prepare("SELECT file_path FROM books WHERE id=?"); $stmt->bind_param('i',$id); $stmt->execute();
  $b = $stmt->get_result()->fetch_assoc();
  if(!empty($b['file_path']) && file_exists(__DIR__ . '/../' . $b['file_path'])) unlink(__DIR__ . '/../' . $b['file_path']);
  $stmt = $conn->prepare("DELETE FROM books WHERE id=?"); $stmt->bind_param('i',$id); $stmt->execute();
}
header('Location: dashboard.php');
