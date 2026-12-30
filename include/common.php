<?php
$DB_HOST="localhost";
$DB_USER="root";
$DB_PASSWORD="root";
$DB_NAME="MagRic";

function NavBar(){
    echo('<nav class="navbar navbar-expand mb-2" data-bs-theme="dark" style="background-color: #111418;">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Magazzino Ricambi</a>
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="articoli.php?scelta=listaArticoli">Articoli</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="fornitori.php?scelta=listaFornitori">Fornitori</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="clienti.php?scelta=listaClienti">Clienti</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="ordini.php?scelta=listaOrdini">Ordini</a>
                </li>
            </ul>
        </div>
    </nav>');
}
?>