<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>DOGÃO DA UP</title>
</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<body>

<div class="container">
    <div class="mb-3">
    <h1>LANCHONETE DA UP</h1>
    <form method="post">
        <div class="mb-3">
        NOME DO CLIENTE <input type="text" name="cliente"><br><br>
  <label for="meuSelect" class="form-label">Lanches</label>
  <select class="form-select" id="meuSelect" aria-label="Seleção de exemplo">
    <option selected>Escolha o tamanho do lanche</option>
    <option value="1">LANCHE</option>
    <option value="2">BATATA</option>
    <option value="3">REFRIGERANTE</option>
  </select>
  <div>
  <input type="checkbox" id="combos" name="combo1" value="ativo">
    <label for="opcao1">COMBO 1</label>
  <input type="checkbox" id="combos" name="combo2" value="ativo">
    <label for="opcao1">COMBO 2</label>
  <input type="checkbox" id="combos" name="combo3" value="ativo">
    <label for="opcao1">COMBO 3</label>
    </div>
    
</div>

</div>
</form>
</div>
    </div>

</div><



<?php
if (isset($_POST["nota1"], $_POST["nota2"], $_POST["nota3"])) {

    $notas = array(
        $_POST["nota1"],
        $_POST["nota2"],
        $_POST["nota3"]
    );

    $soma = 0;

    foreach ($notas as $nota) {
        $soma += $nota;
    }

    $media = $soma / count($notas);

    echo "<h2>Resultado</h2>";
    echo "Notas: " . implode(", ", $notas) . "<br>";
    echo "Média: " . number_format($media, 2, ",", ".") . "<br>";

    if ($media >= 6) {
        echo "Situação: APROVADO";
    } else {
        echo "Situação: REPROVADO";
    }
}
?>

</body>
</html>