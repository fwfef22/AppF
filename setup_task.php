<?php
try {
    $db = new PDO('sqlite:data.db');

    $sql = 'CREATE TABLE IF NOT EXISTS task (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT,
        description TEXT,
        status TEXT DEFAULT "new"
    )';

    $db->exec($sql);
    echo "Table 'task' created\n";

    $db->exec("INSERT INTO task (title, description, status) VALUES ('Zadanie 1', 'Pierwsze zadanie', 'new')");
    $db->exec("INSERT INTO task (title, description, status) VALUES ('Zadanie 2', 'Drugie zadanie', 'in progress')");
    echo "Test tasks added\n";

    $result = $db->query('SELECT COUNT(*) as count FROM task');
    $row = $result->fetch();
    echo "Tasks in database: " . $row['count'] . "\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}