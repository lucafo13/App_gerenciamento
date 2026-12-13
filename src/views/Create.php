<?php
    namespace App\views;
    use App\controller\itemController;
    require __DIR__ . "/../../vendor/autoload.php";
    session_start();
    $controller = new itemController();
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $res = $controller->store();
        if(is_string($res)){
            $_SESSION["flash"] = "fuck u gng ngl";
            header("Location: ".$_SERVER["PHP_SELF"]);
            exit;
            } else {
            $_SESSION["flash"] = "i did it gng ngl";
            header("Location: ".$_SERVER["PHP_SELF"]);
            exit;

        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Teste</h1>
    <br>
    <form action="" method="POST">
    <div>
        <label for="destino">Destino:</label>
        <input type="text" id="destino" name="destino" required>
    </div>

    <div>
        <label for="preco">Preço:</label>
        <input type="text" id="preco" name="preco" required>
    </div>

    <div>
        <label for="qnt">Quantidade:</label>
        <input type="number" id="qnt" name="qnt" required>
    </div>

    <div>
        <label for="tipo">Tipo:</label>
        <input type="text" id="tipo" name="tipo" required>
    </div>

    <div>
        <label for="data">Data:</label>
        <input type="date" id="data" name="data" required>
    </div>

    <button type="submit">Salvar</button>
</form>
<br>
<a href="../../index.php">
    <button>ver cadastros</button>
</a>
</body>
</html>