<?php
include "db.php";

$result = mysqli_query($conn,"SELECT * FROM issued_books");

while($row = mysqli_fetch_assoc($result)){

echo "Student: ".$row['student_name']."<br>";
echo "Book ID: ".$row['book_id']."<br>";
echo "Issue Date: ".$row['issue_date']."<br><br>";

}
?>