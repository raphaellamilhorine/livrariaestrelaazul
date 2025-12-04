<h2 class="text-center mb-4">Cadastro de Produto</h2>

<form action="/produtos/salvar" method="POST">
  <div class="row">
    
    <div class="col-md-6 mb-3">
      <label>Título</label>
      <input type="text" name="titulo" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
      <label>Autor</label>
      <input type="text" name="autor" class="form-control" required>
    </div>

    <div class="col-md-4 mb-3">
      <label>Categoria</label>
      <select name="categoria" class="form-select" required>
        <option>Romance</option>
        <option>Técnico ou Acadêmico</option>
        <option>Literatura Infantil</option>
        <option>Ficção Científica Social</option>
        <option>Autoajuda</option>
      </select>
    </div>

    <div class="col-md-4 mb-3">
      <label>Estoque</label>
      <input type="number" name="estoque" class="form-control" min="0" required>
    </div>

    <div class="col-md-4 mb-3">
      <label>Valor (R$)</label>
      <input type="number" name="valor" class="form-control" step="0.01" required>
    </div>

    <div class="col-12 mb-3">
      <label>Descrição</label>
      <textarea name="descricao" class="form-control" rows="3" required></textarea>
    </div>

  </div>

  <div class="text-center mt-4">
    <button type="submit" class="btn btn-primary">Salvar</button>
    <a href="/produtos" class="btn btn-secondary">Voltar</a>
  </div>

</form>




