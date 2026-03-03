<?php
require_once 'models/Carro.php';
require_once 'models/Fabrica.php';
require_once 'controllers/FabricaController.php';

session_start();

if (!isset($_SESSION['minhaFabrica'])) {
    $_SESSION['minhaFabrica'] = new Fabrica();
}

$fabrica = $_SESSION['minhaFabrica'];
$controller = new FabricaController($fabrica);

$acao = $_REQUEST['acao'] ?? 'index'; 

$resultado = [];

switch ($acao) {
    case 'index':
        $resultado = ['view' => 'home.php', 'dados' => []]; 
        break;
    case 'listar':
        $resultado = $controller->listar();
        break;
    case 'formulario_fabricar':
        $resultado = ['view' => 'fabricar.php', 'dados' => []];
        break;
    case 'formulario_vender':
        $resultado = ['view' => 'vender.php', 'dados' => []];
        break;
    case 'fabricar':
        $modelo = $_POST['modelo'] ?? '';
        $cor = $_POST['cor'] ?? '';
        $quantidade = (int)($_POST['quantidade'] ?? 0);
        $resultado = $controller->fabricar($modelo, $cor, $quantidade);
        break;
    case 'vender':
        $modeloVenda = $_POST['modelo_venda'] ?? '';
        $corVenda = $_POST['cor_venda'] ?? '';
        $resultado = $controller->vender($modeloVenda, $corVenda);
        break;
    case 'sair':
        session_destroy();
        $resultado = ['view' => 'sair.php', 'dados' => []]; 
        break;
    default:
        $resultado = ['view' => 'home.php', 'dados' => []];
        break;
}

if (session_status() === PHP_SESSION_ACTIVE) {
    $_SESSION['minhaFabrica'] = $fabrica;
}

$view = $resultado['view'];
$dados = $resultado['dados'];

include 'view/layout.php'; 
?>