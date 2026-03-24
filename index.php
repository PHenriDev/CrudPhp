<?php 

require_once 'conexao.php';

$sql = "SELECT * FROM cadastro ORDER BY id DESC";
$statement = $pdo->query($sql);
$registros = $statement->fetchAll(PDO::FETCH_ASSOC);

?>

<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Cadastro</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
      body {
        background-color: #f8f9fa;
      }
      .navbar-brand {
        font-weight: bold;
      }
      .card-header {
        background-color: #343a40;
        color: white;
      }
    </style>
  </head>
  <body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
      <div class="container">
        <a class="navbar-brand" href="index.php"><i class="fas fa-address-book me-2"></i>Sistema de Cadastro</a>
      </div>
    </nav>

    <main class="container">

      <?php if (isset($_GET["status"])) : ?>
        <div class="alert alert-<?php echo $_GET["status"] === "erro" ? "danger" : "success"; ?> alert-dismissible fade show" role="alert">
          <?php 
            if (isset($_GET["mensagem"])) {
              echo htmlspecialchars($_GET["mensagem"]);
            } else {
              if ($_GET["status"] === "cadastrado") echo "Cadastro realizado com sucesso!";
              if ($_GET["status"] === "atualizado") echo "Registro atualizado com sucesso!";
              if ($_GET["status"] === "excluido") echo "Registro excluído com sucesso!";
            }
          ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <div class="card shadow-sm mb-4">
        <div class="card-header">
          <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Novo Cadastro</h5>
        </div>
        <div class="card-body">
          <form action="cadastrar.php" method="post">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="nome" class="form-label">Nome</label>
                <input autocomplete="off" id="nome" placeholder="Nome" class="form-control" type="text" name="nome" required>
              </div>
              <div class="col-md-6">
                <label for="sobrenome" class="form-label">Sobrenome</label>
                <input autocomplete="off" id="sobrenome" placeholder="Sobrenome" class="form-control" type="text" name="sobrenome" required>
              </div>
              <div class="col-md-6">
                <label for="dataNascimento" class="form-label">Data de Nascimento</label>
                <input autocomplete="off" id="dataNascimento" class="form-control" type="date" name="dataNascimento" required>
              </div>
              <div class="col-md-6">
                <label for="cpf" class="form-label">CPF</label>
                <input autocomplete="off" id="cpf" placeholder="000.000.000-00" class="form-control" type="text" name="cpf" maxlength="14" oninput="formatarCPF(this)" required>
              </div>
              <div class="col-12 text-end">
                <button type="submit" class="btn btn-success"><i class="fas fa-save me-2"></i>Cadastrar</button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="card shadow-sm">
        <div class="card-header">
          <h5 class="mb-0"><i class="fas fa-users me-2"></i>Registros</h5>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover table-bordered">
              <thead class="table-dark">
                <tr>
                  <th>ID</th>
                  <th>Nome Completo</th>
                  <th>Data de Nascimento</th>
                  <th>CPF</th>
                  <th class="text-center">Ações</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($registros) > 0): ?>
                  <?php foreach ($registros as $row): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($row["id"]); ?></td>
                      <td><?php echo htmlspecialchars($row["nome"] . " " . $row["sobrenome"]); ?></td>
                      <td><?php echo htmlspecialchars(date("d/m/Y", strtotime($row["dataNascimento"]))); ?></td>
                      <td><?php echo htmlspecialchars($row["cpf"]); ?></td>
                      <td class="text-center">
                        <a href="visualizar.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-primary" title="Visualizar"><i class="bi bi-person fs-5"></i></a>
                        <a href="editar.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-warning" title="Editar"><i class="bi bi-person-gear fs-5"></i></a>
                        <a href="excluir.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir este registro?');" title="Excluir"><i class="bi bi-person-dash-fill fs-5"></i></a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="5" class="text-center">Nenhum registro encontrado.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </main>
    
    <footer class="text-center text-muted py-4">
      <p>&copy; <?php echo date("Y"); ?> Sistema de Cadastro.</p>
    </footer>

    <script>
     function formatarCPF(input) {
       let cpf = input.value.replace(/\D/g, "");
       cpf = cpf.replace(/(\d{3})(\d)/, "$1.$2");
       cpf = cpf.replace(/(\d{3})(\d)/, "$1.$2");
       cpf = cpf.replace(/(\d{3})(\d{1,2})/, "$1-$2");
       input.value = cpf;
     }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>