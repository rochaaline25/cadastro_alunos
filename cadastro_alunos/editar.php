<?php
require __DIR__ . "/inc/funcoes.php";

$id = trim((string)($_GET["id"] ?? ""));
if ($id === "") {
    die("ID inválido.");
}

$alunos = lerAlunos();

$alunoEncontrado = null;
foreach ($alunos as $aluno) {
    if ((string)($aluno["id"] ?? "") === $id) {
        $alunoEncontrado = $aluno;
        break;
    }
}

if (!$alunoEncontrado) {
    die("Aluno não encontrado.");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Aluno</title>
  <link rel="stylesheet" href="styles/style.css">
</head>
<body>

<h1>Editar Aluno</h1>

<form action="atualizar.php" method="POST">
  <input type="hidden" name="id" value="<?= htmlspecialchars((string)$alunoEncontrado["id"]) ?>">

  <label>Nome:</label><br>
  <input
    type="text"
    name="nome"
    required
    minlength="3"
    value="<?= htmlspecialchars((string)$alunoEncontrado["nome"]) ?>"
  ><br><br>

  <label>Nota 1:</label><br>
  <input
    type="number"
    name="nota1"
    step="0.1"
    min="0"
    max="10"
    required
    value="<?= htmlspecialchars((string)$alunoEncontrado["nota1"]) ?>"
  ><br><br>

  <label>Nota 2:</label><br>
  <input
    type="number"
    name="nota2"
    step="0.1"
    min="0"
    max="10"
    required
    value="<?= htmlspecialchars((string)$alunoEncontrado["nota2"]) ?>"
  ><br><br>

  <button type="submit">Salvar alterações</button>
</form>

<br>
<a href="lista.php">Voltar para a lista</a>

</body>
</html>


