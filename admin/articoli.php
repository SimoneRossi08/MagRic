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
                <h3 class="mb-0 me-3">Lista Articoli</h3>
                <a class="btn btn-outline-primary" href="articoli.php?scelta=aggiungiArticolo" role="button">Aggiungi Articolo</a>
            </div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaArticoli":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT * FROM articoli";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption>Articoli presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Nome</th>
                                        <th scope="col">Prezzo</th>
                                        <th scope="col">Tipologia</th>
                                        <th scope="col">Unità</th>
                                        <th scope="col">Reparto</th>
                                        <th scope="col">Fornitore</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.$record['ID'].'</th>
                                        <td><a href="articolo.php?id='.$record['ID'].'">'.$record['Nome'].'</a></td>
                                        <td>'.$record['Prezzo'].'</td>
                                        <td>'.$record['Tipologia'].'</td>
                                        <td>'.$record['Unità'].'</td>
                                        <td>'.$record['Reparto'].'</td>
                                        <td>'.$record['Fornitore'].'</td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun articolo presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "aggiungiArticolo":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $opzioniTipologia = "";
                        $rs = $db->query("SELECT DISTINCT Tipologia FROM articoli");
                        while($record = $rs->fetch_assoc()){
                            $opzioniTipologia .= '<option value="'.$record['Tipologia'].'">'.$record['Tipologia'].'</option>';
                        }
                        $opzioniReparto = "";
                        $rs = $db->query("SELECT DISTINCT Reparto FROM articoli");
                        while($record = $rs->fetch_assoc()){
                            $opzioniReparto .= '<option value="'.$record['Reparto'].'">'.$record['Reparto'].'</option>';
                        }
                        $opzioniFornitore = "";
                        $rs = $db->query("SELECT RagioneSociale FROM fornitori");
                        while($record = $rs->fetch_assoc()){
                            $opzioniFornitore .= '<option value="'.$record['RagioneSociale'].'">'.$record['RagioneSociale'].'</option>';
                        }
                        $db->close();
                        ?>
                        <form>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputNome" class="form-label">Nome</label>
                                        <input type="text" class="form-control" id="inputNome" name="inputNome" placeholder="es. Filtro olio" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputPrezzo" class="form-label">Prezzo</label>
                                        <input type="text" class="form-control" id="inputPrezzo" name="inputPrezzo" placeholder="es. 10.50" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputTipologia" class="form-label">Tipologia</label>
                                        <select class="form-select" id="inputTipologia" name="inputTipologia" required>
                                        <?php echo($opzioniTipologia); ?>
                                    </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputUnita" class="form-label">Unità</label>
                                        <input type="text" class="form-control" id="inputUnita" name="inputUnita" placeholder="es. 20">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputReparto" class="form-label">Reparto</label>
                                        <select class="form-select" id="inputReparto" name="inputReparto" required>
                                        <?php echo($opzioniReparto); ?>
                                    </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputFornitore" class="form-label">Fornitore</label>
                                        <select class="form-select" id="inputFornitore" name="inputFornitore" required>
                                            <?php echo($opzioniFornitore); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="aggiuntaArticolo">
                                    <button type="submit" class="btn btn-primary">Aggiungi il nuovo Articolo</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        break;
                    }
                    case "aggiuntaArticolo":{
                        $nome = $_REQUEST['inputNome'];
                        $prezzo = $_REQUEST['inputPrezzo'];
                        $tipologia = $_REQUEST['inputTipologia'];
                        $unita = $_REQUEST['inputUnita'];
                        $reparto = $_REQUEST['inputReparto'];
                        $fornitore = $_REQUEST['inputFornitore'];

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        $sql = "INSERT INTO articoli(Nome, Prezzo, Tipologia, `Unità`, Reparto, Fornitore) VALUES(?,?,?,?,?,?)";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("ssssss", $nome, $prezzo, $tipologia, $unita, $reparto, $fornitore);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Nuovo articolo inserito correttamente</h3><h5>Verifica in Lista Articoli</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo articolo</h3></div>');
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