<?php

$errors = [];
$success = false;
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // взимаме входните данни
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // валидация
    if ($name === '') {
        $errors['name'] = 'Името е задължително.';
    } elseif (mb_strlen($name) < 2) {
        $errors['name'] = 'Името трябва да е поне 2 символа.';
    }

    if ($email === '') {
        $errors['email'] = 'Имейлът е задължителен.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Невалиден имейл.';
    }

    if ($password === '') {
        $errors['password'] = 'Паролата е задължителна.';
    } elseif (mb_strlen($password) < 6) {
        $errors['password'] = 'Паролата трябва да е поне 6 символа.';
    }

    if ($password_confirm === '') {
        $errors['password_confirm'] = 'Моля повторете паролата.';
    } elseif ($password !== $password_confirm) {
        $errors['password_confirm'] = 'Паролите не съвпадат.';
    }

    // проверка дали регистрацията е успешна (няма грешки)
    if (empty($errors)) {
        // връщаме съобщение за успех
        $success = true;
        // изчистваме формата
        $name = $email = '';
    }
}
?>
<!doctype html>
<html lang="bg">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="secret-game-code" content="PZ7L2D">
    <title>Регистрация</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="card-title mb-4">Регистрация</h3>

                    <?php if ($success): ?>
                    <div id="successMessage" class="alert alert-success" role="alert">
                        Успешна регистрация! Можеш да влезеш в профила си.
                    </div>
                    <?php endif; ?>

                    <form id="registerForm" method="post" novalidate>
                    <div class="mb-3">
                        <label for="name" class="form-label">Име</label>
                        <input type="text" class="form-control <?php if(isset($errors['name'])) echo 'is-invalid'; ?>" id="name" name="name" value="<?= htmlspecialchars($name) ?>">
                        <?php if(isset($errors['name'])): ?><div class="invalid-feedback" id="error-name"><?= $errors['name'] ?></div><?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Имейл</label>
                        <input type="email" class="form-control <?php if(isset($errors['email'])) echo 'is-invalid'; ?>" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
                        <?php if(isset($errors['email'])): ?><div class="invalid-feedback" id="error-email"><?= $errors['email'] ?></div><?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Парола</label>
                        <input type="password" class="form-control <?php if(isset($errors['password'])) echo 'is-invalid'; ?>" id="password" name="password" >
                        <?php if(isset($errors['password'])): ?><div class="invalid-feedback" id="error-password"><?= $errors['password'] ?></div><?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirm" class="form-label">Повтори паролата</label>
                        <input type="password" class="form-control <?php if(isset($errors['password_confirm'])) echo 'is-invalid'; ?>" id="password_confirm" name="password_confirm" >
                        <?php if(isset($errors['password_confirm'])): ?><div class="invalid-feedback" id="error-password_confirm"><?= $errors['password_confirm'] ?></div><?php endif; ?>
                    </div>

                    <button id="submitBtn" type="submit" class="btn btn-primary">Регистрирай се</button>
                    </form>

                </div>
                </div>
            </div>
        </div>
    </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
