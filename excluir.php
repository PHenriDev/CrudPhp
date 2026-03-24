<?php

require_once 'conexao.php';

if (isset($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id) {
        echo "Erro: ID inválido.";
        exit();
    }

    try {
        $sql = "DELETE FROM cadastro WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        header('Location: index.php?status=excluido');
        exit();
    } catch (PDOException $e) {
        echo "Erro ao excluir: " . $e->getMessage();
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}

?>