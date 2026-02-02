<?php
    require_once("conn.php");
    $id_match = $_GET["id_match"];
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $nome_giocatore = $_POST["nome_giocatore"];
        $livello = $_POST["livello"];
        $sql = "SELECT livello, stato FROM Partite WHERE id = $id_match";
        $res = mysqli_query($conn, $sql);
        $livello_match = mysqli_fetch_assoc($res)["livello"];
        $stato_match = mysqli_fetch_assoc($res)["stato"];
        if($livello != $livello_match  || $stato_match == "CHIUSO"){
            echo "Errore: il livello del giocatore non corrisponde al livello del match oppure il match è chiuso! <br>";
            echo "<a href=inserisci_giocatore.php?id_match=$id_match>Vai all'Inserimento Giocatore</a>";
            exit;
        }
        $sql = "INSERT INTO Giocatori(nome, livello) VALUES ('$nome_giocatore', '$livello')";
        $res = mysqli_query($conn, $sql);
        $sqltogetplayerid = "SELECT id FROM Giocatori WHERE nome = '$nome_giocatore'";
        $res = mysqli_query($conn, $sqltogetplayerid);
        $playerid = mysqli_fetch_assoc($res)["id"];
        $sql = "INSERT INTO Iscrizioni(id_match, id_giocatore) VALUES ($id_match, $playerid)";
        $res = mysqli_query($conn, $sql);
        if($res){
            echo "Giocatore inserito correttamente! <br>";
            echo "<a href=index.php>Vai alla Dashboard</a>";
        }else{
            echo "Errore: " . mysqli_error($conn);
        }
    }
?>
<!doctype html>
<html>
    <head>
        <title>Gestione Club Padel - Inserisci giocatore</title>
    </head>
    <body>
        <h1>Inserisci giocatore</h1>
        <form action="inserisci_giocatore.php" method="POST">
            <label>Nome: </label>
            <input type="text" name="nome_giocatore" required>
            <br>
            <label>Livello: </label>
            <select name="livello" required>
                <option value="Principiante">Principiante</option>
                <option value="Medio">Medio</option>
                <option value="Avanzato">Avanzato</option>
            </select>
            <br>
            <label>Match: </label>
            <select name="nome_match">
                <?php
                    require_once("conn.php");
                    $sql = "SELECT nome FROM Partite";
                    $res = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_assoc($res)){
                        echo "<option>$row[nome]</option>";
                    }
                ?>
            </select>
            <br>
            <button type="submit">Inserisci giocatore</button>
        </form>
    </body>
</html>