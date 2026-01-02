<?php
define('DB_HOST','mysql:host=127.0.0.1;dbname=duan1;charset=utf8');
define('DB_USER','root');
define('DB_PASS','');

try {
    $conn = new PDO(DB_HOST, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $conn->query("DESCRIBE `user_addresses`");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Columns in user_addresses:<br>";
    foreach ($columns as $col) {
        echo $col['Field'] . " - " . $col['Type'] . "<br>";
    }
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
