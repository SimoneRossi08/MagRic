<!doctype html>
<?php
    require("../include/common.php");
?>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Magazzino Ricambi</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    </head>
    <body class="bg-dark text-light">
        <?php NavBar();?>
        <div class="container-fluid px-5 mt-3 mb-3">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <h3 class="mb-0 me-3">Lista Clienti</h3>
                <a class="btn btn-outline-primary" href="clienti.php?scelta=aggiungiCliente" role="button">Aggiungi Cliente</a>
            </div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaClienti":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT * FROM clienti";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption>Clienti presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Cognome</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Numero Telefono</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.$record['id'].'</th>
                                        <td>'.$record['nome'].'</td>
                                        <td>'.$record['cognome'].'</td>
                                        <td>'.$record['email'].'</td>
                                        <td>'.$record['numero_telefono'].'</td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun cliente presente!</h4></div>');  
                        }
                        $db->close();
                        break;
                    }
                    case "aggiungiCliente":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        ?>
                        <form>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputNome" class="form-label">Nome</label>
                                        <input type="text" class="form-control" id="inputNome" name="inputNome" placeholder="es. Mario" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputCognome" class="form-label">Cognome</label>
                                        <input type="text" class="form-control" id="inputCognome" name="inputCognome" placeholder="es. Rossi" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="inputEmail" name="inputEmail" placeholder="es. mario.rossi@example.com" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputTelefono" class="form-label">Numero Telefono</label>
                                        <input type="text" class="form-control" id="inputTelefono" name="inputTelefono" placeholder="es. 3331234567">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="aggiungiCliente">
                                    <button type="submit" class="btn btn-primary">Aggiungi il nuovo Cliente</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        break;
                    }
                    case "aggiungiCliente":{
                        $nome = $_REQUEST['inputNome'];
                        $cognome = $_REQUEST['inputCognome'];
                        $email = $_REQUEST['inputEmail'];
                        $telefono = $_REQUEST['inputTelefono'];

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        $sql = "INSERT INTO clienti(nome, cognome, email, numero_telefono) VALUES(?,?,?,?)";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("ssss", $nome, $cognome, $email, $telefono);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Nuovo cliente inserito correttamente</h3><h5>Verifica in Lista Clienti</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo cliente</h3></div>');
                        $db->close();
                        break;
                    }
                    case "cancellaCliente":{
                        $idCliente = $_REQUEST['idCliente'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        $sql = "DELETE FROM clienti WHERE id=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idCliente);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Cliente cancellato</h3><h5>Verifica in Lista Clienti</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione cliente</h3></div>');
                        $db->close();
                        break;
                    }
                    default:{
                        echo('<div class="alert alert-warning" role="alert"><h4>Attenzione scelta non definita!</h4></div>');
                        break;
                    }
                };
            ?>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>