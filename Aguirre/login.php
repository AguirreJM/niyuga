<?php
$conn = mysqli_connect("localhost", "root","","tindahan");

if(!$conn){
    die("connection failed");
}

$mobile= $_POST["mobile"];
$password = $_POST["password"];

$sql = "SELECT * FROM customers WHERE email = '$mobile' AND password = '$password'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result)> 0){
    header("location:page.html");

}else{
    echo"Succesfully logged in!!!";
}
mysqli_close($conn);
?>