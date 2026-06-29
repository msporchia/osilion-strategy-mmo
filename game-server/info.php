<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');


// Verifico se l'utente è loggato
if ($loginManager->isLogged())
{
	inizializza();

	// Trovo le informazioni del villaggio
	$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = '".$loginManager->user['idVillaggio']."'",true);

	// Riempio Build con tutte le strutture che esistono
	$aresearch = $all_researchManager->getResearch($loginManager->user['idAlleanza']);
	if ($vill['idAlleanza'] <= 0)
	{
		$build = $buildManager->getBuildings($loginManager->user['idVillaggio']);
		$research = $researchManager->getResearch($loginManager->user['idVillaggio']);
	}
	else
	{
		$abuild = $all_buildManager->getBuildings($loginManager->user['idVillaggio']);		
	}

	if ($_GET['idStru'] > 0)
	{
		$idStru = $_GET['idStru'];

		$costi = array();

		if ($vill['tipo'] == VILL_FONDATO)
			$build[$idStru]['livelloMax'] = $build[$idStru]['livMax'];
		else
			$build[$idStru]['livelloMax'] = $build[$idStru]['livMaxColonia'];
		// Calcolo il costo x i vari livelli
		$actLev = $build[$idStru]['livello'];
		$endLev = $actLev+10;
		if (($build[$idStru]['livelloMax'] != '') && ($endLev > $build[$idStru]['livelloMax']))
			$endLev = $build[$idStru]['livelloMax'];
		$startLev = $endLev-15;
		if ($startLev < 1)
			$startLev = 1;

		// Vedo se c'è 1 file con tutte le info dettagliate di questa struttura
		$tipoProd = 'ferro';
		if (in_array($idStru,array(1,2,3,4,18,20,30,40,19,21,31,41)))
		{
			$smarty->assign('produzione',true);
			$produzione = true;
			if (($idStru == 2) || ($idStru == 20) || ($idStru == 21))
				$tipoProd = 'pietra';
			elseif (($idStru == 3) || ($idStru == 30) || ($idStru == 31))
				$tipoProd = 'argilla';
			elseif (($idStru == 4) || ($idStru == 40) || ($idStru == 41))
				$tipoProd = 'legno';
		}

		for ($lev = $startLev; $lev <= $endLev; $lev++)
		{
			$costi[$lev] = $buildManager->calcolaRisorse($idStru,$research,$aresearch,$lev);
			$costi[$lev]['tempo'] = $buildManager->calcolaTempo($idStru,$research,$aresearch,$lev);
			if ($lev < $actLev)
				$costi[$lev]['class'] = 'lev_inf';
			elseif ($lev == $actLev)
				$costi[$lev]['class'] = 'lev_act';
			else
				$costi[$lev]['class'] = 'lev_new';
			if ($produzione)
				$costi[$lev]['prod'] = (float) $build[$idStru]['produzione'][$tipoProd] * ($lev) * (1+0.02*$research[11]['livello']) * SERVER_SPEED;
		}

		// Mostro a video le informazioni
		$smarty->assign("build",$build[$idStru]);
		$smarty->assign("costi",$costi);
	}
	elseif ($_GET['idRic'] > 0)
	{
		$idRic = $_GET['idRic'];

		$costi = array();

		// Calcolo il costo x i vari livelli
		$actLev = $research[$idRic]['livello'];
		$endLev = $actLev+10;
		if (($research[$idRic]['livMax'] != '') && ($endLev > $research[$idRic]['livMax']))
			$endLev = $research[$idRic]['livMax'];
		$startLev = $endLev-15;
		if ($startLev < 1)
			$startLev = 1;

		for ($lev = $startLev; $lev <= $endLev; $lev++)
		{

			$costi[$lev] = $researchManager->calcolaRisorse($idRic,$research,$aresearch,$lev);
			$costi[$lev]['tempo'] = $researchManager->calcolaTempo($idRic,$research,$aresearch,$lev);;
			if ($lev < $actLev)
				$costi[$lev]['class'] = 'lev_inf';
			elseif ($lev == $actLev)
				$costi[$lev]['class'] = 'lev_act';
			else
				$costi[$lev]['class'] = 'lev_new';
		}

		// Mostro a video le informazioni
		$smarty->assign("build",$research[$idRic]);
		$smarty->assign("costi",$costi);
		$smarty->assign('research',true);
	}
	elseif ($_GET['idAllStru'] > 0)
	{
		$idStru = $_GET['idAllStru'];

		$costi = array();

		// Calcolo il costo x i vari livelli
		$actLev = $abuild[$idStru]['livello'];
		$endLev = $actLev+10;
		if (($abuild[$idStru]['livelloMax'] != '') && ($endLev > $abuild[$idStru]['livelloMax']))
			$endLev = $abuild[$idStru]['livelloMax'];
		$startLev = $endLev-15;
		if ($startLev < 1)
			$startLev = 1;

		for ($lev = $startLev; $lev <= $endLev; $lev++)
		{
			$costi[$lev] = $all_buildManager->calcolaRisorse($idStru,$aresearch,$lev);
			$costi[$lev]['tempo'] = $all_buildManager->calcolaTempo($idStru,$aresearch,$lev);
			if ($lev < $actLev)
				$costi[$lev]['class'] = 'lev_inf';
			elseif ($lev == $actLev)
				$costi[$lev]['class'] = 'lev_act';
			else
				$costi[$lev]['class'] = 'lev_new';
		}

		// Mostro a video le informazioni
		$smarty->assign("build",$abuild[$idStru]);
		$smarty->assign("costi",$costi);
	}
	elseif ($_GET['idAllRic'] > 0)
	{
		$idRic = $_GET['idAllRic'];

		$costi = array();

		// Calcolo il costo x i vari livelli
		$actLev = $aresearch[$idRic]['livello'];
		$endLev = $actLev+10;
		if (($aresearch[$idRic]['livMax'] != '') && ($endLev > $aresearch[$idRic]['livMax']))
			$endLev = $aresearch[$idRic]['livMax'];
		$startLev = $endLev-15;
		if ($startLev < 1)
			$startLev = 1;

		for ($lev = $startLev; $lev <= $endLev; $lev++)
		{

			$costi[$lev] = $all_researchManager->calcolaRisorse($idRic,$aresearch,$lev);
			$costi[$lev]['tempo'] = $all_researchManager->calcolaTempo($idRic,$aresearch,$lev);
			if ($lev < $actLev)
				$costi[$lev]['class'] = 'lev_inf';
			elseif ($lev == $actLev)
				$costi[$lev]['class'] = 'lev_act';
			else
				$costi[$lev]['class'] = 'lev_new';
		}

		// Mostro a video le informazioni
		$smarty->assign("build",$aresearch[$idRic]);
		$smarty->assign("costi",$costi);
		$smarty->assign('research',true);
	}
	// Aggiungo le info x il footer
	footer();

	$smarty->display("info.tpl");
}
else
   redirect("login.php");
?>
