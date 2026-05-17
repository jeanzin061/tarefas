<?php
include "conexao.php";
session_start();

if(!isset($_SESSION["usuario_id"])){
    header("Location: login.php");
    exit;
}

if($_POST){
    $titulo = $_POST["titulo"];
    $descricao = $_POST["descricao"];
    $cep = $_POST["cep"];
    $endereco = $_POST["endereco"];

    $stmt = $pdo->prepare("INSERT INTO tarefas (titulo, descricao, cep, endereco, usuario_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$titulo, $descricao, $cep, $endereco, $_SESSION["usuario_id"]]);

    header("Location: index.php");
    exit;
}
?>

<?php include "layout.php"; ?>

<div class="container mt-4">
    <h2>Nova Tarefa</h2>

    <form method="POST">
        <input class="form-control mb-2" name="titulo" placeholder="Título" required>

        <textarea class="form-control mb-2" name="descricao" placeholder="Descrição"></textarea>

        <input class="form-control mb-2" id="cep" name="cep" placeholder="Digite o CEP">

        <input class="form-control mb-2" id="endereco" name="endereco" placeholder="Endereço automático">

        <button class="btn btn-success">Salvar</button>
    </form>
</div>

<script>
document.getElementById("cep").addEventListener("blur", function () {
    fetch("https://viacep.com.br/ws/" + this.value + "/json/")
    .then(response => response.json())
    .then(data => {
        document.getElementById("endereco").value =
            data.logradouro + " - " + data.bairro;
    });
});
</script>