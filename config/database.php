
<?php

$databasePath = __DIR__ . '/../database/orasnes.sqlite';

// Cria a pasta caso não exista
if (!is_dir(dirname($databasePath))) {
    mkdir(dirname($databasePath), 0775, true);
}

try {

    $pdo = new PDO('sqlite:' . $databasePath);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Erro ao conectar ao banco de dados: " . $e->getMessage());

}
