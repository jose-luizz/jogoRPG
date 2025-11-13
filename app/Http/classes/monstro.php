<?php 

namespace App\Http\Classes;
use App\Http\Classes\Personagem;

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