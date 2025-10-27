<?php
require_once "config/database.php";

$stmt = $conn->prepare("SELECT * FROM usuarios ORDER BY id DESC");
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>CRUD PHP</title>
</head>
<body>
  <h1>Lista de Usuários</h1>
  <a href="create.php">➕ Novo Usuário</a>
  <table border="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>ID</th>
      <th>Nome</th>
      <th>Email</th>
      <th>Ações</th>
    </tr>
    <?php foreach ($usuarios as $u): ?>
      <tr>
        <td><?= $u['id'] ?></td>
        <td><?= $u['nome'] ?></td>
        <td><?= $u['email'] ?></td>
        <td>
          <a href="edit.php?id=<?= $u['id'] ?>">✏️ Editar</a> |
          <a href="delete.php?id=<?= $u['id'] ?>" onclick="return confirm('Tem certeza?')">🗑️ Excluir</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
