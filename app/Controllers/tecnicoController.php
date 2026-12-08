<?php 

declare(strict_types=1);

namespace App\Models;

use Config\Database;

use PDO;


class Tecnico{

    protected PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }
protected string $tabela = "tecnicos";

    public function listarAtivos(): array {
        $sql = "SELECT * FROM tecnicos WHERE ativo = true";
        $sql = "SELECT * FROM {$this->tabela} WHERE ativo = true";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function criar(string $nome, string $especialidade): bool {
        $sql = "INSERT INTO tecnicos (nome, especialidade) VALUES (:nome, :especialidade)";
        $sql = "INSERT INTO {$this->tabela} (nome, especialidade) VALUES (:nome, :especialidade)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindParam(':especialidade', $especialidade, PDO::PARAM_STR);

        return $stmt->execute();
    }

        public function listarTodos(): array {
        $sql = "SELECT * FROM {$this->tabela}";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }



}
?>