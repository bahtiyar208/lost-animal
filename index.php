<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DocumenЗаявка пропажи животного</title>
</head>
<body>
    <?php
$message = ""; 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = htmlspecialchars(trim($_POST['type']));
    $description = htmlspecialchars(trim($_POST['description']));
    $contacts = htmlspecialchars(trim($_POST['contacts']));
    $date = date("Y-m-d H:i:s");

    if (!empty($type) && !empty($description) && !empty($contacts)) {
        
        $data = "Дата: $date | Вид: $type | Описание: $description | Контакты: $contacts" . PHP_EOL;
        
        
        if (file_put_contents("reports.txt", $data, FILE_APPEND)) {
            $message = "<p style='color: green;'> Ваше сообщение успешно сохранено!</p>";
        } else {
            $message = "<p style='color: red;'> Ошибка при сохранении. Проверьте права доступа.</p>";
        }
    } else {
        $message = "<p style='color: orange;'> Пожалуйста, заполните все поля.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Поиск животных</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f9; padding: 20px; }
        .form-container { background: white; padding: 25px; border-radius: 10px; max-width: 500px; margin: auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { color: #2d6a4f; margin-top: 0; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background: #2d6a4f; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
        button:hover { background: #1b4332; }
    </style>
</head>
<body>

<div class="form-container">
    <h2> Сообщить о пропаже</h2>
    
    <?php echo $message; ?>

    <form method="post" action="">
        <label for="type">Кто потерялся? (Вид животного)</label>
        <input type="text" name="type" id="type" placeholder="Например: Кот, Собака, Попугай" required>

        <label for="description">Описание</label>
        <textarea name="description" id="description" rows="4" placeholder="Цвет, ошейник, особые приметы, где видели в последний раз" required></textarea>

        <label for="contacts">Ваши контакты</label>
        <input type="text" name="contacts" id="contacts" placeholder="Номер телефона или Telegram" required>

        <button type="submit">Отправить объявление</button>
    </form>
    
    <p><a href="index.html" style="color: #666; text-decoration: none; font-size: 14px;">← Вернуться на главную</a></p>
</div>

</body>
</html>
