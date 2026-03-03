<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Fábrica de Carros - Simplificada</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background-color: #f0f2f5; color: #333; }
        .container { max-width: 800px; margin: 40px auto; background-color: white; padding: 30px; border-radius: 12px; box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1); }
        h1 { color: #0056b3; text-align: center; margin-bottom: 25px; }
        h2 { color: #333; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-top: 20px; }
        .menu { display: flex; justify-content: space-around; margin-bottom: 30px; padding: 15px 0; border-bottom: 2px solid #0056b3; }
        .menu a { 
            text-decoration: none; 
            color: #0056b3; 
            font-weight: 600; 
            padding: 8px 15px; 
            border: 2px solid #0056b3; 
            border-radius: 6px; 
            transition: all 0.3s;
        }
        .menu a:hover {
            background-color: #0056b3; 
            color: white; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        label { display: block; margin-bottom: 5px; font-weight: 500; }
        input[type="text"], input[type="number"] { 
            width: 100%; 
            padding: 10px; 
            margin-bottom: 20px; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            box-sizing: border-box; 
        }
        .submit-button { 
            background-color: #28a745;
            color: white; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            font-size: 16px;
            transition: background-color 0.3s;
        }
        .submit-button:hover { background-color: #1e7e34; }
        .mensagem { padding: 15px; margin-bottom: 20px; border-radius: 8px; font-weight: 600; }
        .mensagem-sucesso { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .mensagem-erro { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #dee2e6; padding: 12px; text-align: left; }
        th { background-color: #0056b3; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Fábrica de Carros - POO/MVC</h1>
        
        <?php 
        include __DIR__ . '/menu.php'; 
        ?>

        <?php 
        if (isset($dados['mensagem']) && !empty($dados['mensagem'])) {
            $class = (strpos($dados['mensagem'], 'ERRO') !== false) ? 'mensagem-erro' : 'mensagem-sucesso';
            echo "<div class='mensagem $class'>{$dados['mensagem']}</div>";
        }
        ?>
        
        <div class="conteudo">
            <?php 
            include __DIR__ . '/' . $view; 
            ?>
        </div>
    </div>
</body>
</html>