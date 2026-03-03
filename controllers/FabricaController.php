<?php
class FabricaController {
    private $fabrica;

    public function __construct(Fabrica $fabrica) {
        $this->fabrica = $fabrica;
    }
    
    public function listar() {
        $carros = $this->fabrica->getCarros();

        return [
            'view' => 'listar.php',
            'dados' => ['carros' => $carros]
        ];
    }
    
    public function fabricar($modelo, $cor, $quantidade) {
        $mensagem = "";
        
        if (empty($modelo) || empty($cor) || $quantidade < 1) {
             $mensagem = "Erro: Preencha todos os campos e a quantidade deve ser positiva.";
        } else {
             for ($i = 0; $i < $quantidade; $i++) {
                 $mensagem .= $this->fabrica->fabricarCarro($modelo, $cor) . "<br>";
             }
        }
        
        return [
            'view' => 'fabricar.php',
            'dados' => ['mensagem' => $mensagem]
        ];
    }
    
    public function vender($modeloVenda, $corVenda) {
        $mensagem = "";
        
        if (empty($modeloVenda) || empty($corVenda)) {
            $mensagem = "Erro: Modelo e Cor são obrigatórios para vender.";
        } else {
            $mensagem = $this->fabrica->venderCarro($modeloVenda, $corVenda);
        }

        return [
            'view' => 'vender.php',
            'dados' => ['mensagem' => $mensagem]
        ];
    }
}
?>