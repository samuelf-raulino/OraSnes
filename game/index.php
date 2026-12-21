
<?php

require_once __DIR__ . '/../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('Jogo não encontrado.');
}

$stmt = $pdo->prepare("SELECT * FROM jogos WHERE id = ?");
$stmt->execute([$id]);

$jogo = $stmt->fetch();

if (!$jogo) {
    exit('Jogo não encontrado.');
}

$nome = $jogo['nome'];
$descricao = $jogo['descricao'];
$romUrl = '../games/' . basename($jogo['slug'] ?? '');

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>OraSnes - <?php echo htmlspecialchars($nome); ?></title>

    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <div class="site-container">

        <header>

            <div class="logo">
                <h1>Ora<span>Snes</span></h1>
                <p>Super Nintendo Entertainment System</p>
            </div>

            <nav>
                <a href="../index.php">INÍCIO</a>
                <a href="../index.php#games">JOGOS</a>
                <a href="#">SOBRE</a>
                <a href="#">CONTATO</a>
            </nav>

        </header>

        <main>

            <section class="welcome">

                <div>
                    <h2><?php echo htmlspecialchars($nome); ?></h2>

                    <p>
                        <?php echo htmlspecialchars($descricao); ?>
                    </p>

                    <a href="../index.php" class="main-button">
                        VOLTAR À BIBLIOTECA
                    </a>
                </div>

            </section>

            <section class="emulator-section">

                <div class="section-title">
                    <h2>▸ Emulador Super Nintendo</h2>
                    <span>JOGAR ONLINE</span>
                </div>

                <div class="emulator-panel">

                    <div class="emulator-header">
                        <span>
                            <?php echo htmlspecialchars(strtoupper($nome)); ?> - SNES
                        </span>

                        <span>ORA SNES PLAYER</span>
                    </div>

                    <div class="emulator-container">
                        <div id="game"></div>
                    </div>

                    <div class="emulator-footer">
                        <p>Emulação via EmulatorJS</p>
                        <p>Utilize seu teclado ou controle para jogar.</p>
                    </div>

                </div>

            </section>

            <section class="game-description">

                <div class="section-title">
                    <h2>▸ Sobre o jogo</h2>
                </div>

                <div class="description-content">

                    <h3><?php echo htmlspecialchars($nome); ?></h3>

                    <p>
                        <?php echo htmlspecialchars($descricao); ?>
                    </p>

                </div>

            </section>

        </main>

        <footer>
            <p>OraSnes - Super Nintendo Entertainment System</p>
            <p>Todos os direitos dos jogos pertencem aos seus respectivos proprietários.</p>
        </footer>

    </div>

    <script>
        EJS_player = "#game";
        EJS_core = "snes";
        EJS_gameUrl = <?php echo json_encode($romUrl); ?>;
        EJS_pathtodata = "https://cdn.emulatorjs.org/stable/data/";
    </script>

    <script src="https://cdn.emulatorjs.org/stable/data/loader.js"></script>

</body>
</html>
