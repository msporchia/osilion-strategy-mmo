<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

if ($_GET['mode'] == '')
{
	$smarty->display('rep.tpl');
}
if (($_GET['mode'] == 'show') && ($_GET['id'] != ''))
{
	$report = $db->query("SELECT * FROM ".MESSAGGI." WHERE id = '".(int)$_GET['id']."'",true);
	$turni = explode(REPORT_TURN,$report['report']);

	$report = array();
	$count = 0;
	// Ciclo per tutti i turni
	foreach ($turni as $turno)
	{
		// Divido attaccante e divensore
		$schieramento = array();
		$schieramento = explode(REPORT_DIVIDER,$turno);

		// Converto l'array in truppe
		$attaccante = array();
		$truppa = array();
		$numAtt = 0;
		$truppa = explode("+", $schieramento[0]);
		foreach($truppa as $truppe)
		{
			$dettagli = explode(",",$truppe);
			if ($dettagli[0] != '')
			{
				$attaccante[$dettagli[0]] = $casermaManager->dati[$dettagli[0]];
				$attaccante[$dettagli[0]]['num'] = $dettagli[1];
				$numAtt++;
			}
		}

		$difensore = array();
		$truppa = array();
		$numDif = 0;
		$truppa = explode("+", $schieramento[1]);
		foreach($truppa as $truppe)
		{
			$dettagli = explode(",",$truppe);
			if ($dettagli[0] != '')
			{
				$difensore[$dettagli[0]] = $casermaManager->dati[$dettagli[0]];
				$difensore[$dettagli[0]]['num'] = $dettagli[1];
				$numDif++;
			}
		}

		$report[$count]['attaccante'] = $attaccante;
		$report[$count]['difensore'] = $difensore;
		$report[$count]['numAtt'] = $numAtt;
		$report[$count]['numDif'] = $numDif;

		$count++;
	}

	// Rielaborazione del report per la generazione dei 'morti'
	for ($i = 0; $i < $count-1;$i++)
	{
		foreach ($report[$i]['attaccante'] as $id => $att)
			$report[$i]['attaccante'][$id]['morti'] = $report[$i]['attaccante'][$id]['num'] - $report[$i+1]['attaccante'][$id]['num'];
		foreach ($report[$i]['difensore'] as $id => $att)
			$report[$i]['difensore'][$id]['morti'] = $report[$i]['difensore'][$id]['num'] - $report[$i+1]['difensore'][$id]['num'];

	}

	$smarty->assign("numTurni",$count);
	$smarty->assign("report",$report);
}
$smarty->display("report.tpl");
?>
