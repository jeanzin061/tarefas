<?php
include "conexao.php";
session_start();

$erro = "";

if($_POST){
    $usuario = $_POST["usuario"];
    $senha = md5($_POST["senha"]);

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario=? AND senha=?");
    $stmt->execute([$usuario,$senha]);
    $user = $stmt->fetch();

    if($user){
        $_SESSION["usuario_id"] = $user["id"];
        $_SESSION["usuario"] = $user["usuario"];
        header("Location: index.php");
        exit;
    } else {
        $erro = "Login inválido!";
    }
}
?>

<?php include "layout.php"; ?>

<div class="card p-4">
    <h3>Login</h3>

    <?php if($erro): ?>
        <div class="alert alert-danger"><?=$erro?></div>
    <?php endif; ?>

    <form method="POST">
        <input class="form-control mb-2" name="usuario" placeholder="Usuário">
        <input type="password" class="form-control mb-2" name="senha" placeholder="Senha">
        <button class="btn btn-primary">Entrar</button>
    </form>
</div>

</div></body></html>