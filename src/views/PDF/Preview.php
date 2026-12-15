<?php
session_start();

if (empty($_SESSION["data_pdf"])) {
    header("Location: ../../../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar PDF</title>
    <link rel="stylesheet" href="../../styles/app.css?v=pagination-1">
    <style>
        .pdf-frame {
            display: block;
            width: 100%;
            height: calc(100vh - 150px);
            min-height: 420px;
            border: 0;
        }
    </style>
</head>
<body class="min-h-screen bg-neutral-secondary-soft text-body antialiased">
    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <header class="mb-4 flex items-center justify-between gap-4">
            <h1 class="text-2xl font-semibold tracking-tight text-heading">Registro de vendas</h1>
            <a href="../../../index.php" class="inline-flex items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-800">
                Voltar ao início
            </a>
        </header>
        <div class="overflow-hidden rounded-base border border-default bg-neutral-primary-soft shadow-sm">
            <iframe class="pdf-frame" src="LayoutPdf.php" title="Registro de vendas em PDF"></iframe>
        </div>
    </main>
</body>
</html>
