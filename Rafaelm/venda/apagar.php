<?php 
    include '../conexao.php';

    $id = $_GET['id'];

    $conn->query("DELETE FROM venda WHERE id = $id");

    header('location:../index.php?pagina=venda')


?>