<?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = (int)$_POST["numero"];
  } else {
    $numero = null;
  }

  if ($numero !== null) {
    if ($numero < 1 || $numero > 12) {
      $esValid = false;
    } else {
      $esValid = true;
    }
  }
?>
<!DOCTYPE html>
<html lang="ca">
<head>
  <meta charset="UTF-8">
  <title>Taula de multiplicar</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      max-width: 500px;
      margin: 40px auto;
      background-color: #f5f5f5;
    }
    h1 {
      color: #333;
      text-align: center;
    }
    form {
      display: flex;
      gap: 8px;
      margin-bottom: 24px;
    }
    input[type="number"] {
      flex: 1;
      padding: 8px 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1em;
    }
    button {
      padding: 8px 16px;
      background-color: #4a90d9;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 1em;
      cursor: pointer;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      border-radius: 8px;
      overflow: hidden;
    }
    th {
      background-color: #4a90d9;
      color: white;
      padding: 12px 16px;
      font-size: 1.1em;
    }
    td {
      padding: 10px 16px;
      font-size: 1em;
    }
    tr.parell {
      background-color: #e8e8e8;
    }
    tr.senar {
      background-color: white;
    }
    .error {
      background-color: #ffe0e0;
      border: 2px solid #e74c3c;
      border-radius: 8px;
      padding: 20px;
      text-align: center;
      color: #c0392b;
      font-size: 1.1em;
    }
  </style>
</head>
<body>

  <h1>Taula de multiplicar</h1>

  <form action="index.php" method="POST">
    <input type="number" name="numero" placeholder="Escriu un número (1-12)" value="<?= $numero ?? '' ?>">
    <button type="submit">Generar</button>
  </form>

  <?php if ($numero !== null): ?>

    <?php if (!$esValid): ?>

      <div class="error">
        Error: El número <?= $numero ?> ha de ser entre 1 i 12.
      </div>

    <?php else: ?>

      <table>
        <thead>
          <tr><th><?= $numero ?> × ...</th><th>Resultat</th></tr>
        </thead>
        <tbody>
          <?php for ($i = 1; $i <= 10; $i++): ?>
            <?php $classe = ($i % 2 == 0) ? "parell" : "senar"; ?>
            <tr class="<?= $classe ?>">
              <td><?= $numero ?> × <?= $i ?></td>
              <td><strong><?= $numero * $i ?></strong></td>
            </tr>
          <?php endfor; ?>
        </tbody>
      </table>

    <?php endif; ?>

  <?php endif; ?>

</body>
</html>