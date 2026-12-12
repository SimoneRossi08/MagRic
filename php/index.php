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
            <?php
                $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
            ?>
            <div class="alert alert-light">
                <div class="row">
                    <div class="col-4">
                        <div class="d-flex justify-content-center align-items-baseline gap-2">
                            <h3>Clienti:</h3>
                        <?php
                            $sql = "SELECT COUNT(id) AS totale FROM clienti";
                            $rs = $db->query($sql);
                            $row = $rs->fetch_assoc();
                            echo('<p class="fs-3">'.$row['totale'].'</p>');
                        ?>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="d-flex justify-content-center align-items-baseline gap-2">
                            <h3>Fornitori:</h3>
                        <?php
                            $sql = "SELECT COUNT(id) AS totale FROM fornitori";
                            $rs = $db->query($sql);
                            $row = $rs->fetch_assoc();
                            echo('<p class="fs-3">'.$row['totale'].'</p>');
                        ?>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="d-flex justify-content-center align-items-baseline gap-2">
                            <h3>Ordini:</h3>
                        <?php
                            $sql = "SELECT COUNT(id) AS totale FROM ordini";
                            $rs = $db->query($sql);
                            $row = $rs->fetch_assoc();
                            echo('<p class="fs-3">'.$row['totale'].'</p>');
                        ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                $db->close();
            ?>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>