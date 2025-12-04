  <h2 class="mb-4 text-center">Cadastro de Usuário</h2>

  <form action="/usuarios/salvar" method="POST">
    <div class="row">
      <div class="col-md-6 mb-3">
        <label>Nome completo</label>
        <input type="text" name="nome" class="form-control" required>
      </div>
      <div class="col-md-6 mb-3">
        <label>E-mail</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="col-md-4 mb-3">
        <label>CPF</label>
        <input type="text" name="cpf" class="form-control" required>
      </div>
      <div class="col-md-4 mb-3">
        <label>Celular</label>
        <input type="text" name="celular" class="form-control" placeholder="(xx) xxxxx-xxxx" required>
      </div>
      <div class="col-md-4 mb-3">
        <label>Data de Nascimento</label>
        <input type="date" name="data_nascimento" class="form-control" required>
      </div>

      <div class="col-md-4 mb-3">
        <label>Gênero</label>
        <select name="genero" class="form-select">
          <option>Masculino</option>
          <option>Feminino</option>
          <option>Outro</option>
        </select>
      </div>
      <div class="col-md-8 mb-3">
        <label>Endereço Completo</label>
        <input type="text" name="endereco" class="form-control" required>
      </div>

      <div class="col-md-6 mb-3">
        <label>Estado</label>
        <select name="estado" class="form-select">
          <option>Selecione...</option>
          <option>SP</option><option>RJ</option><option>MG</option><option>RS</option><option>BA</option>
          <option>SC</option><option>PR</option><option>PE</option><option>CE</option><option>DF</option>
        </select>
      </div>

      <div class="col-md-3 mb-3">
        <label>Senha</label>
        <input type="password" name="senha" class="form-control" required>
      </div>

      <div class="col-md-4 mb-3">
        <label>Tipo de Usuário</label>
        <select name="tipo" class="form-select">
          <option>Administrador</option>
          <option>Funcionário</option>
          <option>Cliente</option>
        </select>
      </div>
    </div>

    <div class="text-center mt-4">
      <button type="submit" class="btn btn-primary">Salvar</button>
      <a href="../home.php" class="btn btn-secondary">Voltar</a>
    </div>
  </form>



