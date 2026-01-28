<?php
include('connect.php');

$provinces = ["กรุงเทพมหานคร", "กระบี่", "กาญจนบุรี", "กาฬสินธุ์", "กำแพงเพชร", "ขอนแก่น", "จันทบุรี", "ฉะเชิงเทรา", "ชลบุรี", "ชัยนาท", "ชัยภูมิ", "ชุมพร", "เชียงราย", "เชียงใหม่", "ตรัง", "ตราด", "ตาก", "นครนายก", "นครปฐม", "นครพนม", "นครราชสีมา", "นครศรีธรรมราช", "นครสวรรค์", "นนทบุรี", "นราธิวาส", "น่าน", "บึงกาฬ", "บุรีรัมย์", "ปทุมธานี", "ประจวบคีรีขันธ์", "ปราจีนบุรี", "ปัตตานี", "พระนครศรีอยุธยา", "พะเยา", "พังงา", "พัทลุง", "พิจิตร", "พิษณุโลก", "เพชรบุรี", "เพชรบูรณ์", "แพร่", "ภูเก็ต", "มหาสารคาม", "มุกดาหาร", "แม่ฮ่องสอน", "ยโสธร", "ยะลา", "ร้อยเอ็ด", "ระนอง", "ระยอง", "ราชบุรี", "ลพบุรี", "ลำปาง", "ลำพูน", "เลย", "ศรีสะเกษ", "สกลนคร", "สงขลา", "สตูล", "สมุทรปราการ", "สมุทรสงคราม", "สมุทรสาคร", "สระแก้ว", "สระบุรี", "สิงห์บุรี", "สุโขทัย", "สุพรรณบุรี", "สุราษฎร์ธานี", "สุรินทร์", "หนองคาย", "หนองบัวลำภู", "อ่างทอง", "อำนาจเจริญ", "อุดรธานี", "อุตรดิตถ์", "อุทัยธานี", "อุบลราชธานี"];

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM traditions WHERE id = $id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
}

if (isset($_POST['update_data'])) {
    $id = $_POST['id'];
    $name = $_POST['t_name'];
    $desc = $_POST['t_desc'];
    $prov = $_POST['t_prov'];
    $reg = $_POST['t_reg'];
    $image_file = $row['image_file'];
    if (isset($_FILES['t_image']['name']) && $_FILES['t_image']['name'] != "") {
        $target_dir = "uploads/";
        $new_image = time() . "_" . basename($_FILES["t_image"]["name"]);
        $target_file = $target_dir . $new_image;
        
        if (move_uploaded_file($_FILES["t_image"]["tmp_name"], $target_file)) {
            if ($image_file != "" && file_exists("uploads/" . $image_file)) {
                unlink("uploads/" . $image_file);
            }
            $image_file = $new_image;
        }
    }

    $sql_update = "UPDATE traditions SET 
                   tradition_name = '$name', 
                   description = '$desc', 
                   province = '$prov', 
                   region = '$reg',
                   image_file = '$image_file'
                   WHERE id = $id";

    if ($conn->query($sql_update) === TRUE) {
        echo "<script>alert('แก้ไขข้อมูลเรียบร้อย!'); window.location='Dad1.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขข้อมูลประเพณี</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include('tabbar.php'); ?>

<div class="container">
    <div class="edit-box">
        <h2>ฟอร์มแก้ไขข้อมูลประเพณี</h2>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <div class="form-group">
                <label>ชื่อประเพณี:</label>
                <input type="text" name="t_name" value="<?php echo $row['tradition_name']; ?>" required>
            </div>

            <div class="form-group">
    <label>รูปภาพปัจจุบัน:</label>
    <?php if($row['image_file']): ?>
        <img src="uploads/<?php echo $row['image_file']; ?>" class="current-img">
    <?php else: ?>
        <p style="color:#999;">ไม่มีรูปภาพเดิม</p>
    <?php endif; ?>
    
    <label style="margin-top:10px;">เปลี่ยนรูปภาพใหม่:</label>
    <input type="file" name="t_image" accept="image/*">
</div>
            
            <div class="form-group">
                <label>รายละเอียด:</label>
                <textarea name="t_desc" rows="4"><?php echo $row['description']; ?></textarea>
            </div>
            
            <div class="form-group">
                <label>จังหวัด:</label>
                <select name="t_prov" required>
                    <?php foreach($provinces as $p): ?>
                        <option value="<?php echo $p; ?>" <?php if($row['province'] == $p) echo 'selected'; ?>><?php echo $p; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>ภาค:</label>
                <select name="t_reg">
                    <?php 
                    $regions = ["เหนือ", "กลาง", "ตะวันออกเฉียงเหนือ", "ใต้", "ตะวันออก"];
                    foreach($regions as $r): ?>
                        <option value="<?php echo $r; ?>" <?php if($row['region'] == $r) echo 'selected'; ?>><?php echo $r; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="btn-group">
                <button type="submit" name="update_data" class="btn-save">บันทึกการแก้ไข</button>
                <a href="Dad1.php" class="btn-cancel">ยกเลิก</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>