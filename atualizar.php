<?php

require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $sobrenome = filter_input(INPUT_POST, 'sobrenome', FILTER_SANITIZE_STRING);
    $dataNascimento = filter_input(INPUT_POST, 'dataNascimento', FILTER_SANITIZE_STRING);
    $cpf = filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_STRING);

    if (!$id || !$nome || !$sobrenome || !$dataNascimento || !$cpf) {
        header('Location: index.php?status=erro&mensagem=Dados inválidos para atualização.');
        exit();
    }

    try {
        $sql = "UPDATE cadastro SET nome = :nome, sobrenome = :sobrenome, dataNascimento = :dataNascimento, cpf = :cpf WHERE id = :id";
        $statement = $pdo->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        $statement->bindParam(':nome', $nome, PDO::PARAM_STR);
        $statement->bindParam(':sobrenome', $sobrenome, PDO::PARAM_STR);
        $statement->bindParam(':dataNascimento', $dataNascimento, PDO::PARAM_STR);
        $statement->bindParam(':cpf', $cpf, PDO::PARAM_STR);
        $statement->execute();

        header('Location: index.php?status=atualizado');
        exit();
    } catch (PDOException $e) {
        header('Location: index.php?status=erro&mensagem=Erro ao atualizar registro: ' . $e->getMessage());
        exit();
    }
} else {
    header('Location: index.php?status=erro&mensagem=Método de requisição inválido.');
    exit();
}
?>