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
<h2>I titoli dei film dei quali non vi è mai stata una proiezione con incasso superiore a 500 €</h2>
<?php
include 'connessione.php';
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
$querySale = "SELECT DISTINCT f.Titolo as Nome
FROM  Cinema_Sale s
JOIN Cinema_Proiezione p on s.Id_Sala=p.Id_Sala
JOIN Cinema_Films f on f.Id_film=p.Id_Film
WHERE p.Incasso<500
GROUP BY f.Titolo";
stampaTabella($conn, $querySale, ['Nome' => 'Nome']);

$conn->close();
?>
</body>
</html>