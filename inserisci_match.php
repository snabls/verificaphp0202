<?php
    require_once("conn.php");
    $nome = $_POST["nome_match"];
    $livello = $_POST["livello"];
    $sql = "INSERT INTO Partite(Nome, Livello) VALUES ('$nome', '$livello')";
    $res = mysqli_query($conn, $sql);
    if ($res) {
        echo "Match inserito correttamente! <br>";
        echo "<a href=index.php>Vai alla Dashboard</a>";
    } else {
        echo "Errore: " . mysqli_error($conn);
    }
?>