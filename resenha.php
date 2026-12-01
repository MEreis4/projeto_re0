<?php
    include('protect.php');

    $resenha = [
        'titulo' => isset($_GET['titulo']) ? $_GET['titulo'] : 'Resenha',
        'icone' => isset($_GET['icone']) ? $_GET['icone'] : '🔥',
        'data' => isset($_GET['data']) ? $_GET['data'] : 'Sem data',
        'hora' => isset($_GET['hora']) ? $_GET['hora'] : 'Sem horário',
        'local' => isset($_GET['local']) ? $_GET['local'] : 'Sem local',
        'tipo' => isset($_GET['tipo']) ? $_GET['tipo'] : 'Evento',
        'descricao' => isset($_GET['descricao']) ? $_GET['descricao'] : 'Detalhes da resenha em breve.',
        'convite' => isset($_GET['convite']) ? $_GET['convite'] : 'Convide seus amigos para o rolê.'
    ];

    function escaparValor($valor) {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escaparValor($resenha['titulo']) ?></title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/resenha.css">
</head>
<body>
    <main class="page-resenha">
        <header class="header-resenha">
            <a href="home.php" class="voltar">← Voltar</a>
            <span class="status">Detalhes</span>
        </header>

        <article class="detalhe-card">
            <div class="detalhe-capa"><?= escaparValor($resenha['icone']) ?></div>

            <div class="detalhe-conteudo">
                <span class="detalhe-label">Resenha</span>
                <h1><?= escaparValor($resenha['titulo']) ?></h1>

                <div class="detalhe-infos">
                    <div><span>Tipo</span><strong><?= escaparValor($resenha['tipo']) ?></strong></div>
                    <div><span>Data</span><strong><?= escaparValor($resenha['data']) ?></strong></div>
                    <div><span>Hora</span><strong><?= escaparValor($resenha['hora']) ?></strong></div>
                    <div><span>Local</span><strong><?= escaparValor($resenha['local']) ?></strong></div>
                </div>

                <section>
                    <span class="detalhe-label">Descrição</span>
                    <p><?= escaparValor($resenha['descricao']) ?></p>
                </section>

                <section class="convite">
                    <span class="detalhe-label">Convite</span>
                    <p><?= escaparValor($resenha['convite']) ?></p>
                </section>
            </div>
        </article>
    </main>
</body>
</html>
