<?php
$carros = $dados['carros']; 
?>
<h2>Estoque da Fábrica</h2>

<?php if (empty($carros)): ?>
    <p>Não há carros fabricados no momento. Utilize a opção "Fabricar Carros" para adicionar itens ao estoque.</p>
<?php else: ?>
    <p>Total de Carros em Estoque: <strong><?php echo count($carros); ?></strong></p>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Modelo</th>
                <th>Cor</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $i = 1;
            foreach ($carros as $carro): 
            ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo htmlspecialchars($carro->getModelo()); ?></td>
                    <td><?php echo htmlspecialchars($carro->getCor()); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>