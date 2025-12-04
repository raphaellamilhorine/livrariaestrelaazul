<?php 
session_start(); // Inicia a sessão

// Importa o autoload do Composer
require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\UsuarioController;
use App\Controllers\ProdutoController;

// Função para renderizar telas com template
function render($view, $data = []) {
    extract($data);
    ob_start();
    require __DIR__ . '/../app/Views/' . $view;
    $content = ob_get_clean();
    require __DIR__ . '/../app/Views/layouts/base.php';
}

// Função para renderizar sem template (ex: home)
function render_sem_template($view, $data = []) {
    extract($data);
    ob_start();
    require __DIR__ . '/../app/Views/' . $view;
}

// Obtém a URL atual
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

//Rotas Principais
if ($url == '/' || $url == '/index.php') { 
    render_sem_template('home.php', [
        'title' => 'Bem-vindo!',
        'lenda' =>'Agora eu sou uma lenda do PHP!'
    ]);
}
else if ($url == "/sobre") {
    render('sobre.php', ['title' => 'Sobre a página!']);
}


//Usuários
else if ($url == "/usuarios") {
    $controller = new UsuarioController();
    $controller->listar();
}
else if ($url == "/usuarios/inserir") {
    render('usuarios/form_usuarios.php', ['title' => 'Cadastrar Usuário!']);
}
else if ($url == "/usuarios/salvar" && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $controller = new UsuarioController();
    $controller->salvar();
}

//Produtos
else if ($url == "/produtos") {
    $controller = new ProdutoController();
    $controller->listar();
}
else if ($url == "/produtos/inserir") {
    $controller = new ProdutoController();
    $controller->inserir();
}
else if ($url == "/produtos/salvar" && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $controller = new ProdutoController();
    $controller->salvar();
}



