<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("login.php");


inizializza();

// Vedo se ho avuto l'ordine di partire
if (isset($_POST['raid']) || isset($_POST['attacco']))
{
	$attacco[0]['troop'] = $_POST['attaccante'];
	$attacco[0]['up'] = $_POST['upAtt'];
	$difese[0]['troop'] = $_POST['difensore'];
	$difese[0]['up'] = $_POST['upDif'];

	foreach ($attacco[0]['troop'] as $id => $truppa)
	{
		if ($truppa > 0)
		{
			$attacco[0]['up'][$id] = (int)$attacco[0]['up'][$id];
			if ($attacco[0]['up'][$id] == 0)
				$attacco[0]['up'][$id] = 1;
		}
	}
	foreach ($difese[0]['troop'] as $id => $truppa)
	{
		if ($truppa > 0)
		{
			$difese[0]['up'][$id] = (int)$difese[0]['up'][$id];
			if ($difese[0]['up'][$id] == 0)
				$difese[0]['up'][$id] = 1;
		}
	}
	$_POST['upAtt'] = $attacco[0]['up'];
	$_POST['upDif'] = $difese[0]['up'];

	foreach ($attacco[0]['troop'] as $id => $truppa)
		if ($attacco[0]['up'][$id] == '')
			$attacco[0]['up'][$id] = 1;
		else
			$attacco[0]['up'][$id] = (int)$attacco[0]['up'][$id];

	$difeseFisse = array();
	foreach ($_POST['difese'] as $id => $difesa)
	{
		if ($difesa > 0)
		{
			$difeseFisse[$id]['vite'] = $buildManager->calcolaViteLev($id,$difesa);
			$difeseFisse[$id]['status'] = 100;
			$difeseFisse[$id]['livello'] = $difesa;
		}
	}

	$numAtt = $numDif = 0;
	$fineScontro = false;

	$tipoAttacco = 'raid';
	if (isset($_POST['attacco']))
		$tipoAttacco = 'attacco';

	$mortiAtt = $mortiDif = array();
	$report = '';
	// Ciclo finche nn finisco lo scontro
	$numTurni = 0;

	while (!$fineScontro)
	{
		$repTurno = $troopManager->eseguiTurno($difese,$attacco,$difeseFisse,$mortiDif,$mortiAtt,$numTurni,$tipoAttacco);
		if ($report == '')
			$report = $repTurno;
		else
			$report .= REPORT_TURN.$repTurno;

		// Calcolo le truppe dell'attaccante e del difensore
		$numAtt = $troopManager->contaTruppeRinforzi($attacco);
		$numDif = $troopManager->contaTruppeRinforzi($difese);

		if (isset($_POST['raid']))
		{
			if (($numAtt <= 0) || ($numDif <= 0))
				$fineScontro = true;

			if ($numTurni >= TURNI_RAIDA)
				$fineScontro = true;

			if ($numTurni < 2)
				$fineScontro = false;
		}
		else
		{
			// Calcolo le truppe dell'attaccante e del difensore
			$numDif += $troopManager->contaDifeseFisse($difeseFisse);
			if (($numAtt <= 0) || ($numDif <= 0))
				$fineScontro = true;
			if ($numTurni > TURNI_ATTACCO)
				$fineScontro = true;
		}

		$numTurni++;
	}

	// Mostro il report
	$rep = array();
	$rep['testo'] = $report;
}


$truppe = array();

foreach ($casermaManager->dati as $id => $troop)
	if ($id != 100)
		$truppe[$id] = $troop;

$datiSimulatore = array();
$datiSimulatore['att'] = $_POST['attaccante'];
$datiSimulatore['dif'] = $_POST['difensore'];
$datiSimulatore['difese'] = $_POST['difese'];
$datiSimulatore['upAtt'] = $_POST['upAtt'];
$datiSimulatore['upDif'] = $_POST['upDif'];
$htmlReport = $messaggiManager->elaboraSimplyReport($rep,$datiSimulatore);
$smarty->assign("report",$htmlReport['html']);

// Mostro a video le informazioni
$smarty->display("simulatore.tpl");
?>
