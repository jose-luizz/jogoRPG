<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
// IMPORTAÇÃO ESSENCIAL
use App\Http\Classes\jogador;
use App\Http\Classes\arma;
use App\Http\Classes\monstro;

class RPGcontroller extends Controller {

    public function simularCombate(): View {

        $heroi = new Jogador('Gandalf', 200, 30);
        $cajado = new Arma('Cajado Mágico', 50, 'cajado', 5.0);
        $orc = new Monstro('Orc Maligno', 60, 10, 'Orc', 25);
    
        $heroi->equiparItem($cajado);
        $dano_causado = $heroi->atacar();
    
        $dano_monstro = 70;
        $orc->receberDano($dano_monstro);
    
        $item_dropado = $orc->soltarItem();
        if (is_object($item_dropado)) {
            $item_dropado = $item_dropado->getNome(); // ou ->nome, dependendo da sua classe
        } else {
            $item_dropado = 'Nenhum item';
        }
        
    
        return view('combate', [
            'heroi_nome' => $heroi->getNome(),
            'dano_causado' => $dano_causado,
            'orc_vida' => $orc->getVida(),
            'item_dropado' => $item_dropado
        ]);
    }

}