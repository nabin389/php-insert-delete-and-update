<?php
$conn = mysqli_connect("localhost","root","","college");
if(!$conn){
    die("Connection error". mysqli_connect_error());
}else{
    echo "Connection Success";
}
echo "<br>";
 $id = $_GET['id'];
$sql = "select * from 2080students where id = '$id'";
$result = mysqli_query($conn, $sql);
if(mysqli_num_rows($result)>0){
while($row = mysqli_fetch_assoc($result)){
    echo "<br>";
?>

<form action="update.php?id=<?php echo $id ?>" method="post">
    Name: <input type="text" name="name" value="<?php echo $row['name'] ?>"><br><br>
    Age: <input type="number" name="age" value="<?php echo $row['age'] ?>"><br><br>
    <input type="submit" name="submit" value="Update">
</form>
<?php

echo "<h3><a href='index.php'>Go to index.php</a></h3>";

}
}
mysqli_close($conn);
?>