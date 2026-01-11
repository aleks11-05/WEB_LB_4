<?php
$is_post = $_SERVER['REQUEST_METHOD'] === 'POST';

$fio = $is_post ? htmlspecialchars($_POST['fio'] ?? '') : '';
$email = $is_post ? htmlspecialchars($_POST['email'] ?? '') : '';
$message = $is_post ? htmlspecialchars($_POST['message'] ?? '') : '';
$topic = $is_post ? htmlspecialchars($_POST['topic'] ?? '') : '';
$source = $is_post ? htmlspecialchars($_POST['source'] ?? '') : '';
$consent = $is_post && isset($_POST['consent']) ? 'Да' : 'Нет';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Спасибо за обращение</title>
<style>
body{font-family:'Segoe UI',sans-serif;background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;padding:20px;}
.container{max-width:700px;margin:0 auto;background:#fff;color:#333;border-radius:12px;padding:30px;box-shadow:0 10px 25px rgba(0,0,0,0.15);text-align:center;}
h1,h2{margin-bottom:20px;}
.btn{background:linear-gradient(135deg,#28a745 0%,#20c997 100%);color:#fff;border:none;padding:12px 25px;border-radius:8px;cursor:pointer;font-size:1.1em;font-weight:600;display:inline-block;transition:all 0.3s;text-decoration:none;}
.btn:hover{transform:translateY(-2px);box-shadow:0 5px 15px rgba(40,167,69,0.4);}
</style>
</head>
<body>
<div class="container">
<h1>Спасибо за заполнение формы!</h1>
<p>Мы получили ваши данные.</p>

<!-- Кнопка заполнить снова -->
<form action="home.php" method="GET">
    <button type="submit" class="btn">Заполнить снова</button>
</form>
</div>
</body>
</html>
