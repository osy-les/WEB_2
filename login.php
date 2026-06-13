<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4" style="width: 350px;">
        <h2 class="text-center mb-4">Вход</h2>

        <form action="profile.php" method="post">
            <div class="mb-3">
                <label class="form-label">Логин</label>
                <input type="text" class="form-control" name="login">
            </div>

            <div class="mb-3">
                <label class="form-label">Пароль</label>
                <input type="password" class="form-control" name="password">
            </div>

            <button type="submit" class="btn btn-primary w-100">Войти</button>
        </form>

        <a href="index.php" class="d-block text-center mt-3">На главную</a>
    </div>
</div>

</body>
</html>