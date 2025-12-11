<?php
echo "Tworzenie tabeli post...\n";

try {
    $db = new PDO('sqlite:data.db');
    echo "Połączono z bazą\n";

    $sql = 'CREATE TABLE IF NOT EXISTS post (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        subject TEXT,
        content TEXT
    )';

    $db->exec($sql);
    echo "Tabela post utworzona\n";

    $tables = $db->query("SELECT name FROM sqlite_master WHERE type='table'");
    echo "Tabele w bazie: ";
    foreach ($tables as $table) {
        echo $table['name'] . ' ';
    }
    echo "\n";

    $db->exec("INSERT INTO post (subject, content) VALUES ('Test od Anhelina', 'To jest mój pierwszy post')");
    echo "Dodano testowy post\n";

    $posts = $db->query('SELECT * FROM post');
    echo "Posty w bazie:\n";
    foreach ($posts as $post) {
        echo "ID: " . $post['id'] . ", Subject: " . $post['subject'] . "\n";
    }

} catch (Exception $e) {
    echo "Błąd: " . $e->getMessage() . "\n";
}