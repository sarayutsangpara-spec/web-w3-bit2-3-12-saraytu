<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    /* 1. ตั้งค่าพื้นหลังของหน้าเว็บทั้งหมด */
    body {
        font-family: 'Kanit', 'Segoe UI', system-ui, -apple-system, sans-serif;
        /* เปลี่ยนสีพื้นหลังตรงนี้ได้เลย (ปัจจุบันเป็นสีกรมท่าไล่เฉดสวยๆ) */
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #4a5568;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;

        
        max-width: 420px;
        width: 100%;
        margin: 0 auto;
        background: #ffffff; /* สีพื้นหลังของกล่องข้อความ */
        padding: 35px;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        line-height: 2;
        font-size: 16px;
        border: 1px solid rgba(226, 232, 240, 0.8);
    }

    /* ネ้นข้อความหัวข้อตัวแรก (ชื่อสินค้า) ให้เด่นขึ้น */
    body::first-line {
        font-weight: 600;
        color: #1a202c;
    }

    /* ตกแต่งปุ่มลิงก์กลับหน้าแรกให้เป็นสไตล์โมเดิร์น */
    a {
        display: block;
        text-align: center;
        margin-top: 30px;
        padding: 12px 20px;
        background: #4f46e5; /* สีน้ำเงินอินดิโก้สุดฮิต */
        color: #ffffff !important;
        text-decoration: none;
        border-radius: 10px;
        font-weight: 500;
        font-size: 15px;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        transition: all 0.3s ease;
    }

    /* เอฟเฟกต์ตอนเอาเมาส์ไปชี้ที่ปุ่ม */
    a:hover {
        background: #4338ca;
        transform: translateY(-2px); /* ลอยขึ้นเล็กน้อย */
        box-shadow: 0 6px 20px rgba(79, 70, 229, 0.35);
    }

    /* เอฟเฟกต์ตอนกดปุ่ม */
    a:active {
        transform: translateY(0);
    }

    /* ===================================================
       โค้ดที่เติมต่อท้ายเพื่อซ่อมแซมและตกแต่งให้สวยขึ้นโดยไม่แก้ของเดิม 
       =================================================== */
    
    /* ซ่อมแซมหน้าจอ: ใช้ html ในการรับสีพื้นหลังกรมท่าไล่เฉดแทน เพื่อไม่ให้โดน body อันที่สองทับ */
    html {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* ปรับปรุงฟอนต์ให้อ่านง่าย มีมิติ และสบายตาขึ้น */
    body {
        font-family: 'Kanit', sans-serif !important;
        color: #334155 !important;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4) !important; /* ปรับเงากล่องขาวให้ฟุ้งสวยขึ้น */
    }

    /* เพิ่มเส้นคั่นดีไซน์สวยๆ ก่อนถึงส่วนราคาที่ต้องจ่าย */
    body {
        position: relative;
    }
</style>
    
</head>
<body>

<?php
$p_name = $_POST["p_name"];
$p_price = $_POST["p_price"];
$p_qty = $_POST["p_qty"];

echo "ชื่อสินค้า : $p_name <br>";
// echo "ราคาสินค้า : $p_price <br>";
// echo "จำนวนสินค้า : $p_qty <br>";

     $total = $p_name * 3.785 ;
    echo "ราคาที่ต้องจ่าย : " . $total . " <br>";
?>

<a href="index.php">กลับไปหน้าแรก</a>

    
</body>
</html>