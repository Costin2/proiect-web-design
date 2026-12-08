<?php
declare(strict_types=1);
require 'db.php';

$_SESSION = [];
session_destroy();
setcookie(session_name(), '', time() - 3600, '/');
header('Location: index.php', true, 303);
exit;