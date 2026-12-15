<?php

namespace App\controller;
require __DIR__ . "/../../vendor/autoload.php";
use PDO;
use App\repository\itemRepository;
use Error;
use Throwable;

class itemController
{
    private itemRepository $repository;

    public function __construct()
    {
        $this->repository = new itemRepository();
    }

    public function index()
    {
        return $this->repository->All();
    }
    public function store()
    {

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $destino    = trim($_POST["destino"] ?? "");
            $precoRaw   = trim($_POST["preco"] ?? "");
            $qntRaw     = trim($_POST["qnt"] ?? "");
            $dataVenda  = trim($_POST["data"] ?? "");
            $tipo       = trim($_POST["tipo"] ?? "");

            if (empty($destino) || empty($precoRaw) || empty($qntRaw) || empty($dataVenda) || empty($tipo)) {
                return "Erro: Todos os campos são obrigatórios.";
            }
            $ppc = (float) str_replace(',','.', $precoRaw);
            $qnt = (int) $qntRaw;

            $columns = [
                'destino' => $destino,
                'ppc' => $ppc,
                'qnt' => $qnt,
                'tipo' => $tipo,
                'data_venda' => $dataVenda

            ];
            try {

                return $this->repository->Create($columns);
            } catch (\Throwable $th) {
                return "Error: {$th->getMessage()}";
            }
        }
    }
    public function findByDate(){
        try {
            if($_SERVER["REQUEST_METHOD"] !== "GET"){
                return [];
            }
            if($_SERVER["REQUEST_METHOD"] === "GET"){
                if(isset( $_GET["data_f"]) && $_GET["data_f"] !== ""){
                    $vendas = $this->repository->findByDate($_GET["data_f"]);
                    return $vendas;
                 } else {
                    $vendas = $this->repository->All();
                    return $vendas;
                 }
            }
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function Delete(){
        if($_SERVER["REQUEST_METHOD"] !== "POST"){
            return [];
        }

        if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_del"])){
            $id = (int) $_POST["id_del"];
            $this->repository->DeleteById($id);
        }
    }
    public function UpdatePFbyId(){
        if($_SERVER["REQUEST_METHOD"] !== "POST"){
            return [];
        }
        if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_upt"]) && isset($_POST["ppc_upt"])){
            $id = (int) $_POST["id_upt"];
            $ppcRaw = str_replace(',', '.', trim((string) $_POST["ppc_upt"]));
            $ppc = is_numeric($ppcRaw) ? (float) $ppcRaw : null;

            if ($id < 1 || $ppc === null || $ppc < 0) {
                return false;
            }

            return $this->repository->UpdateBoxPrice($id, $ppc);
        }
    }

}
