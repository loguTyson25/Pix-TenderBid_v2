<?php

/*
 | LOCAL DEV ONLY (CI_ENVIRONMENT = local, set in .env). Do NOT upload to the server.
 | Mirrors production.php but also hides E_WARNING, because this codebase was written
 | for PHP 7.x where e.g. "undefined variable" was a silent notice (PHP 8 raises a warning).
 */
ini_set('display_errors', '1');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED & ~E_STRICT & ~E_USER_NOTICE & ~E_USER_DEPRECATED);

defined('CI_DEBUG') || define('CI_DEBUG', false);
