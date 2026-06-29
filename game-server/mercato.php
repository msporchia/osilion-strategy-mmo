<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("login.php");
if ($loginManager->user['villAlleanza']) redirect("avillage.php");

if ($_GET['mode'] == 'proporziona')
{
	$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$loginManager->user['idVillaggio'],true);
	$costo = $resourcesManager->calcolaCostoTalento($vill);
	$resourcesManager->proporziona($costo,$vill);
	redirect("mercato.php");
}
if (isset($_POST['vendi']))
{
	$risorse['legno'] = getInt($_POST['legno']);
	$risorse['ferro'] = getInt($_POST['ferro']);
	$risorse['argilla'] = getInt($_POST['argilla']);
	$risorse['pietra'] = getInt($_POST['pietra']);
	$info = $mercato->vendi($risorse,$loginManager->user['idVillaggio']);
	$smarty->assign("info",$info);
}
if (isset($_POST['compra']))
{
	$risorse['legno'] = getInt($_POST['legno']);
	$risorse['ferro'] = getInt($_POST['ferro']);
	$risorse['argilla'] = getInt($_POST['argilla']);
	$risorse['pietra'] = getInt($_POST['pietra']);

	$info = $mercato->compra($risorse,$loginManager->user['idVillaggio']);
	$smarty->assign("info",$info);
}
if ($_GET['mode'] == 'riportaVillaggio')
{
	// Verifico se il villaggio era mio innanzitutto
	$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = '".(int)$loginManager->user['idVillaggio']."'",true);
	if (($vill['idFondatore'] == $vill['idUser']) && ($vill['tipo'] == VILL_CONQUISTATO))
	{
		// Verifico se ho i talenti
		$numTalenti = $resourcesManager->calcolaTalenti($loginManager->user['id'],$vill['tipoFond']);
		$info = $resourcesManager->togliTalenti($loginManager->user['id'],$numTalenti);
		if ($info == '')
		{
			$db->query("UPDATE ".VILLAGE." SET tipo = tipoFond WHERE id = ".(int)$loginManager->user['idVillaggio']);
			$buildManager->deleteStr($loginManager->user['idVillaggio']);
			$resourcesManager->updateProduction($loginManager->user['idVillaggio']);
			$buildManager->updateDimVill($loginManager->user['idVillaggio']);
			$smarty->assign("info","Conversione effettuata con successo");
		}
		else
			$smarty->assign("info",$info);					
	}
	else
	{
		if ($vill['tipo'] == VILL_CONQUISTATO)
			$smarty->assign("info","Non sei il fondatore di questo villaggio");
		else
			$smarty->assign("info","Puoi convertire solo i villaggi riconquistati");
	}
}
if (isset($_GET['talenti']))
{
	$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$loginManager->user['idVillaggio'],true);
	$numTalenti = 1;
	if ($_POST['numTalenti'] != '')
		$numTalenti = $_POST['numTalenti'];
	$info = $resourcesManager->compraTalento($vill,$numTalenti);
	$smarty->assign("info",$info);
}


// Lo faccio dopo così ho già i dati aggiornati
inizializza();

// Calcolo i tassi e li mostro
$tassi = $mercato->calcolaTassi($loginManager->user['id']);
$smarty->assign("tasso",$tassi);

// Calcolo il costo dei talenti
$talenti = $resourcesManager->calcolaCostoTalento($vill);
$smarty->assign("talenti",$talenti);

// Calcolo quanti talenti servono
$cVillaggio = $resourcesManager->calcolaTalenti($loginManager->user['id'],VILL_FONDATO);
$cColonia = $resourcesManager->calcolaTalenti($loginManager->user['id'],VILL_COLONIZZATO);
$smarty->assign("costoVillaggio",$cVillaggio);
$smarty->assign("costoColonia",$cColonia);
$smarty->assign("costoConquista",$resourcesManager->calcolaTalenti($loginManager->user['id'],VILL_CONQUISTATO));

// Verifico se posso convertire
if (($vill['idFondatore'] == $vill['idUser']) && ($vill['tipo'] == VILL_CONQUISTATO))
{
	$cConverti = $cVillaggio;
	if ($vill['tipoFond'] == VILL_COLONIZZATO)
		$cConverti  = $cColonia;
	$smarty->assign('costoConversione',$cConverti);
	$smarty->assign('canConvert',true);
}

// Aggiungo le info x il footer
footer();

// Mostro a video le informazioni
$smarty->display("mercato.tpl");
?>
