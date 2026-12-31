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
                <h3 class="mb-0 me-3">Lista Fornitori</h3>
                <a class="btn btn-outline-primary" href="fornitori.php?scelta=aggiungiFornitore" role="button">Aggiungi Fornitore</a>
            </div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaFornitori":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT * FROM fornitori";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption style="color: white;">Fornitori presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">Codice Fiscale/Partita IVA</th>
                                    <th scope="col">Ragione Sociale</th>
                                    <th scope="col">Indirizzo</th>
                                    <th scope="col">Specializzazione</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Numero Telefono</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.$record['CodiceFiscale'].'</th>
                                        <td><a href="fornitore.php?scelta=dettaglioFornitore&CodiceFiscale='.$record['CodiceFiscale'].'">'.$record['RagioneSociale'].'</a></td>
                                        <td>'.$record['Indirizzo'].'</td>
                                        <td>'.$record['Specializzazione'].'</td>
                                        <td>'.$record['Email'].'</td>
                                        <td>'.$record['NumeroTelefono'].'</td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun fornitore presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "aggiungiFornitore":{
                        ?>
                        <form>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputCodiceFiscale" class="form-label">Codice Fiscale/Partita IVA</label>
                                        <input type="text" class="form-control" id="inputCodiceFiscale" name="inputCodiceFiscale" placeholder="es. 01234567890" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputRagioneSociale" class="form-label">Ragione Sociale</label>
                                        <input type="text" class="form-control" id="inputRagioneSociale" name="inputRagioneSociale" placeholder="es. Rossi Ricambi S.r.l." required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputIndirizzo" class="form-label">Indirizzo</label>
                                        <input type="text" class="form-control" id="inputIndirizzo" name="inputIndirizzo" placeholder="es. Via Roma, 1">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputSpecializzazione" class="form-label">Specializzazione</label>
                                        <input type="text" class="form-control" id="inputSpecializzazione" name="inputSpecializzazione" placeholder="es. Fotocamera">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="inputEmail" name="inputEmail" placeholder="es. info@rossiricambi.it" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputTelefono" class="form-label">Numero Telefono</label>
                                        <input type="text" class="form-control" id="inputTelefono" name="inputTelefono" placeholder="es. 0521123456">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="aggiuntaFornitore">
                                    <button type="submit" class="btn btn-primary">Aggiungi il nuovo Fornitore</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        break;
                    }
                    case "aggiuntaFornitore":{
                        $codiceFiscale = $_REQUEST['inputCodiceFiscale'];
                        $ragioneSociale = $_REQUEST['inputRagioneSociale'];
                        $indirizzo = $_REQUEST['inputIndirizzo'];
                        $specializzazione = $_REQUEST['inputSpecializzazione'];
                        $email = $_REQUEST['inputEmail'];
                        $telefono = $_REQUEST['inputTelefono'];

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        $sql = "INSERT INTO fornitori(CodiceFiscale, RagioneSociale, Indirizzo, Specializzazione, Email, NumeroTelefono) VALUES(?,?,?,?,?,?)";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("ssssss", $codiceFiscale, $ragioneSociale, $indirizzo, $specializzazione, $email, $telefono);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Nuovo fornitore inserito correttamente</h3><h5>Verifica in Lista Fornitori</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo fornitore</h3></div>');
                        $db->close();
                        break;
                    }
                    default:{
                        echo('<div class="alert alert-warning" role="alert"><h4>Attenzione scelta non definita!</h4></div>');
                        break;
                    }
                }
            ?>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>