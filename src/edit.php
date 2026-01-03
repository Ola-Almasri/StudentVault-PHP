<?php
include 'db.php';

$id = $_GET['id'];
$row = $db->querySingle("SELECT * FROM students WHERE id=$id", true);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $db->exec("UPDATE students SET name='$name', email='$email' WHERE id=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Edit Student</h2>

<form method="post">
    <input class="form-control mb-2" name="name" value="<?= $row['name'] ?>" required>
    <input class="form-control mb-2" name="email" value="<?= $row['email'] ?>" required>
    <button class="btn btn-warning">Update</button>
</form>

</body>
</html>
