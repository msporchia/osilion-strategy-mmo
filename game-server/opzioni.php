<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("/");
if ($_SESSION[SERVERNAME]['sitter']) redirect("/");

inizializza();

// Calcolo di quanto si può spostare
function calcolaDist()
{
	global $db;
	$num = $db->query("SELECT COUNT(*) as num FROM ".VILLAGE,true);
	$numVill = $num['num'];
	$numVill *= (1/FATT_RIEMPIMENTO);

	$distMax = (int)((pow($numVill,0.5))/1.5);
	return $distMax;
}

// Controllo se ho inviato i dati
if ($_GET['mode'] == 'annullaDelete')
{
	$db->query("DELETE FROM ".CRON." WHERE tipologia = ".CRON_DELETE." && id_link = ".(int)$loginManager->user['id']);
	$db->query("UPDATE ".USERS." SET del = 0 WHERE id = ".(int)$loginManager->user['id']);
	redirect("opzioni.php");
}
if ($_GET['mode'] == 'delete')
{
	$loginManager->user['id'] = (int)$loginManager->user['id'];
	if ((md5($_POST['delpassword']) == $mLogin->user['password']) && ($loginManager->user['id'] > 0))
	{
		// Aggiungo il cron per il delete
		$delTime = (time()+(3600*64));
		if (DEBUG_DELETE) $delTime = time()+60;
		$cron->add($delTime,CRON_DELETE,$loginManager->user['id']);
		$db->query("UPDATE ".USERS." SET del = 1 WHERE id = ".(int)$loginManager->user['id']);
		redirect("opzioni.php");
	}
	else
		$smarty->assign('info','Password errata');
}

if ($_POST['muovi'] != '')
{
	$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".$loginManager->user['idVillaggio'],true);
	$error = false;
	if ($loginManager->user['cambioPosizione'] != '0')
	{
		$error = true;
		$smarty->assign('info',utf8_encode('Non puoi più spostare il tuo villaggio'));
	}

	$distMax = calcolaDist();

	$xMin = MAPPA_DIMX/2-$distMax;
	$xMax = MAPPA_DIMX/2+$distMax;
	$yMin = MAPPA_DIMY/2-$distMax;
	$yMax = MAPPA_DIMY/2+$distMax;
	if (($_POST['newX'] < $xMin) || ($_POST['newX'] > $xMax) || ($_POST['newY'] < $yMin) || ($_POST['newY'] > $yMax))
	{
		$error = true;
		$msg = 'I limiti entro i quale puoi spostarti sono da '.$xMin.' a '.$xMax.', scegli delle coordinate comprese tra questi valori se vuoi spostarti. ';
		$msg .= 'Altrimenti fino a che il tuo punteggio non supera i '.PUNTI_PER_SPOSTARSI.' punti o non fai un secondo villaggio, potresti attendere per avere una zona più vasta dove spostarti.';
		$smarty->assign('info',$msg);
	}

	if (!$error)
	{
		$coord = $loginManager->generaCoordinate(FATT_RIEMPIMENTO_SPOST,$_POST['newX'],$_POST['newY']);

		// Procedo a fare lo spostamento
		$sql = "UPDATE ".VILLAGE." SET x = ".(int)$coord['x'].", y = ".(int)$coord['y']." ";
		$sql .= " WHERE id = ".(int)$vill['id'];
		$db->query($sql);

		$sql = "UPDATE ".SPIE." SET d_x = ".(int)$coord['x'].", d_y = ".(int)$coord['y']." ";
		$sql .= " WHERE d_x = ".(int)$vill['x']." AND d_y = ".(int)$vill['y'];
		$db->query($sql);

		$sql = "UPDATE ".SPIE." SET s_x = ".(int)$coord['x'].", s_y = ".(int)$coord['y']." ";
		$sql .= " WHERE s_x = ".(int)$vill['x']." AND s_y = ".(int)$vill['y'];
		$db->query($sql);

		$sql = "UPDATE ".SPY_STATUS." SET x = ".(int)$coord['x'].", y = ".(int)$coord['y']." ";
		$sql .= " WHERE x = ".(int)$vill['x']." AND y = ".(int)$vill['y'];
		$db->query($sql);


		$sql = "UPDATE ".TRUPPE." SET d_x = ".(int)$coord['x'].", d_y = ".(int)$coord['y']." ";
		$sql .= " WHERE d_x = ".(int)$vill['x']." AND d_y = ".(int)$vill['y'];
		$db->query($sql);
		$sql = "UPDATE ".TRUPPE." SET s_x = ".(int)$coord['x'].", s_y = ".(int)$coord['y']." ";
		$sql .= " WHERE s_x = ".(int)$vill['x']." AND s_y = ".(int)$vill['y'];
		$db->query($sql);

		$db->query("UPDATE ".USERS." SET cambioPosizione = 1 WHERE id = ".$loginManager->user['id']);

		redirect("opzioni.php?confirm=1");
	}
}
if (isset($_POST['Salva']))
{
	$sql = " UPDATE ".USERS." SET ";
	$sql .= " imp_coda = '".(int)$_POST['imp_coda']."' ";
	$sql .= " , notte = '".(int)$_POST['notte']."' ";
	$sql .= " , menuSx = '".(int)$_POST['menuSx']."' ";
	$sql .= " , incoda = '".(int)$_POST['incoda']."' ";
	$sql .= " , incoda_add = '".(int)$_POST['incoda_add']."' ";
	$sql .= " , proporziona = '".(int)$_POST['proporziona']."' ";
	$sql .= " , bypassAttacchi = '".(int)$_POST['bypassAttacchi']."' ";
	$sql .= " WHERE id = '".(int)$loginManager->user['id']."' ";
	$db->query($sql);

	$buildManager->checkCoda($loginManager->user['idVillaggio']);

	redirect("opzioni.php?confirm=1");
}

$userdata = $loginManager->getUserdata($loginManager->user['id']);
$userdata['validato'] = $mLogin->user['validato'];
if ($userdata['cambioPosizione'] == 0)
{
	$distMax = calcolaDist();

	$xMin = MAPPA_DIMX/2-$distMax;
	$xMax = MAPPA_DIMX/2+$distMax;

	$limiti['inf'] = $xMin;
	$limiti['sup'] = $xMax;
	$smarty->assign('limiti',$limiti);
}

// Ottengo le informazioni sull'account e le varie impostazioni
$smarty->assign("opzioni",$userdata);

// Aggiungo le info x il footer
footer();

$smarty->display("opzioni.tpl");
?>
