<?php
$conn = mysqli_connect("localhost","root","","college");
if(!$conn){
    die("Connection error". mysqli_connect_error());
}else{
    echo "Connection Success";
}
echo "<br>";

echo "<br>";
$id = $_GET['id'];
$sql = "delete from 2080students where id = '$id'";
$result = mysqli_query($conn, $sql);
if($result){
    echo "Record deleted successfully!<br>";
}
// include("index.php");
echo "<h3><a href='index.php'>Go to index.php</a></h3>";
mysqli_close($conn);
?>