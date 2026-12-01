<?php
    include('protect.php');
    include('conexao.php');

    $mysqli->set_charset('utf8mb4');

    $mysqli->query("CREATE TABLE IF NOT EXISTS `resenha` (
        `Id` INT NOT NULL AUTO_INCREMENT,
        `Local` VARCHAR(255) NOT NULL,
        `Tipo` VARCHAR(100) NOT NULL,
        `Data` DATE NOT NULL,
        `Hora` TIME NOT NULL,
        PRIMARY KEY (`Id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $erro = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tipo = isset($_POST['tipo']) ? trim($_POST['tipo']) : 'Churrasco';
        $icone = isset($_POST['icone']) ? trim($_POST['icone']) : '🔥';
        $tipoPersonalizado = isset($_POST['tipo_personalizado']) ? trim($_POST['tipo_personalizado']) : '';

        if ($tipo === 'Personalizada') {
            $tipo = $tipoPersonalizado !== '' ? $tipoPersonalizado : 'Personalizada';
            $iconePersonalizado = isset($_POST['icone_personalizado']) ? trim($_POST['icone_personalizado']) : '';
            $icone = $iconePersonalizado !== '' ? $iconePersonalizado : '✨';
        }

        $resenha = [
            'titulo' => isset($_POST['titulo']) ? trim($_POST['titulo']) : '',
            'tipo' => $tipo,
            'icone' => $icone,
            'data' => isset($_POST['data']) ? trim($_POST['data']) : '',
            'hora' => isset($_POST['hora']) ? trim($_POST['hora']) : '',
            'local' => isset($_POST['local']) ? trim($_POST['local']) : '',
            'descricao' => isset($_POST['descricao']) ? trim($_POST['descricao']) : '',
            'convite' => 'Convide seus amigos para esta resenha.'
        ];

        if ($resenha['titulo'] === '' || $resenha['data'] === '' || $resenha['hora'] === '' || $resenha['local'] === '') {
            $erro = 'Preencha título, data, hora e local.';
        } else {
            $sql = "INSERT INTO `resenha` (`Local`, `Tipo`, `Data`, `Hora`) VALUES (?, ?, ?, ?)";
            $stmt = $mysqli->prepare($sql);

            if (!$stmt) {
                $erro = 'Não foi possível preparar o cadastro: ' . $mysqli->error;
            } else {
                $stmt->bind_param('ssss', $resenha['local'], $resenha['tipo'], $resenha['data'], $resenha['hora']);

                if (!$stmt->execute()) {
                    $erro = 'Não foi possível cadastrar a resenha: ' . $stmt->error;
                } else {
                    $resenha['id'] = $stmt->insert_id;

                    if (!isset($_SESSION['resenhas_agendadas'])) {
                        $_SESSION['resenhas_agendadas'] = [];
                    }

                    $_SESSION['resenhas_agendadas'][] = $resenha;

                    $params = http_build_query($resenha);
                    header('Location: resenha.php?' . $params);
                    exit;
                }

                $stmt->close();
            }
        }
    }

    function h($valor) {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Resenha</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/home.css">
    <link rel="stylesheet" href="assets/css/nav.css">
</head>
<body>
    <div class="base">
        <form method="post">
            <div class="sub-secoes">
                <span class="subtitulo">Agendar</span>
                <h1>Que tipo de resenha?</h1>
                <?php if ($erro !== ''): ?>
                    <p style="color:#ff5a57;font-size:13px;"><?= h($erro) ?></p>
                <?php endif; ?>
            </div>

            <div class="sub-secoes">
                <ul class="tipo-resenha-list">
                    <li class="tipo-resenha active" data-tipo="Churrasco" data-icone="🔥">
                        <div class="tipo-resenha__icon">🔥</div>
                        <div class="tipo-resenha__meta"><h2>Churrasco</h2><span>Reunião casual</span></div>
                        <span class="tipo-resenha__check">✓</span>
                    </li>
                    <li class="tipo-resenha" data-tipo="Cinema" data-icone="🎬">
                        <div class="tipo-resenha__icon">🎬</div>
                        <div class="tipo-resenha__meta"><h2>Cinema</h2><span>Encontro com a turma</span></div>
                        <span class="tipo-resenha__check">✓</span>
                    </li>
                    <li class="tipo-resenha" data-tipo="Game Night" data-icone="🎮">
                        <div class="tipo-resenha__icon">🎮</div>
                        <div class="tipo-resenha__meta"><h2>Game Night</h2><span>Rolê de diversão</span></div>
                        <span class="tipo-resenha__check">✓</span>
                    </li>
                    <li class="tipo-resenha" data-tipo="Café" data-icone="☕">
                        <div class="tipo-resenha__icon">☕</div>
                        <div class="tipo-resenha__meta"><h2>Café</h2><span>Conversa tranquila</span></div>
                        <span class="tipo-resenha__check">✓</span>
                    </li>
                    <li class="tipo-resenha" data-tipo="Personalizada" data-icone="✨">
                        <div class="tipo-resenha__icon">✨</div>
                        <div class="tipo-resenha__meta"><h2>Personalizada</h2><span>Escolha seu próprio estilo</span></div>
                        <span class="tipo-resenha__check">✓</span>
                    </li>
                </ul>
                <input type="hidden" id="tipo" name="tipo" value="Churrasco">
                <input type="hidden" id="icone" name="icone" value="🔥">
            </div>

            <div class="sub-secoes">
                <div class="form-card">
                    <div class="field-group" id="personalizadaCampos" hidden>
                        <label for="tipo_personalizado">Nome da resenha personalizada</label>
                        <input id="tipo_personalizado" name="tipo_personalizado" type="text" placeholder="Ex.: Festa temática">

                        <label for="icone_personalizado">Ícone (emoji)</label>
                        <input id="icone_personalizado" name="icone_personalizado" type="text" maxlength="4" placeholder="Ex.: 🪩">
                    </div>

                    <div class="field-group">
                        <label for="titulo">Título</label>
                        <input id="titulo" name="titulo" type="text" required value="Churras do fim de semana">
                    </div>

                    <div class="field-group">
                        <label for="data">Data</label>
                        <input id="data" name="data" type="date" required value="2026-10-29">
                    </div>

                    <div class="field-group">
                        <label for="hora">Hora</label>
                        <input id="hora" name="hora" type="time" required value="18:00">
                    </div>

                    <div class="field-group">
                        <label for="local">Local</label>
                        <input id="local" name="local" type="text" required value="Casa do Rodrigo, SP">
                    </div>

                    <div class="field-group">
                        <label for="descricao">Descrição</label>
                        <textarea id="descricao" name="descricao">Churrasco com amigos, carne, gelo e música ao vivo.</textarea>
                    </div>

                    <button class="btn-primary" type="submit">Salvar resenha</button>
                </div>
            </div>
        </form>

        <nav class="navegacao">
            <a class="nav-item inicio" href="home.php">Inicio</a>
            <a class="nav-item nova active" href="agendar.php">Nova</a>
            <a class="nav-item amigos" href="amigos.php">Amigos</a>
        </nav>
    </div>

    <script>
        document.querySelectorAll('.tipo-resenha').forEach((item) => {
            item.addEventListener('click', () => {
                document.querySelectorAll('.tipo-resenha').forEach((opcao) => opcao.classList.remove('active'));
                item.classList.add('active');
                document.getElementById('tipo').value = item.dataset.tipo;
                document.getElementById('icone').value = item.dataset.icone;
                document.getElementById('personalizadaCampos').hidden = item.dataset.tipo !== 'Personalizada';
            });
        });
    </script>
</body>
</html>