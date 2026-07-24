<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Стать партнёром - Вело-команда Хорошево</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background-color: #87CEEB;
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 30px 20px;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.25);
            padding: 12px 20px;
            border-radius: 15px;
            display: flex;
            justify-content: center;
            gap: 30px;
            max-width: 700px;
            margin: 0 auto 30px auto;
            flex-wrap: wrap;
        }
        
        .navbar a {
            color: #ffffff;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            padding: 8px 20px;
            border-radius: 10px;
            transition: background 0.3s, transform 0.3s;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
        }
        
        .navbar a:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.05);
        }
        
        .navbar .socials {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .navbar .socials a {
            font-size: 16px;
            padding: 5px 12px;
        }
        
        .container {
            background: white;
            max-width: 700px;
            margin: 0 auto;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        h1 {
            color: #2c3e50;
            font-size: 32px;
            margin-bottom: 5px;
        }
        
        .subtitle {
            color: #7f8c8d;
            font-size: 16px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
            font-size: 16px;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ecf0f1;
            border-radius: 10px;
            font-size: 16px;
            font-family: Arial, sans-serif;
            transition: border-color 0.3s;
            outline: none;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #87CEEB;
        }
        
        .form-group textarea {
            height: 120px;
            resize: vertical;
        }
        
        .submit-btn {
            background: #87CEEB;
            color: white;
            padding: 14px 40px;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s, transform 0.3s;
            width: 100%;
        }
        
        .submit-btn:hover {
            background: #5ba3c9;
            transform: scale(1.02);
        }
        
        .back-btn {
            display: inline-block;
            background: #95a5a6;
            color: white;
            padding: 12px 30px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 18px;
            margin-top: 15px;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
            width: 100%;
        }
        
        .back-btn:hover {
            background: #7f8c8d;
        }
        
        .notification {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: bold;
            animation: fadeIn 0.5s ease;
        }
        
        .notification.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .notification.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .partners-list {
            margin-top: 30px;
            border-top: 2px solid #ecf0f1;
            padding-top: 20px;
            text-align: left;
        }
        
        .partners-list h3 {
            color: #2c3e50;
            font-size: 22px;
            margin-bottom: 15px;
            text-align: center;
        }
        
        .partner-item {
            background: #f8f9fa;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 12px;
        }
        
        .partner-item .pname {
            font-weight: bold;
            color: #2c3e50;
            font-size: 16px;
        }
        
        .partner-item .pemail {
            color: #7f8c8d;
            font-size: 14px;
            margin-left: 10px;
        }
        
        .partner-item .pmessage {
            color: #555;
            margin-top: 5px;
            font-size: 14px;
        }
        
        .partner-item .pdate {
            color: #95a5a6;
            font-size: 12px;
            float: right;
        }
        
        .no-partners {
            color: #95a5a6;
            font-size: 16px;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <!-- ИСПРАВЛЕНО: 1MySait.html → index.html -->
        <a href="index.html">Главная</a>
        <a href="kontakti.html">Контакты</a>
        <a href="partnerom.php">Стать партнёром</a>
        <div class="socials">
            <a href="https://t.me/velo_horoshevo" target="_blank">📱 Telegram</a>
            <a href="https://vk.com/velo_horoshevo" target="_blank">📘 ВК</a>
            <a href="https://instagram.com/velo_horoshevo" target="_blank">📸 Instagram</a>
        </div>
    </div>
    
    <div class="container">
        <h1>🤝 Стать партнёром</h1>
        <p class="subtitle">Заполните форму, и мы свяжемся с вами!</p>
        
        <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div class="notification success">✅ Сообщение отправлено! Мы свяжемся с вами.</div>
        <?php elseif (isset($_GET['status']) && $_GET['status'] == 'error'): ?>
            <div class="notification error">❌ Ошибка отправки. Попробуйте позже.</div>
        <?php endif; ?>
        
        <form action="send-mail.php" method="POST">
            <div class="form-group">
                <label for="name">ФИО</label>
                <input type="text" id="name" name="name" placeholder="Введите ваше ФИО" required>
            </div>
            
            <div class="form-group">
                <label for="email">Электронная почта</label>
                <input type="email" id="email" name="email" placeholder="Введите ваш email" required>
            </div>
            
            <div class="form-group">
                <label for="message">Сообщение</label>
                <textarea id="message" name="message" placeholder="Напишите, как вы хотите сотрудничать с нами..." required></textarea>
            </div>
            
            <button type="submit" class="submit-btn">📩 Отправить заявку</button>
        </form>
        
        <div class="partners-list">
            <h3>📋 Список заявок</h3>
            <?php
            $link = mysqli_connect("localhost", "root", "");
            mysqli_select_db($link, "veloLudi");
            
            $sql = "SELECT name, email, message FROM partners ORDER BY id DESC";
            $result = mysqli_query($link, $sql);
            
            if (mysqli_num_rows($result) > 0) {
                while ($line = mysqli_fetch_row($result)) {
                    echo '<div class="partner-item">';
                    echo '<span class="pname">' . htmlspecialchars($line[0]) . '</span>';
                    echo '<span class="pemail">' . htmlspecialchars($line[1]) . '</span>';
                    echo '<div class="pmessage">' . nl2br(htmlspecialchars($line[2])) . '</div>';
                    echo '</div>';
                }
            } else {
                echo '<div class="no-partners">Пока нет заявок</div>';
            }
            ?>
        </div>
        
        <!-- ИСПРАВЛЕНО: 1MySait.html → index.html -->
        <a href="index.html" class="back-btn">← Назад на главную</a>
    </div>
</body>
</html>
