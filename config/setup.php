
<?php

require_once __DIR__ . '/database.php';

// Criar tabela
$sql = "
CREATE TABLE IF NOT EXISTS jogos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    descricao TEXT NOT NULL,
    imagem TEXT,
    slug TEXT NOT NULL UNIQUE
)
";

$pdo->exec($sql);

// Inserir jogos iniciais
$jogos = [
    [
        'Donkey Kong Country',
        'Explore a vibrante ilha tropical em uma aventura de plataforma, enfrentando inimigos e recuperando o tesouro roubado dos Kongs.',
        'https://upload.wikimedia.org/wikipedia/pt/8/83/Donkey_Kong_Country_capa.png',
        'dkc1'
    ],
    [
        'Donkey Kong Country 2',
        'Aventure-se por uma jornada repleta de desafios, cavernas e perigos para enfrentar o maligno King K. Rool.',
        'https://upload.wikimedia.org/wikipedia/pt/0/00/Donkey_Kong_Country_2_capa.png',
        'dkc2'
    ],
    [
        'Donkey Kong Country 3',
        'Acompanhe Dixie e Kiddy Kong em uma aventura por terras desconhecidas para resgatar seus amigos.',
        'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROR2YAnLu0WjHgKfKMJ7YNglGBRRGVVHU1h8sKWxRlvg&s=10',
        'dkc3'
    ]
];

$stmt = $pdo->prepare("
    INSERT OR IGNORE INTO jogos (nome, descricao, imagem, slug)
    VALUES (?, ?, ?, ?)
");

foreach ($jogos as $jogo) {
    $stmt->execute($jogo);
}

echo "Banco de dados configurado com sucesso!";
