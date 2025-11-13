<?php 

namespace App\Http\Classes;
use App\Http\Classes\Item;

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