<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<style>
        /* ตั้งค่าพื้นหลังของหน้าเว็บและ Font */
        body {
            font-family: 'Kanit', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%); /* สีพื้นหลังไล่เฉดละมุน */
            color: #334155;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        /* ตกแต่งหัวข้อ h1 (ชื่อ-นามสกุล) */
        h1 {
            font-size: 20px;
            color: #1e293b;
            margin-bottom: 25px;
            text-align: center;
            font-weight: 600;
            background: #ffffff;
            padding: 12px 25px;
            border-radius: 30px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        /* ตกแต่งฟอร์มให้เป็นกล่องมินิมอลสีขาวเด่นขึ้นมา */
        form {
            background: #ffffff;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(148, 163, 184, 0.15);
            max-width: 360px;
            width: 100%;
            box-sizing: border-box;
        }

        /* จัดแต่งข้อความ Label */
        label {
            display: block;
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 8px;
            color: #475569;
        }

        /* ตกแต่งกล่องข้อความ Input ที่ใช้กรอกตัวเลข/ตัวอักษร */
        input[type="text"] {
            width: 100%;
            padding: 12px 16px;
            font-size: 16px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            box-sizing: border-box;
            outline: none;
            transition: all 0.3s ease;
            background-color: #f8fafc;
        }

        /* เอฟเฟกต์ตอนคลิกพิมพ์ที่กล่องกรอกข้อมูล */
        input[type="text"]:focus {
            border-color: #4f46e5;
            background-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        /* ตกแต่งปุ่มกดส่งค่า (ปุ่มคำนวณ) */
        input[type="submit"] {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #4f46e5; /* สีน้ำเงินอินดิโก้แนวโมเดิร์น */
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
            transition: all 0.3s ease;
        }

        /* เอฟเฟกต์ตอนเอาเมาส์ไปชี้ที่ปุ่ม */
        input[type="submit"]:hover {
            background: #4338ca;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.35);
        }

        /* เอฟเฟกต์ตอนกดปุ่ม */
        input[type="submit"]:active {
            transform: translateY(0);
        }
    </style>


    
    
</head>
<body>

<h1> งานที่2 ศรายุธ bit2/3 เลขที่ 12 </h1>

<form  action="result.php" method="post">
    <label for="num2"> แกลลอน</label>
    <input type="text"  name="p_name"> <br>
    <!-- <label for="num">ลิตร </label> -->
    <!-- <input type="number" name="p_price"> <br> -->
   <!-- // <label for="num3">จำนวนสินค้า </label> -->
    <!-- <input type="number" name="p_qty"> <br> -->
    <input type="submit" value="คำนวณ">




    </form>


    
</body>
</html>