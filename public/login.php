<?php

declare(strict_types=1);

session_start();
require __DIR__ . '/../config/config.php';

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfValid = isset($_POST['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
    $password = $_POST['password'] ?? '';

    if (!$csrfValid) {
        $error = 'Sesja formularza wygasła. Odśwież stronę i spróbuj ponownie.';
    } elseif ($password === '' || strlen($password) > 255) {
        $error = 'Podaj hasło.';
    } elseif (password_verify($password, ADMIN_PASSWORD_HASH)) {
        session_regenerate_id(true);
        $_SESSION['moderator'] = true;
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        header('Location: panel.php');
        exit;
    } else {
        $error = 'Nieprawidłowe hasło.';
    }
}
?>
<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kółko gier planszowych | Login</title>
    <link rel="stylesheet" href="/styles.css" />
</head>

<body>
    <header>
        <a href="/" id="logo">
            <img src="assets/logo-top2.jpg" />
            <h1>Login do Panelu Organizatora</h1>
            <nav>
                <ul>
                    <li><a href="/">Strona Główna</a></li>
                </ul>
            </nav>
        </a><br>
    </header>

    <main>

        <style>
            fieldset {
                border: none;
            }

            form {
                margin-top: 2rem;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
            }

            form button {
                padding: .5rem 1rem;
                width: 100%;
            }
        </style>
        <form method="post" action="login.php">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
            
            <fieldset>
                <label for="password">Hasło: </label> <br>
                <input type="password" id="password" name="password" required maxlength="255" autocomplete="current-password"><br><br>
                <button type="submit">Zaloguj</button>
                <?php if ($error !== null): ?>
                    <p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </fieldset>
        </form>
    </main>

    <footer>
        @ 2026 Kółko gier płanszowych<br>
        <a id="logo" style="margin-top: .5rem">
            <img height="50px" src="assets/footer.jpg" />
        </a>
    </footer>
</body>

</html>