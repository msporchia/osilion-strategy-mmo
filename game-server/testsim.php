<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("login.php");


inizializza();

// Vedo se ho avuto l'ordine di partire
function simulazione()
{
	global $troopManager;
	global $buildManager;
	
	$attacco = array();
	$difese = array();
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
	
	if ($numAtt > 50) return 1;
	elseif ($numDif > 50)  return -1;
	else return 0;
}

$tests = array();

// Truppe base in ogni test
$b = array();
$b[0] = array(8,0,1); // Guardie  ID truppa accompagnatrice, 0, up
$b[1] = array(1,0,1); // Spade
// Truppe per ogni round
$max = 8200;

// Truppe, ID Truppa, quantita, up
$test = array();
$test[] = array(9,4000,1); // Fromboliere
$test[] = array(2,4000,1); // Arciere
$test[] = array(10,4000,1); // Balestriere
$test[] = array(3,3600,1); // Picchiere
$test[] = array(11,1400,1); // Paladino
$test[] = array(12,3000,1); // Biga
$test[] = array(4,3000,1); // Cavaliere
$test[] = array(5,2600,1); // Arciere a cavallo
$test[] = array(6,2000,1); // Lanciere a cavallo
$test[] = array(7,1400,1);  // Signore della Guerra

$result = array();
$test2 = $test;

function elaboraSim($base,$tipo1,$tipo2)
{
	global $b;
	global $max;
	
	$_POST['attaccante'] = array();
	$_POST['attaccante'][$base['a']['id']] = $base['a']['num'];
	$_POST['attaccante'][$b[$tipo1][0]] = $max-$base['a']['num'];
	$_POST['upAtt'] = array();
	$_POST['upAtt'][$base['a']['id']] = $base['a']['up'];
	$_POST['upAtt'][$b[$tipo1][0]] = $b[$tipo1][2];
																							 
	$_POST['difensore'] = array();
	$_POST['difensore'][$base['t']['id']] = $base['t']['num'];
	$_POST['difensore'][$b[$tipo2][0]] = $max-$base['t']['num'];
	$_POST['upDif'] = array();
	$_POST['upDif'][$base['t']['id']] = $base['t']['up'];
	$_POST['upDif'][$b[$tipo2][0]] = $b[$tipo2][2];
	

	$ris = simulazione();
	return $ris;
}
	
foreach ((array)$test as $a)
{
	foreach ((array)$test2 as $t)
	{
		$ris = array();
		$base = array();
		$base['a']['id'] = $a[0];
		$base['a']['num'] = $a[1];
		$base['a']['up'] = $a[2];
		$base['t']['id'] = $t[0];
		$base['t']['num'] = $t[1];
		$base['t']['up'] = $t[2];
		
		$na = $casermaManager->dati[$a[0]]['nome'];
		$nd = $casermaManager->dati[$t[0]]['nome'];
		
		$risult[$na][$nd][0][0] = elaboraSim($base,0,0);
		$risult[$na][$nd][1][0] = elaboraSim($base,1,0);
		$risult[$na][$nd][0][1] = elaboraSim($base,0,1);
		$risult[$na][$nd][1][1] = elaboraSim($base,1,1);
	}
}


echo '<table>';
echo '<tr><th>Truppa</td><th>G+W</th><th>G+L</th><th>S+W</th><th>S+L</th>';
foreach ($risult as $att => $difens)
{
	$g_w = $s_w = $g_l = $s_l = 0;
	foreach ($difens as $dif => $turno)
	{
		if ($turno[0][0] > 0) $g_w++;
		elseif ($turno[0][0] < 0) $g_l++;
		if ($turno[0][1] > 0) $g_w++;
		elseif ($turno[0][1] < 0) $g_l++;
		
		if ($turno[1][0] > 0) $s_w++;
		elseif ($turno[1][0] < 0) $s_l++;
		if ($turno[1][1] > 0) $s_w++;
		elseif ($turno[1][1] < 0) $s_l++;
	}
	echo '<tr><td>'.$att.'</td><td>'.$g_w.'</td><td>'.$g_l.'</td><td>'.$s_w.'</td><td>'.$s_l.'</td></tr>';
}
echo '</table>';

foreach ($risult as $att => $difens)
{
	foreach ($difens as $dif => $turno)
	{
		echo '<br>'.$att.' + guardie vs '.$dif.' + guardie -> '.$turno[0][0];
		echo '<br>'.$att.' + guardie vs '.$dif.' + spade -> '.$turno[0][1];
		echo '<br>'.$att.' + spade vs '.$dif.' + guardie -> '.$turno[1][0];
		echo '<br>'.$att.' + spade vs '.$dif.' + spade -> '.$turno[1][1];
		echo '<br><br>';
	}
}
exit;
// Mostro a video le informazioni
$smarty->display("simulatore.tpl");
?>
