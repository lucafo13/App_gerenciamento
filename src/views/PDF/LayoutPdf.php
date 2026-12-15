<?php
namespace App\views\PDF;
session_start();

require __DIR__ . "/../../../vendor/autoload.php";
use Dompdf\Dompdf;
use App\controller\itemController;
use App\repository\itemRepository;
use Dompdf\Options;

$controller = new itemController();
$repository = new itemRepository();
if(isset($_SESSION["data_pdf"])){

    $index = $repository->findByDate($_SESSION["data_pdf"]);
    $sum = $repository->SumPerDate($_SESSION["data_pdf"]);
    $sum = $sum["SUM(pf)"];
}
ob_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>registro_dia_<?= date("d-m-y", strtotime($_SESSION["data_pdf"])) ?>.pdf</title>
    <style>
  :root {
    --color-gray-50: oklch(98.5% 0.002 247.839);
    --color-gray-200: oklch(92.8% 0.006 264.531);
    --color-gray-600: oklch(44.6% 0.03 256.802);
    --color-gray-900: oklch(21% 0.034 264.665);
    --color-white: #fff;
    --color-body: var(--color-gray-600);
    --color-heading: var(--color-gray-900);
    --color-neutral-primary: var(--color-white);
    --color-neutral-primary-soft: var(--color-white);
    --color-neutral-secondary-soft: var(--color-gray-50);
    --color-default: var(--color-gray-200);
    --spacing: 0.25rem;
    --container-7xl: 80rem;
    --text-xs: 0.75rem;
    --text-xs--line-height: calc(1 / 0.75);
    --text-sm: 0.875rem;
    --text-sm--line-height: calc(1.25 / 0.875);
    --text-base: 1rem;
    --text-base--line-height: calc(1.5 / 1);
    --text-lg: 1.125rem;
    --text-lg--line-height: calc(1.75 / 1.125);
    --text-2xl: 1.5rem;
    --text-2xl--line-height: calc(2 / 1.5);
    --text-3xl: 1.875rem;
    --text-3xl--line-height: calc(2.25 / 1.875);
    --font-weight-medium: 500;
    --font-weight-semibold: 600;
    --tracking-tight: -0.4px;
    --tracking-wide: 0.025em;
    --radius-base: 12px;
  }

  *,
  ::before,
  ::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    border: 0 solid;
  }

  html {
    line-height: 1.5;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto,
      "Helvetica Neue", "Noto Sans", Arial, sans-serif, "Apple Color Emoji",
      "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
  }

  h1,
  h2,
  h3,
  h4,
  h5,
  h6 {
    font-size: inherit;
    font-weight: inherit;
  }

  table {
    text-indent: 0;
    border-color: inherit;
    border-collapse: collapse;
  }

  .mx-auto {
    margin-left: auto;
    margin-right: auto;
  }

  .mb-8 {
    margin-bottom: calc(var(--spacing) * 8);
  }

  .flex {
    display: flex;
  }

  .w-full {
    width: 100%;
  }

  .max-w-7xl {
    max-width: var(--container-7xl);
  }

  .min-w-\[42rem\] {
    min-width: 42rem;
  }

  .flex-col {
    flex-direction: column;
  }

  .items-center {
    align-items: center;
  }

  .gap-2 {
    gap: calc(var(--spacing) * 2);
  }

  .gap-4 {
    gap: calc(var(--spacing) * 4);
  }

  .divide-y > :not(:last-child) {
    border-top-style: solid;
    border-bottom-style: solid;
    border-top-width: 0;
    border-bottom-width: 1px;
  }

  .divide-default > :not(:last-child) {
    border-color: var(--color-default);
  }

  .overflow-x-auto {
    overflow-x: auto;
  }

  .rounded-base {
    border-radius: var(--radius-base);
  }

  .border {
    border-style: solid;
    border-width: 1px;
  }

  .border-default {
    border-color: var(--color-default);
  }

  .bg-neutral-primary {
    background-color: var(--color-neutral-primary);
  }

  .bg-neutral-primary-soft {
    background-color: var(--color-neutral-primary-soft);
  }

  .bg-neutral-secondary-soft {
    background-color: var(--color-neutral-secondary-soft);
  }

  .px-4 {
    padding-left: calc(var(--spacing) * 4);
    padding-right: calc(var(--spacing) * 4);
  }

  .px-6 {
    padding-left: calc(var(--spacing) * 6);
    padding-right: calc(var(--spacing) * 6);
  }

  .py-3\.5 {
    padding-top: calc(var(--spacing) * 3.5);
    padding-bottom: calc(var(--spacing) * 3.5);
  }

  .py-4 {
    padding-top: calc(var(--spacing) * 4);
    padding-bottom: calc(var(--spacing) * 4);
  }

  .py-8 {
    padding-top: calc(var(--spacing) * 8);
    padding-bottom: calc(var(--spacing) * 8);
  }

  .py-10 {
    padding-top: calc(var(--spacing) * 10);
    padding-bottom: calc(var(--spacing) * 10);
  }

  .py-12 {
    padding-top: calc(var(--spacing) * 12);
    padding-bottom: calc(var(--spacing) * 12);
  }

  .text-center {
    text-align: center;
  }

  .text-left {
    text-align: left;
  }

  .text-2xl {
    font-size: var(--text-2xl);
    line-height: var(--text-2xl--line-height);
  }

  .text-3xl {
    font-size: var(--text-3xl);
    line-height: var(--text-3xl--line-height);
  }

  .text-base {
    font-size: var(--text-base);
    line-height: var(--text-base--line-height);
  }

  .text-lg {
    font-size: var(--text-lg);
    line-height: var(--text-lg--line-height);
  }

  .text-sm {
    font-size: var(--text-sm);
    line-height: var(--text-sm--line-height);
  }

  .text-xs {
    font-size: var(--text-xs);
    line-height: var(--text-xs--line-height);
  }

  .font-medium {
    font-weight: var(--font-weight-medium);
  }

  .font-semibold {
    font-weight: var(--font-weight-semibold);
  }

  .tracking-tight {
    letter-spacing: var(--tracking-tight);
  }

  .tracking-wide {
    letter-spacing: var(--tracking-wide);
  }

  .whitespace-nowrap {
    white-space: nowrap;
  }

  .text-body {
    color: var(--color-body);
  }

  .text-heading {
    color: var(--color-heading);
  }

  .uppercase {
    text-transform: uppercase;
  }

  .shadow-sm {
    box-shadow:
      0 1px 3px 0 rgb(0 0 0 / 0.1),
      0 1px 2px -1px rgb(0 0 0 / 0.1);
  }

  .transition-colors {
    transition-property:
      color, background-color, border-color, outline-color,
      text-decoration-color, fill, stroke;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 150ms;
  }

  @media (hover: hover) {
    .hover\:bg-neutral-secondary-soft:hover {
      background-color: var(--color-neutral-secondary-soft);
    }
  }

  @media (min-width: 40rem) {
    .sm\:flex-row {
      flex-direction: row;
    }

    .sm\:items-center {
      align-items: center;
    }

    .sm\:justify-between {
      justify-content: space-between;
    }

    .sm\:divide-x > :not(:last-child) {
      border-right: 1px solid;
    }

    .sm\:divide-default > :not(:last-child) {
      border-color: var(--color-default);
    }

    .sm\:px-6 {
      padding-left: calc(var(--spacing) * 6);
      padding-right: calc(var(--spacing) * 6);
    }
  }

  @media (min-width: 64rem) {
    .lg\:px-8 {
      padding-left: calc(var(--spacing) * 8);
      padding-right: calc(var(--spacing) * 8);
    }
  }

  @media (max-width: 639px) {
    .mobile-table-container {
      overflow: visible;
      border: 0;
      border-radius: 0;
      background: transparent;
      box-shadow: none;
    }

    .mobile-table {
      display: block;
      min-width: 0;
    }

    .mobile-table thead {
      position: absolute;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0, 0, 0, 0);
      white-space: nowrap;
      border: 0;
    }

    .mobile-table tbody {
      display: grid;
      gap: 0.75rem;
    }

    .mobile-table tbody tr {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      overflow: hidden;
      border: 1px solid var(--color-default);
      border-radius: var(--radius-base);
      background: var(--color-neutral-primary);
      box-shadow: 0 1px 2px rgb(0 0 0 / 5%);
    }

    .mobile-table tbody th[scope="row"] {
      grid-column: 1 / -1;
      display: block;
      padding: 0.75rem 1rem;
      background: var(--color-neutral-secondary-soft);
      border-bottom: 1px solid var(--color-default);
      white-space: normal;
    }

    .mobile-table tbody td {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      justify-content: center;
      gap: 0.25rem;
      min-width: 0;
      padding: 0.625rem 0.75rem;
      white-space: normal;
      text-align: left;
    }

    .mobile-table tbody td::before {
      color: var(--color-heading);
      content: attr(data-label);
      font-size: 0.6875rem;
      font-weight: 500;
      line-height: 1rem;
    }
  }

  @media (max-width: 380px) {
    .mobile-table tbody tr {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }
</style>
<style>
  @page {
    margin: 30pt 24pt;
  }

  body {
    margin: 0;
    background: #f9fafb;
    color: #4a5565;
    font-family: "DejaVu Sans", sans-serif;
    font-size: 14px;
    line-height: 1.5;
  }

  main.mx-auto.max-w-7xl {
    width: 100%;
    max-width: 80rem;
    margin: 0 auto;
    padding: 0;
  }

  header.flex {
    display: table;
    width: 100%;
    margin-bottom: 32px;
    table-layout: fixed;
  }

  header.flex > h1,
  header.flex > div {
    display: table-cell;
    vertical-align: middle;
  }

  header.flex > h1 {
    width: 60%;
    color: #101828;
    font-size: 30px;
    font-weight: 600;
    letter-spacing: -0.4px;
    line-height: 1.2;
  }

  header.flex > div {
    width: 40%;
    text-align: right;
  }

  header.flex h2 {
    color: #101828;
    font-size: 24px;
    font-weight: 400;
    letter-spacing: -0.4px;
    line-height: 1.33;
  }

  .mobile-table-container {
    overflow: hidden;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
  }

  table.mobile-table {
    display: table;
    width: 100%;
    min-width: 0;
    border-collapse: collapse;
    color: #4a5565;
    font-size: 14px;
    text-align: left;
  }

  .mobile-table thead {
    position: static;
    display: table-header-group;
    width: auto;
    height: auto;
    overflow: visible;
    clip: auto;
    white-space: normal;
  }

  .mobile-table thead tr {
    background: #f9fafb;
  }

  .mobile-table thead th {
    padding: 14px 24px;
    border-bottom: 1px solid #e5e7eb;
    color: #101828;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.025em;
    line-height: 1.33;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
  }

  .mobile-table tbody {
    display: table-row-group;
  }

  .mobile-table tbody tr {
    display: table-row;
    background: #fff;
    page-break-inside: avoid;
  }

  .mobile-table tbody th,
  .mobile-table tbody td {
    display: table-cell;
    padding: 16px 24px;
    border-bottom: 1px solid #e5e7eb;
    border-right: 1px solid #e5e7eb;
    color: #4a5565;
    font-size: 14px;
    line-height: 1.43;
    text-align: left;
    vertical-align: middle;
  }

  .mobile-table tbody tr > :last-child {
    border-right: 0;
  }

  .mobile-table tbody th[scope="row"] {
    color: #101828;
    font-weight: 500;
  }

  .mobile-table tbody td[data-label="Preço final"] {
    color: #101828;
    font-weight: 500;
  }

  .mobile-table tbody td::before {
    display: none;
    content: none;
  }

  .mobile-table tbody tr:last-child th,
  .mobile-table tbody tr:last-child td {
    border-bottom: 0;
  }

  main > br {
    display: none;
  }

  main > div:last-child {
    margin-top: 0;
    padding: 32px 24px;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
    text-align: center;
  }

  main > div:last-child h1 {
    color: #101828;
    font-size: 18px;
    font-weight: 500;
    line-height: 1.56;
  }
</style>
</head>
<body>
          <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <header class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-3xl font-semibold tracking-tight text-heading">Registro de vendas</h1>
            <div class="flex gap-2 items-center">
               <h2 class="text-2xl  tracking-tight text-heading">Dia: <?= date("d/m/y", strtotime( $_SESSION["data_pdf"])) ?></h2>
            </div>

        </header>
        <?php if (!empty($index) && is_array($index)): ?>
            <div class="mobile-table-container overflow-x-auto  border border-default bg-neutral-primary-soft shadow-sm">
                <table class="mobile-table w-full min-w-[42rem] text-left text-sm text-body">
                    <thead class="bg-neutral-secondary-soft text-xs uppercase tracking-wide text-heading">
                        <tr >
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Destino</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Data</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Tipo</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Quantidade</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Preço por caixa</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold sm:px-6">Preço final</th>
                        </tr>
                    </thead>
            
                    
                    <tbody class="divide-y divide-default">
                        <?php foreach ($index as $forn): ?>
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
                               
                            </tr>
                        <?php endforeach ?>
                           <?php else: ?>
            <div class="rounded-base border border-default bg-neutral-primary-soft px-6 py-12 text-center shadow-sm">
                <p class="text-base font-medium text-heading">Nenhum fornecimento ainda</p>
            </div>
                        <?php endif?>
                    </tbody>
                </table>
            </div>
             <div class=" border border-default bg-neutral-primary-soft px-6 py-8 text-center shadow-sm">
                <h1 class="text-lg  font-medium  text-heading">Total acumulado: R$ <?=  number_format( (float) ($sum ?? 0), 2, ',', '.') ?></h1>
            </div>
          </main>
</body>
</html>
<?php
$options = new Options();
$options->setDefaultFont('DejaVu Sans');
$dompdf = new Dompdf($options);

$html = ob_get_clean();
$dompdf->loadHtml($html);
$dompdf->setPaper("A4", "landscape");
$dompdf->render();
$filename = "registro_dia_" . date("d-m-y", strtotime($_SESSION["data_pdf"])) . ".pdf";
$dompdf->stream($filename, ["Attachment" => false]);