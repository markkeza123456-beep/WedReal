<?php
include('connect.php');
$id = isset($_GET['id']) ? $_GET['id'] : 0; 
$sql = "SELECT * FROM traditions WHERE id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title><?php echo $row['tradition_name']; ?></title>
    <link rel="stylesheet" href="style1.css"> <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="main-wrapper">
    <div class="detail-card">
        <h1 class="detail-title"><?php echo $row['tradition_name']; ?></h1>
        
        <hr class="line-blue">

        <div class="detail-image-container">
            <?php if($row['image_file']): ?>
                <img src="uploads/<?php echo $row['image_file']; ?>" alt="รูปประเพณี">
            <?php else: ?>
                <div class="no-image">ไม่มีรูปภาพประกอบ</div>
            <?php endif; ?>
        </div>

        <div class="detail-content">
            <h3>รายละเอียดประเพณี</h3>
            <p><?php echo nl2br($row['description']); ?></p>
            
            <div class="meta-info">
                <span><strong>จังหวัด:</strong> <?php echo $row['province']; ?></span>
                <span><strong>ภาค:</strong> <?php echo $row['region']; ?></span>
            </div>
        </div>

        <div class="footer-action">
            <a href="Dad1.php" class="btn-back">กลับหน้าหลัก</a>
        </div>
    </div>
</div>

</body>
</html>