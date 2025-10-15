<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informazioni Film</title>
  <style>
    table {
      width: 50%;
      border-collapse: collapse;
      margin: 20px 0;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 8px;
    }
    th {
      background-color: #f4f4f4;
      text-align: left;
    }
    td {
      text-align: center;
    }
  </style>
</head>
<body>
<h2>Per ogni città, il numero di sale</h2>
<?php
include 'connessione.php';

// Funzione per eseguire query e stampare i risultati in una tabella
function stampaTabella($conn, $query, $titoloColonne) {
    $result = $conn->query($query);

    echo "<table>";
    echo "<tr>";
    foreach ($titoloColonne as $colonna) {
        echo "<th>$colonna</th>";
    }
    echo "</tr>";

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            foreach ($titoloColonne as $key => $colonna) {
                echo "<td>" . $row[$key] . "</td>";
            }
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='" . count($titoloColonne) . "'>Dati non trovati.</td></tr>";
    }

    echo "</table>";

    if ($result) {
        $result->free();
    }
}

// Query 1: Numero di sale per ogni città
$querySale = "SELECT Città, COUNT(*) as sale FROM Cinema_Sale GROUP BY Città";
stampaTabella($conn, $querySale, ['Città' => 'Città', 'sale' => 'Numero Sale']);

// Query 2: Numero di sale con più di 60 posti per ogni città
$querySale60 = "SELECT Città, COUNT(*) as sale FROM Cinema_Sale WHERE Posti > 60 GROUP BY Città";
echo "<h2>Per ogni città, il numero di sale con più di 60 posti</h2>";
stampaTabella($conn, $querySale60, ['Città' => 'Città', 'sale' => 'Numero Sale']);

// Chiudi la connessione al database
$conn->close();
?>
</body>
</html>
