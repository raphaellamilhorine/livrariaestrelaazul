<?php

namespace App\Controllers;

// Importa o Model de Produto
use App\Models\Produto;

class ProdutoController {

    //Busca os produtos e chama a tela de listar
    public function listar() {
        //Chama a model e a função que busca os dados e guarda na variável
        $lista_produtos = Produto::buscarTodos();

        //Envia os dados para a tela
        render("produtos/lista_produtos.php", [
            'title' => "Lista de Produtos",
            'produtos' => $lista_produtos
        ]);
    }

    //Exibe o formulário de cadastro
    public function inserir() {
        render("produtos/form_produtos.php", [
            'title' => "Cadastrar Produto"
        ]);
    }

    //Salva o produto no BD
    public function salvar() {
        //Limpa e recebe os dados do formulário
        $dados = [
            'titulo' => filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_SPECIAL_CHARS),
            'autor' => filter_input(INPUT_POST, 'autor', FILTER_SANITIZE_SPECIAL_CHARS),
            'categoria' => filter_input(INPUT_POST, 'categoria', FILTER_SANITIZE_SPECIAL_CHARS),
            'estoque' => filter_input(INPUT_POST, 'estoque', FILTER_SANITIZE_NUMBER_INT),
            'valor' => filter_input(INPUT_POST, 'valor', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION),
            'descricao' => filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS)
        ];

        //cria lista de erros
        $erros = [];

        //Validação simples
        if (empty($dados['titulo'])) {
            $erros[] = "O campo TÍTULO não pode ficar em branco!";
        }

        if (empty($dados['autor'])) {
            $erros[] = "O campo AUTOR não pode ficar em branco!";
        }

        if (empty($dados['valor'])) {
            $erros[] = "O campo VALOR não pode ficar em branco!";
        }

        //Se não houver erros → salvar
        if (empty($erros)) {
            $id = Produto::salvar($dados);
            header("Location: /produtos");
            exit;
        
        //Se houver erros → retorna ao formulário
        } else {
            $_SESSION['erros'] = $erros;
            $_SESSION['dados'] = $dados;

            header("Location: /produtos/inserir");
            exit;
        }
    }
}


