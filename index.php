<?php
$conn = mysqli_connect("localhost","root","","college");
if(!$conn){
    die("Connection error". mysqli_connect_error());
}else{
    echo "Connection Success";
}
?>

<h3>Enter Details</h3>
<form action="" method="post">
    Name: <input type="text" name = "name" placeholder="enter name"><br><br>
    Age: <input type="number" name="age" placeholder="enter age"><br><br>
    <input type="submit" name="submit"><br><br>
</form>

<!-- inserting into database  -->
 <?php
 if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $age = $_POST['age'];

    $sql = "insert into 2080students (name, age) value ('$name', '$age')";
    $result = mysqli_query($conn, $sql);
    if($result){
        echo "<br>Data inserted successfully <br>";
    }
    else{
        echo "<br>Data has not inserted<br>";
    }
 }

//  Displaying data 
$sql = "select * from 2080students";
$result = mysqli_query($conn, $sql);
if(mysqli_num_rows($result)>0){
    echo "<table border = '1'>
    <tr>
    <th>Name</th>
    <th>Age</th>
    <th colspan='2'>Update</th>
    </tr>";
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row['name']."</td>
        <td>".$row['age']."</td>
        <td> <a href='edit.php?id=".$row['id']."'>Edit</a> </td>
        <td> <a href='delete.php?id=".$row['id']."'>Delete</a></td>";
        echo "</tr>";
    }
    echo "</table>";
}
mysqli_close($conn);
 ?>
 https://github.com/nabin389/php-insert-delete-and-update
