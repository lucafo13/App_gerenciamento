<?php

namespace App\views;

use App\controller\itemController;

$controller = new itemController();
$index = $controller->index();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>fornecimentos</h1>
    <br>
    <?php if (!empty($index) && is_array($index)): ?>
        <?php foreach ($index as $forn): ?>
            <td><?= htmlspecialchars($forn['destino']) ?></td>

            <td>R$ <?= number_format($forn['ppc'], 2, ',', '.') ?></td>

            <td><?= $forn['qnt'] ?></td>
            <td>R$ <?= number_format($forn['pf'], 2, ',', '.') ?></td>

            <td><?= htmlspecialchars($forn['tipo']) ?></td>
            <td><?= date('d/m/Y', strtotime($forn['data_venda'])) ?></td>
        <?php endforeach ?>
    <?php else: ?>
        <tr>
            <td>nenhum ainda</td>
        </tr>
    <?php endif ?>
    <br>
    <a href="src/views/Create.php">
        <button>Cadastrar</button>
    </a>
</body>

</html>