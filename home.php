<?php
// Если есть данные через GET (кнопка "Заполнить снова"), подставляем их в поля
$fio = htmlspecialchars($_GET['fio'] ?? '');
$email = htmlspecialchars($_GET['email'] ?? '');
$message = htmlspecialchars($_GET['message'] ?? '');
$topic = htmlspecialchars($_GET['topic'] ?? '');
$source = htmlspecialchars($_GET['source'] ?? '');
$consent = isset($_GET['consent']) ? 'checked' : '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Форма обратной связи</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Segoe UI',sans-serif;background:linear-gradient(135deg,#667eea,#764ba2);color:#333;padding:20px;}
.container{max-width:700px;margin:0 auto;background:#fff;border-radius:12px;padding:30px;box-shadow:0 10px 25px rgba(0,0,0,0.15);}
h1{text-align:center;margin-bottom:20px;color:#222;}
.form-group{margin-bottom:20px;}
.form-control{width:100%;padding:10px;border:2px solid #ccc;border-radius:6px;}
.btn{background:linear-gradient(135deg,#28a745 0%,#20c997 100%);color:#fff;border:none;padding:12px 25px;border-radius:8px;cursor:pointer;font-size:1.1em;font-weight:600;display:block;margin:0 auto;transition:all 0.3s;}
.btn:hover{transform:translateY(-2px);box-shadow:0 5px 15px rgba(40,167,69,0.4);}
.radio-group{margin-top:8px;}
</style>
</head>
<body>
<div class="container">
<h1>Форма обратной связи</h1>

<form method="POST" action="index.php">
    <div class="form-group">
        <label for="fio">ФИО:</label>
        <input type="text" id="fio" name="fio" class="form-control" value="<?php echo $fio; ?>" required>
    </div>
    <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" class="form-control" value="<?php echo $email; ?>" required>
    </div>
    <div class="form-group">
        <label for="message">Сообщение:</label>
        <textarea id="message" name="message" class="form-control" required><?php echo $message; ?></textarea>
    </div>
    <div class="form-group">
        <label for="topic">Тема:</label>
        <select id="topic" name="topic" class="form-control" required>
            <option value="">-- Выберите --</option>
            <option value="Предложение" <?php echo ($topic==='Предложение')?'selected':''; ?>>Предложение</option>
            <option value="Жалоба" <?php echo ($topic==='Жалоба')?'selected':''; ?>>Жалоба</option>
        </select>
    </div>
    <div class="form-group">
        <label>Как узнали о нас:</label>
        <div class="radio-group">
            <input type="radio" id="internet" name="source" value="Интернет" <?php echo ($source==='Интернет')?'checked':''; ?> required>
            <label for="internet">Интернет</label>
            <input type="radio" id="friends" name="source" value="Друзья" <?php echo ($source==='Друзья')?'checked':''; ?> required>
            <label for="friends">Друзья</label>
        </div>
    </div>
    <div class="form-group">
        <input type="checkbox" id="consent" name="consent" value="1" <?php echo $consent; ?> required>
        <label for="consent">Даю согласие на обработку данных</label>
    </div>
    <button type="submit" class="btn">Отправить</button>
</form>
</div>
</body>
</html>
