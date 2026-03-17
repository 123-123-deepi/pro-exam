<?php
$username=$_POST['usernmae'];
$emaail=$_POST['email'];
$password=$_POST['password'];
$confrim_password=$_POST['confrim_password'];

$conn=new mysqli('localhost','root','','project');
if($conn->connect_error){
    die('connection failed :'.$conn->connect_error);

}
else{
    $stmt=$conn->prepare("insert into register(username,email,password,confrim_password)
    values(?,?,?,?)");
    }
    $stmt->bind_param("ssss",$username,$email,$password,$confrim_password);
    $stmt->execute();
    echo "registration successfully.....";
    $stmt->close();
    $conn->close();
?>