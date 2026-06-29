<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("login.php");

inizializza();

$smarty->assign("dati",$casermaManager->dati);
$smarty->display("truppe.tpl");
?>
