<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>โปรแกรมแยกคำนำหน้า ชื่อ นามสกุล</title>

<style>
    body {
        font-family: Tahoma, sans-serif;
        background: linear-gradient(135deg,#89f7fe,#66a6ff);
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 600px;
        margin: 50px auto;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,.2);
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 25px;
    }

    label {
        font-weight: bold;
        display: block;
        margin-top: 15px;
    }

    input[type=text] {
        width: 100%;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        margin-top: 6px;
    }

    button {
        margin-top: 20px;
        width: 100%;
        padding: 12px;
        background: #4CAF50;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
    }

    button:hover {
        background: #43a047;
    }

    .result {
        margin-top: 25px;
        padding: 20px;
        background: #f9f9f9;
        border-left: 6px solid #4CAF50;
        border-radius: 8px;
    }

    .result p {
        margin: 8px 0;
    }

    .error {
        color: red;
        font-weight: bold;
        text-align: center;
    }
</style>
</head>

<body>

<div class="container">
<h2>🧾 โปรแกรมแยกคำนำหน้า ชื่อ และนามสกุล</h2>

<form method="post">
    <label>ชื่อ-สกุล (แบบเต็ม)</label>
    <input type="text" name="fullname" placeholder="" required>
    <button type="submit">แยกชื่อ-สกุล</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"]);

    if ($fullname == "") {
        echo "<p class='error'>กรุณากรอกชื่อ-สกุล</p>";
        exit;
    }

   
    $titles = [
        "นาย","นาง","นางสาว","เด็กชาย","เด็กหญิง",
        "น.ส.","ด.ช.","ด.ญ.","ด.ต.","ร.ต.ต.","พ.ต.","พ.อ.",
        "มรว.","ผศ.","รศ.","ศ.","ดร."
    ];

    $titlePattern = implode("|", array_map('preg_quote', $titles));

    $prefix = "";
    $name = "";
    $surname = "";

   
    if (preg_match("/^($titlePattern)\s+(.*)$/u", $fullname, $matches)) {
        $prefix = $matches[1];
        $remaining = trim($matches[2]);
    } else {
        $remaining = $fullname;
    }
    $parts = preg_split('/\s+/u', $remaining);

    if (count($parts) >= 2) {
        $name = array_shift($parts);
        $surname = implode(" ", $parts);
    } else {
        $name = $remaining;
        $surname = "";
    }

    echo "<div class='result'>";
    echo "<p><strong>คำนำหน้า:</strong> " . ($prefix ?: "-") . "</p>";
    echo "<p><strong>ชื่อ:</strong> $name</p>";
    echo "<p><strong>นามสกุล:</strong> " . ($surname ?: "-") . "</p>";
    echo "</div>";
}
?>

</div>
</body>
</html>
