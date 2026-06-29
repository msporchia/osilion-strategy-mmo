<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("login.php");
if ($loginManager->user['villAlleanza']) redirect("avillage.php");

// Controllo se ho inviato i dati
if (isset($_POST['perc_legno']))
{
	 $perc['perc_legno'] = (float)$_POST['perc_legno'];
	 $perc['perc_ferro'] = (float)$_POST['perc_ferro'];
	 $perc['perc_argilla'] = (float)$_POST['perc_argilla'];
	 $perc['perc_pietra'] = (float)$_POST['perc_pietra'];
	 $resourcesManager->cambiaProduzione($perc,$loginManager->user['idVillaggio']);
}

inizializza();

// Aggiungo le info x il footer
footer();

$smarty->display("produzione.tpl");
?>
