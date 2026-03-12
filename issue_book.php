<?php
include "db.php";

$student = $_POST['student_name'];
$book_id = $_POST['book_id'];
$date = date("Y-m-d");

mysqli_query($conn,"INSERT INTO issued_books(student_name,book_id,issue_date)
VALUES('$student','$book_id','$date')");

mysqli_query($conn,"UPDATE books SET quantity = quantity-1 WHERE id=$book_id");

echo "Book Issued Successfully";
?>