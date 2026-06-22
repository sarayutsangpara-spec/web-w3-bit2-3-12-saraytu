<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
  <style>
    /* 1. รีเซ็ตระบบ และตั้งค่าพื้นหลังแบบ Gradient นุ่มนวล */
    body {
        font-family: 'Kanit', 'Segoe UI', system-ui, -apple-system, sans-serif;
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        color: #1e293b;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        padding: 24px;
        box-sizing: border-box;
    }

    /* 2. หัวข้อ h1 ดีไซน์แคปซูล มีกรอบเส้นบางๆ ล้อมรอบ */
    h1 {
        font-size: 20px;
        color: #0f172a;
        margin-bottom: 28px;
        text-align: center;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(8px);
        padding: 12px 28px;
        border-radius: 50px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        border: 1.5px solid #cbd5e1; /* กรอบ h1 ชัดเจนขึ้น */
        letter-spacing: 0.5px;
    }

    /* 3. ตัวฟอร์มกล่องขาวพรีเมียม เพิ่มกรอบเส้นคู่สีโมเดิร์น */
    form {
        background: #ffffff;
        padding: 40px;
        border-radius: 20px;
        /* ใส่กรอบสีเทาอ่อนแบบคมชัด */
        border: 2px solid #cbd5e1; 
        box-shadow: 
            0 4px 6px -1px rgba(0, 0, 0, 0.02),
            0 10px 15px -3px rgba(15, 23, 42, 0.05);
        max-width: 380px;
        width: 100%;
        box-sizing: border-box;
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    /* เวลาเมาส์ชี้ กรอบของฟอร์มจะเปลี่ยนเป็นสี Indigo เท่ๆ */
    form:hover {
        transform: translateY(-4px);
        border-color: #6366f1;
        box-shadow: 0 20px 30px rgba(79, 70, 229, 0.1);
    }

    /* 4. จัดแต่งข้อความ Label */
    label {
        display: block;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 10px;
        color: #64748b;
        letter-spacing: 0.3px;
    }

    /* 5. กล่องกรอกข้อมูล (Input) เพิ่มความหนาของกรอบให้คมชัด */
    input[type="text"] {
        width: 100%;
        padding: 14px 18px;
        font-size: 16px;
        border: 2px solid #cbd5e1; /* กรอบหนา 2px คมๆ */
        border-radius: 12px;
        box-sizing: border-box;
        outline: none;
        transition: all 0.2s ease-in-out;
        background-color: #f8fafc;
        color: #0f172a;
    }

    /* ตอนคลิกพิมพ์ กรอบจะเปลี่ยนสีและเรืองแสง */
    input[type="text"]:focus {
        border-color: #4f46e5;
        background-color: #ffffff;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1.5);
    }

    /* 6. ปุ่มกดส่งค่า (ปุ่มคำนวณ) */
    input[type="submit"] {
        width: 100%;
        margin-top: 24px;
        padding: 14px;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        transition: all 0.2s ease-in-out;
    }

    /* เอฟเฟกต์ปุ่มตอนเมาส์ชี้ */
    input[type="submit"]:hover {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
    }

    /* เอฟเฟกต์ตอนกดปุ่ม */
    input[type="submit"]:active {
        transform: translateY(1px);
        box-shadow: 0 3px 10px rgba(79, 70, 229, 0.2);
    }

        </style>
</head>
<body>

<?php
$p_gal = $_POST["p_gal"];
// $p_price = $_POST["p_price"];
// $p_qty = $_POST["p_qty"];

echo "gal : $p_gal <br>";
// echo "ราคาสินค้า : $p_price <br>";
// echo "จำนวนสินค้า : $p_qty <br>";

     $total = $p_gal * 3.785 ;
    echo "L : " . $total . " <br>";
?>

<a href="index.php">กลับไปหน้าแรก</a>

    
</body>
</html>