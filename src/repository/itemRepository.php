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
            $stmt = $this->pdo->prepare("SELECT * FROM ".self::TABELA);
            $stmt->execute();
            $res = $stmt->fetchAll();

            return $res;
        } catch (PDOException $e) {
            return $e->getMessage();
        }
    }

    public function Create(array $columns){
        try{
            $stmt = $this->pdo->prepare('INSERT INTO '.self::TABELA.' (destino, ppc,qnt,tipo,data_venda) VALUES
            (:destino, :ppc, :qnt, :tipo, :data_venda)');
            $res = $stmt->execute([
                'destino' => $columns['destino'],
                'ppc' => $columns['ppc'],
                'qnt' => $columns['qnt'],
                'tipo' =>$columns['tipo'],
                'data_venda' => $columns['data_venda']
            ]);

            return $res ? (int) $this->pdo->lastInsertId() : false;
        } catch(PDOException $e){
            throw $e;
        }
    }
    public function findById(int $id){
        try 
        {
            $stmt = $this->pdo->prepare("SELECT * FROM ".self::TABELA." WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $res = $stmt->fetchAll();
            return $res;
        } catch (\Throwable $th) {
            throw $th;
            //throw $th;
        }
    }
    

}

