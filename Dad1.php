<?php
include('connect.php');

$search = "";
$sql_show = "SELECT * FROM traditions ORDER BY id DESC";

if (isset($_GET['search_text']) && $_GET['search_text'] != "") {
    $search = $_GET['search_text'];
    $sql_show = "SELECT * FROM traditions 
                 WHERE tradition_name LIKE '%$search%' 
                 OR province LIKE '%$search%' 
                 OR region LIKE '%$search%' 
                 ORDER BY id DESC";
}

$result = $conn->query($sql_show);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ระบบข้อมูลประเพณีไทย</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>

<?php include('tabbar.php'); ?> <div class="container">
    <h2>ค้นหานและแสดงข้อมูล</h2>
    
    <form method="get" style="display:flex; gap:10px; margin-bottom:20px;">
        <input type="text" name="search_text" value="<?php echo $search; ?>" placeholder="ค้นหาชื่อประเพณี หรือ จังหวัด...">
        <button type="submit" style="background-color:#007bff; width:auto;">ค้นหา</button>
        <?php if($search != "") echo '<a href="Dad1.php" style="padding:10px; color:red;">ล้างค่า</a>'; ?>
    </form>

    <table>
        <thead>
            <tr>
                <th width="15%">รูปภาพ</th>
                <th width="20%">ชื่อประเพณี</th>
                <th>รายละเอียด</th>
                <th width="15%">จังหวัด</th>
                <th width="10%">ภาค</th>
                <th width="15%" style="text-align:center;">จัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0) : ?>
                <?php while($row = $result->fetch_assoc()) : ?>
                    <tr>
                        <td>
                            <?php if($row['image_file']): ?>
                                <img src="uploads/<?php echo $row['image_file']; ?>" class="preview-img">
                            <?php else: ?>
                                <span style="color:#999; font-size:12px;">ไม่มีรูป</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-weight:bold;">
                     <a href="detail.php?id=<?php echo $row['id']; ?>" style="color:#d35400; text-decoration:none;">
                  <?php echo $row['tradition_name']; ?>
         </a>
</td>
                        <td><?php echo nl2br($row['description']); ?></td>
                        <td><?php echo $row['province']; ?></td>
                        <td><?php echo $row['region']; ?></td>
                        <td style="text-align:center;">
    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">แก้ไข</a>
    <a href="delete.php?id=<?php echo $row['id']; ?>" 
       class="btn-delete"
       onclick="return confirm('ยืนยันที่จะลบข้อมูล <?php echo $row['tradition_name']; ?> ใช่หรือไม่?');">
       ลบ
    </a>
</td>
                    </tr>
                <?php endwhile; ?>
            <?php else : ?>
                <tr><td colspan="5" style="text-align:center; padding:20px;">ไม่พบข้อมูล</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>