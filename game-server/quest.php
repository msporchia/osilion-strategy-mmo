<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("login.php");

include_once('include/quest.php');
$questManager = new Quest();

if ($loginManager->user['firstLogin'] == 1)
	$db->query("UPDATE ".USERS." SET firstLogin = 0 WHERE id = ".(int)$loginManager->user['id']);

if (($_GET['mode'] == '') || ($_GET['mode'] == 'show'))
{
	// Trovo le informazioni del villaggio
	$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = '".$loginManager->user['idVillaggio']."'",true);

	if (($loginManager->user['questDone'] == 0) && ($loginManager->user['quest'] != 0))
	{
		$questDone = $questManager->check($vill['id'],$loginManager->user['quest']);
		if ($questDone)
		{
			// Segnalo che la quest è stata fatta
			$db->query("UPDATE ".USERS." SET questDone = 1 WHERE id = ".(int)$loginManager->user['id']);
			$loginManager->user['questDone'] = 1;
		}
	}
	inizializza();

	$idQuest = $loginManager->user['quest'];
	if ($idQuest != 0)
	{
		include('info/quest.php');
		$quest = $questManager->dati[$idQuest];
		$requisiti = $questManager->getRequisiti($vill['id'],$idQuest);
		$ricompensa = $questManager->getRicompensa($vill['id'],$idQuest);
		$done = $questManager->check($vill['id'],$idQuest);
		if ($done)
			$loginManager->user['questDone'] = true;

		$smarty->assign('completa',$loginManager->user['questDone']);

		$smarty->assign('quest',$quest);
		$smarty->assign('requisiti',$requisiti);
		$smarty->assign('ricompensa',$ricompensa);
	}
	else
		$smarty->assign('noquest',true);

	$smarty->assign('show',true);
	// Aggiungo le info x il footer
	footer();

	$smarty->display("quest.tpl");
}

if ($_GET['mode'] == 'confirm')
{
	// Trovo le informazioni del villaggio
	$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = '".$loginManager->user['idVillaggio']."'",true);

	inizializza();
	if ($loginManager->user['questDone'])
	{
		// Allora posso anche procedere con il concedere i regalini
		$questManager->ricompensa($vill['id'],$loginManager->user['quest'],$_GET['idNext']);
		// Ricalcolo dato che ho ottenuto una risorsa
		$buildManager->checkCoda($loginManager->user['idVillaggio']);
		$researchManager->checkCoda($loginManager->user['id']);
	}
	redirect("quest.php");
}
?>
