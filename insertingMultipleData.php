<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "college";

// create connection 
// $conn = mysqli_connect("localhost","root","","college")
$conn = mysqli_connect($servername, $username, $password, $dbname);
if(!$conn){
    die("Connection failed:" .mysqli_connect_error($conn));
}else{
    echo "Connection Successful";
}


$sql = "insert into student (name,email) values
 ('Nabin','xyz@gmail.com');";

 $sql .= "insert into student (name,email) values ('John', 'xyz@gmail.com');";

 $sql .= "insert into student(name,email) values ('Gorge', 'xyz@gmail.com');";

 $result = mysqli_multi_query($conn, $sql);
 if($result){
    echo "<br>";
    echo "Records inserted successfully";
 } else{
    echo "<br>";
    echo "Error " ."<br>". mysqli_error($conn);
 }
 mysqli_close($conn);
?>