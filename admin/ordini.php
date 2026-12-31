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
                <h3 class="mb-0 me-3">Lista Ordini</h3>
                <a class="btn btn-outline-primary" href="ordini.php?scelta=aggiungiOrdine" role="button">Aggiungi Ordine</a>
            </div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaOrdini":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT * FROM ordini";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption style="color: white;">Ordini presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Data Ordine</th>
                                    <th scope="col">Data Consegna</th>
                                    <th scope="col">Consegnato</th>
                                    <th scope="col">Email Cliente</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row"><a href="ordine.php?scelta=dettaglioOrdine&id='.$record['ID'].'">'.$record['ID'].'</a></th>
                                        <td>'.$record['DataOrdine'].'</td>
                                        <td>'.$record['DataConsegna'].'</td>
                                        <td>'.$record['Consegnato'].'</td>
                                        <td>'.$record['EmailCliente'].'</td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun ordine presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "aggiungiOrdine":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        ?>
                        <form>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputIdArticolo" class="form-label">Articolo</label>
                                        <select class="form-select" id="inputIdArticolo" name="inputIdArticolo" aria-label="Selezione dell'articolo">
                                            <?php
                                                $sql = "SELECT id, nome FROM articoli ORDER BY nome";
                                                $rs = $db->query($sql);
                                                while($record = $rs->fetch_assoc()){
                                                    echo('<option value="'.$record['id'].'">'.$record['nome'].'</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputQuantita" class="form-label">Quantità</label>
                                        <input type="text" class="form-control" id="inputQuantita" name="inputQuantita" placeholder="es. 10">
                                    </div>
                                </div> 
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputEmailCliente" class="form-label">Cliente</label>
                                        <select class="form-select" id="inputEmailCliente" name="inputEmailCliente" aria-label="Selezione del cliente">
                                            <?php
                                                $sql = "SELECT nome, cognome, email FROM clienti ORDER BY cognome";
                                                $rs = $db->query($sql);
                                                while($record = $rs->fetch_assoc()){
                                                    echo('<option value="'.$record['email'].'">'.$record['cognome'].' '.$record['nome'].' - '.$record['email'].'</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputDataOrdine" class="form-label">Data Ordine</label>
                                        <input type="date" class="form-control" id="inputDataOrdine" name="inputDataOrdine" value="<?php echo(date("Y-m-d")); ?>" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputDataConsegna" class="form-label">Data Consegna</label>
                                        <input type="date" class="form-control" id="inputDataConsegna" name="inputDataConsegna">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputConsegnato" class="form-label">Consegnato</label>
                                        <select class="form-select" id="inputConsegnato" name="inputConsegnato" aria-label="Ordine consegnato">
                                            <option value="0">No</option>
                                            <option value="1">Sì</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="aggiuntaOrdine">
                                    <button type="submit" class="btn btn-primary">Aggiungi il nuovo Ordine</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        $db->close();
                        break;
                    }
                    case "aggiuntaOrdine":{
                        $idArticolo = $_REQUEST['inputIdArticolo'];
                        $dataOrdine = $_REQUEST['inputDataOrdine'];
                        $dataConsegna = $_REQUEST['inputDataConsegna'];
                        $consegnato = $_REQUEST['inputConsegnato'];
                        $emailCliente = $_REQUEST['inputEmailCliente'];
                        $quantita = $_REQUEST['inputQuantita'];

                        if($dataConsegna == "") $dataConsegna = null;

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        $sql = "INSERT INTO ordini(DataOrdine, DataConsegna, Consegnato, EmailCliente) VALUES(?,?,?,?)";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("issis",$dataOrdine, $dataConsegna, $consegnato, $emailCliente);
                        $flag = $stmt->execute();

                        if($flag){
                            $idOrdine = $db->insert_id;
                            $sql = "INSERT INTO DettagliOrdini(IdOrdine, IdArticolo, Quantita) VALUES(?,?,?)";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("iiii",$idOrdine, $idArticolo, $quantita);
                            $flag = $stmt->execute();
                        }

                        if($flag)
                            echo('<div class="alert alert-success text-center"><h3>Nuovo ordine inserito correttamente</h3><h5>Verifica in Lista Ordini</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo ordine</h3></div>');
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