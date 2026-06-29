<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("login.php");
if ($loginManager->user['villAlleanza']) redirect("avillage.php");

// Vedo se ho avuto l'ordine di addestrare
if (isset($_POST['Addestra']))
{
	 // In tal caso, inserisco i dati che mi ha inviato
	 // In un array, li passo alla funzione che li aggiunge alla coda
	 $info = $casermaSpyManager->addCaserma($loginManager->user['idVillaggio'],$_POST['quantita']);

	 if ($info == '')
			redirect("spionaggio.php");
	 else
	 {
			$_GET['mode'] = 'show';
			$smarty->assign("info",$info);
	 }
}

if ($_GET['mode'] == 'ajax')
{
	 // Verifico se c'è 1 villaggio a quelle coordinate, se c'è ottengo il nome del villaggio e l'id del player
	 $sql = " SELECT ".VILLAGE.".*, ".USERS.".username FROM ".VILLAGE." JOIN ".USERS." on ".VILLAGE.".idUser = ".USERS.".id ";
	 $sql .= " WHERE x ='".(int)$_GET['x']."' && y='".(int)$_GET['y']."'";
	 $villo = $db->query($sql,true);

	 // Se non c'è torno un errore, in alternativa mostro villaggio e player
	 if ($villo['id'] == '')
			echo "<font color='red'>Nessun villaggio a queste coordinate.</font>";
	 else
			echo $villo['nome']." (".$villo['username'].")";
	 exit;
}

inizializza();
function getMissioneSpia($detMissione)
{
	$info = 'Sconosciuta';
	switch ($detMissione)
	{
		case '10':
			$info = 'Visione edifici';
			break;
		case '11':
			$info = 'Livello edifici';
			break;
		case '15':
			$info = 'Visione ricerche';
			break;
		case '16':
			$info = 'Livello ricerche';
			break;
		case '20':
			$info = 'Risorse';
			break;
		case '21':
			$info = 'Produzione';
			break;
		case '30':
			$info = 'Totale Truppe';
			break;
		case '31':
			$info = 'Truppe';
			break;
	}
	return $info;
}
if ($_GET['mode'] == 'infoUser')
{
	 if ($_GET['id'][0] == 'a')
	 {
			// Ottengo tutti i villaggi dell'utente e se ci sono o meno spie in quel villaggio
			$sql = "SELECT ".VILLAGE.".id as idVillaggio, ".VILLAGE.".nome as villaggio, ".VILLAGE.".x as xVill, ".VILLAGE.".y as yVill ";
			$sql .= " , ".SPY_STATUS.".* ";
			$sql .= " FROM ".VILLAGE." LEFT JOIN ".SPY_STATUS." ON ";
			$sql .= " ( ".SPY_STATUS.".x = ".VILLAGE.".x && ".SPY_STATUS.".y = ".VILLAGE.".y && ".SPY_STATUS.".idUser = ".(int)$loginManager->user['id']." )";
			$sql .= " WHERE ".VILLAGE.".idAlleanza = ".(int)substr($_GET['id'],1);
			$sql .= " ORDER BY ".VILLAGE.".x , ".VILLAGE.".y ";
 
			$villaggi = $db->getData($sql);
			foreach ((array)$villaggi as $id => $vill)
			{
				 if ($vill['perc'] != '')
						$villaggi[$id]['presente'] = 1;
				 else
						$villaggi[$id]['presente'] = 0;
				 if ($vill['status'] != 0)
				 {
						$villaggi[$id]['inViaggio'] = 1;
						// Se è in viaggio, vedo di capire che sta combinando
						$sql = "SELECT * FROM ".SPIE." WHERE ";
						$sql .= " idUser = ".(int)$loginManager->user['id'];
						$sql .= " && d_x = ".(int)$vill['xVill']." && d_y = ".(int)$vill['yVill'];
						$miss = $db->query($sql,true);
						$miss['missione'] = getMissioneSpia($miss['detMission']);
						$villaggi[$id]['miss'] = $miss;
				 }
				 else
						$villaggi[$id]['inViaggio'] = 0;
			}
 
			// Genero la lista delle missioni
			$missioni = array();
			foreach ($spyManager->missioni as $id => $miss)
				 if ((!$miss['hide']) && (!$miss['noAlly']))
						$missioni[$id] = $miss['nome'].' ('.($miss['prob']*100).'%)';
			$missioni['ret'] = 'Ritirati';
			$smarty->assign("missioni",$missioni);
	 }
	 else
	 {
			// Ottengo tutti i villaggi dell'utente e se ci sono o meno spie in quel villaggio
			$sql = "SELECT ".VILLAGE.".id as idVillaggio, ".VILLAGE.".nome as villaggio, ".VILLAGE.".x as xVill, ".VILLAGE.".y as yVill ";
			$sql .= " , ".SPY_STATUS.".* ";
			$sql .= " FROM ".VILLAGE." LEFT JOIN ".SPY_STATUS." ON ";
			$sql .= " ( ".SPY_STATUS.".x = ".VILLAGE.".x && ".SPY_STATUS.".y = ".VILLAGE.".y && ".SPY_STATUS.".idUser = ".(int)$loginManager->user['id']." )";
			$sql .= " WHERE ".VILLAGE.".idUser = ".(int)$_GET['id'];
			$sql .= " ORDER BY ".VILLAGE.".x , ".VILLAGE.".y ";
 
			$villaggi = $db->getData($sql);
			foreach ((array)$villaggi as $id => $vill)
			{
				 if ($vill['perc'] != '')
						$villaggi[$id]['presente'] = 1;
				 else
						$villaggi[$id]['presente'] = 0;
				 if ($vill['status'] != 0)
				 {
						$villaggi[$id]['inViaggio'] = 1;
						// Se è in viaggio, vedo di capire che sta combinando
						$sql = "SELECT * FROM ".SPIE." WHERE ";
						$sql .= " idUser = ".(int)$loginManager->user['id'];
						$sql .= " && d_x = ".(int)$vill['xVill']." && d_y = ".(int)$vill['yVill'];
						$miss = $db->query($sql,true);
						$miss['missione'] = getMissioneSpia($miss['detMission']);
						$villaggi[$id]['miss'] = $miss;
				 }
				 else
						$villaggi[$id]['inViaggio'] = 0;
			}
 
			// Genero la lista delle missioni
			$missioni = array();
			foreach ($spyManager->missioni as $id => $miss)
			if (!$miss['hide'])
				 $missioni[$id] = $miss['nome'].' ('.($miss['prob']*100).'%)';
			$missioni['ret'] = 'Ritirati';
			$smarty->assign("missioni",$missioni);
	 }
	 $smarty->assign('villaggi',$villaggi);
	 $smarty->display('incl/spydet.tpl');
	 exit;	 
}

if ($_GET['mode'] == 'nuovaSpia')
{
	// Vedo se ho avuto l'ordine di partire
	$spy['idUser'] = $loginManager->user['id'];
	$spy['idVillaggio'] = $loginManager->user['idVillaggio'];
	$spy['s_x'] = $vill['x'];
	$spy['s_y'] = $vill['y'];
	$spy['d_x'] = (int)$_GET['x'];
	$spy['d_y'] = (int)$_GET['y'];
	$spy['num'] = 1;
	$spy['mission'] = SPIA_POSIZIONATI;

	$info = $spyManager->add($spy);
	$ret = array();
	if ($info == '')
		$ret['data'] = 'Missione: Posizionamento, in arrivo il '.date('d H:i:s',$spy['end']);
	else
	{
		// Errore..
		$ret['info'] = $info;
	}
	header('charset=utf-8');
	echo json_encode($ret);
	exit;
}
if ($_GET['mode'] == 'nuovaMissione')
{
	$spy['idUser'] = $loginManager->user['id'];
	$spy['idVillaggio'] = $loginManager->user['idVillaggio'];

	if ($_GET['miss'] != 'ret')
	{
		$spy['mission'] = SPIA_MISSIONE;
		$spy['s_x'] = $vill['x'];
		$spy['s_y'] = $vill['y'];
		$spy['d_x'] = (int)$_GET['x'];
		$spy['d_y'] = (int)$_GET['y'];

		// Controllo validità missione
		if ($_GET['miss'] != '')
			 if ($spyManager->missioni[$_GET['miss']] != '')
					$spy['detMission'] = $_GET['miss'];

		// Se non è valida, ne scelgo una io
		if ($spy['detMission'] == '')
			 $spy['detMission'] = 2;
	}
	else
	{
		$spy['d_x'] = $vill['x'];
		$spy['d_y'] = $vill['y'];
		$spy['s_x'] = (int)$_GET['x'];
		$spy['s_y'] = (int)$_GET['y'];

		$spy['mission'] = SPIA_RITIRATI;
	}


	$info = $spyManager->add($spy);
	$ret = array();
	if ($info == '')
	{
		if ($_GET['miss'] != 'ret')
			$ret['data'] = 'Missione: '.getMissioneSpia($spy['detMission']).', in arrivo il '.date('d H:i:s',$spy['end']);
		else
			$ret['data'] = 'La spia sta tornando al villaggio';
	}
	else
	{
		// Errore..
		$ret['info'] = $info;
	}
	echo json_encode($ret);
	exit;
}

// Vedo se ho avuto l'ordine di partire
if (isset($_POST['Invia']))
{
	 $spy['idUser'] = $loginManager->user['id'];
	 $spy['idVillaggio'] = $loginManager->user['idVillaggio'];
	 $spy['s_x'] = $vill['x'];
	 $spy['s_y'] = $vill['y'];
	 $spy['d_x'] = (int)$_POST['x'];
	 $spy['d_y'] = (int)$_POST['y'];
	 $spy['num'] = 1;
	 $spy['mission'] = SPIA_POSIZIONATI;

	 $info = $spyManager->add($spy);
	 $smarty->assign("info",$info);
}

if ($_GET['mode'] == 'missione')
{
	 $spy['idUser'] = $loginManager->user['id'];
	 $spy['idVillaggio'] = $loginManager->user['idVillaggio'];
	 $spy['s_x'] = $vill['x'];
	 $spy['s_y'] = $vill['y'];
	 $spy['d_x'] = (int)$_GET['x'];
	 $spy['d_y'] = (int)$_GET['y'];
	 $spy['mission'] = SPIA_MISSIONE;

	 // Controllo validità missione
	 if ($_GET['miss'] != '')
			if ($spyManager->missioni[$_GET['miss']] != '')
				 $spy['detMission'] = $_GET['miss'];

	 // Se non è valida, ne scelgo una io
	 if ($spy['detMission'] == '')
			$spy['detMission'] = 2;

	 $info = $spyManager->add($spy);
	 $smarty->assign("info",$info);
	 $_GET['mode'] = 'show';
}



if (($_GET['mode'] == '') || ($_GET['mode'] == 'show'))
{
	$research = $researchManager->getResearchByUser($loginManager->user['id']);
	$build = $buildManager->getBuildings($loginManager->user['idVillaggio']);


	// Vedo se ci sono movimenti in corso da/verso questo vllaggio
	$movimenti = array();
	$sql = "SELECT * FROM ".SPIE." WHERE ";
	$sql .= " ( s_x = '".$vill['x']."' && s_y = '".$vill['y']."' )";
	$result = $db->getData($sql);
	foreach ((array)$result as $temp)
	{
		$temp['arrivo'] = date("d-m H:i:s",$temp['end']);
		if ($temp['mission'] == SPIA_POSIZIONATI)
			$temp['missione'] = 'in posizionamento';
		if ($temp['mission'] == SPIA_MISSIONE)
		{
			$info = getMissioneSpia($temp['detMission']);
			$temp['missione'] = $info;
		}
		$movimenti[] = $temp;
	}

	// Ottengo le spie che ho in coda di produzione
	$coda = $db->getData("SELECT * FROM ".SPY_CASERMA." WHERE idVillaggio = '".(int)$loginManager->user['idVillaggio']."'",$coda);
	foreach ((array)$coda as $id => $elem)
		$coda[$id]['nome'] = 'Spia';

	$req = array();
	$req = $casermaSpyManager->calcolaRisorse(1);
	$req['addestrabile'] = $casermaSpyManager->getMassimoAddestrabile($research);
	$req['addestratori'] = $casermaSpyManager->getMaxDimCoda($research);
	$req['mancanti'] = $casermaSpyManager->checkRequisiti($build,$research);

	// Mostro a video le informazioni
	$smarty->assign('req',$req);
	$smarty->assign("codaSpie",$coda);

	$smarty->assign("movimentiSpie",$movimenti);

	$coord = array();
	$coord['x'] = $_GET['x'];
	$coord['y'] = $_GET['y'];
	$smarty->assign("coord",$coord);

	// Ottengo i nomi dei player dove ho le spie
	$sql = "SELECT ".USERS.".username , ".USERS.".id , ".ALLEANZE.".nome as ally,".ALLEANZE.".id as idAlleanza, COUNT(*) as nSpie ";
	$sql .= " , ".VILLAGE.".idAlleanza as idAllVill ";
	$sql .= " FROM ".SPY_STATUS." JOIN ".VILLAGE." ON ";
	$sql .= " (".SPY_STATUS.".x = ".VILLAGE.".x && ".SPY_STATUS.".y = ".VILLAGE.".y )";
	$sql .= " LEFT JOIN ".USERS." ON ".USERS.".id = ".VILLAGE.".idUser ";
	$sql .= " LEFT JOIN ".ALLEANZE." ON ((".ALLEANZE.".id = ".USERS.".idAlleanza AND ".USERS.".idAlleanza > 0) OR (".ALLEANZE.".id = ".VILLAGE.".idAlleanza AND ".VILLAGE.".idAlleanza > 0)) ";
	$sql .= " WHERE ".SPY_STATUS.".idUser = ".(int)$loginManager->user['id'];
	$sql .= " GROUP BY ".USERS.".id,".VILLAGE.".idAlleanza ";
	$sql .= " ORDER BY ally,username ";
	$lSpie = $db->getData($sql);

	// Li raggruppo per alleanza
	$spyList = array();
	foreach ((array)$lSpie as $spia)
	{
		$idAlly = $spia['idAlleanza'];
		if ($idAlly == '')
		{
			$idAlly = -1;
			$spia['ally'] = 'Senza Alleanza';				 
		}
		if ($spia['idAllVill'] > 0)
		{
			$spia['username'] = 'Centro di ricerca';
			$spia['id'] = 'a'.$spia['idAllVill'];
		}
		if ($spyList[$idAlly] == '')
		{
			$spyList[$idAlly]['alleanza'] = $spia['ally'];
			$spyList[$idAlly]['show'] = 1;
		}
		$spyList[$idAlly]['nPlayer']++;
		$spyList[$idAlly]['player'][] = $spia;
	}

	// Nascondo quando ci sono + di 5 player
	foreach ((array)$spyList as $id => $ally)
		if ($ally['nPlayer'] > 5)
			$spyList[$id]['show'] = 0;

	$smarty->assign('spyList',$spyList);

	// Aggiungo le info x il footer
	footer();

	$smarty->display("spionaggio.tpl");
}
?>
