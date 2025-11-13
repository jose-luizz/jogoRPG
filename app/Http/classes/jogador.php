<?php 

namespace App\Http\Classes;
use App\Http\Classes\Personagem;

class Jogador extends Personagem {
    private int $experiencia;
    public int $nivel;
    private array $pocoes = [];      // AGREGAÇÃO
    private ?arma $arma = null;      // COMPOSIÇÃO
    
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

