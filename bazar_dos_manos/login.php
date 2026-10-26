
<?php
session_start();

if (isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"] ?? "";
    $senha = $_POST["senha"] ?? "";

    if ($usuario === "mbelo" && $senha === "patasdegalinha") {
        session_regenerate_id(true);
        $_SESSION["usuario"] = $usuario;

        header("Location: index.php");
        exit;
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - Bazar</title>
</head>
<body>
    <h1>Login - Bazar</h1>

    <form method="post">
        <label for="usuario">Usuário:</label>
        <input type="text" id="usuario" name="usuario" required>

        <br><br>

        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required>

        <br><br>

        <button type="submit">Entrar</button>
    </form>

    <p><?php echo htmlspecialchars($erro); ?></p>
</body>
</html>
