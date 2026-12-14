<?php

namespace App\views;

use App\controller\itemController;

$controller = new itemController();
$index = $controller->index();
?>
<!DOCTYPE html>
<html lang="pt-BR" class="">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1d4ed8">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Roça">
    <link rel="manifest" href="manifest.webmanifest">
    <link rel="icon" type="image/png" href="src/assets/icons/icon-192.png">
    <link rel="apple-touch-icon" href="src/assets/icons/icon-192.png">
    <link rel="stylesheet" href="src/styles/app.css">
    <title>Fornecimentos</title>
</head>

<body class="min-h-screen bg-neutral-secondary-soft text-body antialiased">
    <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <header class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-3xl font-semibold tracking-tight text-heading">Fornecimentos</h1>
            <a href="src/views/Create.php" class="inline-flex items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300">
                Cadastrar
            </a>
        </header>

        <?php if (!empty($index) && is_array($index)): ?>
            <div class="overflow-x-auto rounded-base border border-default bg-neutral-primary-soft shadow-sm">
                <table class="w-full min-w-[42rem] text-left text-sm text-body">
                    <thead class="bg-neutral-secondary-soft text-xs uppercase tracking-wide text-heading">
                        <tr>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Destino</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Preço por caixa</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Quantidade</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Preço final</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Tipo</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Data</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-default">
                        <?php foreach ($index as $forn): ?>
                            <tr class="bg-neutral-primary transition-colors hover:bg-neutral-secondary-soft">
                                <th scope="row" class="whitespace-nowrap px-4 py-4 font-medium text-heading sm:px-6">
                                    <?= htmlspecialchars($forn['destino']) ?>
                                </th>
                                <td class="whitespace-nowrap px-4 py-4 sm:px-6">
                                    R$ <?= number_format($forn['ppc'], 2, ',', '.') ?>
                                </td>
                                <td class="px-4 py-4 sm:px-6"><?= $forn['qnt'] ?></td>
                                <td class="whitespace-nowrap px-4 py-4 font-medium text-heading sm:px-6">
                                    R$ <?= number_format($forn['pf'], 2, ',', '.') ?>
                                </td>
                                <td class="px-4 py-4 sm:px-6"><?= htmlspecialchars($forn['tipo']) ?></td>
                                <td class="whitespace-nowrap px-4 py-4 sm:px-6">
                                    <?= date('d/m/Y', strtotime($forn['data_venda'])) ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="rounded-base border border-default bg-neutral-primary-soft px-6 py-12 text-center shadow-sm">
                <p class="text-base font-medium text-heading">Nenhum fornecimento ainda</p>
            </div>
        <?php endif ?>
    </main>
    <script>
        if ("serviceWorker" in navigator) {
            window.addEventListener("load", () => {
                navigator.serviceWorker.register("sw.js")
                    .catch((error) => console.error("Falha ao registrar o service worker:", error));
            });
        }
    </script>
</body>

</html>