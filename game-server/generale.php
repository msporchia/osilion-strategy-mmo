<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente � loggato
if (!$loginManager->isLogged()) redirect("login.php");

function getInfoCoordinate($d_x = '',$d_y = '',$s_x = '', $s_y = '',$truppe = '',$missione = '')
{
	global $db;
	global $troopManager;
	global $loginManager;
	global $resourcesManager;

	if ($missione == 'converti')
		return '';
	if (($d_x == '') || ($s_x == '') || ($d_y == '') || ($s_y == ''))
		return 'Inserisci le coordinate';

	$miss = '';
	if ($missione == 'attacca')
		$miss = ATTACCA;
	if ($missione == 'raida')
		$miss = RAIDA;
	if ($missione == 'rinforza')
		$miss = RINFORZA;
	if ($missione == 'fonda')
		$miss = FONDA;
	if ($missione == 'colonizza')
		$miss = COLONIZZA;
	if ($missione == 'catapulta')
		$miss = CATAPULTA;
	if ($missione == 'assedio')
		$miss = ASSEDIO;
			
	// Vedo cosa c'� alle coordiante di destinazione
	// Verifico se c'� 1 villaggio a quelle coordinate, se c'� ottengo il nome del villaggio e l'id del player
	$sql = " SELECT ".VILLAGE.".*, ".USERS.".username , ".ALLEANZE.".nome as ally ";
	$sql .= " FROM ".VILLAGE." LEFT JOIN ".USERS." on ".VILLAGE.".idUser = ".USERS.".id ";
	$sql .= " LEFT JOIN ".ALLEANZE." on (".VILLAGE.".idAlleanza = ".ALLEANZE.".id OR ".USERS.".idAlleanza = ".ALLEANZE.".id )";
	$sql .= " WHERE x ='".(int)$d_x."' && y='".(int)$d_y."'";
	$villo = $db->query($sql,true);

	$info = array();
	// Calcolo il tempo
	$troop['s_x'] = $s_x;
	$troop['s_y'] = $s_y;
	$troop['d_x'] = $d_x;
	$troop['d_y'] = $d_y;
	$troop['troop'] = $truppe;
	$troop['mission'] = $miss;
	$info['tempo'] = $troopManager->calcolaTempi($troop,$miss);

	$nome = $villo['username'];
	if ($nome == '') $nome = 'Alleanza : <strong>'.$villo['ally'].'</strong>';
	elseif ($villo['ally'] != '') $nome .= ' - <strong>'.$villo['ally'].'</strong>';


	// Se non c'� torno un errore, in alternativa mostro villaggio e player
	if ($villo['id'] == '')
	{
		// Verifico che missione �, se devo fondare / colonizzare, non ci sono problemi
		if (($missione == 'fonda') || ($missione == 'colonizza'))
		{
			if ($missione == 'fonda')
			{
				$numTalenti = $resourcesManager->calcolaTalenti($loginManager->user['id'],VILL_FONDATO);
				$info['vill'] = 'Necessiti di '.BASE_POPOLAZIONE;
				$info['vill'] .= ' padri fondatori per fondare un nuovo villaggio e di '.$numTalenti.' talenti';
			}
			else
			{
				$numTalenti = $resourcesManager->calcolaTalenti($loginManager->user['id'],VILL_COLONIZZATO);
				$info['vill'] = 'Necessiti di '.BASE_COLONIA;
				$info['vill'] .= ' padri fondatori per fondare una nuova colonia e di '.$numTalenti.' talenti';
			}
		}
		else
			$info['vill'] = "<font color='red'>Nessun villaggio a queste coordinate.</font>";
	}
	else
	{
		$err = $troopManager->checkDestination($troop,false);
		if ($err != '')
			$info['vill'] = "<font color='red'>".$err."</font>";
		else
		{
			if (($troop['mission'] == ATTACCA) || ($troop['mission'] == RAIDA)
				  || ($troop['mission'] == CATAPULTA) || ($troop['mission'] == ASSEDIO))
			{
				if (($villo['idAlleanza'] == 0) && (!$troopManager->checkPunteggio($loginManager->user['id'],$villo['idUser'])))
					$info['vill'] = utf8_encode("<font color='red'>Il player '".$nome."' � troppo forte/debole per te, trova un player alla tua portata.</font>");
				else
					$info['vill'] = $villo['nome']." (".$nome.")";
			}
			else
				$info['vill'] = $villo['nome']." (".$nome.")";
		}
	}

	return $info['vill'].'<br><br>'.prettyTime($info['tempo']);
}



if (isset($_POST['Salva']))
{
	 $sql = " UPDATE ".VILLAGE." SET ";
	 $sql .= " imp_raid = '".(int)$_POST['imp_raid']."' ";
	 $sql .= " WHERE id = '".(int)$loginManager->user['idVillaggio']."' ";
	 $db->query($sql);
}

if ($_GET['mode'] == 'ajax')
{
	header('charset=utf-8');
	$info = getInfoCoordinate($_GET['d_x'],$_GET['d_y'],$_GET['s_x'],$_GET['s_y'],$_GET['troop'],$_GET['missione']);
	echo $info;
	exit;
}

// Vedo se ho avuto l'ordine di partire
if (isset($_POST['Invia']))
{
	$info = '';

	if ((($_POST['d_x'] == '') || ($_POST['d_y'] == '')) && ($_POST['missione'] != 'converti'))
		$info = "Seleziona il villaggio di destinazione";

	$vill = $loginManager->getVillInfo($_POST['s_x'],$_POST['s_y']);
	$troop['idUser'] = $loginManager->user['id'];
	$troop['s_x'] = (int)$vill['x'];
	$troop['s_y'] = (int)$vill['y'];
	$troop['d_x'] = $_POST['d_x'];
	$troop['d_y'] = $_POST['d_y'];
	$troop['idVillaggio'] = (int)$vill['id'];

	// Verifico che il villaggio sia veramente il suo
	if ($vill['idUser'] != $loginManager->user['id'])
		$info = "Non puoi inviare truppe da un villaggio non tuo o che non esiste pi&ugrave;";
	if ((!is_numeric($_POST['d_x']) || !is_numeric($_POST['d_y'])) && ($_POST['missione'] != 'converti'))
		$info = "Le coordinate di destinazione devono essere un numero compreso tra 0 e ".MAPPA_DIMX;
  
	if ($info == '')
	{
	  /*
		if ($_POST['missione'] == 'attacca')
			$troop['mission'] = ATTACCA;
    */
		if ($_POST['missione'] == 'raida')
			$troop['mission'] = RAIDA;
		if ($_POST['missione'] == 'rinforza')
			$troop['mission'] = RINFORZA;
		if ($_POST['missione'] == 'fonda')
			$troop['mission'] = FONDA;
		if ($_POST['missione'] == 'colonizza')
			$troop['mission'] = COLONIZZA;
		if ($_POST['missione'] == 'catapulta')
			$troop['mission'] = CATAPULTA;
		if ($_POST['missione'] == 'assedio')
			$troop['mission'] = ASSEDIO;

		$troop['troop'] = $_POST['troop'];

		if ($_POST['missione'] == 'converti')
		{
			$troop = array();
			$troop['idUser'] = $vill['idUser'];
			$troop['s_x'] = $vill['x'];
			$troop['s_y'] = $vill['y'];
			$troop['troop'] = $_POST['troop'];
			$casermaManager->convertiEsercito($troop,$vill['id']);
			redirect("generale.php");
		}
		else
		{
			$info = $troopManager->add($troop);
		}
	}
	
	$info = $messaggiManager->encode($info);
	$smarty->assign("info",$info);
}

if (isset($_POST['InviaCoord']))
{
	// Verifico intanto se sono io il creatore del coordinato
	$coord = $db->query("SELECT * FROM ".COORDINATO." WHERE id = ".(int)$_POST['idCoordinato'],true);
	if ($coord['idCreatore'] != $loginManager->user['id'])
		redirect("generale.php");

	$info = $troopManager->addCoordinato($_POST['idCoordinato']);
	$testo = $info['error'].$info['done'];
	if (sizeof($info['extra']) > 0)
		$testo .= '<br>';
	foreach ((array)$info['extra'] as $extra)
		$testo .= '<br>'.$extra;
	$smarty->assign('info',$testo);
}
if (isset($_POST['Partecipa']))
{
	$info = '';

	// Verifico se ho effettivamente 1 biglietto per partecipare a questo evento
	$coord = $db->query("SELECT * FROM ".COORD_PARTEC." WHERE idUser = ".(int)$loginManager->user['id']." && idCoordinato = ".(int)$_POST['idCoordinato'],true);
	if ($coord['idUser'] == '')
		redirect("generale.php");

	$conferma = false;
	if ($coord['troop_array'] == '')
		$conferma = true;

	// Sistemo le truppe
	$sql = " UPDATE ".COORD_PARTEC." SET ";
	$sql .= " troop_array = '".$troopManager->troopToString($_POST['troop'])."' ";
	$sql .= " , idVillaggio = ".(int)$loginManager->user['idVillaggio'];
	$sql .= " WHERE idUser = ".(int)$loginManager->user['id']." && idCoordinato = ".$_POST['idCoordinato'];
	$db->query($sql);

	$info = 'Parecipazione confermata';
	$smarty->assign("info",$info);

	if ($conferma)
	{
		// Estraggo le info sul coordinato
		$coordinato = $db->query("SELECT * FROM ".COORDINATO." WHERE id = ".(int)$_POST['idCoordinato'],true);
		if ($coordinato['idCreatore'] != $loginManager->user['id'])
		{
			// Gli mando 1 messaggio di sistema segnalandogli che � stato invitato
			$testo = $loginManager->user['username']." ha confermato il tuo invito per l'attacco organizzato su (".$coordinato['xDest']."|".$coordinato['yDest'].")";
			$titolo = "(".$coordinato['xDest']."|".$coordinato['yDest'].") ".$loginManager->user['username']." parteciper&agrave; ";
			$messaggiManager->sendSystemMessage($testo,$titolo,$coordinato['idCreatore']);
		}
	}
}



inizializza();
if ($_GET['mode'] == 'ritiraTutto')
{
	// Ritiro tutte le truppe
	$info = $troopManager->ritiraTutto($_GET['id'],'','',$loginManager->user['id']);
	$smarty->assign("info",$info);
	$_GET['mode'] = 'show';
}

if ($_GET['mode'] == 'rimanda')
{
	// Verifico che nn mi stia facendo qualche scherzetto
	$sql = "SELECT ".VILLAGE.".x, ".VILLAGE.".y ,".RINFORZI.".id";
	$sql .= " FROM ".VILLAGE." JOIN ".RINFORZI." ON ".VILLAGE.".id = ".RINFORZI.".idVillaggio ";
	$sql .= " WHERE ".RINFORZI.".id = ".(int)$_GET['idRinforzo']." && ".VILLAGE.".idUser = ".(int)$loginManager->user['id'];
	$rinfo = $db->query($sql,true);
	if ($rinfo['x'] != '')
		$troopManager->rimandaTutto($rinfo['id'],$rinfo['x'],$rinfo['y']);
	redirect('generale.php');
}

if ($_GET['mode'] == 'rimandaTutto')
{
	// Estraggo i rinforzi e verifico che nn mi stia facendo qualche scherzetto
	$sql = "SELECT ".VILLAGE.".x, ".VILLAGE.".y ,".RINFORZI.".id ";
	$sql .= " FROM ".VILLAGE." JOIN ".RINFORZI." ON ".VILLAGE.".id = ".RINFORZI.".idVillaggio ";
	$sql .= " WHERE ".VILLAGE.".idUser = ".(int)$loginManager->user['id']." && ".VILLAGE.".id = ".(int)$_GET['idVill'];
	$rinforzi = $db->getData($sql);
	foreach ((array)$rinforzi as $rinfo)
		if ($rinfo['x'] != '')
			$troopManager->rimandaTutto($rinfo['id'],$rinfo['x'],$rinfo['y']);
	redirect('generale.php');
}

// Se ha gi� inivato i dati
if (isset($_POST['Ritira']))
{
	$troop = array();
	$troop['troop'] = $_POST['troop'];
	// Ritiro
	$info = $troopManager->ritira($_POST['id'],$_POST['x'],$_POST['y'],$loginManager->user['id'],$troop);
	if ($info == '')
		 $_GET['mode'] = 'show';
	else
	{
		 $smarty->assign("info",$info);
		 $_GET['id'] = $_POST['id'];
		 $_GET['mode'] = 'ritira';
	}
}

if ($_GET['mode'] == 'annullaAss')
{
	// Annullo l'assedio
	// Per farlo per� devo riuscire a collegare l'attacco in corso con l'assedio.. il che nn � banale
	// Intanto estraiamo il report cos� ci capiamo qualcosa
	$report = $db->query("SELECT * FROM ".REPORT." WHERE id = ".(int)$_GET['id'],true);
	// Verifichiamo se sono l'attaccante.. mica che mi facciano qualche scherzetto
	if ($report['idAttaccante'] == $loginManager->user['id'])
	{
		// Ok, ci siamo, nn mi sta fregando
		// Tiro fuori tutti gli assedi di questo player e centro qui dentro
		// Tanto non ritirano gli attacchi 8000 volte al giorno, posso permettermi un po di non-ottimizzazione
		$attacchi = $db->getData("SELECT * FROM ".TRUPPE." WHERE idUser = ".(int)$loginManager->user['id']." && (mission = ".ASSEDIO." || mission = ".CATAPULTA.") ");
		foreach ((array)$attacchi as $attacco)
		{
			// Ottengo i dati, dove � contenuto anche l'id del report
			$rep = unserialize(base64_decode($attacco['dati']));
			if ($rep['idReport'] == $_GET['id'])
			{
				// Bingo!
				$rep['annulla'] = 1;
				$dati = base64_encode(serialize($rep));
				$db->query("UPDATE ".TRUPPE." SET dati = '".$dati."' WHERE id = ".$attacco['id']);
				redirect("generale.php");
				exit;
			}
		}
	}

	redirect("generale.php");
	exit;
}
if ($_GET['mode'] == 'ritira')
{
	// Se devo decidere cosa ritirare, devo mostrare le truppe con una select e inserire anche le coordinate
	$sql = "SELECT ".RINFORZI.".* , ".USERS.".username, ".USERS.".id as idUserRinf , ".VILLAGE.".nome as nomeVillaggio ,".VILLAGE.".x,".VILLAGE.".y ";
	$sql .= " FROM ".RINFORZI." LEFT JOIN ".VILLAGE." ON ".RINFORZI.".idVillaggio = ".VILLAGE.".id ";
	$sql .= " LEFT JOIN ".USERS." ON ".USERS.".id = ".VILLAGE.".idUser ";
	$sql .= " WHERE ".RINFORZI.".idUser = '".(int)$loginManager->user['id']."'";
	$sql .= " && ".RINFORZI.".id = ".(int)$_GET['id'];

	$rinfo = $db->query($sql,true);
	$rinfo['troop'] = $troopManager->troopToArray($rinfo['troop_array']);
	if ($rinfo['troop'])
		 foreach ($rinfo['troop'] as $id => $quantita)
		 {
				$rinfo['truppe'][$id]['id'] = $id;
				$rinfo['truppe'][$id]['quantita'] = $quantita;
				$rinfo['truppe'][$id]['nome'] = $casermaManager->dati[$id]['nome'];
				$rinfo['truppe'][$id]['immagine'] = $casermaManager->dati[$id]['immagine'];
		 }
	$smarty->assign("idRinforzo",$_GET['id']);
	$smarty->assign("ritira",true);
	$smarty->assign("rinfo",$rinfo);
	$smarty->display("generale.tpl");
}

if (($_GET['mode'] == '') || ($_GET['mode'] == 'show'))
{
	$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = '".$loginManager->user['idVillaggio']."'",true);
	if ($vill['idAlleanza'] > 0)
		redirect("agenerale.php");
	
	// Mi faccio tornare le truppe presenti nel villaggio
	$vill['troop'] = $troopManager->troopToArray($vill['troop_array']);
	// Collego gli id delle truppe con il relativo nome
	$presenti = array();
	foreach ((array)$vill['troop'] as $id => $quantita)
	{
		 $presenti[$id]['id'] = $id;
		 $presenti[$id]['quantita'] = $quantita;
		 $presenti[$id]['nome'] = $casermaManager->dati[$id]['nome'];
		 $presenti[$id]['immagine'] = $casermaManager->dati[$id]['immagine'];
	}

	// Vedo se ci sono movimenti in corso da/verso questo vllaggio
	$movimenti = array();
	$sql = "SELECT * FROM ".TRUPPE." WHERE ";
	$sql .= " ( d_x = '".$vill['x']."' && d_y = '".$vill['y']."' )";
	$sql .= " || ( s_x = '".$vill['x']."' && s_y = '".$vill['y']."' )";
	$result = $db->getData($sql);
	foreach ((array)$result as $temp)
	{
		 $temp['arrivo'] = date("d-m H:i:s",$temp['end']);
		 if ($temp['mission'] == ATTACCA)
				$temp['missione'] = 'Attacco';
		 if ($temp['mission'] == RINFORZO)
				$temp['missione'] = 'Rinfozo';
		 if ($temp['mission'] == RITORNO)
				$temp['missione'] = 'Ritorno';
		 if ($temp['mission'] == CATAPULTA)
				$temp['missione'] = 'Demolisci';
		 if ($temp['mission'] == ASSEDIO)
				$temp['missione'] = 'Assedio';
		 $movimenti[] = $temp;
	}

	// Guardo i rinforzi alleati presenti nel villaggio
	$alleati = array();
	$sql = "SELECT ".RINFORZI.".*, ".USERS.".username ";
	$sql .= " FROM ".RINFORZI." JOIN ".USERS." ON ".RINFORZI.".idUser = ".USERS.".id ";
	$sql .= " WHERE idVillaggio = '".(int)$vill['id']."'";
	$result = $db->getData($sql);
	foreach ((array)$result as $temp)
	{
		 $temp['troop'] = $troopManager->troopToArray($temp['troop_array']);
		 if ($temp['troop'])
				foreach ($temp['troop'] as $id => $quantita)
				{
					 $temp['truppe'][$id]['id'] = $id;
					 $temp['truppe'][$id]['quantita'] = $quantita;
					 $temp['truppe'][$id]['nome'] = $casermaManager->dati[$id]['nome'];
					 $temp['truppe'][$id]['immagine'] = $casermaManager->dati[$id]['immagine'];
				}

		 $alleati[] = $temp;
	}

	// Guardo i rinforzi miei in altri villaggi
	$rinforzi = array();
	$sql = "SELECT ".RINFORZI.".* , ".USERS.".username, ".USERS.".id as idUserRinf , ".VILLAGE.".nome as nomeVillaggio ,".VILLAGE.".x,".VILLAGE.".y ";
	$sql .= " FROM ".RINFORZI." JOIN ".VILLAGE." ON ".RINFORZI.".idVillaggio = ".VILLAGE.".id ";
	$sql .= " LEFT JOIN ".USERS." ON ".USERS.".id = ".VILLAGE.".idUser ";
	$sql .= " WHERE ".RINFORZI.".idUser = '".(int)$loginManager->user['id']."'";
	$result = $db->getData($sql);
	foreach ((array)$result as $temp)
	{
		 $temp['troop'] = $troopManager->troopToArray($temp['troop_array']);
		 if ($temp['troop'])
				foreach ($temp['troop'] as $id => $quantita)
				{
					 $temp['truppe'][$id]['id'] = $id;
					 $temp['truppe'][$id]['quantita'] = $quantita;
					 $temp['truppe'][$id]['nome'] = $casermaManager->dati[$id]['nome'];
					 $temp['truppe'][$id]['immagine'] = $casermaManager->dati[$id]['immagine'];
				}

		 $rinforzi[] = $temp;
	}


	if ($_POST['filtra'] != '')
	{
		$opt = json_decode($loginManager->user['options'],true);
		$opt['gen_filter'] = $_POST['filtro'];
		$loginManager->user['options'] = json_encode($opt);
		$db->query("UPDATE ".USERS." SET options = '".addslashes($loginManager->user['options'])."' WHERE id = ".(int)$loginManager->user['id']);
		$loginManager->updateLogin();
	}

	$opt = json_decode($loginManager->user['options'],true);
	$filter = $opt['gen_filter'];
	if ($filter == '')
	{
		$filter['raid_att'] = $filter['spy_att'] = $filter['att_att'] = $filter['dis_att'] = $filter['ass_att'] = 1;
		$filter['raid_dif'] = $filter['spy_dif'] = $filter['att_dif'] = $filter['dis_dif'] = $filter['ass_dif'] = 1;
	}
	$smarty->assign('filtro',$filter);
	
	$cond = array();
	if ($filter['raid_att'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_RAZ."' && att.id = ".(int)$loginManager->user['id'].") ";
	//if ($filter['spy_att'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_SPY."' && att.id = ".(int)$loginManager->user['id'].") ";
	if ($filter['att_att'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_ATT."' && att.id = ".(int)$loginManager->user['id'].") ";
	if ($filter['dis_att'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_DIS."' && att.id = ".(int)$loginManager->user['id'].") ";
	if ($filter['ass_att'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_ASS."' && att.id = ".(int)$loginManager->user['id'].") ";
	if ($filter['raid_dif'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_RAZ."' && dif.id = ".(int)$loginManager->user['id'].") ";
	//if ($filter['spy_dif'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_SPY."' && dif.id = ".(int)$loginManager->user['id'].") ";
	if ($filter['att_dif'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_ATT."' && dif.id = ".(int)$loginManager->user['id'].") ";
	if ($filter['dis_dif'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_DIS."' && dif.id = ".(int)$loginManager->user['id'].") ";
	if ($filter['ass_dif'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_ASS."' && dif.id = ".(int)$loginManager->user['id'].") ";
	
		
	$sql = "SELECT ".REPORT.".* , att.username as attaccante, dif.username as difensore";
	$sql .= " , villDif.x as dif_x, villDif.y as dif_y, villDif.nome as dif_vill ";
	$sql .= " , villAtt.x as att_x, villAtt.y as att_y, villAtt.nome as att_vill ";
	$sql .= " , villAtt.idAlleanza as att_idAll , villDif.idAlleanza as dif_idAll ";
	$sql .= " FROM ".REPORT." ";
	$sql .= " LEFT JOIN ".USERS." as att ON att.id = ".REPORT.".idAttaccante ";
	$sql .= " LEFT JOIN ".USERS." as dif ON dif.id = ".REPORT.".idDifensore ";
	$sql .= " LEFT JOIN ".VILLAGE." as villDif ON ".REPORT.".idVillDif = villDif.id ";
	$sql .= " LEFT JOIN ".VILLAGE." as villAtt ON ".REPORT.".idVillAtt = villAtt.id ";
	$sql .= " WHERE (att.id = ".$loginManager->user['id']." || dif.id = ".$loginManager->user['id'].") ";
	if (sizeof($cond) > 0) $sql .= " && (".implode(" || ",$cond)." ) ";
	$sql .= " ORDER BY time DESC LIMIT 0,20 ";
	$reports = $db->getData($sql);

	foreach ($reports as $id => $rep)
	{
		if ($rep['tipo'] == MESS_REP_RAZ)
			$reports[$id]['tipo'] = 'Razzia';
		elseif ($rep['tipo'] == MESS_REP_SPY)
			$reports[$id]['tipo'] = 'Spionaggio';
		elseif ($rep['tipo'] == MESS_REP_ATT)
			$reports[$id]['tipo'] = 'Attacco';
		elseif ($rep['tipo'] == MESS_REP_DIS)
			$reports[$id]['tipo'] = 'Distruzione';
		elseif ($rep['tipo'] == MESS_REP_ASS)
			$reports[$id]['tipo'] = 'Assedio';
		else
			$reports[$id]['tipo'] = 'Sconosciuto';
		
		if ($rep['idAttaccante'] == $loginManager->user['id'])
			$reports[$id]['att'] = true;
		else
			$reports[$id]['att'] = false;

		if ($rep['att_idAll'] > 0)
		{
			$all = $db->query("SELECT nome FROM ".ALLEANZE." WHERE id = ".(int)$rep['att_idAll'],true);
			$report[$id]['attaccante'] = $all['nome'];
		}
		if ($rep['dif_idAll'] > 0)
		{
			$all = $db->query("SELECT nome FROM ".ALLEANZE." WHERE id = ".(int)$rep['dif_idAll'],true);
			$reports[$id]['difensore'] = $all['nome'];
		}
		
		$reports[$id]['bottino'] = ($rep['legno']+$rep['ferro']+$rep['argilla']+$rep['pietra'])/1000;
		if ($rep['capacity'] > 0)
			$reports[$id]['perc'] = round((($rep['legno']+$rep['ferro']+$rep['argilla']+$rep['pietra'])/$rep['capacity'])*100);
		else
			$reports[$id]['perc'] = 0;
	}
	$smarty->assign('reports',$reports);
	
	// Mostro a video le informazioni
	$smarty->assign("presenti",$presenti);
	$smarty->assign("alleati",$alleati);
	$smarty->assign("rinforzi",$rinforzi);
	$smarty->assign("opzioni",true);
	$smarty->assign("movimentiTroop",$movimenti);
	$smarty->assign("show",true);

	$missione = 'raida';
	if ($_GET['action'] != '')
		$missione = $_GET['action'];

	$infoMissione = '';
	if ($missione == 'raida')
		$infoMissione = 'Razzia il villaggio nemico per rubare le risorse in viaggio dalle miniere al villaggio.';
	else if ($missione == 'attacca')
		$infoMissione = 'Attacca il villaggio nemico per annientare tutte le difese, che si trovano fuori dalle mura a protezione delle risorse.';
	else if ($missione == 'catapulta')
		$infoMissione = 'Assedia il villaggio nemico allo scopo di demolire le strutture con le tue catapulte.';
	else if ($missione == 'rinforza')
		$infoMissione = 'Rinforza il villaggio selezionato.';
	else if ($missione == 'fonda')
		$infoMissione = 'Fonda un nuovo villaggio nelle coordinate selezionate.';
	else if ($missione == 'colonizza')
		$infoMissione = 'Fonda una nuova colonia nelle coordinate selezionate.';
	else if ($missione == 'converti')
		$infoMissione = 'Le truppe selezionate abbandonano le armi e tornano a lavorare nei campi per raccogliere risorse.';
	else if ($missione == 'assedio')
		$infoMissione = 'Assedia il villaggio nemico e abbatti le mura allo scopo di conquistarlo.';


	$coord = array();
	$coord['infoMissione'] = $infoMissione;

	if (($_GET['x'] != '') && ($_GET['y'] != ''))
	{
		$coord['x'] = $_GET['x'];
		$coord['y'] = $_GET['y'];
		$coord['info'] = getInfoCoordinate($_GET['x'],$_GET['y'],$vill['x'],$vill['y'],'',$missione);
	}
	else
	{
		$coord['info'] = 'Inserisci le coordinate';
	}
	$smarty->assign('coord',$coord);

	// Assegno i tipi di missioni
	$missioni = array();
	//$missioni['attacca'] = 'Attacca';
	$missioni['raida'] = 'Razzia';
  $missioni['catapulta'] = 'Demolisci';
	$missioni['rinforza'] = 'Rinforza';
	$missioni['assedio'] = 'Assedia';
  $missioni['fonda'] = 'Fonda';
	$missioni['colonizza'] = 'Colonizza';
	$missioni['converti'] = 'Converti in popolani';

	$smarty->assign('missioni',$missioni);
	$smarty->assign('missione',$missione);


	// Estraggo i coordinati che ho creato io
	$sql = "SELECT * FROM ".COORDINATO." WHERE idCreatore = ".(int)$loginManager->user['id'];
	$coordinati = $db->getData($sql);


	$sql = "SELECT ".COORDINATO.".id ,".COORDINATO.".xDest , ".COORDINATO.".yDest,".COORDINATO.".nome, ".COORD_PARTEC.".idUser, ".COORD_PARTEC.".troop_array ";
	$sql .= " FROM ".COORDINATO." LEFT JOIN ".COORD_PARTEC." ON ".COORDINATO.".id = ".COORD_PARTEC.".idCoordinato ";
	$sql .= " WHERE ".COORD_PARTEC.".idUser = ".(int)$loginManager->user['id'];
	$sql .= " GROUP BY ".COORDINATO.".id ";
	$coordinatiPart = $db->getData($sql);
	foreach ($coordinatiPart as $coordinato)
		$coordinati[] = $coordinato;
	$smarty->assign('coordinati',$coordinati);

	// Aggiungo le info x il footer
	footer();

	$smarty->display("generale.tpl");
}

if ($_GET['mode'] == 'creaCoordinato')
{
	// Verifico se mi ha mandato i dati
	if (isset($_POST['Crea']))
	{
		// Verifico su cosa vuole creare il coordinato
		$coord = array();
		$coord['d_x'] = $_POST['x'];
		$coord['d_y'] = $_POST['y'];
		$coord['s_x'] = $vill['x'];
		$coord['s_y'] = $vill['y'];
		$coord['mission'] = ATTACCA;
		if ($_POST['missione'] == 'attacca')
			$coord['mission'] = ATTACCA;
		if ($_POST['missione'] == 'catapulta')
			$coord['mission'] = CATAPULTA;
		if ($_POST['missione'] == 'assedio')
			$coord['mission'] = ASSEDIO;


		$info = $troopManager->checkDestination($coord);
		if ($info != '')
			$smarty->assign('info',$info);
		else
		{
			// Aggiungo il coordinato
			$sql = " INSERT INTO ".COORDINATO." SET ";
			$sql .= " idCreatore = ".(int)$loginManager->user['id'];
			$sql .= " , xDest = ".(int)$_POST['x'];
			$sql .= " , yDest = ".(int)$_POST['y'];
			$sql .= " , mission = ".(int)$coord['mission'];
			$sql .= " , nome = '".$_POST['nome']."'";
			$db->query($sql);
			$idCoord = $db->getLastId(COORDINATO);

			// Mi aggiungo come partecipante
			$sql = " INSERT INTO ".COORD_PARTEC." SET ";
			$sql .= " idCoordinato = ".(int)$idCoord." ";
			$sql .= " , idUser = ".(int)$loginManager->user['id'];
			$db->query($sql);

			redirect("generale.php?mode=gestisciCoordinato&id=".$idCoord);
			$smarty->assign('info','Coordinato creato');
		}
	}
	$smarty->assign('creaCoordinato',true);
	// Aggiungo le info x il footer
	footer();

	$smarty->display("generale.tpl");
}
if ($_GET['mode'] == 'gestisciCoordinato')
{
	if ($_POST['idCoordinato'] != '')
		$_GET['id'] = $_POST['idCoordinato'];

	// Estraggo le info sul coordinato
	$coord = $db->query("SELECT * FROM ".COORDINATO." WHERE id = ".(int)$_GET['id'],true);
	
	// Verifico se sono il creatore
	if ($coord['idCreatore'] != $loginManager->user['id'])
		redirect("generale.php");
	
	// Verifico se devo aggiungere qualcuno
	if ((isset($_POST['Invita'])) && ($_POST['username'] != ''))
	{
		// Ottengo i dati dell'utente ( estraggo anche un villaggio, mi servono le coordinate poi per vari check )
		$user = $db->query("SELECT * FROM ".USERS." WHERE username LIKE '".trim($_POST['username'])."' LIMIT 0,1",true);
		if ($user['id'] == '')
			$info = "Username ".$_POST['username']." non esistente";
	
		if ($info == '')
		{
			// Verifico se non � gi� presente
			$pres = $db->query("SELECT * FROM ".COORD_PARTEC." WHERE idUser = ".(int)$user['id']." && idCoordinato = ".(int)$_GET['id'],true);
			if ($pres['idUser'] != '')
				$info = utf8_encode($_POST['username']." � presente nella lista degli invitati/partecipanti ");

			// Verifico se � nella mia stessa alleanza o � 1 alleato
			if (!$troopManager->checkAlly($loginManager->user['idAlleanza'],$user['idAlleanza'],true))
				$info = utf8_encode($_POST['username']." non � nella tua alleanza o in un alleanza a te alleata, non pu&ograve; unirsi al tuo attacco ");
		}
	
		if ($info == '')
		{
			// Ma lui pu� attaccarlo? io s� ok.. ma lui?
			// Intanto.. se � nella mia stessa alleanza il problema non si pone
			if ($user['idAlleanza'] != $loginManager->user['idAlleanza'])
			{
				$dVill = $loginManager->getVillInfo($coord['xDest'],$coord['yDest']);
				$dest = $loginManager->getUserdataByVill($dVill['id']);
				// Niente.. nn me ne va bene una, � di un altra ally.. mi tocca verificare se sono alleati
				if ($troopManager->checkAlly($user['idAlleanza'],$dest['idAlleanza']))
					$info = utf8_encode($_POST['username']." non pu� partecipare all'attacco, la sua alleanza ha dei patti con quella del bersaglio ");
			}
		}

		if ($info == '')
		{
			// Beh � tutto apposto.. ma c'� spazio?
			// Verifico quanti sono in lista
			$part = $db->query("SELECT COUNT(*) as num FROM ".COORD_PARTEC." WHERE idCoordinato = ".(int)$_GET['id'],true);
			$ric = $all_researchManager->getResearch($loginManager->user['idAlleanza']);
			$max = $ric[14]['livello']+2;
			if ($part['num'] >= $max)
			{
				$info = 'Puoi invitare al massimo '.$max.' persone in un coordinato.';
				$info .= '<br>Per invitarne di pi&ugrave; la tua alleanza deve potenziare la ricerca "'.$ric[14]['nome'].'"';
			}
		}
		if ($info == '')
		{
			// Inserisco l'utente nella lista
			$db->query("INSERT INTO ".COORD_PARTEC." SET idUser = ".(int)$user['id'].", idCoordinato = ".(int)$_GET['id']);
			$info = $_POST['username']." &egrave; stato invitato ";

			if ($user['id'] != $loginManager->user['id'])
			{
				// Gli mando 1 messaggio di sistema segnalandogli che � stato invitato
				$testo = "Sei stato invitato da ".$loginManager->user['username']." a partecipare ad un azione coordinata. \n\n";
				$testo .= "Per accettare l'invito o per rifiutarlo accedi alla pagina della caserma, lo troverai sotto nella lista dei coordinati.\n ";
				$titolo = "Nuovo attacco coordinato (".$coord['xDest']."|".$coord['yDest'].")";
				$messaggiManager->sendSystemMessage($testo,$titolo,$user['id']);
			}
		}

		$smarty->assign('info',$info);
	}
	$coord['missione'] = 'Attacco';
	if ($coord['mission'] == CATAPULTA)
		$coord['missione'] = 'Demolisci';
	if ($coord['mission'] == ASSEDIO)
		$coord['missione'] = 'Assedia';

 	$smarty->assign('coordinato',$coord);

	// Estraggo le info sul bersaglio
	$sql = "SELECT ".VILLAGE.".* , ".USERS.".username,".USERS.".idAlleanza as idAlly ";
	$sql .= " FROM ".VILLAGE." LEFT JOIN ".USERS." ON ".VILLAGE.".idUser = ".USERS.".id ";
	$sql .= " WHERE ".VILLAGE.".x = ".(int)$coord['xDest']." && ".VILLAGE.".y = ".(int)$coord['yDest'];
	$bers = $db->query($sql,true);
	$ally = false;
	if ($bers['idAlleanza'] > 0)
	{
		// Attacco ad un villaggio alleanza
		$all = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$bers['idAlleanza'],true);
		$bers['username'] = $all['nome'];
		$bers['idAlly'] = $bers['idAlleanza'];
		$ally = true;
	}
	$smarty->assign('bers',$bers);

	// Estraggo i partecipanti
	$sql = "SELECT ".USERS.".username , ".USERS.".id as idAttaccante,".USERS.".idAlleanza as idAlly, ".COORD_PARTEC.".troop_array as troop , ".VILLAGE.".* ,".COORD_PARTEC.".idCoordinato ";
	$sql .= " FROM ".USERS." JOIN ".COORD_PARTEC." ON ".USERS.".id = ".COORD_PARTEC.".idUser ";
	$sql .= " LEFT JOIN ".VILLAGE." ON ".COORD_PARTEC.".idVillaggio = ".VILLAGE.".id ";
	$sql .= " WHERE ".COORD_PARTEC.".idCoordinato = ".(int)$_GET['id'];
	$sql .= " ORDER BY ".USERS.".username ";
	$partecipanti = $db->getData($sql);

	$tempoMax = 0;

	$mov = array();
	$mov['d_y'] = $bers['y'];
	$mov['d_x'] = $bers['x'];
	foreach ($partecipanti as $id => $part)
	{
		$troop = $troopManager->troopToArray($part['troop']);
		$truppe = array();
		foreach ($troop as $idTr => $quantita)
			$truppe[] = $quantita.' '.$casermaManager->dati[$idTr]['nome'];
		$partecipanti[$id]['truppe'] = implode("<br>",$truppe);

		// Devo calcolare il tempo di percorrenza
		if (sizeof($truppe) > 0)
		{
			$mov['s_x'] = $part['x'];
			$mov['s_y'] = $part['y'];
			$mov['troop'] = $troop;
			$partecipanti[$id]['tempo'] = $troopManager->calcolaTempi($mov,$coord['mission']);
			if ($partecipanti[$id]['tempo'] > $tempoMax)
				$tempoMax = $partecipanti[$id]['tempo'];
		}
		// Verifico se pu� partecipare
		$info = '';
		if (!$troopManager->checkPunteggio($part['idAttaccante'],$bers['idUser'],false,$ally))
			$info = 'Il player non pu� partecipare.<br>Il suo punteggio � troppo alto/basso per il bersaglio';
		if (($info == '') && (!$troopManager->checkAlly($loginManager->user['idAlleanza'],$part['idAlly'],true)))
			$info = 'Il player non � nella tua alleanza / un tuo alleato';
		if (($info == '') && ($troopManager->checkAlly($bers['idAlly'],$part['idAlly'])))
			$info = 'Il player ha dei patti di pnb/alleanza con il bersaglio';
		
		$partecipanti[$id]['info'] = utf8_encode($info);
	}
	$smarty->assign('partecipanti',$partecipanti);

	$smarty->assign('tempoMax',$tempoMax);

	$smarty->assign('gestisciCoordinato',true);
	// Aggiungo le info x il footer
	footer();

	$smarty->display("generale.tpl");
}
if ($_GET['mode'] == 'deletePartecipante')
{
	// Verifico intanto se sono io il creatore del coordinato
	$coord = $db->query("SELECT * FROM ".COORDINATO." WHERE id = ".(int)$_GET['idCoord'],true);
	if ($coord['idCreatore'] != $loginManager->user['id'])
		redirect("generale.php");

	// Elimino l'utente
	$db->query("DELETE FROM ".COORD_PARTEC." WHERE idUser = ".(int)$_GET['idUser']." && idCoordinato = ".(int)$_GET['idCoord']);
	redirect("generale.php?mode=gestisciCoordinato&id=".$_GET['idCoord']);
}
if ($_GET['mode'] == 'eliminaCoordinato')
{
	// Verifico intanto se sono io il creatore del coordinato
	$coord = $db->query("SELECT * FROM ".COORDINATO." WHERE id = ".(int)$_GET['id'],true);
	if ($coord['idCreatore'] != $loginManager->user['id'])
		redirect("generale.php");

	// Estraggo gli utenti per informarli che sto eliminando
	$users = $db->getData("SELECT * FROM ".COORD_PARTEC." WHERE idCoordinato = ".(int)$_GET['id']);
	foreach ((array)$users as $utente)
	{
		if ($utente['idUser'] != $loginManager->user['id'])
		{
			// Gli mando 1 messaggio di sistema segnalandogli che � stato invitato
			$testo = utf8_encode("L'attacco coordinato organizzato da ".$loginManager->user['username']." su (".$coord['xDest']."|".$coord['yDest'].") � stato eliminato.");
			$titolo = "Eliminazione attacco coordinato (".$coord['xDest']."|".$coord['yDest'].")";
			$messaggiManager->sendSystemMessage($testo,$titolo,$utente['idUser']);
		}
	}

	// Elimino gli utenti
	$db->query("DELETE FROM ".COORDINATO." WHERE id = ".(int)$_GET['id']);
	$db->query("DELETE FROM ".COORD_PARTEC." WHERE idCoordinato = ".(int)$_GET['id']);
	redirect("generale.php");
}
if ($_GET['mode'] == 'rifiutaCoordinato')
{
	// Verifico se partecipo al coordinato
	$coord = $db->query("SELECT * FROM ".COORD_PARTEC." WHERE idUser = ".(int)$loginManager->user['id']." && idCoordinato = ".(int)$_GET['id'],true);
	if ($coord['idUser'] == '')
		redirect("generale.php");

	// Ok, posso rifiutare
	$db->query("DELETE FROM ".COORD_PARTEC." WHERE idUser = ".(int)$loginManager->user['id']." && idCoordinato = ".(int)$_GET['id']);
	// Segnalo il rifiuto

	$coordinato = $db->query("SELECT * FROM ".COORDINATO." WHERE id = ".(int)$_GET['id'],true);
	if ($coordinato['idCreatore'] != $loginManager->user['id'])
	{
		// Gli mando 1 messaggio di sistema segnalandogli che � stato invitato
		$testo = $loginManager->user['username']." ha declinato il tuo invito per l'attacco organizzato su (".$coordinato['xDest']."|".$coordinato['yDest'].")";
		$titolo = "(".$coordinato['xDest']."|".$coordinato['yDest'].") ".$loginManager->user['username']." non parteciper&agrave;";
		$messaggiManager->sendSystemMessage($testo,$titolo,$coordinato['idCreatore']);
	}

	redirect("generale.php");
}
if ($_GET['mode'] == 'accettaCoordinato')
{
	// Verifico se ho effettivamente 1 biglietto per partecipare a questo evento
	$coord = $db->query("SELECT * FROM ".COORD_PARTEC." WHERE idUser = ".(int)$loginManager->user['id']." && idCoordinato = ".(int)$_GET['id'],true);
	if ($coord['idUser'] == '')
		redirect("generale.php");

	// Mi faccio tornare le truppe presenti nel villaggio
	$vill['troop'] = $troopManager->troopToArray($vill['troop_array']);
	// Collego gli id delle truppe con il relativo nome
	$presenti = array();
	foreach ((array)$vill['troop'] as $id => $quantita)
	{
		 $presenti[$id]['id'] = $id;
		 $presenti[$id]['quantita'] = $quantita;
		 $presenti[$id]['nome'] = $casermaManager->dati[$id]['nome'];
		 $presenti[$id]['immagine'] = $casermaManager->dati[$id]['immagine'];
	}
	$smarty->assign('presenti',$presenti);

	$smarty->assign('attuali',$troopManager->troopToArray($coord['troop_array']));

	// Estraggo le info sul coordinato
	$sql = " SELECT ".COORDINATO.".* , ".USERS.".username ";
	$sql .= " FROM ".COORDINATO." JOIN ".USERS." ON ".COORDINATO.".idCreatore = ".USERS.".id ";
	$sql .= " WHERE ".COORDINATO.".id = ".$coord['idCoordinato'];
	$coordinato = $db->query($sql,true);
	$coordinato['missione'] = 'Attacco';
	if ($coordinato['mission'] == CATAPULTA)
		$coordinato['missione'] = 'Demolisci';
	elseif ($coordinato['mission'] == ASSEDIO)
		$coordinato['missione'] = 'Assedia';
	
	$smarty->assign('coordinato',$coordinato);

	// Estraggo le info sul bersaglio
	$sql = "SELECT ".VILLAGE.".* , ".USERS.".username ";
	$sql .= " FROM ".VILLAGE." LEFT JOIN ".USERS." ON ".VILLAGE.".idUser = ".USERS.".id ";
	$sql .= " WHERE ".VILLAGE.".x = ".(int)$coordinato['xDest']." && ".VILLAGE.".y = ".(int)$coordinato['yDest'];
	$bers = $db->query($sql,true);
	$ally = false;
	if ($bers['idAlleanza'] > 0)
	{
		// Attacco ad un villaggio alleanza
		$all = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$bers['idAlleanza'],true);
		$bers['username'] = $all['nome'];
		$ally = true;
	}
	$smarty->assign('bers',$bers);

	$smarty->assign('partecipa',true);
	$smarty->display('generale.tpl');
}
?>
