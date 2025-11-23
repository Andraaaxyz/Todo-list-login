<?php
require_once 'config.php';

try {
    $result = $pdo->query("SHOW TABLES LIKE 'users'");
    $users_table_exists = $result->rowCount() > 0;

    $result = $pdo->query("SHOW TABLES LIKE 'todos'");
    $todos_table_exists = $result->rowCount() > 0;

    if ($users_table_exists && $todos_table_exists) {
        echo "Database is properly initialized! Both users and todos tables exist.";
    } else {
        echo "Database tables do not exist yet. Please run init_db.php first.";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>