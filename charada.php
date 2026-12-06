<?php
session_start();

$resposta_certa = 'Destruidor007!!';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resposta = trim($_POST['resposta'] ?? '');
    if ($resposta === $resposta_certa) {
        $_SESSION['acesso'] = true;
        $_SESSION['authenticated'] = true;
        header('Location: index.html');
        exit;
    } else {
        $erro = true;
    }
}

if (!empty($_SESSION['acesso'])) {
    header('Location: index.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🕵️ Acesso Restrito — Dossiê Secreto</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: #0a0a0f;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Courier New', monospace;
            overflow: hidden;
        }

        .matrix-bg {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            pointer-events: none;
            z-index: 0;
            opacity: 0.07;
        }

        .container {
            position: relative;
            z-index: 1;
            background: rgba(0,20,0,0.85);
            border: 1px solid #00ff4120;
            border-radius: 4px;
            padding: 3rem;
            max-width: 560px;
            width: 90%;
            box-shadow: 0 0 60px rgba(0,255,65,0.08), 0 0 120px rgba(0,255,65,0.04);
        }

        .terminal-bar {
            display: flex;
            gap: 8px;
            margin-bottom: 2rem;
            align-items: center;
        }
        .dot { width: 12px; height: 12px; border-radius: 50%; }
        .dot.red { background: #ff5f57; }
        .dot.yellow { background: #ffbd2e; }
        .dot.green { background: #28c840; }
        .terminal-title {
            margin-left: auto;
            margin-right: auto;
            color: #00ff4180;
            font-size: 0.75rem;
            letter-spacing: 2px;
        }

        .header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .classified {
            display: inline-block;
            background: #ff0000;
            color: white;
            font-size: 0.65rem;
            font-weight: 900;
            letter-spacing: 4px;
            padding: 4px 12px;
            margin-bottom: 1.5rem;
            transform: rotate(-1deg);
        }

        h1 {
            color: #00ff41;
            font-size: 1.1rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
            text-shadow: 0 0 20px rgba(0,255,65,0.5);
        }

        .subtitle {
            color: #00ff4160;
            font-size: 0.75rem;
            letter-spacing: 1px;
        }

        .riddle-box {
            background: rgba(0,255,65,0.03);
            border: 1px solid #00ff4120;
            border-left: 3px solid #00ff41;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border-radius: 2px;
        }

        .riddle-label {
            color: #00ff4180;
            font-size: 0.65rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .riddle-text {
            color: #ccffdd;
            font-size: 0.9rem;
            line-height: 1.8;
        }

        .riddle-text .highlight {
            color: #00ff41;
            font-weight: bold;
        }

        .hint-box {
            background: rgba(255,189,46,0.05);
            border: 1px solid rgba(255,189,46,0.2);
            border-radius: 2px;
            padding: 0.8rem 1rem;
            margin-bottom: 1.5rem;
            color: #ffbd2e90;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        .hint-box span { color: #ffbd2e; }

        form { display: flex; flex-direction: column; gap: 1rem; }

        input[type="text"] {
            background: rgba(0,255,65,0.03);
            border: 1px solid #00ff4130;
            border-radius: 2px;
            padding: 0.9rem 1rem;
            color: #00ff41;
            font-family: 'Courier New', monospace;
            font-size: 0.95rem;
            letter-spacing: 1px;
            transition: all 0.3s;
            outline: none;
        }

        input[type="text"]:focus {
            border-color: #00ff4170;
            box-shadow: 0 0 15px rgba(0,255,65,0.1);
        }

        input[type="text"]::placeholder { color: #00ff4130; }

        button {
            background: #00ff4110;
            border: 1px solid #00ff4140;
            color: #00ff41;
            font-family: 'Courier New', monospace;
            font-size: 0.85rem;
            font-weight: bold;
            letter-spacing: 3px;
            text-transform: uppercase;
            padding: 0.9rem;
            border-radius: 2px;
            cursor: pointer;
            transition: all 0.3s;
        }

        button:hover {
            background: #00ff4120;
            border-color: #00ff4170;
            box-shadow: 0 0 20px rgba(0,255,65,0.1);
        }

        .error {
            background: rgba(255,0,0,0.08);
            border: 1px solid rgba(255,0,0,0.3);
            border-left: 3px solid #ff0000;
            color: #ff6b6b;
            padding: 0.8rem 1rem;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            animation: shake 0.4s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-6px); }
            75% { transform: translateX(6px); }
        }

        .footer-text {
            text-align: center;
            margin-top: 2rem;
            color: #00ff4130;
            font-size: 0.65rem;
            letter-spacing: 2px;
        }

        canvas { display: block; }
    </style>
</head>
<body>
    <canvas class="matrix-bg" id="matrix"></canvas>
    <div class="container">
        <div class="terminal-bar">
            <div class="dot red"></div>
            <div class="dot yellow"></div>
            <div class="dot green"></div>
            <span class="terminal-title">SISTEMA SECRETO v2.0 — ACESSO RESTRITO</span>
        </div>

        <div class="header">
            <div class="classified">TOP SECRET</div>
            <h1>🕵️ Dossiê Classificado</h1>
            <p class="subtitle">ARQUIVO: DANILO_SOARES_2026.pdf — DECRIPTAÇÃO NECESSÁRIA</p>
        </div>

        <div class="riddle-box">
            <div class="riddle-label">// Protocolo de Autenticação //</div>
            <div class="riddle-text">
                Você criou um app que cobra as pessoas até pagarem a conta.<br>
                Ele fala palavrão. Ele nunca te deixa esquecer.<br>
                Você o chamou de <span class="highlight">Finâncio</span>.<br><br>
                Mas antes de qualquer produto,<br>
                antes de qualquer linha de código...<br>
                tem uma coisa que você usa em <em>tudo</em>.<br><br>
                Aquela senha que <span class="highlight">destrói barreiras</span>,<br>
                segue o <span class="highlight">agente duplo-zero</span>,<br>
                e grita <span class="highlight">duas vezes</span> no fim.<br><br>
                <strong>Qual é ela?</strong>
            </div>
        </div>

        <div class="hint-box">
            <span>DICA:</span> É a mesma de sempre. A que você usa em tudo. Sim, essa.
        </div>

        <?php if (!empty($erro)): ?>
        <div class="error">⛔ ACESSO NEGADO — Credencial inválida. Tente novamente, agente.</div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="text" name="resposta" placeholder="Digite a senha de acesso..." required autocomplete="off" autofocus>
            <button type="submit">▶ DECRIPTOGRAFAR DOSSIÊ</button>
        </form>

        <div class="footer-text">SISTEMA LUMEN v2.0 — © 2026 — CLASSIFICADO</div>
    </div>

    <script>
        const canvas = document.getElementById('matrix');
        const ctx = canvas.getContext('2d');
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
        const chars = '01アイウエオカキクケコDESTRUIDOR007!!DANILO';
        const fontSize = 14;
        const cols = Math.floor(canvas.width / fontSize);
        const drops = Array(cols).fill(1);
        function draw() {
            ctx.fillStyle = 'rgba(0,0,0,0.05)';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = '#00ff41';
            ctx.font = fontSize + 'px Courier New';
            drops.forEach((y, i) => {
                const char = chars[Math.floor(Math.random() * chars.length)];
                ctx.fillText(char, i * fontSize, y * fontSize);
                if (y * fontSize > canvas.height && Math.random() > 0.975) drops[i] = 0;
                drops[i]++;
            });
        }
        setInterval(draw, 50);
    </script>
</body>
</html>
