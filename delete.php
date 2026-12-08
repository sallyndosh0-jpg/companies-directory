<?php
include 'db.php'; include 'auth.php';
$id = $_GET['id'];
$conn->query("DELETE FROM companies WHERE id=$id");
header("Location: index.php");
?>