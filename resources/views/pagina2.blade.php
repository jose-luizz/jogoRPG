<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>A Lenda de Orion</title>
  <style>
    :root {
      --bg: #0a0f1f;
      --accent: #60a5fa;
      --text: #e6eef8;
      --muted: #94a3b8;
    }

    body {
      margin: 0;
      font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
      background: radial-gradient(circle at 50% 20%, #0d1b3d, #040712 80%);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      overflow: hidden;
    }

    h1 {
      font-size: 2rem;
      margin-bottom: 1rem;
      color: var(--accent);
      text-shadow: 0 0 15px rgba(96,165,250,0.4);
      letter-spacing: 1px;
    }

    form {
      margin: 0;
    }

    .btn {
      background: linear-gradient(90deg, #2563eb, #3b82f6);
      color: white;
      border: none;
      padding: 20px 60px;
      font-size: 1.5rem;
      font-weight: bold;
      border-radius: 16px;
      cursor: pointer;
      transition: all 0.2s ease;
      box-shadow: 0 0 25px rgba(59,130,246,0.5);
    }

    .btn:hover {
      transform: scale(1.05);
      box-shadow: 0 0 40px rgba(96,165,250,0.8);
    }

    .btn:active {
      transform: scale(0.98);
    }

    .output {
      margin-top: 2rem;
      background: rgba(4, 10, 25, 0.8);
      border: 1px solid rgba(255,255,255,0.05);
      border-radius: 12px;
      padding: 20px;
      width: 90%;
      max-width: 600px;
      font-family: "Courier New", monospace;
      font-size: 14px;
      line-height: 1.5;
      color: var(--text);
      white-space: pre-wrap;
      text-align: left;
      box-shadow: inset 0 0 15px rgba(255,255,255,0.05);
      max-height: 70vh;
      overflow-y: auto;
    }

    footer {
      position: fixed;
      bottom: 10px;
      font-size: 12px;
      color: var(--muted);
    }

  </style>
</head>
<body>

  <h1>⚔️ A Lenda de Orion ⚔️</h1>

  <form method="get" action="combate">
    <button type="submit" name="rodar" class="btn">INICIAR BATALHA</button>
  </form>

  <div class="output">
          <?php
    if (isset($_GET['run'])) {
      include 'jogo.php';
    }
  
   ?>
  </div>

</body>
</html>
