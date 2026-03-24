<?php

require_once('conexao.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$nome = filter_input(type: INPUT_POST, var_name: 'nome', filter: FILTER_DEFAULT);
$sobrenome = filter_input(type: INPUT_POST, var_name: 'sobrenome', filter: FILTER_DEFAULT);
$dataNascimento = filter_input(type: INPUT_POST, var_name: 'dataNascimento', filter: FILTER_DEFAULT);
$cpf = filter_input(type: INPUT_POST, var_name: 'cpf', filter: FILTER_DEFAULT);

if (empty($nome) || empty($sobrenome) || empty($dataNascimento) || empty($cpf)) {
    header('Location: index.php?status=erro&message=Preencha todos os campos!');
    exit();
}

if (!preg_match('/^\d{3}\.\d{3}\.\d{3}-\d{2}$/', $cpf)) {
    header('Location: index.php?status=erro&message=CPF deve estar no formato XXX.XXX.XXX-XX');
    exit();
}
try{
    $sql = "INSERT INTO cadastro (nome, sobrenome, dataNascimento, cpf) VALUES (:nome, :sobrenome, :dataNascimento, :cpf)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':sobrenome', $sobrenome);
    $stmt->bindParam(':dataNascimento', $dataNascimento);
    $stmt->bindParam(':cpf', $cpf);
    $stmt->execute();

    header('Location: index.php?status=cadastrado');
    exit();
    
}catch(PDOException $e){
    header('Location: index.php?status=erro&message=Erro ao cadastrar: ' . $e->getMessage());
    exit();
}
} else {
    header('Location: index.php');
    exit();
}

?>