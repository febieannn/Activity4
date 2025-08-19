<?php
$conn = mysqli_connect ("localhost", "root", "", "mombay_act4");
if(!$conn){

    die("Connection Failed");
}

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM activity WHERE email = '$email' AND password = '$password'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) >0){
    header("location: activity");
    exit();
}
else{
    echo("Login Failed");
}
mysqli_close($conn);

?>