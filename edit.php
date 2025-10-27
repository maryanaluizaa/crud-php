<?php
require_once "config/database.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE usuarios SET nome=?, email=? WHERE id=?");
    $stmt->execute([$nome, $email, $id]);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuário</title>
</head>
<body>
  <h1>Editar Usuário</h1>
  <form method="POST">
    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?= $usuario['nome'] ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= $usuario['email'] ?>" required><br><br>

    <button type="submit">Atualizar</button>
  </form>
  <br>
  <a href="index.php">⬅️ Voltar</a>
</body>
</html>
