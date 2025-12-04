<?php
// Em qual pasta ele está
namespace App\Models;

use PDO;
use App\Core\Database;
use PDOException;

//Mesmo nome do Arquivo
class Usuario
{
    // Aqui declaramos uma função para cada operação do CRUD

    //Busca todos os usuários no BD
    public static function buscarTodos()
    {
        // Primeiro vamos conectar no banco de dados
        // Precisamos importar o PDO antes de criar a classe
        // Como vamos utilizar arquivo DATABASE, importamos ele também
        $pdo = Database::conectar();

        // Geremos o script SQL de consulta
        $sql = "SELECT * FROM usuarios";

        // Retornamos o resultado da consulta
        return $pdo->query($sql)->fetchAll();
    }

    public static function salvar($dados)
    {
        try{
            $pdo = Database::conectar();

            $senha_criptografada = password_hash($dados['senha'], PASSWORD_BCRYPT);

            $sql = " INSERT INTO usuarios (nome, email, cpf, celular, data_nascimento, genero, endereco, estado, senha, tipo)";
            $sql .= " VALUES (:nome, :email, :cpf, :celular, :data_nascimento, :genero, :endereco, :estado, :senha, :tipo)";

            //Prepara o SQL para ser inserido no BD e limpa códigos maliciosos
            $stmt = $pdo->prepare($sql);

            //Passa as variáveis para o SQL
            $stmt->bindParam(':nome', $dados['nome'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $dados['email'], PDO::PARAM_STR);
            $stmt->bindParam(':cpf', $dados['cpf'], PDO::PARAM_STR);
            $stmt->bindParam(':celular', $dados['celular'], PDO::PARAM_STR);
            $stmt->bindParam(':data_nascimento', $dados['data_nascimento']); //aqui também fica sem o PDO::PARAM_STR          
            $stmt->bindParam(':genero', $dados['genero'], PDO::PARAM_STR);
            $stmt->bindParam(':endereco', $dados['endereco'], PDO::PARAM_STR);
            $stmt->bindParam(':estado', $dados['estado'], PDO::PARAM_STR);
            $stmt->bindParam(':senha', $senha_criptografada); //tirar o PDO da senha
            $stmt->bindParam(':tipo', $dados['tipo'], PDO::PARAM_STR); // PDO::PARAM_STR proteção do banco de dados
            //PDO = tem parametro para booleano, para inteiro e para string - o resto deixar sem parametro

            //Executa o SQL
            $stmt->execute(); 
            //Retorna o ID de registro no BD
            return (int) $pdo->lastInsertId();

        }catch (PDOException $e) { 
            echo "Erro ao inserir: " . $e->getMessage();
            exit;
        }
    }
}
