<?php
include 'mydb.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM tasks WHERE id=$id");

echo "deleted";