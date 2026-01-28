<?php
include('connect.php');
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "DELETE FROM traditions WHERE id = $id";
    if($conn->query($sql) === TRUE){
        echo "<script>alert('ลบข้อมูลสำเร็จ'); window.location='Dad1.php';</script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>