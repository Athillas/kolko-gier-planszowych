<?php

declare(strict_types=1);

session_start();

if (empty($_SESSION['moderator']) || $_SESSION['moderator'] !== true) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kółko gier planszowych | Panel</title>
    <link rel="stylesheet" href="styles.css" />
</head>

<body>
    <header>
        <style>
            aside {
                padding: .5rem 0;
            }
        </style>
        <aside>
            <form method="post" action="logout.php">
                Jesteś zalogowany jako organizator.
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit">Wyloguj</button>
            </form>
        </aside>
        <a href="/" id="logo">
            <img src="assets/logo-top2.jpg" />
            <h1>Panel Organizatora</h1>
            <nav>
                <ul>
                    <li><a href="/">Strona Główna</a></li>
                </ul>
            </nav>
        </a><br>
    </header>

    <main>

    </main>
    <footer>
        @ 2026 Kółko gier płanszowych<br>
        <a id="logo" style="margin-top: .5rem">
            <img height="50px" src="assets/footer.jpg" />
        </a>
    </footer>
</body>

</html>