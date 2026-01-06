<?php
require_once 'config.php';
$stmt = $pdo->query('DESCRIBE subscriptions');
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    print_r($row);
}
?>
