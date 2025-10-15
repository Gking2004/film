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
<h2>Per ogni film prodotto dopo il 2000, il codice, il titolo e l’incasso totale di tutte le sue proiezioni</h2>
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
$querySale = "SELECT DISTINCT f.Titolo,f.Id_film,SUM(p.Incasso) as Incasso
FROM Cinema_Films f 
JOIN Cinema_Proiezione p on p.Id_Film=f.Id_film
WHERE f.Anno>2000
GROUP BY f.Titolo";
stampaTabella($conn, $querySale, ['Titolo' => 'Titolo', 'Id_film' => 'Codice','Incasso' => 'Incasso Film']);


?>

<h2>Il numero di attori dei film in cui appaiono solo attori nati prima del 1970</h2>
<?php
// Query 1: Numero di sale per ogni città
$queryIncassi = "SELECT DISTINCT f.Titolo,COUNT(a.Nome) as Numero_Attori
FROM Cinema_Attori a
JOIN Cinema_Recitazioni r on r.Id_Attore=a.Id_Attore 
JOIN Cinema_Films f on f.Id_film=r.Id_Film
WHERE a.Anno<1970
GROUP BY f.Titolo";
stampaTabella($conn, $queryIncassi, ['Titolo' => 'Film','Numero_Attori' => 'Numero']);
$conn->close();
?>
</body>
</html>
