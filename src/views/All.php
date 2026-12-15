<?php

namespace App\views;

use App\controller\itemController;
use FontLib\Header;

$controller = new itemController();
if(!isset( $_SESSION["data_pdf"])){
    $_SESSION["data_pdf"] = "";
}

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["data_f"]) && !empty($_GET["data_f"])) {
    $index = $controller->findByDate();
} else {
    $index = $controller->index();
}
if($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["data_pdf"]) && !empty($_GET["data_pdf"])){
    $_SESSION["data_pdf"] = $_GET["data_pdf"];
    Header("Location: src/views/PDF/Preview.php");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pageAfterDelete = filter_var($_GET["page"] ?? 1, FILTER_VALIDATE_INT);
    if ($pageAfterDelete === false || $pageAfterDelete < 1) {
        $pageAfterDelete = 1;
    }
    if (isset($_POST["id_upt"]) && isset($_POST["ppc_upt"])) {
        $controller->UpdatePFbyId();
    } elseif (isset($_POST["id_del"])) {
        $controller->Delete();
    }
    header("Location: " . $_SERVER["PHP_SELF"] . "?" . http_build_query(array_merge($_GET, ["page" => $pageAfterDelete])));
    exit;
}

$perPage = 10;
$totalItems = is_array($index) ? count($index) : 0;
$totalPages = max(1, (int) ceil($totalItems / $perPage));
$requestedPage = filter_var($_GET["page"] ?? 1, FILTER_VALIDATE_INT);
$currentPage = $requestedPage !== false && $requestedPage > 0
    ? min($requestedPage, $totalPages)
    : 1;
$pageItems = is_array($index)
    ? array_slice($index, ($currentPage - 1) * $perPage, $perPage)
    : [];
$rangeStart = $totalItems > 0 ? (($currentPage - 1) * $perPage) + 1 : 0;
$rangeEnd = min($currentPage * $perPage, $totalItems);
$previousPageUrl = $_SERVER["PHP_SELF"] . "?" . http_build_query(array_merge($_GET, ["page" => max(1, $currentPage - 1)]));
$nextPageUrl = $_SERVER["PHP_SELF"] . "?" . http_build_query(array_merge($_GET, ["page" => min($totalPages, $currentPage + 1)]));
$deletePageUrl = $_SERVER["PHP_SELF"] . "?" . http_build_query(array_merge($_GET, ["page" => $currentPage]));
?>
<!DOCTYPE html>
<html lang="pt-BR" class="">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1d4ed8">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Roça">
    <link rel="manifest" href="manifest.webmanifest">
    <link rel="icon" type="image/png" sizes="192x192" href="src/assets/icons/novoicon-192.png">
    <link rel="apple-touch-icon" sizes="192x192" href="src/assets/icons/novoicon-192.png">
    <link rel="stylesheet" href="src/styles/app.css?v=pagination-1">

    <title>Fornecimentos</title>
</head>

<body class="min-h-screen bg-neutral-secondary-soft text-body antialiased">

    <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <header class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-3xl font-semibold tracking-tight text-heading">Fornecimentos</h1>
            <div class="flex gap-2 items-center">
                <button data-modal-target="pdf-modal" data-modal-toggle="pdf-modal" type="button" style="background-color: #B91C1C;" class="hover:scale-115 cursor-pointer duration-250 transition-transform  rounded-lg bg-red-800 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-500 focus:outline-none focus:ring-4 focus:ring-red-300">
                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 17v-5h1.5a1.5 1.5 0 1 1 0 3H5m12 2v-5h2m-2 3h2M5 10V7.914a1 1 0 0 1 .293-.707l3.914-3.914A1 1 0 0 1 9.914 3H18a1 1 0 0 1 1 1v6M5 19v1a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-1M10 3v4a1 1 0 0 1-1 1H5m6 4v5h1.375A1.627 1.627 0 0 0 14 15.375v-1.75A1.627 1.627 0 0 0 12.375 12H11Z"/>
</svg>

                </button>
                <button data-modal-target="authentication-modal" data-modal-toggle="authentication-modal" type="button" class="hover:scale-115 cursor-pointer duration-250 transition-transform  rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300">

                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M18.796 4H5.204a1 1 0 0 0-.753 1.659l5.302 6.058a1 1 0 0 1 .247.659v4.874a.5.5 0 0 0 .2.4l3 2.25a.5.5 0 0 0 .8-.4v-7.124a1 1 0 0 1 .247-.659l5.302-6.059c.566-.646.106-1.658-.753-1.658Z" />
                    </svg>
                </button>

                <a href="src/views/Create.php" class="inline-flex items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300">
                    Cadastrar
                </a>
            </div>

        </header>


        <?php if (!empty($index) && is_array($index)): ?>
            <div class="mobile-table-container overflow-x-auto rounded-base border border-default bg-neutral-primary-soft shadow-sm">
                <table class="mobile-table w-full min-w-[42rem] text-left text-sm text-body">
                    <thead class="bg-neutral-secondary-soft text-xs uppercase tracking-wide text-heading">
                        <tr >
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Destino</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Data</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Tipo</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Quantidade</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Preço por caixa</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Preço final</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Ação</th>
                        </tr>
                    </thead>
            
                    
                    <tbody class="divide-y divide-default">
                        <?php foreach ($pageItems as $forn): ?>
                            <tr class="bg-neutral-primary sm:divide-x sm:divide-default transition-colors hover:bg-neutral-secondary-soft">
                                <th scope="row" class="whitespace-nowrap px-4 py-4 font-medium text-heading sm:px-6">
                                    <?= htmlspecialchars($forn['destino']) ?>
                                </th>
                                <td data-label="Data" class="whitespace-nowrap px-4 py-4 sm:px-6">
                                    <?= date('d/m/Y', strtotime($forn['data_venda'])) ?>
                                </td>
                                <td data-label="Tipo" class="px-4 py-4 sm:px-6"><?= htmlspecialchars($forn['tipo']) ?></td>
                                <td data-label="Quantidade" class="px-4 py-4 sm:px-6"><?= $forn['qnt'] ?></td>
                                <td data-label="Preço por caixa" class="whitespace-nowrap px-4 py-4 sm:px-6">
                                    R$ <?= number_format($forn['ppc'], 2, ',', '.') ?>
                                </td>
                                <td data-label="Preço final" class="whitespace-nowrap px-4 py-4 font-medium text-heading sm:px-6">
                                    R$ <?= number_format($forn['pf'], 2, ',', '.') ?>
                                </td>
                                <td data-label="Ação" class="items-center flex whitespace-nowrap px-4 py-4 text-center sm:px-6">
                                    <button type="button"
                                        data-update-id="<?= (int) $forn["id"] ?>"
                                        data-update-price="<?= htmlspecialchars(number_format((float) $forn["ppc"], 2, '.', ''), ENT_QUOTES, 'UTF-8') ?>"
                                        data-modal-target="pf-modal"
                                        data-modal-toggle="pf-modal"
                                        class="inline-flex cursor-pointer items-center justify-center p-2 text-heading transition-transform duration-200 hover:scale-125 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                                        title="Atualizar preço final">
                                        <svg style="color: black;" class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                                        </svg>
                                        <span class="sr-only">Atualizar preço final</span>
                                    </button>

                                    <button type="button" data-delete-id="<?= (int) $forn["id"] ?>" data-modal-target="popup-modal" data-modal-toggle="popup-modal" class="inline-flex cursor-pointer items-center justify-center p-2 text-red-600 transition-transform duration-200 hover:scale-125 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                                        <svg class="h-6 w-6" style="color: #dc2626;" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                                        </svg>
                                        <span class="sr-only">Excluir fornecimento</span>
                                    </button>

                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-5 flex flex-col items-center gap-3 sm:flex-row sm:justify-between">
                <p class="text-sm text-body">
                    Mostrando <?= $rangeStart ?>–<?= $rangeEnd ?> de <?= $totalItems ?> registros
                </p>
                <?php if ($totalPages > 1): ?>
                    <div class="flex items-center gap-3">
                        <a href="<?= htmlspecialchars($previousPageUrl, ENT_QUOTES, 'UTF-8') ?>"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-default bg-neutral-primary-soft text-heading transition-colors hover:bg-neutral-secondary-soft <?= $currentPage === 1 ? 'pointer-events-none opacity-40' : '' ?>"
                            <?= $currentPage === 1 ? 'aria-disabled="true" tabindex="-1"' : '' ?>>
                            <svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 19-7-7 7-7" />
                            </svg>
                            <span class="sr-only">Página anterior</span>
                        </a>
                        <span class="text-sm font-medium text-heading">Página <?= $currentPage ?> de <?= $totalPages ?></span>
                        <a href="<?= htmlspecialchars($nextPageUrl, ENT_QUOTES, 'UTF-8') ?>"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-default bg-neutral-primary-soft text-heading transition-colors hover:bg-neutral-secondary-soft <?= $currentPage === $totalPages ? 'pointer-events-none opacity-40' : '' ?>"
                            <?= $currentPage === $totalPages ? 'aria-disabled="true" tabindex="-1"' : '' ?>>
                            <svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7" />
                            </svg>
                            <span class="sr-only">Próxima página</span>
                        </a>
                    </div>
                <?php endif ?>
            </div>
        <?php else: ?>
            <div class="rounded-base border border-default bg-neutral-primary-soft px-6 py-12 text-center shadow-sm">
                <p class="text-base font-medium text-heading">Nenhum fornecimento ainda</p>
            </div>
        <?php endif ?>
        <div id="popup-modal" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-md max-h-full">
                <div class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
                    <button type="button" class="absolute top-3 end-2.5 text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center" data-modal-hide="popup-modal">
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                    <div class="p-4 md:p-5 text-center">
                        <svg class="mx-auto mb-4 text-fg-disabled w-12 h-12" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 13V8m0 8h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <h3 class="mb-6 text-body">Tem certeza que quer excluir este fornecimento?</h3>
                        <div class="flex items-center space-x-4 justify-center">
                            <form action="<?= htmlspecialchars($deletePageUrl, ENT_QUOTES, 'UTF-8') ?>" method="post" class="inline-flex">
                                <input type="hidden" id="delete-record-id" name="id_del" value="">

                                <button data-modal-hide="popup-modal" type="submit" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center">
                                    Sim, excluir
                                </button>
                            </form>

                            <button data-modal-hide="popup-modal" type="button" class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Não, cancelar.</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </main>
    <script>
        document.querySelectorAll("[data-delete-id]").forEach((button) => {
            button.addEventListener("click", () => {
                document.getElementById("delete-record-id").value = button.dataset.deleteId;
            });
        });
        document.querySelectorAll("[data-update-id]").forEach((button) => {
            button.addEventListener("click", () => {
                document.getElementById("update-record-id").value = button.dataset.updateId;
                document.getElementById("update-final-price").value = button.dataset.updatePrice;
            });
        });

        if ("serviceWorker" in navigator) {
            window.addEventListener("load", () => {
                navigator.serviceWorker.register("sw.js")
                    .catch((error) => console.error("Falha ao registrar o service worker:", error));
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@latest/dist/flowbite.min.js"></script>



    <div id="authentication-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
                <div class="flex items-center justify-between border-b border-default pb-4 md:pb-5">
                    <h3 class="text-lg font-medium text-heading">
                        Filtre os fornecimentos pela data.
                    </h3>
                    <button type="button" class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center" data-modal-hide="authentication-modal">
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <br>
                <form action="#" method="get" class="pt-4 md:pt-6">
                    <div class="mb-4">
                        <label for="email" class="block mb-2.5 text-lg font-medium text-heading">Insira a data </label>

                        <input type="date" id="data_f" name="data_f" value="<?= $_GET["data_f"] ?? '' ?>" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required />
                    </div>
                    <br>
                    <div class="flex items-center gap-2">

                        <button type="submit" class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none w-full mb-3 cursor-pointer">Filtre agora.</button>
                        <a href="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>" class="text-center text-white bg-red-600 box-border border border-transparent  focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none w-full mb-3 cursor-pointer">Reiniciar filtros</a>
                    </div>
                    <br>
                </form>
            </div>
        </div>
    </div>








<!-- modal pdf -->
    <div id="pdf-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
                <div class="flex items-center justify-between border-b border-default pb-4 md:pb-5">
                    <h3 class="text-lg font-medium text-heading">
                        Filtre por data para PDF.
                    </h3>
                    <button type="button" class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center" data-modal-hide="pdf-modal">
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <br>
                <form action="#" method="get" class="pt-4 md:pt-6">
                    <div class="mb-4">
                        <label for="email" class="block mb-2.5 text-lg font-medium text-heading">Insira a data </label>

                        <input type="date" id="data_pdf" name="data_pdf" value="<?= $_SESSION["data_pdf"] ??'' ?>" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required />
                    </div>
                    <br>
                    <div class="flex items-center gap-2">

                        <button type="submit" class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none w-full mb-3 cursor-pointer">Ver pdf.</button>
                        <a href="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>" class="text-center text-white bg-red-600 box-border border border-transparent  focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none w-full mb-3 cursor-pointer">Fechar</a>
                    </div>
                    <br>
                </form>
            </div>
        </div>
    </div>




    <!-- Modal do preço final -->
    <div id="pf-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
                <div class="flex items-center justify-between border-b border-default pb-4 md:pb-5">
                    <h3 class="text-lg font-medium text-heading">
                        Dê baixa nos preços finais
                </h3>
                    <button type="button" class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center" data-modal-hide="pf-modal">
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <br>
                <form action="<?= htmlspecialchars($deletePageUrl, ENT_QUOTES, 'UTF-8') ?>" method="post" class="pt-4 md:pt-6">
                    <div class="mb-4">
                        <label for="update-final-price" class="block mb-2.5 text-lg font-medium text-heading">Insira o novo preço</label>
                        <input type="hidden" id="update-record-id" name="id_upt" value="">
                        <input type="number" id="update-final-price" name="ppc_upt" min="0" step="0.01" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required />
                    </div>
                    <br>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none w-full mb-3 cursor-pointer">Atualizar preço</button>
                        <button type="button" data-modal-hide="pf-modal" class="text-center text-white bg-red-600 box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none w-full mb-3 cursor-pointer">Cancelar</button>
                    </div>
                    <br>
                </form>
            </div>
        </div>
    </div>

</body>

</html>