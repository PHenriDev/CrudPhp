<?php

require_once 'conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if(!$id) {
  header('Location: index.php?status=erro&mensagem=ID de registro inválido.');
  exit();
}
try{
$sql = "SELECT * FROM cadastro WHERE id = :id";
$statement = $pdo->prepare($sql);
$statement->bindParam(':id', $id, PDO::PARAM_INT);
$statement->execute();
$result = $statement->fetch(PDO::FETCH_ASSOC);

if (!$result) {
  header('Location: index.php?status=erro&mensagem=Registro não encontrado');
  exit();
}
} catch (PDOException $e)  {
  header('Location: index.php?status=erro&mensagem=Erro ao buscar registro para edição'. $e->getMessage());
  exit();
}

?>

<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>
    <header>

    </header>

    <nav class="navbar navbar-dark bg-dark mb-4">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">Meu Sistema CRUD</a>
      </div>
    </nav>

    <div class="container">
      <p>Seu sistema está pronto para ser estilizado.</p>
      
    </div>

    <main class="container">

    <form class="form d-flex gap-3 mt-3"action="atualizar.php" method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($result['id']); ?>">
        <input autocomplete="off" placeholder="Nome" class="form-control" type="text" name="nome" value="<?php echo htmlspecialchars($result['nome']); ?>"required>
        <input autocomplete="off" placeholder="Sobrenome" class="form-control" type="text" name="sobrenome" value="<?php echo htmlspecialchars($result['sobrenome']); ?>"required>
        <input autocomplete="off" placeholder="Data de Nascimento" class="form-control" type="date" name="dataNascimento" value="<?php echo htmlspecialchars($result['dataNascimento']); ?>"required>
        <input autocomplete="off" placeholder="CPF" class="form-control" type="text" name="cpf" maxlength="14" oninput="formatarCPF(this)" value="<?php echo htmlspecialchars($result['cpf']); ?>"required>
        <input type="submit" class="btn btn-sm btn-success" value="Atualizar">
    </form>
      
    </main>
    <script>
     function formatarCPF(input) {
       let cpf = input.value.replace(/\D/g, '');
       cpf = cpf.replace(/(\d{3})(\d)/, '$1.$2');
        cpf = cpf.replace(/(\d{3})(\d)/, '$1.$2');
        cpf = cpf.replace(/(\d{3})(\d{1,2})/, '$1-$2');
        input.value = cpf;
     }
    </script>
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>

