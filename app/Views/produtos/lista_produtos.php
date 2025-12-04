<h2 class="text-center mb-4">Produtos Cadastrados</h2>

<table class="table table-striped table-bordered">
  <thead class="table-dark">
    <tr>
      <th>Título</th>
      <th>Autor</th>
      <th>Categoria</th>
      <th>Valor (R$)</th>
      <th>Estoque</th>
    </tr>
  </thead>

  <tbody>
    <?php foreach ($produtos as $p): ?>
      <tr>
        <td><?= $p['titulo'] ?></td>
        <td><?= $p['autor'] ?></td>
        <td><?= $p['categoria'] ?></td>
        <td><?= number_format($p['valor'], 2, ',', '.') ?></td>
        <td><?= $p['estoque'] ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<div class="text-center">
  <a href="/produtos/inserir" class="btn btn-success">Novo Produto</a>
</div>




