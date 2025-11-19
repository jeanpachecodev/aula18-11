<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Exercício 18.11 - IMC</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<form method="post">
  <h2>Calculadora de IMC</h2>
  <input type="number" step="0.01" name="peso" placeholder="Peso (kg)" required value="<?php echo isset($_POST['peso']) ? htmlspecialchars($_POST['peso']) : ''; ?>"><br>
  <input type="number" step="0.01" name="altura" placeholder="Altura (m)" required value="<?php echo isset($_POST['altura']) ? htmlspecialchars($_POST['altura']) : ''; ?>"><br>
  <button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peso = isset($_POST['peso']) ? floatval(str_replace(',', '.', $_POST['peso'])) : 0;
    $altura = isset($_POST['altura']) ? floatval(str_replace(',', '.', $_POST['altura'])) : 0;

    if ($peso > 0 && $altura > 0) {
        $imc = $peso / ($altura * $altura);
        $imc_format = number_format($imc, 2, ',', '.');

        if ($imc < 18.5) {
            $classificacao = 'Abaixo do peso';
        } elseif ($imc < 25) {
            $classificacao = 'Peso normal';
        } elseif ($imc < 30) {
            $classificacao = 'Sobrepeso';
        } elseif ($imc < 35) {
            $classificacao = 'Obesidade I';
        } elseif ($imc < 40) {
            $classificacao = 'Obesidade II';
        } else {
            $classificacao = 'Obesidade III';
        }

        echo "<p>IMC: <strong>{$imc_format}</strong> — {$classificacao}</p>";
    } else {
        echo "<p style='color:red'>Informe peso e altura válidos (altura em metros).</p>";
    }
}
?>
</body>
</html>

