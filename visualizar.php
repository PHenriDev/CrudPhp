<?php

require_once 'conexao.php';


$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: index.php?status=erro&mensagem=ID de registro inválido.');
    exit();
}
try {
    $sql = "SELECT * FROM `cadastro` WHERE id = :id";
    $statement = $pdo->prepare($sql);
    $statement->bindParam(':id', $id, PDO::PARAM_INT);
    $statement->execute();
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    
    if (!$result) {
        header('Location: index.php?status=erro&mensagem=Registro não encontrado.');
        exit();
    }

} catch (PDOException $e) {
    header('Location: index.php?status=erro&mensagem=Erro ao visualizar registro: ' . $e->getMessage());
    exit();
}
?>


<!doctype html>
<html lang="pt-br"> 
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Visualizar Cadastro</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    </head>
    <body>
        <header>

        </header>
        <main>

        </main>
        <nav class="navbar navbar-dark bg-dark mb-4">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Meu Sistema CRUD</a>
            </div>
        </nav>

        <div class="container">
            <h2>Detalhes do Cadastro</h2>
            <ul class="list-group">
                <li class="list-group-item"><strong>ID:</strong> <?php echo htmlspecialchars($result['id']); ?></li>
                <li class="list-group-item"><strong>Nome:</strong> <?php echo htmlspecialchars($result['nome']); ?></li>
                <li class="list-group-item"><strong>Sobrenome:</strong> <?php echo htmlspecialchars($result['sobrenome']); ?></li>
                <li class="list-group-item"><strong>Data de Nascimento:</strong> <?php echo htmlspecialchars($result['dataNascimento']); ?></li>
                <li class="list-group-item"><strong>CPF:</strong> <?php echo htmlspecialchars($result['cpf']); ?></li>
            </ul>

            <a href="index.php" class="btn btn-primary mt-3">Voltar</a>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    </body>
</html>