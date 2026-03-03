<?php
class Fabrica {
    private $carrosFabricados = [];

    public function fabricarCarro($modelo, $cor) {
        $novoCarro = new Carro($modelo, $cor);
        $this->carrosFabricados[] = $novoCarro;
        return "Carro Modelo '$modelo', Cor '$cor' fabricado com sucesso!";
    }

    public function venderCarro($modeloVenda, $corVenda) {
        foreach ($this->carrosFabricados as $indice => $carro) {
            if ($carro->getModelo() === $modeloVenda && $carro->getCor() === $corVenda) {
                unset($this->carrosFabricados[$indice]);
                $this->carrosFabricados = array_values($this->carrosFabricados); 
                return "Carro Modelo '$modeloVenda', Cor '$corVenda' VENDIDO!";
            }
        }
        return "ERRO: Carro Modelo '$modeloVenda', Cor '$corVenda' não encontrado.";
    }

    public function getCarros() {
        return $this->carrosFabricados;
    }
}
?>