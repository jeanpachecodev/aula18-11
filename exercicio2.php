<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Exercício 18.11 - Ingresso</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<form method="post">
  <h2>Ingressos</h2>
  <input type="number" name="idade" min="0" placeholder="Idade" required value=
  "<?php echo isset($_POST['idade']) ? htmlspecialchars($_POST['idade']) : ''; ?>"><br>
  <input type="number" step="0.01" name="valor" min="0" placeholder=
  "Valor do ingresso (R$)" required value="
  <?php echo isset($_POST['valor']) ? htmlspecialchars($_POST['valor']) : ''; ?>"><br>
  <button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idade = isset($_POST['idade']) ? intval($_POST['idade']) : null;
    $valor = isset($_POST['valor']) ? floatval(str_replace(',', '.', $_POST['valor'])) : null;

    if ($idade === null || $valor === null || $valor <= 0 || $idade < 0) {
        echo "<p style='color:red'>Informe idade e valor do ingresso válidos.</p>";
    } else {
        if ($idade < 12) {
            $preco = $valor * 0.5;
            $msg = "Criança (< 12) — paga meia";
        } elseif ($idade <= 59) {
            $preco = $valor;
            $msg = "Adulto (12–59) — paga inteira";
        } else { 
            $preco = $valor * 0.7; 
            $msg = "Idoso (≥ 60) — 30% de desconto";
        }

        $preco_format = "R$ " . number_format($preco, 2, ',', '.');
        echo "<p><strong>{$msg}</strong><br>Valor a pagar: <strong>{$preco_format}</strong></p>";
    }
}
?>
</body>
</html>

