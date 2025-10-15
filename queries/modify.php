<?php
// Connessione al database
include 'connessione.php';

// Controlla che tutti i dati siano ricevuti
if (!isset($_POST["select"], $_POST["new"], $_POST["nameTable"], $_POST["variableChange"], $_POST["id_change"])) {
    die("Errore: dati mancanti.");
}

$id = intval($_POST["select"]); // ID numerico
$change = $_POST["new"]; // Nuovo valore
$tab_name = $_POST["nameTable"];
$variableChange = $_POST["variableChange"];
$id_change = $_POST["id_change"];

// Controlliamo se il valore da aggiornare è numerico o stringa
if (is_numeric($change)) {
    $stmt = $conn->prepare("UPDATE $tab_name SET $variableChange = ? WHERE $id_change = ?");
    $stmt->bind_param("ii", $change, $id); // Entrambi interi
} else {
    $stmt = $conn->prepare("UPDATE $tab_name SET $variableChange = ? WHERE $id_change = ?");
    $stmt->bind_param("si", $change, $id); // Stringa e intero
}

// Esegui la query e controlla il risultato
if ($stmt->execute()) {
    if ($conn->affected_rows > 0) {
        echo "Modifica avvenuta con successo!";
    } else {
        echo "Nessuna modifica apportata.";
    }
} else {
    echo "Errore nella modifica: " . $stmt->error;
}

// Chiudi la connessione
$stmt->close();
$conn->close();
?>
