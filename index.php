
<?php

require_once __DIR__ . '/config/database.php';

// Busca os jogos em ordem alfabética
$stmt = $pdo->query("SELECT * FROM jogos ORDER BY nome COLLATE NOCASE ASC");

$jogos = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OraSnes - Super Nintendo</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>

    <div class="site-container">

        <header>
            <div class="logo">
                <h1>Ora<span>Snes</span></h1>
                <p>Super Nintendo Entertainment System</p>
            </div>

            <nav>
                <a href="./index.php">INÍCIO</a>
                <a href="#games">JOGOS</a>
                <a href="#">SOBRE</a>
                <a href="#">CONTATO</a>
            </nav>
        </header>

        <main>

            <section class="welcome">
                <div>
                    <h2>Bem-vindo ao OraSnes!</h2>

                    <p>
                        Reviva os clássicos do Super Nintendo.
                        Uma coleção de aventuras inesquecíveis.
                    </p>

                    <a href="#games" class="main-button">
                        EXPLORAR JOGOS
                    </a>
                </div>
            </section>

            <section class="games-section" id="games">

                <div class="section-title">
                    <h2>▸ Biblioteca de Jogos</h2>
                    <span>SUPER NINTENDO</span>
                </div>

                <div class="games-grid">

                    <?php foreach ($jogos as $jogo): ?>

                        <a href="./game?id=<?php echo (int) $jogo['id']; ?>"
                            class="game-link">

                            <div class="game-card">

                                <img
                                    src="<?php echo htmlspecialchars($jogo['imagem']); ?>"
                                    alt="<?php echo htmlspecialchars($jogo['nome']); ?>">

                                <div class="game-info">

                                    <h3>
                                        <?php echo htmlspecialchars($jogo['nome']); ?>
                                    </h3>

                                    <p>
                                        <?php echo htmlspecialchars($jogo['descricao']); ?>
                                    </p>

                                    <span>JOGAR AGORA →</span>

                                </div>

                            </div>

                        </a>

                    <?php endforeach; ?>

                </div>

            </section>

        </main>

        <footer>
            <p>OraSnes - Super Nintendo Entertainment System</p>
            <p>Todos os direitos dos jogos pertencem aos seus respectivos proprietários.</p>
        </footer>

    </div>

</body>
</html>
