<?php

require_once "config/connection.php";
include "templates/header.php";

$sql = "SELECT jogos.*, categorias.nome AS categoria
        FROM jogos
        LEFT JOIN categorias
        ON jogos.categoria_id = categorias.id";

$resultado = $conn->query($sql);

?>

<h1>Lista de Jogos</h1>

<table class="table table-striped">

    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Categoria</th>
            <th>Ações</th>
        </tr>
    </thead>

    <tbody>

        <?php while($jogo = $resultado->fetch_assoc()){ ?>

        <tr>

            <td><?= $jogo['id']; ?></td>

            <td><?= $jogo['nome']; ?></td>

            <td>R$ <?= number_format($jogo['preco'],2,",","."); ?></td>

            <td><?= $jogo['categoria']; ?></td>

            <td>

                <a href="edit_game.php?id=<?= $jogo['id']; ?>"
                   class="btn btn-warning btn-sm">
                   Editar
                </a>

                <a href="delete_game.php?id=<?= $jogo['id']; ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Tem certeza que deseja excluir este jogo?');">
                   Excluir
                </a>

            </td>

        </tr>

        <?php } ?>

    </tbody>

</table>

<?php include "templates/footer.php"; ?>