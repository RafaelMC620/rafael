<form action="venda/inserir.php">
    <h1 class="text-light">Cadastro de venda:</h1>
    <label class="text-light" for="data">Informe o dia</label>
    <input class="form-control" required name="data" type="date" name="data" id="">
    <label class="text-light" for="produto_vendido">Qual o produto?</label>
    <select class="form-control" required name="produto_vendido" name="produto_vendido" id="">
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
    <select class="form-control" required name="operacao" name="operacao" id="">
        <option value="entrada">Entrada</option>
        <option value="saida">Saída</option>
    </select>

    <button class="form-control mt-4 btn btn-warning" type="submit">Cadastrar</button>
</form>





<h2 class="fw-bold text-light mt-12">Lista de Produtos</h2>

<?php
include('conexao.php');
$select = "SELECT * FROM venda ORDER BY prod_vendido ASC";
$result = $conn->query($select);
?>

<table class="table table-hover table-striped table-bordered shadow-sm rounded">
    <thead class="table-warning">
        <th>Produto Vendido</th>
        <th>Data</th>
        <th>Operação</th>
        <th class="text-center">Ação</th>
    </thead>

    <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($venda = $result->fetch_object()) {

                echo "<tr>
                            <td>$venda->prod_vendido</td>
                            <td>$venda->data</td>
                            <td>$venda->operacao</td>";


                echo "
                        <td class='text-center'>
                        <a class='btn btn-warning btn-sm me-1' href='?pagina=editarV&id=$venda->id'>Editar</a>

                            <button class='btn btn-danger btn-sm' data-bs-toggle='modal'
                                data-bs-target='#modalExcluir$venda->id'>Excluir</button>

                            <div class='modal fade' id='modalExcluir$venda->id' tabindex='-1'>
                                <div class='modal-dialog'>
                                    <div class='modal-content'>
                                        <div class='modal-header'>
                                            <h5 class='modal-title'>Confirmar Exclusão</h5>
                                            <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
                                        </div>
                                        <div class='modal-body'>
                                            Deseja realmente excluir a venda <strong>$venda->prod_vendido</strong>?
                                        </div>
                                        <div class='modal-footer'>
                                            <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Cancelar</button>
                                            <a href='venda/apagar.php?id=$venda->id' class='btn btn-danger'>Excluir</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>";
            }
        } else {
            echo "
                    <tr>
                        <td colspan='4' class='text-center text-secondary p-3'>
                            Nenhuma venda encontrada
                        </td>
                    </tr>
                ";
        }
        ?>
    </tbody>
</table>