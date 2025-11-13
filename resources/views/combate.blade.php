{{-- resources/views/combate.blade.php --}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Combate - A Lenda de Orion</title>

    {{-- Estilos simples e temáticos --}}
    <style>
        body {
            font-family: 'Trebuchet MS', sans-serif;
            background-color: #121212;
            color: #f0f0f0;
            text-align: center;
            padding: 40px;
        }

        h1 {
            color: #00ff99;
            text-shadow: 0 0 10px #00ff99;
        }

        .caixa {
            background: #1e1e1e;
            border: 2px solid #00ff99;
            border-radius: 10px;
            padding: 25px;
            width: 60%;
            margin: 0 auto;
            box-shadow: 0 0 20px rgba(0, 255, 153, 0.4);
        }

        .info {
            display: flex;
            flex-wrap: wrap; /* Permite quebrar linha se não couber horizontalmente */
            justify-content: center; /* Centraliza os blocos horizontalmente */
            gap: 15px; /* Espaço entre os blocos */
            margin: 20px 0;
            font-size: 18px;
        }

        .info p {
            background-color: #222; /* Fundo escuro para destacar */
            border: 1px solid #00ff99; /* Borda verde neon */
            border-radius: 8px;
            padding: 15px 20px;
            width: 200px; /* largura fixa para cada bloco */
            box-shadow: 0 0 10px rgba(0, 255, 153, 0.4);
            text-align: left;
        }


        .highlight {
            color: #ffcc00;
            font-weight: bold;
        }

        footer {
            margin-top: 40px;
            color: #888;
            font-size: 14px;
        }

        .btn-voltar {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 20px;
            background: #00ff99;
            color: #000;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-voltar:hover {
            background: #00e68a;
        }

    </style>
</head>
<body>

    <h1>⚔️ Resultado do Combate ⚔️</h1>

    <div class="caixa">
        <div class="info">
            <p><strong>Herói:</strong> <span class="highlight">{{ $heroi_nome }}</span></p>
            <p><strong>Dano causado:</strong> {{ $dano_causado }}</p>
            <p><strong>Vida restante do orc:</strong> {{ $orc_vida }}</p>
            <p><strong>Item dropado:</strong> {{ $item_dropado->nome ?? 'Nenhum item' }}</p>
        </div>

        @if($orc_vida <= 0)
            <p style="color: #00ff99; font-size:20px;">🏆 Vitória! O inimigo foi derrotado!</p>
        @else
            <p style="color:#ff5555; font-size:20px;">⚠️ O orc ainda está vivo! Prepare-se para outro ataque!</p>
        @endif

        <a href="{{ route('combate') }}" class="btn-voltar">🔁 Simular novamente</a>
    </div>

    <footer>
        <p>Desenvolvido em PHP Laravel • A Lenda de Orion</p>
    </footer>

</body>
</html>
