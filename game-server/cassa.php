<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("login.php");

inizializza();

if ($_SESSION['info'] != '')
{
	$smarty->assign('info',$_SESSION['info']);
	$_SESSION['info'] = '';
}

if ($_GET['mode'] == '') $_GET['mode'] = 'cassa';
if ($_GET['mode'] == 'cassa')
{
	$idAlly = $loginManager->user['idAlleanza'];
	if (!isSetID($idAlly))
		redirect("alleanze.php?mode=detail&id=".$idAlly);

	if ($vill['idAlleanza'] > 0)
		$smarty->assign('villAlly',true);
	else
		$smarty->assign('villAlly',false);
		
	// Verifico che permessi ho
	$sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
	$permessi = false;
	$ruolo = $db->query($sql,true);
	if (($ruolo['fondatore'] == 1) || ($ruolo['gibli'] == 1))
		$permessi = true;

	if ($permessi)
		$smarty->assign('gestisciCassa',true);

	if (isset($_POST['Invia']))
	{
		// Sistemo le risorse per assicurarmi che siano un numero positivo e siano interi
		$_POST['ris']['gibli'] = getInt($_POST['ris']['gibli']);
		$_POST['ris']['ferro'] = getInt($_POST['ris']['ferro']);
		$_POST['ris']['legno'] = getInt($_POST['ris']['legno']);
		$_POST['ris']['argilla'] = getInt($_POST['ris']['argilla']);
		$_POST['ris']['pietra'] = getInt($_POST['ris']['pietra']);

		$vill['gibli'] = $loginManager->user['gibli'];


		// Verifico se ho abbastanza risorse
		$info = $resourcesManager->checkResources($_POST['ris'],$vill);
		if ($vill['idAlleanza'] > 0)
			$info = 'Non puoi versare da un villaggio alleanza, seleziona un tuo villaggio per versare';
		if ($info == '')
		{
			// Tolgo le risorse al player
			$resourcesManager->addResources($vill['id'],$_POST['ris'],"-");

			// Le segno come versate per il player
			$sql = "UPDATE ".USERS." SET ";
			$sql .= " d_gibli = d_gibli + ".(int)$_POST['ris']['gibli']." , ";
			$sql .= " d_ferro = d_ferro + ".(int)$_POST['ris']['ferro']." , ";
			$sql .= " d_legno = d_legno + ".(int)$_POST['ris']['legno']." , ";
			$sql .= " d_argilla = d_argilla + ".(int)$_POST['ris']['argilla']." , ";
			$sql .= " d_pietra = d_pietra + ".(int)$_POST['ris']['pietra']."  ";
			$sql .= " WHERE id = ".(int)$loginManager->user['id'];
			$db->query($sql);

			// Verifico se c'è la ricerca "Mastro Banchiere" che incrementa le risorse
			// che l'alleanza ottiene per ogni versamento
			$ric = $all_researchManager->getResearch($idAlly);
			if ($ric[13]['livello'] > 0)
			{
				$_POST['ris']['gibli'] *= 1+0.01*$ric[13]['livello'];
				$_POST['ris']['ferro'] *= 1+0.01*$ric[13]['livello'];
				$_POST['ris']['legno'] *= 1+0.01*$ric[13]['livello'];
				$_POST['ris']['argilla'] *= 1+0.01*$ric[13]['livello'];
				$_POST['ris']['pietra'] *= 1+0.01*$ric[13]['livello'];
			}

			// Le aggiungo all'alleanza
			$sql = "UPDATE ".ALLEANZE." SET ";
			$sql .= " gibli = gibli + ".(int)$_POST['ris']['gibli']." , ";
			$sql .= " ferro = ferro + ".(int)$_POST['ris']['ferro']." , ";
			$sql .= " legno = legno + ".(int)$_POST['ris']['legno']." , ";
			$sql .= " argilla = argilla + ".(int)$_POST['ris']['argilla']." , ";
			$sql .= " pietra = pietra + ".(int)$_POST['ris']['pietra']."  ";
			$sql .= " WHERE id = ".(int)$idAlly;
			$db->query($sql);

			// Aggiorno le risorse, altrimenti mi si perdono
			$res = $resourcesManager->getResource($loginManager->user['idVillaggio']);
			$smarty->assign("res",$res);

			// Verifico se ci sono ricerche/edifici che aspettavano i dindi
			$all_researchManager->checkCoda($loginManager->user['idAlleanza']);
			// Estraggo tutti i villaggi di questa alleanza
			$vills = $db->getData("SELECT id FROM ".VILLAGE." WHERE idAlleanza = ".(int)$loginManager->user['idAlleanza']);
			foreach ((array)$vills as $vill)
				$all_buildManager->checkCoda($vill['id']);

			$smarty->assign('info','Le risorse sono state versate nella cassa dell\'alleanza ');
		}
		else
			$smarty->assign('info',$info);
	}
	if (($permessi) && (isset($_POST['Salva'])))
	{
		// Sistemo le risorse per assicurarmi che siano un numero positivo e siano interi
		$_POST['ris']['gibli'] = getInt($_POST['ris']['gibli']);
		$_POST['ris']['ferro'] = getInt($_POST['ris']['ferro']);
		$_POST['ris']['legno'] = getInt($_POST['ris']['legno']);
		$_POST['ris']['argilla'] = getInt($_POST['ris']['argilla']);
		$_POST['ris']['pietra'] = getInt($_POST['ris']['pietra']);

		// Le aggiungo all'alleanza
		$sql = "UPDATE ".ALLEANZE." SET ";
		$sql .= " t_gibli = ".(int)$_POST['ris']['gibli']." , ";
		$sql .= " t_ferro = ".(int)$_POST['ris']['ferro']." , ";
		$sql .= " t_legno = ".(int)$_POST['ris']['legno']." , ";
		$sql .= " t_argilla = ".(int)$_POST['ris']['argilla']." , ";
		$sql .= " t_pietra = ".(int)$_POST['ris']['pietra']."  ";
		$sql .= " WHERE id = ".(int)$idAlly;
		$db->query($sql);
	}
	if (($permessi) && (isset($_POST['SalvaNote'])))
	{
		
		// Le aggiungo all'alleanza
		$sql = "UPDATE ".ALLEANZE." SET ";
		$sql .= " note = '".$_POST['note']."' ";
		$sql .= " WHERE id = ".(int)$idAlly;
		$db->query($sql);
	}
	// Estraggo i dettagli dell'alleanza
	$ally = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$idAlly,true);
	if (!$permessi) $ally['note'] = $messaggiManager->encode($ally['note']);
	$smarty->assign('ally',$ally);

	// Estraggo i player dell'alleanza
	$players = $db->getData("SELECT * FROM ".USERS." WHERE idAlleanza = ".(int)$idAlly);
	foreach ($players as $id => $pl)
	{
		$pl['d_argilla'] = $pl['d_argilla']/1000;
		$pl['d_pietra'] = $pl['d_pietra']/1000;
		$pl['d_ferro'] = $pl['d_ferro']/1000;
		$pl['d_legno'] = $pl['d_legno']/1000;
		$pl['d_gibli'] = $pl['d_gibli']/1000;
		$pl['d_tot'] = $pl['d_argilla']+$pl['d_pietra']+$pl['d_ferro']+$pl['d_legno']+$pl['d_gibli'];
		$players[$id] = $pl;
	}
	$smarty->assign('players',$players);

	$smarty->assign('cassa',true);
}

// Aggiungo le info x il footer
footer();
$smarty->display("alleanze.tpl");
?>
