<?php
// Connessione al database
include 'connessione.php';

// Controlla che tutti i dati siano ricevuti
if (!isset($_POST["select"],$_POST["nameTable"], $_POST["id_change"])) {
    die("Errore: dati mancanti.");
}

$id = intval($_POST["select"]); // ID numerico
$tab_name = $_POST["nameTable"];
$id_change = $_POST["id_change"];

$stmt = $conn->prepare("DELETE FROM $tab_name WHERE $id_change=?");
$stmt->bind_param("i",$id);

// Esegui la query e controlla il risultato
if ($stmt->execute()) {
    if ($conn->affected_rows > 0) {
         echo "Eliminazione avvenuta con successo!";
    } else {
        echo "Nessuna eliminazione apportata.";
    }
} else {
    echo "Errore nel'eliminazione: " . $stmt->error;
}
if (isset($_POST["nameTable2"], $_POST["id_change2"])) {
$tab_name2 = $_POST["nameTable2"];
$id_change2 = $_POST["id_change2"];

$stmt = $conn->prepare("DELETE FROM $tab_name2 WHERE $id_change2=?");
$stmt->bind_param("i",$id);

// Esegui la query e controlla il risultato
if ($stmt->execute()) {
    if ($conn->affected_rows > 0) {
         echo "<br>";
    } else {
        echo "Nessuna eliminazione apportata.";
    }
} else {
    echo "Errore nel'eliminazione: " . $stmt->error;
} 
}
// Chiudi la connessione
$stmt->close();
$conn->close();
?>
