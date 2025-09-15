<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <h1>Регистрация</h1>
        
        <?php if (!empty($errors['general'])): ?>
            <div class="alert error"><?= htmlspecialchars($errors['general']) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">Логин:</label>
                <input type="text" id="username" name="username" 
                       value="<?= htmlspecialchars($username ?? '') ?>"
                       class="<?= !empty($errors['username']) ? 'is-invalid' : '' ?>">
                <?php if (!empty($errors['username'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($errors['username']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" 
                       value="<?= htmlspecialchars($email ?? '') ?>"
                       class="<?= !empty($errors['email']) ? 'is-invalid' : '' ?>">
                <?php if (!empty($errors['email'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($errors['email']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="password">Пароль:</label>
                <input type="password" id="password" name="password"
                       class="<?= !empty($errors['password']) ? 'is-invalid' : '' ?>">
                <?php if (!empty($errors['password'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($errors['password']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Подтвердите пароль:</label>
                <input type="password" id="confirm_password" name="confirm_password"
                       class="<?= !empty($errors['confirm_password']) ? 'is-invalid' : '' ?>">
                <?php if (!empty($errors['confirm_password'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($errors['confirm_password']) ?></div>
                <?php endif; ?>
            </div>
            
            <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
        </form>
        
        <div class="auth-links">
            Уже есть аккаунт? <a href="/login.php">Войти</a>
        </div>
    </div>
</body>
</html>