<?php
include "conexao.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $data = $_GET['data'];
    $produto_vendido = $_GET['produto_vendido'];
    $operacao = $_GET['operacao'];
    $select = "SELECT * FROM venda WHERE id = $id";
    $result = $conn->query($select);
    $venda = $result->fetch_object();
}
?>

<div class="container d-flex justify-content-center ">
    <div class="col-12 col-md-6 bg-dark p-4 shadow rounded">
        <h2 class="text-warning fw-bold text-center mb-4">Atualizar Produtos</h2>

        <form action="venda/atualizar.php" method="get">
           <input type="hidden" name="id" value="<?= $venda->id ?>">



            <label class="text-light" for="data">Informe o dia</label>
            <input class="form-control" required name="data" type="date" value="<?= $venda->data ?>" name="data" id="">

            <label class="text-light" for="produto_vendido">Qual o produto?</label>
            <select class="form-control" required name="produto_vendido" value="<?= $venda->produto_vendido ?>" name="produto_vendido" id="">
                <?php

                include('conexao.php');

                $select = "SELECT * FROM produto ORDER BY nome ASC";
                $result = $conn->query($select);

                while ($produto = $result->fetch_object()) {

                    echo "<option value = '$produto->nome'>$produto->nome</option>";
                }
                ?>

            </select>

            <label class="text-light" for="operacao">Qual a operacão?</label>
            <select class="form-control" required name="operacao" value="<?= $venda->operacao ?>" name="operacao" id="">
                <option value="entrada">Entrada</option>
                <option value="saida">Saída</option>
            </select>

            <button class="mt-4 btn btn-warning w-100" type="submit">Atualizar</button>
        </form>
    </div>
</div>