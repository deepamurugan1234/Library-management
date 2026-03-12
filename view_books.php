<?php
include "db.php";

$result = mysqli_query($conn,"SELECT * FROM books");

while($row = mysqli_fetch_assoc($result)){

echo "Book ID: ".$row['id']."<br>";
echo "Book Name: ".$row['book_name']."<br>";
echo "Author: ".$row['author']."<br>";
echo "Quantity: ".$row['quantity']."<br><br>";

}
?>