<?php
require_once 'config.php';
$stmt = $pdo->query('SELECT * FROM subscriptions ORDER BY id DESC LIMIT 5');
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    print_r($row);
}
?>
