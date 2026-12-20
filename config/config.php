<?php
declare(strict_types=1);

define('DB_HOST', 'localhost');
define('DB_NAME', 'tabletop_club');
define('DB_USER', 'tabletop');
define('DB_PASS', 'choose-a-password');

define('ADMIN_PASSWORD_HASH', password_hash("test1234", PASSWORD_DEFAULT));