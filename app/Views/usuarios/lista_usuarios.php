  <h2 class="text-center mb-4">Usuários Cadastrados</h2>

  <table class="table table-striped table-bordered">
    <thead class="table-dark">
      <tr>
        <th>Nome Completo</th>
        <th>E-mail</th>
        <th>CPF</th>
        <th>Celular</th>
        <th>Data de Nascimento</th>
        <th>Gênero</th>
        <th>Endereço Completo</th>
        <th>Estado</th>
        <th>Senha</th>
        <th>Tipo</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($usuarios as $u): ?>
        <tr>
          <td><?= $u['nome'] ?></td>
          <td><?= $u['email'] ?></td>
          <td><?= $u['cpf'] ?></td>
          <td><?= $u['celular'] ?></td>
          <td><?= $u['data_nascimento'] ?></td>
          <td><?= $u['genero'] ?></td>
          <td><?= $u['endereco'] ?></td>
          <td><?= $u['estado'] ?></td>
          <td><?= $u['tipo'] ?></td>
          </td>
        </tr>
        <tr>
          <td>João Silva</td>
          <td>joao@email.com</td>
          <td>111.222.333-44</td>
          <td>(21) 99999-8888</td>
          <td>12/99/2000</td>
          <td>Outro</td>
          <td>Rua das Dores, 60, São José</td>
          <td>SP</td>
          <td>12/99/2000</td>
          <td>Administrador</td>

          <td>
            <button class="btn btn-warning btn-sm">Editar</button>
            <button class="btn btn-danger btn-sm">Excluir</button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="text-center">
    <a href="../usuarios/inserir" class="btn btn-success">Novo Usuário</a>
  </div>