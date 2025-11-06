<?php

// ==================== CLASSE BASE: ITEM ====================
class Item {
    private string $nome;
    private float $peso;
    
    public function __construct(string $nome, float $peso) {
        $this->nome = $nome;
        $this->peso = $peso;
    }
    
    public function usar(): void {
        echo "Usando o item: {$this->nome}\n";
    }
    
    public function getNome(): string {
        return $this->nome;
    }
    
    public function getPeso(): float {
        return $this->peso;
    }
}

// ==================== CLASSE: POÇÃO (HERDA DE ITEM) ====================
class Pocao extends Item {
    private int $cura;
    private string $efeito_secundario;
    private int $duracao_efeito;
    
    public function __construct(string $nome, float $peso, int $cura, string $efeito_secundario = "Nenhum", int $duracao_efeito = 0) {
        parent::__construct($nome, $peso);
        $this->cura = $cura;
        $this->efeito_secundario = $efeito_secundario;
        $this->duracao_efeito = $duracao_efeito;
    }
    
    public function curar(Personagem $alvo): void {
        $vidaAntes = $alvo->getVida();
        $alvo->curar($this->cura);
        echo "{$alvo->getNome()} usou {$this->getNome()} e recuperou {$this->cura} pontos de vida!\n";
        echo "Vida: {$vidaAntes} → {$alvo->getVida()}\n";
    }
    
    public function efeito_secundario(Personagem $alvo): void {
        if ($this->efeito_secundario !== "Nenhum") {
            echo "Efeito secundário ativado: {$this->efeito_secundario} por {$this->duracao_efeito} turnos!\n";
        }
    }
}

// ==================== CLASSE: ARMA (HERDA DE ITEM) ====================
class Arma extends Item {
    private string $nome_arma;
    private int $dano;
    private string $tipo;
    
    public function __construct(string $nome_arma, int $dano, string $tipo, float $peso) {
        parent::__construct($nome_arma, $peso);
        $this->nome_arma = $nome_arma;
        $this->dano = $dano;
        $this->tipo = $tipo;
    }
    
    public function atacar(): int {
        return $this->dano;
    }
    
    public function getDano(): int {
        return $this->dano;
    }
    
    public function getTipo(): string {
        return $this->tipo;
    }
}

// ==================== CLASSE BASE: PERSONAGEM ====================
class Personagem {
    private string $nome;
    private int $vida;
    protected int $forca;
    
    public function __construct(string $nome, int $vida, int $forca) {
        $this->nome = $nome;
        $this->vida = $vida;
        $this->forca = $forca;
    }
    
    public function atacar(): int {
        echo "{$this->nome} ataca com força de {$this->forca}!\n";
        return $this->forca;
    }
    
    public function receberDano(int $dano): void {
        $this->vida -= $dano;
        if ($this->vida < 0) {
            $this->vida = 0;
        }
        echo "{$this->nome} recebeu {$dano} de dano! Vida restante: {$this->vida}\n";
        
        if ($this->vida == 0) {
            echo "{$this->nome} foi derrotado!\n";
        }
    }
    
    public function curar(int $quantidade): void {
        $this->vida += $quantidade;
    }
    
    public function getNome(): string {
        return $this->nome;
    }
    
    public function getVida(): int {
        return $this->vida;
    }
    
    public function getForca(): int {
        return $this->forca;
    }
    
    public function estaVivo(): bool {
        return $this->vida > 0;
    }
}

// ==================== CLASSE: MONSTRO (HERDA DE PERSONAGEM) ====================
class Monstro extends Personagem {
    private string $tipo;
    private int $recompensaXP;
    
    public function __construct(string $nome, int $vida, int $forca, string $tipo, int $recompensaXP) {
        parent::__construct($nome, $vida, $forca);
        $this->tipo = $tipo;
        $this->recompensaXP = $recompensaXP;
    }
    
    public function soltarItem(): ?Item {
        $chance = rand(1, 100);
        
        if ($chance <= 30) {
            echo "{$this->getNome()} soltou uma Poção de Vida Menor!\n";
            return new Pocao("Poção de Vida Menor", 0.3, 20);
        } elseif ($chance <= 50) {
            echo "{$this->getNome()} soltou uma Adaga Enferrujada!\n";
            return new Arma("Adaga Enferrujada", 8, "Adaga", 0.5);
        }
        
        echo "{$this->getNome()} não soltou nenhum item.\n";
        return null;
    }
    
    public function getRecompensaXP(): int {
        return $this->recompensaXP;
    }
    
    public function getTipo(): string {
        return $this->tipo;
    }
}

// ==================== CLASSE: JOGADOR (HERDA DE PERSONAGEM) ====================
class Jogador extends Personagem {
    private int $experiencia;
    public int $nivel;
    private array $pocoes = [];      // AGREGAÇÃO
    private ?Arma $arma = null;      // COMPOSIÇÃO
    
    public function __construct(string $nome, int $vida, int $forca) {
        parent::__construct($nome, $vida, $forca);
        $this->experiencia = 0;
        $this->nivel = 1;
    }
    
    public function subirNivel(): void {
        $this->nivel++;
        $vidaAnterior = $this->getVida();
        $forcaAnterior = $this->forca;
        
        // Aumenta atributos ao subir de nível
        $this->curar(20);
        $this->forca += 5;
        
        echo "\n🎉 LEVEL UP! {$this->getNome()} subiu para o nível {$this->nivel}!\n";
        echo "Vida: {$vidaAnterior} → {$this->getVida()} (+20)\n";
        echo "Força: {$forcaAnterior} → {$this->forca} (+5)\n\n";
    }
    
    public function equiparItem(Arma $arma): void {
        // COMPOSIÇÃO
        if ($this->arma !== null) {
            echo "{$this->getNome()} desequipou {$this->arma->getNome()}\n";
        }
        $this->arma = $arma;
        echo "{$this->getNome()} equipou {$arma->getNome()} (Dano: {$arma->getDano()})!\n";
    }
    
    public function adicionarPocao(Pocao $pocao): void {
        // AGREGAÇÃO
        $this->pocoes[] = $pocao;
        echo "{$this->getNome()} adicionou {$pocao->getNome()} ao inventário.\n";
    }
    
    public function usarPocao(int $indice = 0): void {
        if (empty($this->pocoes)) {
            echo "Nenhuma poção no inventário!\n";
            return;
        }
        
        if (isset($this->pocoes[$indice])) {
            $pocao = $this->pocoes[$indice];
            $pocao->curar($this);
            $pocao->efeito_secundario($this);
            array_splice($this->pocoes, $indice, 1);
        }
    }
    
    public function atacar(): int {
        $danoBase = parent::atacar();
        $danoTotal = $danoBase;
        
        if ($this->arma !== null) {
            $danoTotal += $this->arma->atacar();
            echo "{$this->getNome()} usa {$this->arma->getNome()}! ";
        }
        
        echo "Dano total: {$danoTotal}\n";
        return $danoTotal;
    }
    
    public function ganharExperiencia(int $xp): void {
        $this->experiencia += $xp;
        echo "{$this->getNome()} ganhou {$xp} XP! (Total: {$this->experiencia} XP)\n";
        
        // Level up: a cada 100 XP sobe de nível
        $xpNecessario = $this->nivel * 100;
        if ($this->experiencia >= $xpNecessario) {
            $this->subirNivel();
        }
    }
    
    public function mostrarStatus(): void {
        echo "\n" . str_repeat("=", 50) . "\n";
        echo "STATUS DE {$this->getNome()}\n";
        echo str_repeat("=", 50) . "\n";
        echo "Nível: {$this->nivel}\n";
        echo "Vida: {$this->getVida()}\n";
        echo "Força: {$this->forca}\n";
        echo "Experiência: {$this->experiencia} XP\n";
        echo "Arma equipada: " . ($this->arma ? $this->arma->getNome() : "Nenhuma") . "\n";
        echo "Poções: " . count($this->pocoes) . "\n";
        echo str_repeat("=", 50) . "\n\n";
    }
}

// ==================== SIMULAÇÃO DO JOGO ====================
echo "\n";
echo "╔═══════════════════════════════════════════════╗\n";
echo "║      🎮 A LENDA DE ORION - RPG SYSTEM 🎮      ║\n";
echo "╚═══════════════════════════════════════════════╝\n\n";

// Criando o jogador
$jogador = new Jogador("Orion", 100, 15);
$jogador->mostrarStatus();

// COMPOSIÇÃO
echo "📦 Equipando arma inicial...\n";
$espada = new Arma("Espada de Ferro", 25, "Espada", 2.5);
$jogador->equiparItem($espada);
echo "\n";

// AGREGAÇÃO
echo "🧪 Coletando poções...\n";
$pocao1 = new Pocao("Poção de Vida", 0.5, 30);
$pocao2 = new Pocao("Poção Energética", 0.4, 20, "Velocidade +50%", 5);
$jogador->adicionarPocao($pocao1);
$jogador->adicionarPocao($pocao2);
echo "\n";

// Criando monstros
echo "⚔️  BATALHA 1: Goblin Guerreiro\n";
echo str_repeat("-", 50) . "\n";
$goblin = new Monstro("Goblin Guerreiro", 50, 10, "Goblin", 50);

// Combate
while ($jogador->estaVivo() && $goblin->estaVivo()) {
    // Jogador ataca
    $dano = $jogador->atacar();
    $goblin->receberDano($dano);
    
    if (!$goblin->estaVivo()) break;
    
    // Monstro ataca
    $dano = $goblin->atacar();
    $jogador->receberDano($dano);
    echo "\n";
}

if (!$goblin->estaVivo()) {
    echo "\n🏆 VITÓRIA!\n";
    $jogador->ganharExperiencia($goblin->getRecompensaXP());
    $item = $goblin->soltarItem();
    if ($item instanceof Pocao) {
        $jogador->adicionarPocao($item);
    }
}

echo "\n💊 Usando poção para recuperar vida...\n";
$jogador->usarPocao(0);

$jogador->mostrarStatus();

// Segunda batalha
echo "\n⚔️  BATALHA 2: Orc Selvagem\n";
echo str_repeat("-", 50) . "\n";
$orc = new Monstro("Orc Selvagem", 80, 18, "Orc", 80);

while ($jogador->estaVivo() && $orc->estaVivo()) {
    $dano = $jogador->atacar();
    $orc->receberDano($dano);
    
    if (!$orc->estaVivo()) break;
    
    $dano = $orc->atacar();
    $jogador->receberDano($dano);
    echo "\n";
}

if (!$orc->estaVivo()) {
    echo "\n🏆 VITÓRIA ÉPICA!\n";
    $jogador->ganharExperiencia($orc->getRecompensaXP());
    $item = $orc->soltarItem();
}

$jogador->mostrarStatus();

echo "\n";
echo "╔═══════════════════════════════════════════════╗\n";
echo "║           🎮 FIM DA SIMULAÇÃO 🎮              ║\n";
echo "╚═══════════════════════════════════════════════╝\n";

?>