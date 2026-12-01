<?php 
    include('protect.php');
    include('conexao.php');

    date_default_timezone_set('America/Sao_Paulo');
    $mysqli->set_charset('utf8mb4');

    $resenhasAgendadas = [];
    $icones = [
        'Churrasco' => '🔥',
        'Cinema' => '🎬',
        'Game Night' => '🎮',
        'Café' => '☕'
    ];

    $resultado = $mysqli->query("SELECT `Id`, `Local`, `Tipo`, `Data`, `Hora` FROM `resenha` ORDER BY `Id` DESC");

    if ($resultado) {
        while ($linha = $resultado->fetch_assoc()) {
            $tipo = $linha['Tipo'];
            $icone = isset($icones[$tipo]) ? $icones[$tipo] : '✨';

            $resenhasAgendadas[] = [
                'id' => $linha['Id'],
                'titulo' => $tipo,
                'tipo' => $tipo,
                'icone' => $icone,
                'data' => $linha['Data'],
                'hora' => $linha['Hora'],
                'local' => $linha['Local'],
                'descricao' => 'Resenha agendada para ' . $linha['Local'] . '.',
                'convite' => 'Convide seus amigos para esta resenha.'
            ];
        }
        $resultado->free();
    }

    function hHome($valor) {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }

    function formatarDataResenha($data) {
        $data = substr((string) $data, 0, 10);
        $objeto = DateTime::createFromFormat('Y-m-d', $data);
        return $objeto ? $objeto->format('d/m/Y') : $data;
    }

    function formatarHoraResenha($hora) {
        return substr((string) $hora, 0, 5);
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/home.css">
    <link rel="stylesheet" href="assets/css/nav.css">
</head>
<body>
    <div class="base">
        <div class="sub-secoes">
            <span class="subtitulo">Bem vindo, <?php echo hHome($_SESSION['nome']); ?> 👋</span>
            <h1>Suas Resenhas</h1>
            <a class="perfil-link" href="usuario.php">Ver perfil</a>
        </div>

        <div class="sub-secoes">
            <span class="subtitulo">Próximas</span>
            <ul class="lista-card">
                <?php foreach (array_reverse($resenhasAgendadas) as $agendada): ?>
                    <?php
                        $titulo = hHome($agendada['titulo']);
                        $tipo = hHome($agendada['tipo']);
                        $icone = hHome($agendada['icone']);
                        $data = hHome(formatarDataResenha($agendada['data']));
                        $hora = hHome(formatarHoraResenha($agendada['hora']));
                        $local = hHome($agendada['local']);
                        $descricao = hHome($agendada['descricao']);
                        $convite = hHome($agendada['convite']);
                        $link = 'resenha.php?' . http_build_query($agendada);
                    ?>
                    <li class="card-base">
                        <a class="card-link" href="<?= hHome($link) ?>">
                            <div class="card-esq"><?= $icone ?></div>
                            <section class="card-dir">
                                <span class="card-title"><?= $titulo ?></span>
                                <span class="card-text data"><?= $data ?></span>
                                <span class="card-text hora"><?= $hora ?></span>
                                <span class="card-text local"><?= $local ?></span>
                            </section>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="sub-secoes">
            <span class="subtitulo">Histórico</span>
            <ul class="lista-card">
                <li class="card-base historico">
                    <a class="card-link" href="resenha.php?titulo=Noite%20de%20burger&icone=%F0%9F%8D%94&data=12%20out%202026&hora=19%3A45&local=Boca%20do%20Rua%2C%20BH&tipo=Lanche&descricao=Encontro%20entre%20amigos%20para%20comer%20burgers%2C%20conversar%20e%20curtir%20a%20noite.&convite=Veja%20as%20informacoes%20dessa%20resenha%20passada%20e%20lembre%20os%20momentos%20com%20a%20turma.">
                        <div class="card-esq">🍔</div>
                        <section class="card-dir">
                            <span class="card-title">Noite de burger</span>
                            <span class="card-text data">12 out 2026</span>
                            <span class="card-text hora">19:45</span>
                            <span class="card-text local">Boca do Rua, BH</span>
                        </section>
                    </a>
                </li>
            </ul>
        </div>

        <a class="perfil-link" href="logout.php">Fazer logout?</a>

        <nav class="navegacao">
            <a class="nav-item inicio active" href="home.php">Inicio</a>
            <a class="nav-item nova" href="agendar.php">Nova</a>
            <a class="nav-item amigos" href="amigos.php">Amigos</a>
        </nav>
    </div>
</body>
</html>