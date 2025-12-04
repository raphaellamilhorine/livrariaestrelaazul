<?php

namespace App\Models;

use PDO;
use App\Core\Database;
use PDOException;

class Produto {

    // Lista todos os produtos
    public static function buscarTodos() {
        $pdo = Database::conectar();
        $sql = "SELECT * FROM produtos ORDER BY titulo";
        return $pdo->query($sql)->fetchAll();
    }

    // Insere produto no banco
    public static function salvar($dados) {
        try {
            $pdo = Database::conectar();

            $sql = "INSERT INTO produtos (titulo, autor, categoria, estoque, valor, descricao)
                    VALUES (:titulo, :autor, :categoria, :estoque, :valor, :descricao)";

            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(":titulo", $dados['titulo'], PDO::PARAM_STR);
            $stmt->bindParam(":autor", $dados['autor'], PDO::PARAM_STR);
            $stmt->bindParam(":categoria", $dados['categoria'], PDO::PARAM_STR);
            $stmt->bindParam(":estoque", $dados['estoque'], PDO::PARAM_INT);
            $stmt->bindParam(":valor", $dados['valor']);
            $stmt->bindParam(":descricao", $dados['descricao'], PDO::PARAM_STR);

            $stmt->execute();
            return (int) $pdo->lastInsertId();

        } catch (PDOException $e) {
            echo "Erro ao inserir produto: " . $e->getMessage();
            exit;
        }
    }
}



