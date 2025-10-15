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
I titoli dei film che non sono mai stati proiettati a Pisa

I titoli dei film che sono stati proiettati solo a Pisa

30. I titoli dei film dei quali non vi è mai stata una proiezione con incasso superiore a 500 €
<h2>Per ogni film di fantascienza, il titolo e l’incasso totale di tutte le sue proiezioni</h2>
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
$querySale = "SELECT DISTINCT f.Titolo,SUM(p.Incasso) as Incasso
FROM Cinema_Films f 
JOIN Cinema_Proiezione p on p.Id_Film=f.Id_film
JOIN Cinema_Appartenenze a on a.Id_Film=f.Id_film
JOIN Cinema_Generi g on a.Id_Genere=g.Id_Genere
WHERE g.Nome='Fantascienza'
GROUP BY f.Titolo";
stampaTabella($conn, $querySale, ['Titolo' => 'Titolo','Incasso' => 'Incasso Film']);


?>

<h2>Per ogni film di fantascienza il titolo e l’incasso totale di tutte 
le sue proiezioni successive al 1/1/01</h2>
<?php
// Query 1: Numero di sale per ogni città
$querySale = "SELECT DISTINCT f.Titolo,SUM(p.Incasso) as Incasso
FROM Cinema_Films f 
JOIN Cinema_Proiezione p on p.Id_Film=f.Id_film
JOIN Cinema_Appartenenze a on a.Id_Film=f.Id_film
JOIN Cinema_Generi g on a.Id_Genere=g.Id_Genere
WHERE g.Nome='Fantascienza' and p.Data>'2001-01-01'
GROUP BY f.Titolo";
stampaTabella($conn, $querySale, ['Titolo' => 'Titolo','Incasso' => 'Incasso Film']);
?>
<h2>Per ogni film di fantascienza che non è mai stato proiettato prima del 1/1/01 
il titolo e l’incasso totale di tutte le sue
proiezioni</h2>
<?php
// Query 1: Numero di sale per ogni città
$queryIncassi = "SELECT DISTINCT f.Titolo,SUM(p.Incasso) as Incasso
FROM Cinema_Films f 
JOIN Cinema_Proiezione p on p.Id_Film=f.Id_film
JOIN Cinema_Appartenenze a on a.Id_Film=f.Id_film
JOIN Cinema_Generi g on a.Id_Genere=g.Id_Genere
WHERE g.Nome='Fantascienza' and p.Data<'2001-01-01'
GROUP BY f.Titolo
HAVING COUNT(p.Data)=0";
stampaTabella($conn, $querySale, ['Titolo' => 'Titolo','Incasso' => 'Incasso Film','Dta'=>'Data']);
$conn->close();
?>
</body>
</html>
