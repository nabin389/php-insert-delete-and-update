<?php
$conn = mysqli_connect("localhost","root","","college");
if(!$conn){
    echo "Connection error:".mysqli_connect_error();
} else{
    echo "Connection Successful. ";
}

echo "<br>";
$id = $_GET['id'];
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $age = $_POST['age'];
    $sql = "update 2080students set name = '$name', age = '$age' where id = '$id'";
    $result = mysqli_query($conn, $sql);
    if($result){
        echo "<br>";
        echo "Record updated successfully!";
    } else{
        echo "<br>";
        echo "Error occurs: ".mysqli_error($conn);
    }
    echo "<h3><a href='index.php'>Go to index.php</a></h3>";
    // include("index.php");

    mysqli_close($conn);
}
?>