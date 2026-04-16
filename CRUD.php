<?php

$messaggio = "";
$utenti = [];

/*richeste  post*/
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $azione = $_POST["azione"];

    switch ($azione) {

        case "CREATE":

            $nome = $_POST["nome"];
            $email = $_POST["email"];

            $sql = "INSERT INTO persona(nome,email) VALUES(:nome,:email)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":nome" => $nome,
                ":email" => $email
            ]);

            $messaggio = "Utente inserito";
        break;


        case "UPDATE":

            $id = $_POST["id"];
            $nome = $_POST["nome"];
            $email = $_POST["email"];

            $sql = "UPDATE persona
                    SET nome=:nome, email=:email
                    WHERE id=:id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":id" => $id,
                ":nome" => $nome,
                ":email" => $email
            ]);

            $messaggio = "Utente aggiornato";
        break;


        case "DELETE":

            $id = $_POST["id"];

            $sql = "DELETE FROM persona WHERE id=:id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":id" => $id
            ]);

            $messaggio = "Utente eliminato";
        break;
    }
}


/*cercare utente*/
if (isset($_GET["nome"])) {

    $nome = $_GET["nome"];

    $sql = "SELECT * FROM persona WHERE nome=:nome";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":nome" => $nome
    ]);

    $utenti = $stmt->fetchAll();
}


/* vedre tutto(stapare) */
if (isset($_GET["tutti"])) {

    $sql = "SELECT * FROM persona";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $utenti = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<title>Dashboard Utenti</title>
</head>
<body>

<h1>Dashboard Utenti</h1>

<?php echo $messaggio; ?>

<hr>

<h2>Aggiungi Utente (POST)</h2>

<form method="POST">
    <input type="hidden" name="azione" value="CREATE">

    Nome:<br>
    <input type="text" name="nome"><br><br>

    Email:<br>
    <input type="email" name="email"><br><br>

    <button type="submit">Inserisci</button>
</form>

<hr>

<h2>Cerca Utente (GET)</h2>

<form method="GET">

    Nome:<br>
    <input type="text" name="nome">

    <button type="submit">Cerca</button>
</form>

<br>

<form method="GET">
    <button type="submit" name="tutti">Vedi Tutti</button>
</form>

<br>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Email</th>
</tr>

<?php foreach($utenti as $u): ?>

<tr>
    <td><?php echo $u["id"]; ?></td>
    <td><?php echo $u["nome"]; ?></td>
    <td><?php echo $u["email"]; ?></td>
</tr>

<?php endforeach; ?>

</table>

<hr>

<h2>Modifica Utente (PUT)</h2>

<form method="POST">

    <input type="hidden" name="azione" value="UPDATE">

    ID:<br>
    <input type="number" name="id"><br><br>

    Nome:<br>
    <input type="text" name="nome"><br><br>

    Email:<br>
    <input type="email" name="email"><br><br>

    <button type="submit">Aggiorna</button>

</form>

<hr>

<h2>Elimina Utente (DELETE)</h2>

<form method="POST">

    <input type="hidden" name="azione" value="DELETE">

    ID:<br>
    <input type="number" name="id"><br><br>

    <button type="submit">Elimina</button>

</form>

</body>
</html>
