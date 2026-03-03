<?php
?>
<h2>📦 Fabricar Carros</h2>
<p>Preencha os dados e a quantidade para fabricar novos carros (um objeto Carro para cada unidade).</p>
<form method="POST" action="index.php">
    <input type="hidden" name="acao" value="fabricar">
    
    <label for="modelo">Modelo do Carro:</label>
    <input type="text" id="modelo" name="modelo" required>
    
    <label for="cor">Cor do Carro:</label>
    <input type="text" id="cor" name="cor" required>
    
    <label for="quantidade">Quantos carros (com essas especificações) deseja fabricar?</label>
    <input type="number" id="quantidade" name="quantidade" value="1" min="1" required>
    
    <button type="submit" class="submit-button">Fabricar Agora</button>
</form>