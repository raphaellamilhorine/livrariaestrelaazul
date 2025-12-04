<!DOCTYPE html>
<html>
<head>
	<title><?= $title ?></title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link href="https://fonts.googleapis.com/css?family=Nunito:400,400i,700" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="/css/style.css">
</head>
<body>

	<div class="superinfo-bg">
		<div class="superinfo">
			<p>Seg / Sex - 08:00 às 18:00</p>
			<a href="tel:+552199999999">+55 21 9999-9999</a>
			<p>Av. Doces Sonhos, 240, Arco Íris - PR</p>
		</div>
	</div>
	
	<header class="menu-bg">
		<div class="menu">
			<div class="menu-logo">
				<a href="#">Livraria Estrela Azul</a>
			</div>
			<nav class="menu-nav">
				<ul>
					<li><a href="#sobre">Sobre</a></li>
					<li><a href="#produtos">Livros</a></li>
					<li><a href="#preco">Planos</a></li>
					<li><a href="#qualidade">Qualidade</a></li>
				</ul>
			</nav>
		</div>
	</header>
	
	<h1 class="introducao">Bem vindo à Livraria<br>Estrela Azul</h1>
	<h2><?= $lenda ?></h2>
	
	<section class="sobre" id="sobre">
		<div class="sobre-info">
			<h1>Sobre</h1>
			<p>Nossa livraria nasceu com o propósito de oferecer obras que inspiram, emocionam e transformam. Aqui você encontra desde clássicos da literatura até lançamentos contemporâneos.</p>
			<p>A Estrela Azul acredita que a leitura ilumina caminhos, expande horizontes e conecta pessoas. Embarque conosco nessa aventura a fim de descobrir seu próximo livro favorito.</p>
		</div>
		<div class="sobre-img">
			<img src="/imgs/sobre1.jpg" alt="Sobre 1">
		</div>
		<div class="sobre-img">
			<img src="/imgs/sobre2.jpg" alt="Sobre 2">
		</div>
	</section>
	
	<section class="produtos" id="produtos">
		<h1>Livros</h1>
		<div class="produtos-container">
			<div class="produtos-item purple">
				<h2>Romance</h2>
				<img src="/imgs/livro1.jpg" alt="Romance">
			</div>
			<div class="produtos-item pink">
				<h2>Literatura Infantil</h2>
				<img src="/imgs/livro2.jpg" alt="Literatura Infantil">
			</div>
			<div class="produtos-item blue">
				<h2>Ficção Científica Social</h2>
				<img src="/imgs/livro3.jpg" alt="Ficção Científica Social">
			</div>
		</div>
	</section>
	
	<section class="preco" id="preco">
		<div class="preco-item">
			<h2>Básico</h2>
			<span><sup>R$</sup>19</span>
			<ul>
				<li>Recomendações Semanais</li>
				<li>Clube de Leitura</li>
				<li>Descontos Exclusivos</li>
				<li>Atendimento Prioritário</li>
			</ul>
			<a href="#">Assinar</a>
		</div>
		
		<div class="preco-item">
			<h2>Intermediário</h2>
			<span><sup>R$</sup>39</span>
			<ul>
				<li>Recomendações Semanais</li>
				<li>Clube de Leitura</li>
				<li>Descontos Exclusivos</li>
				<li>Atendimento Prioritário</li>
				<li>Pré-venda Especial</li>
			</ul>
			<a href="#">Assinar</a>
		</div>
		
		<div class="preco-item">
			<h2>Premium</h2>
			<span><sup>R$</sup>79</span>
			<ul>
				<li>Recomendações Semanais</li>
				<li>Clube de Leitura</li>
				<li>Descontos Exclusivos</li>
				<li>Atendimento Prioritário</li>
				<li>Pré-venda Especial</li>
				<li>Acesso a conteúdos digitais</li>
			</ul>
			<a href="#">Assinar</a>
		</div>
	</section>
	
	<section class="qualidade" id="qualidade">
		<div class="qualidade-item">
			<h2>Curadoria Especial</h2>
			<p>Selecionamos livros com atenção e carinho, garantindo qualidade e diversidade literária.</p>
		</div>
		
		<div class="qualidade-item">
			<h2>Entrega rápida</h2>
			<p>Seu pedido chega até você em tempo recorde, com segurança e cuidado.</p>
		</div>
		
		<div class="qualidade-item">
			<h2>Melhor Custo-benefício</h2>
			<p>Preços acessíveis e programas de fidelidade pensados para você.</p>
		</div>
		
		<div class="qualidade-item">
			<h2>Transparência</h2>
			<p>Garantimos clareza em todos os processos, da compra à entrega.</p>
		</div>
		
		<div class="qualidade-item">
			<h2>Variedade</h2>
			<p>Um catálogo completo com diversas categorias literárias.</p>
		</div>
		
		<div class="qualidade-item">
			<h2>Compromisso Ambiental</h2>
			<p>Trabalhamos com fornecedores que respeitam o meio ambiente.</p>
		</div>
		
	</section>
	
	<section class="newsletter">
		<div class="newsletter-info">
			<h1>Newsletter</h1>
			<p>Receba ofertas, novidades e lançamentos exclusivos</p>
		</div>
		<form class="newsletter-form">
			<input type="text" placeholder="Seu e-mail">
			<button type="submit">Assinar</button>
		</form>
	</section>
	
	<footer class="footer">
		<p>Livraria Estrela Azul © Todos os direitos reservados.</p>
	</footer>

</body>
</html>