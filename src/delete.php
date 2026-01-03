<?php
include 'db.php';
$id = $_GET['id'];
$db->exec("DELETE FROM students WHERE id=$id");
header("Location: index.php");
