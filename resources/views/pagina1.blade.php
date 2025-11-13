<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>A Lenda de Orion - Simulação</title>
  <style>
    :root{
      --bg:#0f1724;
      --card:#071029;
      --accent:#60a5fa;
      --muted:#94a3b8;
      --text:#e6eef8;
    }
    body{
      margin:0;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: linear-gradient(180deg, #071428 0%, #071029 100%);
      color:var(--text);
      display:flex;
      min-height:100vh;
      align-items:center;
      justify-content:center;
      padding:24px;
    }
    .wrap{
      width:100%;
      max-width:980px;
      background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border-radius:12px;
      box-shadow: 0 8px 30px rgba(2,6,23,0.7);
      padding:20px;
      border:1px solid rgba(255,255,255,0.03);
    }
    header{
      display:flex;
      gap:16px;
      align-items:center;
      margin-bottom:12px;
    }
    header h1{
      margin:0;
      font-size:20px;
      letter-spacing:0.2px;
    }
    .controls{
      margin-bottom:12px;
      display:flex;
      gap:10px;
      align-items:center;
      flex-wrap:wrap;
    }
    .btn{
      background:var(--accent);
      color:#04263b;
      padding:8px 12px;
      border-radius:8px;
      border:none;
      cursor:pointer;
      font-weight:600;
    }
    .btn:active{ transform: translateY(1px); }
    .output{
      background:#021124;
      border-radius:8px;
      padding:18px;
      font-family: "Courier New", monospace;
      font-size:13px;
      color:var(--text);
      line-height:1.45;
      white-space:pre-wrap;
      max-height:70vh;
      overflow:auto;
      border:1px solid rgba(255,255,255,0.02);
    }
    .small{ color:var(--muted); font-size:12px; }
    .note{ margin-top:10px; color:var(--muted); font-size:13px; }
  </style>
</head>
<body>
  <div class="wrap">
    <header>
      <div>
        <h1>🎮 A Lenda de Orion - RPG (Simulação)</h1>
        <div class="small">Boa sorte!</div>
      </div>
    </header>

    <div class="controls">
      <form method="get" action="pagina2" style="margin:0; padding:0;">
        <button class="btn" type="submit">▶ Rodar simulação</button>
      </form>
      <div class="note">
        Dica: cada recarregada gera resultados levemente diferentes (itens soltos pelo monstro usam rand()).
      </div>
    </div>

    <div class="output">
      <?php
    if (isset($_GET['run'])) {
      include 'jogo.php';
    } else {
      echo "Nas terras esquecidas de Orion, antigas forças despertam das sombras, Heróis e monstros se erguem em busca de poder, glória — e sobrevivência. 
           O destino do reino será decidido em combate.
          🌌 Escolha seu herói... e que a lenda comece!";
    }
   ?>
    </div>
  </div>
</body>
</html>
