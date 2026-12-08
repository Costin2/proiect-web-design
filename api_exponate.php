<?php
declare(strict_types=1);
require 'db.php';

header('Content-Type: application/json; charset=utf-8');

$q       = trim($_GET['q'] ?? '');
$origine = trim($_GET['origine'] ?? '');
$perioada = trim($_GET['perioada'] ?? '');

$sql = "SELECT id, nume, an, origine, imagine FROM exponat WHERE 1=1";
$params = [];

if ($q !== '') {
    $sql .= " AND (nume LIKE :q OR descriere LIKE :q)";
    $params['q'] = "%$q%";
}
if ($origine !== '') {
    $sql .= " AND origine = :origine";
    $params['origine'] = $origine;
}
if ($perioada === 'vechi') {
    $sql .= " AND an < 1940";
} elseif ($perioada === 'modern') {
    $sql .= " AND an >= 1940";
}

$sql .= " ORDER BY an ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);

echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE);