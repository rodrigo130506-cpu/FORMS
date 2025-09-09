<?php
// Iniciar sessão para manter mensagens e valores
session_start();

// Inicializar arrays
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$success = $_SESSION['success'] ?? false;

// Limpar mensagens da sessão
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['success']);
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cadastro de Pessoa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<div class="container py-5">
  <h1>Cadastro de Pessoa</h1>
  <?php if ($success): ?>
    <div class="alert alert-success">Salvo com sucesso!</div>
  <?php endif; ?>
  <form method="post" action="processa.php">
    <div class="row g-3">
      <?php
      $fields = [
        'nome' => 'Nome',
        'email' => 'Email',
        'telefone' => 'Telefone',
        'cpf' => 'CPF',
        'endereco' => 'Endereço',
        'cidade' => 'Cidade',
        'estado' => 'Estado',
        'cep' => 'CEP',
        'data_nascimento' => 'Data de Nascimento',
        'login' => 'Login'
      ];
      foreach ($fields as $name => $label):
        $value = htmlspecialchars($old[$name] ?? '');
        $invalid = isset($errors[$name]) ? 'is-invalid' : '';
      ?>
        <div class="col-12">
          <label for="<?= $name ?>" class="form-label"><?= $label ?></label>
          <input type="<?= $name === 'email' ? 'email' : 'text' ?>" class="form-control <?= $invalid ?>" id="<?= $name ?>" name="<?= $name ?>" value="<?= $value ?>">
          <?php if (isset($errors[$name])): ?>
            <div class="invalid-feedback"><?= $errors[$name] ?></div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>

      <div class="col-12">
        <button type="submit" class="btn btn-primary">Enviar</button>
      </div>
    </div>
  </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
