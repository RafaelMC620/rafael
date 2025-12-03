  <h1 class="text-light"> Buscar no Estoque</h1>

        <?php if (isset($_GET['busca'])): ?>
          <div class="mb-3 text-end">
            <a href="?pagina=home" class="btn btn-light btn-sm">🔄 Limpar busca</a>
          </div>
        <?php endif; ?>

<table class="table table-hover table-striped table-bordered shadow-sm rounded">
  <thead class="table-warning">
    <th>Nome</th>
    <th>Valor</th>
    <th>Quantidade</th>
    <th>Situação</th>
  </thead>
  <tbody>
    <?php
    if (isset($_GET['busca'])) {
      $busca = $_GET['busca'];
      include('conexao.php');

      $select = "SELECT * FROM produto WHERE nome LIKE '%$busca%'";
      $result = $conn->query($select);

      if ($result->num_rows > 0) {
        while ($produto = $result->fetch_object()) {
          echo "<tr>
                  <td>$produto->nome</td>
                  <td>$produto->valor</td>
                  <td>$produto->quantidade</td>";

          echo ($produto->quantidade >= 4)
            ? "<td class='text-success fw-bold'>Estoque Alto</td>"
            : "<td class='text-danger fw-bold'>Estoque Baixo</td>";

          echo "</tr>";
        }
      } else {
        echo "
        <tr> 
            <td colspan='3' class='text-center text-secondary'>Nenhum produto encontrado</td>
        </tr>"; 
      }
    }
    ?>
  </tbody>
</table>