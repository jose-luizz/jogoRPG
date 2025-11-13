<?php 

namespace App\Http\Classes;
use App\Http\Classes\item;

class Arma extends Item {
    private string $nome_arma;
    private int $dano;
    private string $tipo;
    
    public function __construct(string $nomeArma, int $dano, string $tipo, float $peso) {
        parent::__construct($nomeArma, $peso);
        $this->nome_arma = $nomeArma;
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
