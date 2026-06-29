<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');
if ($_GET['mode'] == '')
	$_GET['mode'] = 'fixRientro';

if ($_GET['mode'] == 'fixRientro')
{
	// Estraggo tutte le truppe in viaggio
	$viaggio = $db->getData("SELECT * FROM truppe WHERE end < ".time()." ");
	foreach ($viaggio as $viagg)
	{
		$cron->add(time(),CRON_TRUPPE,$viagg['id']);
		echo '<br>Troop '.$viagg['id'];
	}
	// Estraggo tutte le strutture che avrebbero già dovuto essere concluse
	$viaggio = $db->getData("SELECT * FROM villaggio WHERE stru_end < ".time()." && stru_end > 0 ");
	foreach ($viaggio as $viagg)
	{
		$cron->add(time(),CRON_STRUTTURE,$viagg['id']);
		echo '<br>Villaggio '.$viagg['id'];
	}
	// Estraggo le ricerche non concluse
	$viaggio = $db->getData("SELECT * FROM users WHERE ric_end < ".time()." && ric_end > 0 ");
	foreach ($viaggio as $viagg)
	{
		//$cron->add(time(),CRON_RICERCHE,$viagg['id']);
		echo '<br>Ricerca '.$viagg['id'];
	}
	// Estraggo le spie che dovevano arrivare ma non sono arrivate
	$viaggio = $db->getData("SELECT * FROM ".SPIE." WHERE end < ".time()." ");
	foreach ($viaggio as $viagg)
	{
		$cron->add(time(),CRON_SPIE,$viagg['id']);
		echo '<br>Spie in viaggio '.$viagg['id'];
	}
	// Aggiorno tutte le unità in produzione che nn sono finite
	$viaggio = $db->getData("SELECT * FROM ".CASERMA." WHERE end < ".time()." ");
	foreach ($viaggio as $viagg)
	{
		$cron->add(time(),CRON_FINETRUPPA,$viagg['id']);
		echo '<br>Unità in costruzione '.$viagg['id'];
	}
	// Aggiorno tutte le spie in produzione che nn sono finite
	$viaggio = $db->getData("SELECT * FROM ".SPY_CASERMA." WHERE end < ".time()." ");
	foreach ($viaggio as $viagg)
	{
		//$cron->add(time(),CRON_FINESPY,$viagg['id']);
		echo '<br>Spia in costruzione '.$viagg['id'];
	}

	if ($_GET['debug'] == 1)
		$_SESSION['adminDebug'] = 1;
	$cron->check();
}
if (isset($_POST['truppe']))
	$troopManager->cron($_POST['id']);
if (isset($_POST['generale']))
	$casermaManager->cron($_POST['id']);
if (isset($_POST['strutture']))
	$buildManager->cron($_POST['id']);
$smarty->display("cron.tpl");
?>
