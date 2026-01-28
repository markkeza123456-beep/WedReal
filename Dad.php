<?php
include('connect.php');
$provinces = [
    "กรุงเทพมหานคร", "กระบี่", "กาญจนบุรี", "กาฬสินธุ์", "กำแพงเพชร", "ขอนแก่น", "จันทบุรี", "ฉะเชิงเทรา", "ชลบุรี", "ชัยนาท", "ชัยภูมิ", "ชุมพร", "เชียงราย", "เชียงใหม่", "ตรัง", "ตราด", "ตาก", "นครนายก", "นครปฐม", "นครพนม", "นครราชสีมา", "นครศรีธรรมราช", "นครสวรรค์", "นนทบุรี", "นราธิวาส", "น่าน", "บึงกาฬ", "บุรีรัมย์", "ปทุมธานี", "ประจวบคีรีขันธ์", "ปราจีนบุรี", "ปัตตานี", "พระนครศรีอยุธยา", "พะเยา", "พังงา", "พัทลุง", "พิจิตร", "พิษณุโลก", "เพชรบุรี", "เพชรบูรณ์", "แพร่", "ภูเก็ต", "มหาสารคาม", "มุกดาหาร", "แม่ฮ่องสอน", "ยโสธร", "ยะลา", "ร้อยเอ็ด", "ระนอง", "ระยอง", "ราชบุรี", "ลพบุรี", "ลำปาง", "ลำพูน", "เลย", "ศรีสะเกษ", "สกลนคร", "สงขลา", "สตูล", "สมุทรปราการ", "สมุทรสงคราม", "สมุทรสาคร", "สระแก้ว", "สระบุรี", "สิงห์บุรี", "สุโขทัย", "สุพรรณบุรี", "สุราษฎร์ธานี", "สุรินทร์", "หนองคาย", "หนองบัวลำภู", "อ่างทอง", "อำนาจเจริญ", "อุดรธานี", "อุตรดิตถ์", "อุทัยธานี", "อุบลราชธานี"
];

if (isset($_POST['save_data'])) {
    $name = $_POST['t_name'];
    $desc = $_POST['t_desc'];
    $prov = $_POST['t_prov'];
    $reg = $_POST['t_reg'];
    
    
    $image_file = "";
    if (isset($_FILES['t_image']['name']) && $_FILES['t_image']['name'] != "") {
        $target_dir = "uploads/";
        $image_file = time() . "_" . basename($_FILES["t_image"]["name"]);
        $target_file = $target_dir . $image_file;
        move_uploaded_file($_FILES["t_image"]["tmp_name"], $target_file);
    }

    $sql = "INSERT INTO traditions (tradition_name, description, province, region, image_file) 
            VALUES ('$name', '$desc', '$prov', '$reg', '$image_file')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('บันทึกข้อมูลเรียบร้อย!'); window.location='Dad1.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มข้อมูลประเพณี</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>

<?php include('tabbar.php'); ?> <div class="container">
    <h2>ฟอร์มเพิ่มข้อมูลประเพณี</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>ชื่อประเพณี:</label>
            <input type="text" name="t_name" required>
        </div>

        <div class="form-group">
            <label>รูปภาพประกอบ:</label>
            <input type="file" name="t_image" accept="image/*">
        </div>
        
        <div class="form-group">
            <label>รายละเอียด:</label>
            <textarea name="t_desc" rows="4"></textarea>
        </div>
        
        <div class="form-group">
            <label>จังหวัด (เลือกจากรายการ):</label>
            <select name="t_prov" required>
                <option value="">-- เลือกจังหวัด --</option>
                <?php foreach($provinces as $p): ?>
                    <option value="<?php echo $p; ?>"><?php echo $p; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>ภาค:</label>
            <select name="t_reg">
                <option value="เหนือ">เหนือ</option>
                <option value="กลาง">กลาง</option>
                <option value="ตะวันออกเฉียงเหนือ">ตะวันออกเฉียงเหนือ</option>
                <option value="ใต้">ใต้</option>
                <option value="ตะวันออก">ตะวันออก</option>
            </select>
        </div>
        
        <button type="submit" name="save_data" class="btn-save">บันทึกข้อมูลลงระบบ</button>
    </form>
</div>

</body>
</html>