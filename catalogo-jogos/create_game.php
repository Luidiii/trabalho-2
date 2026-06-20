<?php

require_once "config/connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $descricao = $_POST["descricao"];
    $preco = $_POST["preco"];
    $imagem = $_POST["imagem"];
    $categoria_id = $_POST["categoria_id"];

    if (empty($nome)) {
        $mensagem = "O nome do jogo é obrigatório!";
    } elseif ($preco < 0) {
        $mensagem = "O preço não pode ser negativo!";
    } else {

        $sql = "INSERT INTO jogos(nome, descricao, preco, imagem, categoria_id)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssdsi",
            $nome,
            $descricao,
            $preco,
            $imagem,
            $categoria_id
        );

        $stmt->execute();

        $mensagem = "Jogo cadastrado com sucesso!";
    }
}

include "templates/header.php";

$categorias = $conn->query("SELECT * FROM categorias");
?>

<h1>Cadastrar Jogo</h1>

<?php if(isset($mensagem)){ ?>
    <div class="alert alert-info">
        <?= $mensagem ?>
    </div>
<?php } ?>

<form method="POST">

    <div class="mb-3">
        <label class="form-label">Nome</label>
        <input type="text" name="nome" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Descrição</label>
        <textarea name="descricao" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Preço</label>
        <input type="number" step="0.01" name="preco" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Imagem</label>
        <input type="text" name="imagem" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Categoria</label>

        <select name="categoria_id" class="form-select">

            <?php while($categoria = $categorias->fetch_assoc()){ ?>

                <option value="<?= $categoria['id']; ?>">
                    <?= $categoria['nome']; ?>
                </option>

            <?php } ?>

        </select>
    </div>

    <button class="btn btn-success">
        Salvar Jogo
    </button>

</form>

<?php include "templates/footer.php"; ?>