<?php
namespace App\repository;
require __DIR__ . "/../../vendor/autoload.php";
use App\config\Database;
use PDO;
use PDOException;
class itemRepository{
    private PDO $pdo;
    private Database $database;
    private const TABELA = "fornecimentos";
    public function __construct()
    {
        $this->database = new Database();
        $this->pdo = $this->database->connect();
    }
    
    public function All(){
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM ".self::TABELA." ORDER BY data_venda ASC");
            $stmt->execute();
            $res = $stmt->fetchAll();

            return $res;
        } catch (PDOException $e) {
            return $e->getMessage();
        }
    }

    public function Create(array $columns){
        try{
            $stmt = $this->pdo->prepare('INSERT INTO '.self::TABELA.' (destino, ppc,qnt,tipo,data_venda,pf) VALUES
            (:destino, :ppc, :qnt, :tipo, :data_venda, :pf)');
            $res = $stmt->execute([
                'destino' => $columns['destino'],
                'ppc' => $columns['ppc'],
                'qnt' => $columns['qnt'],
                'tipo' =>$columns['tipo'],
                'data_venda' => $columns['data_venda'],
                'pf' => $columns["qnt"] * $columns["ppc"]
            ]);

            return $res ? (int) $this->pdo->lastInsertId() : false;
        } catch(PDOException $e){
            throw $e;
        }
    }
    public function findById(int $id){
        try 
        {
            $stmt = $this->pdo->prepare("SELECT * FROM ".self::TABELA." WHERE id = :id order by data_venda asc");
            $stmt->execute(['id' => $id]);
            $res = $stmt->fetchAll();
            return $res;
        } catch (\Throwable $th) {
            throw $th;
            //throw $th;
        }
    }
    public function findByDate(string $date): array{
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM ".self::TABELA." WHERE data_venda = :data");
            $stmt->execute(["data" => $date]);
            $res = $stmt->fetchAll();
            return $res;
        } catch (\PDOException $th) {
            throw $th;
        }
    }
    public function DeleteById(int $id){
        try {
            $stmt = $this->pdo->prepare("DELETE FROM ".self::TABELA." WHERE id = :id");
            $stmt->execute(["id" => $id]);
            return $stmt->rowCount() > 0;
        } catch (\PDOException $th) {
            throw $th;
        }
    }

    public function UpdateBoxPrice(int $id, float $ppc){
        try {
            $stmt = $this->pdo->prepare("UPDATE ".self::TABELA." SET ppc = :ppc WHERE id = :id");
            $stmt->execute(["ppc" => $ppc, "id" => $id]);
            return $stmt->rowCount() > 0;
        } catch (\PDOException $th) {
            throw $th;
        }
    }
    public function SumPerDate(string $date){
        try {
            //code...
            $stmt = $this->pdo->prepare("SELECT SUM(pf) FROM ".self::TABELA. " WHERE data_venda = :data");
            $stmt->execute(["data" => $date]);
            $res = $stmt->fetch();
            return $res;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
    

}

