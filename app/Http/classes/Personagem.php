<?php 

namespace App\Http\Classes;
use App\Http\Classes;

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
