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
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1d4ed8">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Roça">
    <link rel="manifest" href="../../manifest.webmanifest">
    <link rel="icon" type="image/png" sizes="192x192" href="../assets/icons/novoicon-192.png">
    <link rel="apple-touch-icon" sizes="192x192" href="../assets/icons/novoicon-192.png">
    <title>Cadastrar fornecimento</title>
    <link rel="stylesheet" href="../styles/app.css?v=mobile-compact-2">
</head>
<body class="min-h-screen bg-neutral-secondary-soft text-body antialiased">
    <main class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <header class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-3xl font-semibold tracking-tight text-heading">Cadastrar fornecimento</h1>
            <a href="../../index.php" class="inline-flex items-center justify-center rounded-lg border border-default-medium bg-neutral-primary-soft px-5 py-2.5 text-sm font-medium text-heading transition-colors hover:bg-neutral-secondary-soft focus:outline-none focus:ring-4 focus:ring-blue-100">
                Ver cadastros
            </a>
        </header>
        
        <form class=" gap-5 rounded-base border border-default bg-neutral-primary-soft p-4 shadow-sm sm:grid-cols-2 sm:p-8" method="POST" action="">
            <div>
                <label for="destino" class="mb-2 block text-sm font-medium text-heading">Destino</label>
                <input type="text" id="destino" name="destino" class="block w-full rounded-lg border border-default-medium bg-neutral-primary-soft p-2.5 text-sm text-heading placeholder:text-body focus:border-blue-500 focus:ring-2 focus:ring-blue-200" placeholder="Destino.." required>
            </div>
            <br>
            <div>
                <label for="data" class="mb-2 block text-sm font-medium text-heading">Data</label>
                <input type="date" id="data" name="data" class="block w-full rounded-lg border border-default-medium bg-neutral-primary-soft p-2.5 text-sm text-heading focus:border-blue-500 focus:ring-2 focus:ring-blue-200" required>
            </div>
            <br>
            <div>
                <label for="produto" class="mb-2 block text-sm font-medium text-heading">Produto</label>
                <input type="text" id="produto" name="produto" value="Jiló" class="block w-full rounded-lg border border-default-medium bg-neutral-primary-soft p-2.5 text-sm text-heading focus:border-blue-500 focus:ring-2 focus:ring-blue-200" required>
            </div>
            <br>
            <div>
                <label for="tipo" class="mb-2 block text-sm font-medium text-heading">Tipo</label>
                <input type="text" id="tipo" name="tipo" class="block w-full rounded-lg border border-default-medium bg-neutral-primary-soft p-2.5 text-sm text-heading placeholder:text-body focus:border-blue-500 focus:ring-2 focus:ring-blue-200" placeholder="ex: AAA" required>
            </div>
            <br>
            <div>
                <label for="qnt" class="mb-2 block text-sm font-medium text-heading">Quantidade</label>
                <input type="number" id="qnt" name="qnt" class="block w-full rounded-lg border border-default-medium bg-neutral-primary-soft p-2.5 text-sm text-heading placeholder:text-body focus:border-blue-500 focus:ring-2 focus:ring-blue-200" placeholder="Quantidade..." required>
            </div>
            <br>
            <div>
                <label for="preco_por_caixa" class="mb-2 block text-sm font-medium text-heading">Preço por caixa</label>
                <input type="number" id="preco_por_caixa" name="preco" min="0" step="0.01" class="block w-full rounded-lg border border-default-medium bg-neutral-primary-soft p-2.5 text-sm text-heading placeholder:text-body focus:border-blue-500 focus:ring-2 focus:ring-blue-200" placeholder="R$" required>
            </div>
            <br>
            <div class="flex items-end sm:justify-end">
                <button type="submit" class="inline-flex cursor-pointer w-full items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 sm:w-auto">
                    Salvar
                </button>
            </div>
        </form>
    </main>
    <script>
        if ("serviceWorker" in navigator) {
            window.addEventListener("load", () => {
                navigator.serviceWorker.register("../../sw.js")
                    .catch((error) => console.error("Falha ao registrar o service worker:", error));
            });
        }
    </script>
</body>
</html>