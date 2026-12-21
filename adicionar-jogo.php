
<?php
require_once __DIR__ . '/config/database.php';

$mensagem = '';

$diretorioGames = __DIR__ . '/games/';

// Garante que a pasta games exista
if (!is_dir($diretorioGames)) {
    mkdir($diretorioGames, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $imagem = trim($_POST['imagem'] ?? '');

    if ($nome && $descricao && isset($_FILES['rom'])) {

        $rom = $_FILES['rom'];

        if ($rom['error'] !== UPLOAD_ERR_OK) {

            $mensagem = 'Erro ao enviar o arquivo.';

        } else {

            $extensao = strtolower(pathinfo($rom['name'], PATHINFO_EXTENSION));

            if (!in_array($extensao, ['smc', 'sfc'], true)) {

                $mensagem = 'Selecione um arquivo .smc ou .sfc.';

            } else {

                $arquivo = basename($rom['name']);
                $caminhoArquivo = $diretorioGames . $arquivo;

                if (file_exists($caminhoArquivo)) {

                    $mensagem = 'Já existe um arquivo com esse nome na pasta games/.';

                } else {

                    try {

                        if (move_uploaded_file($rom['tmp_name'], $caminhoArquivo)) {

                            $stmt = $pdo->prepare("
                                INSERT INTO jogos (nome, descricao, imagem, slug)
                                VALUES (:nome, :descricao, :imagem, :slug)
                            ");

                            $stmt->execute([
                                ':nome' => $nome,
                                ':descricao' => $descricao,
                                ':imagem' => $imagem,
                                ':slug' => $arquivo
                            ]);

                            $mensagem = 'Jogo cadastrado e ROM enviada com sucesso!';

                        } else {

                            $mensagem = 'Não foi possível salvar o arquivo na pasta games/.';

                        }

                    } catch (PDOException $e) {

                        if (file_exists($caminhoArquivo)) {
                            unlink($caminhoArquivo);
                        }

                        $mensagem = 'Erro ao cadastrar jogo. Verifique se o slug já existe.';

                    }

                }

            }

        }

    } else {

        $mensagem = 'Preencha os campos obrigatórios e selecione uma ROM.';

    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar jogo - OraSnes</title>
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
            <a href="./index.php#games">JOGOS</a>
        </nav>
    </header>

    <main>

        <section class="welcome">
            <div>
                <h2>Adicionar novo jogo</h2>
                <p>Cadastre um novo clássico na biblioteca OraSnes.</p>
            </div>
        </section>

        <section class="add-game">

            <h2>▸ Cadastro de jogo</h2>

            <?php if ($mensagem): ?>
                <p><?php echo htmlspecialchars($mensagem); ?></p>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <label>Nome do jogo</label>
                <input type="text" name="nome" required>

                <label>Descrição</label>
                <textarea name="descricao" required></textarea>

                <label>URL da imagem da capa</label>
                <input type="url" name="imagem">

                <label>Arquivo ROM (.smc ou .sfc)</label>
                <input
                    type="file"
                    name="rom"
                    accept=".smc,.sfc"
                    required
                >

                <button type="submit">CADASTRAR JOGO</button>

            </form>

        </section>

    </main>

    <footer>
        <p>OraSnes - Super Nintendo Entertainment System</p>
    </footer>

</div>

</body>
</html>
