<?php
function is_email($email)
{
	return(preg_match("/^[-_.[:alnum:]]+@((([[:alnum:]]|[[:alnum:]][[:alnum:]-]*[[:alnum:]])\.)+(ad|ae|aero|af|ag|ai|al|am|an|ao|aq|ar|arpa|as|at|au|aw|az|ba|bb|bd|be|bf|bg|bh|bi|biz|bj|bm|bn|bo|br|bs|bt|bv|bw|by|bz|ca|cc|cd|cf|cg|ch|ci|ck|cl|cm|cn|co|com|coop|cr|cs|cu|cv|cx|cy|cz|de|dj|dk|dm|do|dz|ec|edu|ee|eg|eh|er|es|et|eu|fi|fj|fk|fm|fo|fr|ga|gb|gd|ge|gf|gh|gi|gl|gm|gn|gov|gp|gq|gr|gs|gt|gu|gw|gy|hk|hm|hn|hr|ht|hu|id|ie|il|in|info|int|io|iq|ir|is|it|jm|jo|jp|ke|kg|kh|ki|km|kn|kp|kr|kw|ky|kz|la|lb|lc|li|lk|lr|ls|lt|lu|lv|ly|ma|mc|md|mg|mh|mil|mk|ml|mm|mn|mo|mp|mq|mr|ms|mt|mu|museum|mv|mw|mx|my|mz|na|name|nc|ne|net|nf|ng|ni|nl|no|np|nr|nt|nu|nz|om|org|pa|pe|pf|pg|ph|pk|pl|pm|pn|pr|pro|ps|pt|pw|py|qa|re|ro|ru|rw|sa|sb|sc|sd|se|sg|sh|si|sj|sk|sl|sm|sn|so|sr|st|su|sv|sy|sz|tc|td|tf|tg|th|tj|tk|tm|tn|to|tp|tr|tt|tv|tw|tz|ua|ug|uk|um|us|uy|uz|va|vc|ve|vg|vi|vn|vu|wf|ws|ye|yt|yu|za|zm|zw)$|(([0-9][0-9]?|[0-1][0-9][0-9]|[2][0-4][0-9]|[2][5][0-5])\.){3}([0-9][0-9]?|[0-1][0-9][0-9]|[2][0-4][0-9]|[2][5][0-5]))$/i",$email));
}

// Aggiunge un log con il testo desiderato
function logga($testo,$titolo = '')
{
	global $db;
	if (is_array($testo))	$testo = print_r($testo,true);
	$db->query("INSERT INTO ".LOG." SET id='',time='".time()."', testo='".addslashes($testo)."', titolo='".addslashes($titolo)."'");
}

function gameLog($table,$idUtile,$testo)
{
	global $db;
	$db->query("INSERT INTO ".$table." VALUES ('',".(int)$idUtile.",".time().",'".$_SERVER['REMOTE_ADDR']."','".addslashes($testo)."')");
}

function getInt($num,$positive = true)
{
  if ($num == '') return 0;
  $num = str_replace(".","",$num);
  $num = str_replace(",","",$num);
	$num = trim($num);
  if (!is_numeric($num)) return '';
  if (($positive) && (intval($num)) < 0)
    return 0;
  else
    return intval($num);
}

function debugInfo($testo)
{
	if ($_GET['debug'] == 1)
		echo $testo;
}

// Ottiene l'ultimo id di 1 tabella
function getLastId($table,$id_name = 'id')
{
	global $db;
	$id = $db->query("SELECT ".$id_name." as id FROM ".$table." ORDER BY ".$id_name." DESC",true);
	return $id['id'];
}

function redirect($link)
{
	if (!headers_sent())
		header("location: ".$link);
	echo '<meta http-equiv="REFRESH" content="0; URL='.$link.'">';
	exit;
}

function microtime_float()
{
    list($usec, $sec) = explode(" ", microtime());
    return ((float)$usec + (float)$sec);
}

function segno($valore)
{
	$segno = 0;
	if ($valore > 0)
		$segno = 1;
	else
		if ($valore < 0)
			$segno = -1;

	return $segno;
}

function footer()
{
	global $time_begin;
	global $smarty;
	global $db;
	global $cache;
	global $noCache;

	$time_end = microtime_float();
	$time = round($time_end - $time_begin,4);
	$smarty->assign("elaborationTime",$time);
	$smarty->assign("numQuery",$db->num_queries);
	$smarty->assign("noCache",$noCache);
	$smarty->assign("cache",$cache);
	$smarty->assign("cacheQuery",$db->cacheQuery);
	$smarty->assign("cookie",$_COOKIE);

  global $memUsage;
	$memUsage = mb_peak_memory_usage();
}
function mb_peak_memory_usage()
{
  $mem_usage = memory_get_peak_usage(true);
  return round($mem_usage/1048576,2);
}
function createHidden($data)
{
	$hidden = '';
	foreach ($data as $id => $val)
		$hidden .= "<input type='hidden' name='".$id."' value='".$val."'>";
	return $hidden;
}

function inarray($needle, $haystack)
{
	for($i = 0; $i < sizeof($haystack); $i++ )
		if( $haystack[$i] == $needle )
			return true;
	return false;
}

function prettyTime($sec)
{
	$day = floor($sec / (24*3600));
	$hs = floor($sec / 3600 % 24);
	$min = floor($sec  / 60 % 60);
	$seg = floor($sec / 1 % 60);

	$time = '';//la entrada del $time
	if($day != 0){ $time .= $day.'g ';}

	if ($min < 10)
		$min = '0'.$min;
	if ($seg < 10)
		$seg = '0'.$seg;

	$time .= $hs.':'.$min.':'.$seg;
	return $time;

	if($hs != 0){ $time .= $hs.'h ';}
	if($min != 0){ $time .= $min.'m ';}
	$time .= $seg.'s';

	return $time;// "[[[0d] 0h] 0m] 0s"
}
function prettyNumber($num, $decimals=0, $dec_point=',', $thousands_sep='.')
{
	if ($decimals == -1)
	{
		if (preg_match('/\.\d+/', $num))
			return number_format($num) . preg_replace('/.*(\.\d+).*/', '$1', $num);
		else
			return number_format($num);
	}
	else
		return number_format($num, $decimals, $dec_point, $thousands_sep);
}

$cache = 0;
$noCache = 0;
function cache()
{
	global $cache;
	$cache++;
}

function noCache()
{
	global $noCache;
	$noCache++;
}

function printr($dato,$descrizione = '',$hidden = false)
{
	if ($hidden)
		echo "<!-- ";

	if ($descrizione != '')
		echo '<br>'.$descrizione;
	echo '<pre>';
	print_r($dato);
	echo '</pre>';

	if ($hidden)
		echo "-->";
}

function inizializza()
{
	global $db;
	global $smarty;
	global $loginManager;
	global $resourcesManager;
	global $buildManager;
	global $researchManager;
	global $troopManager;
	global $vill;
	global $res;
	global $casermaManager;
  global $mLogin;

	if (!$loginManager->isLogged())
		 return;
    
  $smarty->assign('sitter',$_SESSION[SERVERNAME]['sitter']);

	// Mostro le informazioni sull'utente
	$user = $loginManager->getUserdata($loginManager->user['id']);
	$smarty->assign("user",$user);
  $smarty->assign("mUser",$mLogin->user);

	if ($_COOKIE['chat'] != '') $smarty->assign('disabilChat',true);

	if ($user['del'] == 1)
	{
		// Estraggo dai cron quando arriverà il fatidico delete
		$del = $db->query("SELECT * FROM ".CRON." WHERE tipologia = ".CRON_DELETE." && id_link = ".(int)$user['id'],true);
		$warn = array();
		$warn['testo'] = 'Il tuo account sta per essere cancellato<br>';
		$warn['testo'] .= utf8_encode('La cancellazzione avverrà il: <br>'.date('d-m H:i:s',$del['cron']));
		$warn['testo'] .= '<br><a href="opzioni.php?mode=annullaDelete"><b>ANNULLA!</b></a>';
		$smarty->assign("warn",$warn);
	}
	elseif ($user['vacanza'] == 1)
	{
		$warn = array();
		$warn['testo'] = 'Che figata! dove sei in vacanza?';
		$smarty->assign("warn",$warn);
	}
	else
  {
    if (($user['punti'] < PUNTI_PER_SPOSTARSI) && ($user['numVillaggi'] < 2) && ($user['cambioPosizione'] == 0))
    {
      $warn = array();
      $warn['testo'] = 'Non sei soddisfatto delle tue coordinate?<br><a href="opzioni.php"><b>SPOSTATI!</b></a><br>Puoi farlo finchè non raggiungi '.PUNTI_PER_SPOSTARSI;
			$warn['testo'] .= '  in classifica generale o finchè non fonderai un villaggio o una colonia!!';
			$warn['testo'] = utf8_encode($warn['testo']);
      $smarty->assign("warn",$warn);
    }
    elseif ($user['cambioPosizione'] == 0)
    {
      $db->query("UPDATE ".USERS." SET cambioPosizione = 1 WHERE id = ".(int)$loginManager->user['id']);
      $loginManager->user['cambioPosizione'] = 1;
    }
  }
    
	
	// Verifico se è notte
	/*
	if (($user['notte'] == 1) || (($user['notte'] == 0) && ((date('H') < 8) || (date('H') >= 22))))
		$smarty->assign('notte',true);
*/

	// Verifico le quest
	if (($user['questDone'] == 0) && ($user['quest'] != 0))
	{
		include_once('include/quest.php');
		$questManager = new Quest();
		$questDone = $questManager->check($loginManager->user['idVillaggio'],$loginManager->user['quest']);
		if ($questDone)
		{
			// Segnalo che la quest è stata fatta
			$db->query("UPDATE ".USERS." SET questDone = 1 WHERE id = ".(int)$user['id']);
			$loginManager->user['questDone'] = 1;
		}
	}
	/*
	elseif ($user['quest'] == 0)
	{
		// **** CUSTOM TEMPORANEO DEBUG  ****
		// Mostro il ringraziamento
		$user['quest'] = 1000;
		$user['questDone'] = 1;
		$loginManager->user['quest'] = 1000;
		$smarty->assign("user",$user);
		
	}
	*/

	// Mostro le risorse del villaggio
	$res = $resourcesManager->getResource($loginManager->user['idVillaggio']);
	$smarty->assign("res",$res);

	// Ottengo la lista dei villaggi
	$villaggi = $db->getData("SELECT nome,id,x,y,tipo FROM ".VILLAGE." WHERE idUser = ".(int)$user['id']." ORDER BY ordine ");
	$smarty->assign("villaggi",$villaggi);

	// Ottengo la lista dei villaggi dell'alleanza
	$aVillaggi = array();
	if (isSetID($user['idAlleanza']))
		$aVillaggi = $db->getData("SELECT nome,id,x,y,tipo FROM ".VILLAGE." WHERE idAlleanza = ".(int)$user['idAlleanza']." ORDER BY ordine ");
	$smarty->assign("aVillaggi",$aVillaggi);

	// Ottengo le informazioni sul villaggio attuale
	$vill = $loginManager->getVillInfoByID($loginManager->user['idVillaggio']);
	$smarty->assign("villaggio",$vill);

	$smarty->assign("villAlleanza",$loginManager->user['villAlleanza']);

	$movimenti = getInfoMovimenti($vill);
	// Mostro a video i movimenti in corso
	$smarty->assign("movimenti",$movimenti);
  
  getChat();

}

function getChat()
{
  global $db;
  global $smarty;

  // Estraggo le ultime N frasi della chat
  $chat = $db->getData("SELECT * FROM ".CHAT." ORDER BY id DESC LIMIT 0,20");
  $lastId = 0;
  foreach ($chat as $id=>$cha)
  {
    $chat[$id]['messaggio'] = chat_elaboraMsg($cha['messaggio']);
    if ($cha['id'] > $lastId) $lastId = $cha['id'];
  }
  $chat = array_reverse($chat);
  
  $smarty->assign('chat',$chat);
  $smarty->assign('chat_lastId',$lastId);
}
function chat_elaboraMsg($msg)
{
  global $chatCode;
  return $chatCode->Parse($msg); 	
}

function getInfoMovimenti($vill)
{
	global $buildManager;
	global $db;
	global $researchManager;
	global $loginManager;
	global $casermaManager;
	global $troopManager;

	$user = $loginManager->user;
	$research = $researchManager->getResearchByUser($user['id']);

	// Vedo se ci sono movimenti in corso da/verso questo villaggio
	$movimenti = array();
	$sql = "SELECT ".TRUPPE.".*, vs.nome as s_villaggio , us.username as s_username ";
	$sql .= " , vd.nome as d_villaggio, ud.username as d_username ";
	$sql .= " , ud.id as d_idUser , us.id as s_idUser ";
  $sql .= " , vd.idAlleanza as idVAlleanza ";
	$sql .= " FROM ".TRUPPE." ";
	$sql .= " LEFT JOIN ".VILLAGE." as vs ON (s_x = vs.x && s_y = vs.y )";
	$sql .= " LEFT JOIN ".USERS." as us ON vs.idUser = us.id ";
	$sql .= " LEFT JOIN ".VILLAGE." as vd ON (d_x = vd.x && d_y = vd.y)";
	$sql .= " LEFT JOIN ".USERS." as ud ON vd.idUser = ud.id ";
	$sql .= " WHERE (  vd.idUser = ".$user['id']." || vs.idUser = ".$user['id']." )";
	if ($user['idAlleanza'] > 0)
		$sql .= " || vd.idAlleanza = ".(int)$user['idAlleanza'];
	$sql .= " ORDER BY ".TRUPPE.".end ";
	
	$result = $db->getData($sql);
  
  $coord = array();
  foreach ((array)$result as $temp)
	{
		// Se son del player le truppe, le vede sempre
		if (($temp['idUser'] == $user['id']) || ($temp['mission'] == RINFORZA))
		{
			$temp['vill'] = $vill;
			$temp['img'] = 'a_att.gif';

			if ($temp['mission'] == ATTACCA)
				$temp['missione'] = 'Attacco';
			if ($temp['mission'] == RAIDA)
				$temp['missione'] = 'Raid';
			if ($temp['mission'] == RINFORZA)
				$temp['missione'] = 'Rinforzo';
			if ($temp['mission'] == RITORNA)
				$temp['missione'] = 'Ritorno';
			if ($temp['mission'] == FONDA)
				$temp['missione'] = 'Fonda';
			if ($temp['mission'] == COLONIZZA)
				$temp['missione'] = 'Colonizza';
			if ($temp['mission'] == ASSEDIO)
				$temp['missione'] = 'Assedio';
      if ($temp['mission'] == CATAPULTA)
        $temp['missione'] = 'Demolisci';

			// Ottengo i dettagli delle truppe
			$temp['troop'] = $troopManager->troopToArray($temp['troop_array']);
			foreach ((array)$temp['troop'] as $id => $quantita)
			{
				if ($temp['truppe'] != '')
					$temp['truppe'] .= "<br>";
				$temp['truppe'] .= $casermaManager->dati[$id]['nome']." (".$quantita.")";
			}

			$movimenti[] = $temp;
		}
		elseif ($temp['mission'] != RITORNA)
		{
			// Le vede solo se è il bersaglio
			// Ma dipende da alcuni fattori

			// Calcolo a che punto del viaggio è
			$mancante = $temp['end']-time();
      if ($temp['idVAlleanza'] > 0)
      {
       	// Ottengo le ricerche dell'avversario
        $enemyResearch = $researchManager->getResearchByUser($temp['idUser']);
        // Faccio il calcolo di 'tra quanto devo vedere'
        $anticipo = TEMPO_AVVICINAMENTO_BASE-TEMPO_AVV_RIC7*$enemyResearch['7']['livello'];
        if ($anticipo < TEMPO_AVVICINAMENTO_BASE)
          $anticipo = TEMPO_AVVICINAMENTO_BASE;
        $temp['img'] = 'e_unk_att.gif'; 
      }
      else
      {
       	// Ottengo le ricerche dell'avversario
        $enemyResearch = $researchManager->getResearchByUser($temp['idUser']);
        // Faccio il calcolo di 'tra quanto devo vedere'
        $anticipo = TEMPO_AVVICINAMENTO_BASE+TEMPO_AVV_RIC6*$research['6']['livello']-TEMPO_AVV_RIC7*$enemyResearch['7']['livello'];
        if ($anticipo < TEMPO_AVVICINAMENTO_BASE)
          $anticipo = TEMPO_AVVICINAMENTO_BASE;
        $temp['img'] = 'e_unk_att.gif'; 
      }

			if ($mancante < $anticipo)
			{
				if ($temp['mission'] == ATTACCA)
					$temp['missione'] = 'Attacco';
				if ($temp['mission'] == RAIDA)
					$temp['missione'] = 'Raid';
				if ($temp['mission'] == ASSEDIO)
					$temp['missione'] = 'Assedio';
        if ($temp['mission'] == CATAPULTA)
          $temp['missione'] = 'Demolisci';
          
				if ($mancante < ($anticipo*PERC_AVVICINAMENTO_DETT))
				{
					// Ok, posso vedere tutto l'attacco
					// Ottengo i dettagli delle truppe
					$temp['troop'] = $troopManager->troopToArray($temp['troop_array']);
					foreach ((array)$temp['troop'] as $id => $quantita)
					{
						if ($temp['truppe'] != '')
							$temp['truppe'] .= "<br>";
						$temp['truppe'] .= $casermaManager->dati[$id]['nome']." (".$quantita.")";
					}
					$temp['img'] = 'e_att.gif';
				}
				elseif ($mancante < ($anticipo*PERC_AVVICINAMENTO_QUANTITA))
				{
					// Ok, posso vedere la quantità dell'esercito
					$temp['truppe'] = $temp['amount']." uomini";
					$temp['img'] = 'e_num_att.gif';
				}
        $temp['coord'] = array();
        // Devo verificare se è 1 coordinato
        if ($temp['idCoordinato'] > 0)
          $coord[$temp['idCoordinato']][] = $temp;
        else
          $movimenti[] = $temp;
			}
		}
	}
  foreach ((array)$coord as $coo)
  {
    $mov = '';
    foreach ((array)$coo as $att)
    {
      if ($mov == '')
      {
        $mov['missione'] = $att['missione'];
        $mov['end'] = $att['end'];
        $mov['d_x'] = $att['d_x'];
        $mov['d_y'] = $att['d_y'];
        $mov['img'] = $att['img'];
        $mov['d_villaggio'] = $att['d_villaggio'];
        $mov['coord'] = array();
        $mov['coord'][] = $att;
      }
      else
      {
        // In questo caso devo aggiungere le altre truppe
        $mov['coord'][] = $att;
      }
    }
    if ($mov != '')
    {
      $movimenti[] = $mov;
    }
  }
  

	return $movimenti;
}

function elaboraEdifici()
{
	global $db;
	global $buildManager;
	global $researchManager;
	global $all_researchManager;
	global $loginManager;
	global $vill;
	global $coda;
	global $build;
	global $smarty;

	$coda = array();
	$build = array();

	$build = $buildManager->getBuildings($vill['id']);
	$research = $researchManager->getResearch($vill['id']);
	$user = $loginManager->getUserdataByVill($vill['id']);
	$aresearch = $all_researchManager->getResearch($user['idAlleanza']);

	// Ciclo per tutte le strutture e verifico i requisiti
	foreach ($build as $id => $stru)
	{
		$build[$id]['tempoNecc'] = $buildManager->calcolaTempoNecessario($id,$build[$id]['livello']+1,$vill);
		$build[$id]['req'] = $buildManager->checkRequisiti($id,$build);

		if ($vill['tipo'] == VILL_FONDATO)
			$build[$id]['livelloMax'] = $stru['livMax'];
		else
			$build[$id]['livelloMax'] = $stru['livMaxColonia'];

		if ($build[$id]['livelloMax'] == '')
			$build[$id]['livelloMax'] = 1000;

		if (($build[$id]['status'] != 0) && ($build[$id]['status'] != 100))
			$build[$id]['costoRiparazione'] = $buildManager->calcolaCostoRiparazione($id,$build[$id]['livello'],$build[$id]['status'],$research,$aresearch);

		$build[$id]['img'] = $build[$id]['immagine'];
		if ($build[$id]['livello'] == 0)
			$build[$id]['img'] = 'vuoto.gif';
	}

	// Controllo delle strutture in produzione
	if ($vill['stru_id'] != '0')
	{
	  $id = $vill['stru_id'];

		$build[$id]['stru_end'] = $vill['stru_end'];
		// Calcolo lo stato della struttura
		$diffTime = $vill['stru_end']-time();
    if ($diffTime < 0) $diffTime = 0;
    $buildTime = $vill['stru_time'];
    if ($buildTime <= 0)
    {
      logAll('Functions:elaboraEdifici - No building Time - '.print_r($vill,true));
      $buildTIme = $build[$id]['buildTime'];
    }
		$build[$id]['status'] = (int)(100-($diffTime/$buildTime)*100);
    $build[$id]['buildTime'] = $buildTime;

		$build[$id]['livello']++;
		$build[$id]['stru_end'] = $vill['stru_end'];
		$build[$id]['tempo'] = $buildManager->calcolaTempo($id,$research,$aresearch,$build[$id]['livello']+1);
		$build[$id]['costo'] = $buildManager->calcolaRisorse($id,$research,$aresearch,$build[$id]['livello']+1);
		$build[$id]['tempoNecc'] = $buildManager->calcolaTempoNecessario($id,$build[$id]['livello']+1,$vill,true);
		$build[$id]['potenziamento'] = "(up)";

		if ($build[$id]['livello'] == 1)
			$build[$id]['img'] = 'costruzione.gif';

		$smarty->assign("costruzione",$build[$id]);
		$smarty->assign("inProduzione",true);
	}

	// Elenco le strutture in coda
	$coda = $db->getData("SELECT * FROM ".CODASTRUTTURE." WHERE idVillaggio = ".(int)$vill['id']." ORDER BY id");
	// Sistemo in maniera decente la coda
	foreach ((array)$coda as $id => $stru)
	{
		$idStru = $stru['idStruttura'];

		if ($build[$idStru]['livelloTail'] == '')
			$build[$idStru]['livelloTail'] =	$build[$idStru]['livello'];


		$build[$idStru]['livelloTail']++;
		$tail = $build[$idStru];
		$tail['id'] = $stru['id'];

		$tail['idStruttura'] = $stru['idStruttura'];
		$tail['tempoNecc'] = $buildManager->calcolaTempoNecessario($stru['idStruttura'],$tail['livelloTail'],$vill,$tail['oldCosto']);
		$tail['tempo'] = $buildManager->calcolaMax($tail['tempoNecc']);
		$tail['requisiti'] = $buildManager->checkRequisiti($stru['idStruttura'],$build);

		$costo = $buildManager->calcolaRisorse($idStru,$research,$aresearch,$tail['livelloTail']);
		if ($tail['oldCosto'] != '')
		{
		  $costo['legno'] += $tail['oldCosto']['legno'];
		  $costo['ferro'] += $tail['oldCosto']['ferro'];
		  $costo['argilla'] += $tail['oldCosto']['argilla'];
		  $costo['pietra'] += $tail['oldCosto']['pietra'];
		}
		$build[$idStru]['oldCosto'] = $costo;
		$build[$idStru]['coda']++;

		$coda[$id] = $tail;
	}

	if ($vill['stru_id'] != '0')
		$build[$vill['stru_id']]['livello']--;
}

function elaboraAEdifici()
{
	global $db;
	global $all_buildManager;
	global $all_researchManager;
	global $vill;
	global $coda;
	global $build;
	global $smarty;
	global $permessi;
	global $loginManager;

	if (!isset($permessi))
	{
		// Verifico se ho i permessi di editare
		$sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
		$permessi = false;
		$ruolo = $db->query($sql,true);
		if (($ruolo['fondatore'] == 1) || ($ruolo['poteri'] == 1))
			$permessi = true;
	}

	$smarty->assign('permessi',$permessi);

	$coda = array();
	$build = array();

	$build = $all_buildManager->getBuildings($vill['id']);
	$research = $all_researchManager->getResearch($vill['idAlleanza']);
	$ally = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$vill['idAlleanza'],true);

	// Ciclo per tutte le strutture e verifico i requisiti
	foreach ($build as $id => $stru)
	{
		$build[$id]['tempoNecc'] = $all_buildManager->calcolaTempoNecessario($id,$build[$id]['livello']+1,$ally);
		$build[$id]['req'] = $all_buildManager->checkRequisiti($id,$build);
		$build[$id]['livelloMax'] = $stru['livMax'];

		if ($build[$id]['livelloMax'] == '')
			$build[$id]['livelloMax'] = 1000;

		if (($build[$id]['status'] != 0) && ($build[$id]['status'] != 100))
			$build[$id]['costoRiparazione'] = $all_buildManager->calcolaCostoRiparazione($id,$build[$id]['livello'],$build[$id]['status'],$research);

		$build[$id]['img'] = $build[$id]['immagine'];
		if ($build[$id]['livello'] == 0)
			$build[$id]['img'] = 'vuoto.gif';
	}

	// Controllo delle strutture in produzione
	if ($vill['stru_id'] != '0')
	{
	  $id = $vill['stru_id'];

		$build[$id]['stru_end'] = $vill['stru_end'];
		// Calcolo lo stato della struttura
		$diffTime = $vill['stru_end']-time();
    if ($diffTime < 0) $diffTime = 0;
		$buildTime = $vill['stru_time'];
    if ($buildTime <= 0)
    {
      logAll('Functions:elaboraEdifici - No building Time - '.print_r($vill,true));
      $buildTIme = $build[$id]['buildTime'];
    }
		$build[$id]['status'] = (int)(100-($diffTime/$buildTime)*100);
    $build[$id]['buildTime'] = $buildTime;
    
		$build[$id]['livello']++;
		$build[$id]['stru_end'] = $vill['stru_end'];
		$build[$id]['tempo'] = $all_buildManager->calcolaTempo($id,$research,$build[$id]['livello']+1);
		$build[$id]['costo'] = $all_buildManager->calcolaRisorse($id,$research,$build[$id]['livello']+1);
		$build[$id]['potenziamento'] = "(up)";

		if ($build[$id]['livello'] == 1)
			$build[$id]['img'] = 'costruzione.gif';
		$build[$id]['potenziamento'] = "(up)";

		$smarty->assign("costruzione",$build[$id]);
		$smarty->assign("inProduzione",true);
	}

	// Elenco le strutture in coda
	$coda = $db->getData("SELECT * FROM ".ALL_CODASTRUTTURE." WHERE idVillaggio = ".(int)$vill['id']." ORDER BY id");
	// Sistemo in maniera decente la coda
	foreach ((array)$coda as $id => $stru)
	{
		$idStru = $stru['idStruttura'];

		if ($build[$idStru]['livelloTail'] == '')
			$build[$idStru]['livelloTail'] =	$build[$idStru]['livello'];


		$build[$idStru]['livelloTail']++;
		$tail = $build[$idStru];
		$tail['id'] = $stru['id'];

		$tail['idStruttura'] = $stru['idStruttura'];
		$tail['requisiti'] = $all_buildManager->checkRequisiti($stru['idStruttura'],$build);
		$tail['tempoNecc'] = $all_buildManager->calcolaTempoNecessario($stru['idStruttura'],$tail['livelloTail'],$ally,$tail['oldCosto']);
		$tail['tempo'] = $all_buildManager->calcolaMax($tail['tempoNecc']);

		$costo = $all_buildManager->calcolaRisorse($idStru,$research,$tail['livelloTail']);
		if ($tail['oldCosto'] != '')
		{
		  $costo['legno'] += $tail['oldCosto']['legno'];
		  $costo['ferro'] += $tail['oldCosto']['ferro'];
		  $costo['argilla'] += $tail['oldCosto']['argilla'];
		  $costo['pietra'] += $tail['oldCosto']['pietra'];
		}
		$build[$idStru]['oldCosto'] = $costo;
		$build[$idStru]['coda']++;

		$coda[$id] = $tail;
	}

	if ($vill['stru_id'] != '0')
		$build[$vill['stru_id']]['livello']--;
}

function elaboraRicerche()
{
	global $db;
	global $buildManager;
	global $researchManager;
	global $vill;
	global $coda;
	global $research;
	global $smarty;
	global $loginManager;
	global $all_researchManager;

	$coda = array();
	$build = array();

	$user = $loginManager->getUserdata($loginManager->user['id']);
	$build = $buildManager->getBuildings($vill['id']);
	$research = $researchManager->getResearchByUser($user['id']);
	$aresearch = $all_researchManager->getResearch($user['idAlleanza']);


	// Ciclo per tutte le strutture e verifico i requisiti
	foreach ($research as $id => $ric)
	{
		$research[$id]['tempoNecc'] = $researchManager->calcolaTempoNecessario($id,$research[$id]['livello']+1,$vill);
		$research[$id]['req'] = $researchManager->checkRequisiti($id,$build,$research);

		$research[$id]['livelloMax'] = $ric['livMax'];
		if ($research[$id]['livelloMax'] == '')
			$research[$id]['livelloMax'] = 1000;

		$research[$id]['img'] = $research[$id]['immagine'];
	}

	// Controllo delle strutture in produzione
	if ($user['ric_id'] != '0')
	{
	  $id = $user['ric_id'];

		$research[$id]['ric_end'] = $user['ric_end'];
		// Calcolo lo stato della struttura
		$diffTime = $user['ric_end']-time();
    if ($diffTime < 0) $diffTime = 0;
    $ricTime = $user['ric_time'];
    if ($ricTime <= 0)
    {
      logAll('Functions:elaboraRicerche - No ric time - '.print_r($user).' - '.$ricTime);
      $ricTime = $research[$id]['buildTime'];
    }
		$research[$id]['status'] = (int)(100-($diffTime/$ricTime)*100);
    $research[$id]['buildTime'] = $ricTime;

		$research[$id]['ric_end'] = $user['ric_end'];
		$research[$id]['tempo'] = $researchManager->calcolaTempo($id,$research,$aresearch,$research[$id]['livello']+2);
		$research[$id]['costo'] = $researchManager->calcolaRisorse($id,$research,$aresearch,$research[$id]['livello']+2);
		$research[$id]['tempoNecc'] = $researchManager->calcolaTempoNecessario($id,$research[$id]['livello']+2,$vill);
		$research[$id]['livello']++;
		$research[$id]['potenziamento'] = "(up)";
		$smarty->assign("costruzione",$research[$id]);
		$smarty->assign("inProduzione",true);
	}

	// Elenco le strutture in coda
	$coda = $db->getData("SELECT * FROM ".CODARICERCHE." WHERE idUser = ".(int)$user['id']." ORDER BY id");
	// Sistemo in maniera decente la coda
	foreach ((array)$coda as $id => $ric)
	{
		$idRic = $ric['idRicerca'];

		$buildVill = $buildManager->getBuildings($ric['idVillaggio']);
		$villRic = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$ric['idVillaggio'],true);

		if ($research[$idRic]['livelloTail'] == '')
			$research[$idRic]['livelloTail'] =	$research[$idRic]['livello'];


		$research[$idRic]['livelloTail']++;
		$tail = $research[$idRic];
		$tail['id'] = $ric['id'];

		$tail['idRicerca'] = $stru['idRicerca'];
		$tail['tempoNecc'] = $researchManager->calcolaTempoNecessario($ric['idRicerca'],$tail['livelloTail'],$villRic);
		$tail['tempo'] = $researchManager->calcolaMax($tail['tempoNecc']);
		$tail['requisiti'] = $researchManager->checkRequisiti($ric['idRicerca'],$buildVill,$research);
		$tail['villaggio'] = $villRic['nome'];

		$research[$idRic]['coda']++;

		$coda[$id] = $tail;
	}

	if ($user['ric_id'] != '0')
		$research[$user['ric_id']]['livello']--;
}

function elaboraARicerche()
{
	global $db;
	global $all_researchManager;
	global $vill;
	global $coda;
	global $research;
	global $smarty;
	global $loginManager;

	$coda = array();
	$build = array();

	$user = $loginManager->getUserdata($loginManager->user['id']);

	if (!isSetID($user['idAlleanza']))
		return;

	// Vedo se ho i permessi per farlo
	$ruolo = $db->query("SELECT * FROM ".ALL_RUOLI." WHERE id = ".(int)$loginManager->user['idRuolo'],true);
	if (($ruolo['ricerche'] == 1) || ($ruolo['fondatore'] == 1))
		$smarty->assign('canUpgrade',true);
	else
		$smarty->assign('canUpgrade',false);


	$research = $all_researchManager->getResearch($user['idAlleanza']);
	$ally = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$user['idAlleanza'],true);
	if (!isSetID($ally['id']))
		return;

	// Ciclo per tutte le strutture e verifico i requisiti
	foreach ($research as $id => $ric)
	{
		$research[$id]['tempoNecc'] = $all_researchManager->calcolaTempoNecessario($id,$research[$id]['livello']+1,$ally);
		$research[$id]['req'] = $all_researchManager->checkRequisiti($id,$research);

		$research[$id]['livelloMax'] = $ric['livMax'];
		if ($research[$id]['livelloMax'] == '')
			$research[$id]['livelloMax'] = 1000;

		$research[$id]['img'] = $research[$id]['immagine'];
	}

	// Controllo delle strutture in produzione
	if ($ally['ric_id'] != '0')
	{
	  $id = $ally['ric_id'];

		$research[$id]['ric_end'] = $ally['ric_end'];
		// Calcolo lo stato della struttura
		$diffTime = $ally['ric_end']-time();
    if ($diffTime < 0) $diffTime = 0;
    $ricTime = $ally['ric_time'];
    if ($ricTime <= 0)
    {
      logAll('Functions:ElaboraARicerche - no ric time - '.print_r($ally));
      $ricTime = $research[$id]['buildTime'];
    }
		$research[$id]['status'] = (int)(100-($diffTime/$ricTime)*100);
    $research[$id]['buildTime'] = $ricTime;

		$research[$id]['ric_end'] = $ally['ric_end'];
		$research[$id]['tempo'] = $all_researchManager->calcolaTempo($id,$research,$research[$id]['livello']+2);
		$research[$id]['costo'] = $all_researchManager->calcolaRisorse($id,$research,$research[$id]['livello']+2);
		$research[$id]['tempoNecc'] = $all_researchManager->calcolaTempoNecessario($id,$research[$id]['livello']+2,$ally);
		$research[$id]['livello']++;
		$research[$id]['potenziamento'] = "(up)";

		$smarty->assign("costruzione",$research[$id]);
		$smarty->assign("inProduzione",true);
	}

	// Elenco le strutture in coda
	$coda = $db->getData("SELECT * FROM ".ALL_CODARICERCHE." WHERE idAlleanza = ".(int)$ally['id']." ORDER BY id");
	// Sistemo in maniera decente la coda
	foreach ((array)$coda as $id => $ric)
	{
		$idRic = $ric['idRicerca'];

		if ($research[$idRic]['livelloTail'] == '')
			$research[$idRic]['livelloTail'] =	$research[$idRic]['livello'];


		$research[$idRic]['livelloTail']++;
		$tail = $research[$idRic];
		$tail['id'] = $ric['id'];

		$tail['idRicerca'] = $stru['idRicerca'];
		$tail['requisiti'] = $all_researchManager->checkRequisiti($ric['idRicerca'],$research);
		$tail['tempoNecc'] = $all_researchManager->calcolaTempoNecessario($ric['idRicerca'],$tail['livelloTail'],$ally);
    $tail['tempo'] = $all_researchManager->calcolaMax($tail['tempoNecc']);
		$research[$idRic]['coda']++;

		$coda[$id] = $tail;
	}

	if ($ally['ric_id'] != '0')
		$research[$ally['ric_id']]['livello']--;
}

function elaboraCaserma()
{
  global $vill;
  global $db;
  global $smarty;
  global $buildManager;
  global $casermaManager;
  global $researchManager;

  // Le estraggo anche se non servissero, tanto sicuramente sono in cache o verranno richieste a breve  
  $build = $buildManager->getBuildings($vill['id']);
  $research = $researchManager->getResearch($vill['id']);

  // Mi faccio tornare l'array con tutte le truppe in coda
	$add = $db->getData("SELECT * FROM ".CASERMA." WHERE idVillaggio = ".(int)$vill['id']." && inCoda = 0 ORDER BY end,id");
	$coda = $db->getData("SELECT * FROM ".CASERMA." WHERE idVillaggio = ".(int)$vill['id']." && inCoda = 1 ORDER BY end,id");

  foreach ((array)$add as $id => $elem)
  {
    $elem['immagine'] = $casermaManager->dati[$elem['idTruppa']]['immagine'];  
    $add[$id] = $elem;
  }
  foreach ((array)$coda as $id => $elem)
  {
    $elem['immagine'] = $casermaManager->dati[$elem['idTruppa']]['immagine'];
    // Verifico se ho i requisiti
    $elem['requisiti'] = $casermaManager->checkRequisiti($elem['idTruppa'],$build,$research);
    if ($elem['requisiti'] == '') $elem['tempo'] = $casermaManager->calcolaTempoNecc($elem['idTruppa'],$elem['quantita'],$vill);
    $coda[$id] = $elem;
  }

  // Vedo quanti addestratori ho liberi
  $addestratori = array();
  $addestratori['max'] = $casermaManager->getMaxDimCoda($build);
  $addestratori['liberi'] = $addestratori['max']-sizeof($add);

  $smarty->assign('addestratori',$addestratori);
  $smarty->assign('add_addestra',$add);
  $smarty->assign('add_incoda',$coda);
}

function updateAll()
{
	global $resourcesManager;
	global $casermaManager;
	global $loginManager;
	global $buildManager;
	global $troopManager;
	global $smarty;
	global $vill;
	global $build;
	global $research;
	global $coda;
	global $db;
  
	$reply = array();
	// Verifico le quest
	if (($loginManager->user['questDone'] == 0) && ($loginManager->user['quest'] != 0))
	{
    
		include_once('include/quest.php');
		$questManager = new Quest();
		$questDone = $questManager->check($loginManager->user['idVillaggio'],$loginManager->user['quest']);
		if ($questDone)
		{
    	// Segnalo che la quest è stata fatta
			$db->query("UPDATE ".USERS." SET questDone = 1 WHERE id = ".(int)$loginManager->user['id']);
			$loginManager->user['questDone'] = 1;
		}
		if ($loginManager->user['questDone'] == 1)
		{
			$smarty->assign('user',$loginManager->user);
			$reply['quest'] = $smarty->fetch('incl/quest.tpl');
		}
	}


	if (($vill == '') || ($vill == array()))
  {
		$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$loginManager->user['idVillaggio'],true);
  }

	// Segno a che ora è l'aggiornamento
	$reply['time'] = time();

	// Ottengo le risorse
	$res = $resourcesManager->getResource($vill['id']);
	$reply['res'] = $res;
  $reply['mess'] = array();
  $reply['mess']['mess'] = $loginManager->user['newMess'];
  $reply['mess']['rep'] = $loginManager->user['newReport'];  
  
	// Ottengo le strutture del villaggio
	if (($_GET['actualMode'] == 'normale') || ($_GET['actualMode'] == 'grafico'))
	{
		$ids = array();
		$idsImg = array();

		$smarty->clear_all_assign();
		$user = $db->query("SELECT * FROM ".USERS." WHERE id = ".(int)$loginManager->user['id'],true);
		$smarty->assign("user",$user);
		$smarty->assign('villaggio',$vill);

		elaboraEdifici();

		$smarty->assign('codaStrutture',$coda);

		foreach ((array)$build as $id => $stru)
		{
			$smarty->assign('build',$stru);
			if ($_GET['actualMode'] == 'grafico')
			{
				$reply['lev'][$id] = $stru['livello'];
				$reply['gi'][$id] = $smarty->fetch('incl/gbuild.tpl');
				if ($stru['tipoG'] == 'v')
				{
					$reply['img'][$id] = '<img src="/image/vill/'.$stru['img'].'">';
					$idsImg[] = $id;
				}
			}
			else
				$reply['build'][$id] = $smarty->fetch('incl/build.tpl');
			$ids[] = $id;
		}

		$reply['ids'] = implode($ids,',');
		$reply['idsImg'] = implode($idsImg,',');

		if ($_GET['actualMode'] == 'grafico')
			$reply['gtail'] = $smarty->fetch('incl/gtail.tpl');
		else
			$reply['tail'] = $smarty->fetch('incl/tail.tpl');
	}
	elseif ($_GET['actualMode'] == 'caserma')
	{
    elaboraCaserma();
		$reply['caserma'] = $smarty->fetch('incl/caserma.tpl');

		// Mi faccio tornare le truppe presenti nel villaggio
		$vill['troop'] = $troopManager->troopToArray($vill['troop_array']);
		// Collego gli id delle truppe con il relativo nome
		$truppe = array();
		$idTruppe = array();
		foreach ($casermaManager->dati as $id => $truppa)
		{
			if ($vill['troop'][$id] != '')
				$truppe[$id] = $vill['troop'][$id];
			else
				$truppe[$id] = '';
			$idTruppe[] = $id;
		}
		$reply['truppe'] = $truppe;
		$reply['idTruppe'] = implode(",",$idTruppe);
	}
	elseif ($_GET['actualMode'] == 'ricerche')
	{
		$ids = array();

		$smarty->clear_all_assign();
		// Faccio un upgdare dei dati dell'utente che sono cambiati
    $user = $loginManager->getUserdata($loginManager->user['id']);
    
    $smarty->assign("user",$user);

		$coda = array();
		$research = array();
		elaboraRicerche();

		$smarty->assign('codaRicerche',$coda);
    
		$smarty->assign("res",$user);

		foreach ((array)$research as $id => $ric)
		{
			$smarty->assign('build',$ric);
			$reply['research'][$id] = $smarty->fetch('incl/ricerche.tpl');
			$ids[] = $id;
		}
		$reply['ids'] = implode($ids,',');

		$reply['rtail'] = $smarty->fetch('incl/rtail.tpl');
	}
	elseif ($_GET['actualMode'] == 'aricerche')
	{
		$ids = array();

		$smarty->clear_all_assign();
		// Faccio un upgdare dei dati dell'utente che sono cambiati
    $loginManager->updateLogin();
    $user = $loginManager->user;
		$smarty->assign("user",$user);

		$coda = array();
		$research = array();
		elaboraARicerche();

		$smarty->assign('codaRicerche',$coda);
		$smarty->assign("res",$user);

		foreach ((array)$research as $id => $ric)
		{
			$smarty->assign('build',$ric);
			$reply['research'][$id] = $smarty->fetch('incl/aricerche.tpl');
			$ids[] = $id;
		}
		$reply['ids'] = implode($ids,',');

		$reply['rtail'] = $smarty->fetch('incl/artail.tpl');
	}
	elseif (($_GET['actualMode'] == 'anormale') || ($_GET['actualMode'] == 'agrafico'))
	{
		$ids = array();
		$idsImg = array();

		$smarty->clear_all_assign();
		$user = $db->query("SELECT * FROM ".USERS." WHERE id = ".(int)$loginManager->user['id'],true);
		$smarty->assign("user",$user);
		$smarty->assign('villaggio',$vill);

		elaboraAEdifici();

		$smarty->assign('codaStrutture',$coda);

		foreach ((array)$build as $id => $stru)
		{
			$smarty->assign('build',$stru);
			if ($_GET['actualMode'] == 'grafico')
			{
				$reply['lev'][$id] = $stru['livello'];
				$reply['gi'][$id] = $smarty->fetch('incl/agbuild.tpl');
				if ($stru['tipoG'] == 'v')
				{
					$reply['img'][$id] = '<img src="/image/vill/'.$stru['img'].'">';
					$idsImg[] = $id;
				}
			}
			else
				$reply['build'][$id] = $smarty->fetch('incl/abuild.tpl');
			$ids[] = $id;
		}

		$reply['ids'] = implode($ids,',');
		$reply['idsImg'] = implode($idsImg,',');

		if ($_GET['actualMode'] == 'agrafico')
			$reply['gtail'] = $smarty->fetch('incl/agtail.tpl');
		else
			$reply['tail'] = $smarty->fetch('incl/atail.tpl');
	}

	// Ottengo i movimenti delle truppe
	$smarty->clear_all_assign();
	$smarty->assign("user",$loginManager->user);
	$movimenti = getInfoMovimenti($vill);
	$smarty->assign('movimenti',$movimenti);
	$reply['mov'] = $smarty->fetch('incl/mov.tpl');
  try
  {
		header('charset=charset=utf-8');
    echo json_encode($reply);
  }
	catch (Exception $e)
  {
    logAll($reply.' -- INF?');
  }


  global $memUsage;
	$memUsage = mb_peak_memory_usage();
}

function isSetID($val)
{
	if (($val != '0') && ($val != '') && ($val != '-1') && ($val != '- Seleziona -'))
		return true;
	else
		return false;
}

function getIp()
{
  if (!empty($_SERVER['HTTP_CLIENT_IP']))
    return $_SERVER['HTTP_CLIENT_IP'];
  elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))
    return $_SERVER['HTTP_X_FORWARDED_FOR'];
  else
    return $_SERVER['REMOTE_ADDR'];
}
function deleteAlly($idAlly)
{
  global $db;
  global $messaggiManager;
  
  $db->query("DELETE FROM ".ALLEANZE." WHERE id = ".(int)$idAlly);
  $db->query("DELETE FROM ".ALL_RUOLI." WHERE idAlleanza = ".(int)$idAlly);
  $db->query("DELETE FROM ".ALL_INVITI." WHERE idAlleanza = ".(int)$idAlly);
  $db->query("DELETE FROM ".ALL_DIPLOMAZIA." WHERE (idAlleanza1 = ".(int)$idAlly.") OR (idAlleanza2 = ".(int)$idAlly.")");
  $db->query("DELETE FROM ".ALL_CODARICERCHE." WHERE idAlleanza = ".(int)$idAlly);
  $db->query("DELETE FROM ".ALL_RICERCHE." WHERE idAlleanza = ".(int)$idAlly);
  
  // Elimino tutti i villaggi alleanza
  $vills = $db->getData("SELECT id FROM ".VILLAGE." WHERE idAlleanza = ".(int)$idAlly);
  foreach ((array)$vills as $vill)
    deleteVill($vill['id']);  
    
  
  // Estraggo tutti i forum/topic/post di questa alleanza
  $forums = $db->getData("SELECT * FROM ".FORUM." WHERE idAlleanza = ".(int)$idAlly);
  foreach ((array)$forums as $forum)
  {
    // Estraggo tutti i topic di questo forum
    if (($forum['id'] != '') && ($forum['id'] > 0))
    {
      $topics = $db->getData("SELECT * FROM ".TOPIC." WHERE idForum = ".$forum['id']);
      foreach ((array)$topics as $topic)
      {
        if (($topic['id'] != '') && ($topic['id'] > 0))
        {
          $db->query("DELETE FROM ".MESSAGGI." WHERE idTopic = ".$topic['id']);
          $db->query("DELETE FROM ".NOTIFY." WHERE idTopic = ".$topic['id']);
        }
        else
          logga("Cercavo di eliminare tutti i post di 1 topic ma qualcosa nn va ".print_r($topics,true));
      }
      $db->query("DELETE FROM ".TOPIC." WHERE idForum = ".$forum['id']);
    }
    else
      logga("Cercavo di eliminare i topic di 1 forum ma qualcosa nn va ".print_r($forums,true));
  }
  $db->query("DELETE FROM ".FORUM." WHERE idAlleanza = ".(int)$idAlly);

  // Dato che ho eliminato i topic, devo ricalcolare il totale messaggi per tutti i player
  // Estraggo quindi i player di questa alleanza per aggiornare il loro counter
  $players = $db->getData("SELECT id FROM ".USERS." WHERE idAlleanza = ".(int)$idAlly);
  foreach ((array)$players as $player)
    $messaggiManager->updateCounter($player['id']);

  // Li elimino dall'alleanza
  $db->query("UPDATE ".USERS." SET idAlleanza = 0 WHERE idAlleanza = ".(int)$idAlly);
  
  
  // Devo ricalcolare chi vince il server ( sia mai che stava vincendo.. )
  global $memcache;
	$memcache->set(SERVERNAME.':bot:server_end','',false, 0);
}
function deleteVill($idVill)
{
  global $db;
  
  // Elimino il villaggio
  $db->query("DELETE FROM ".VILLAGE." WHERE id = ".(int)$idVill);
  // Devo eliminare anche tutti i cron relativi a questo villaggio
  $db->query("DELETE FROM ".CRON." WHERE tipologia = ".(int)CRON_CODASTRUTTURE." && id_link = ".(int)$idVill."");
	$coda = $db->getData("SELECT * FROM ".CASERMA." WHERE idVillaggio = '".(int)$idVill."' && inCoda = 1 ORDER BY id",true);
	foreach ((array)$coda as $cod)
		$db->query("DELETE FROM ".CRON." WHERE tipologia = ".(int)CRON_FINETRUPPA." && id_link = ".(int)$cod['id']);
		
  // Elimino tutte le strutture di questo villaggio
  $db->query("DELETE FROM ".SPY_CASERMA." WHERE idVillaggio = ".$idVill);
	$db->query("DELETE FROM ".EDIFICI." WHERE idVillaggio = ".$idVill);
	$db->query("DELETE FROM ".CODASTRUTTURE." WHERE idVillaggio = ".$idVill);
	$db->query("DELETE FROM ".CODARICERCHE." WHERE idVillaggio = ".$idVill);
	$db->query("DELETE FROM ".ALL_CODASTRUTTURE." WHERE idVillaggio = ".$idVill);
  $db->query("DELETE FROM ".CASERMA." WHERE idVillaggio = ".$idVill);
}
function lasciaAlly($idUser,$idAlly,$fondatore = false)
{
  global $db;
  global $messaggiManager;
  global $troopManager;
  
  // Estraggo i forum di quell'alleanza per eliminare le notifiche
  $forums = $db->getData("SELECT * FROM ".FORUM." WHERE idAlleanza = ".(int)$idAlly);
  foreach ((array)$forums as $forum)
  {
    // Estraggo tutti i topic di questo forum
    if (($forum['id'] != '') && ($forum['id'] > 0))
    {
      $topics = $db->getData("SELECT id FROM ".TOPIC." WHERE idForum = ".(int)$forum['id']);
      foreach ((array)$topics as $topic)
        if (($topic['id'] != '') && ($topic['id'] > 0))
          $db->query("DELETE FROM ".NOTIFY." WHERE idTopic = ".(int)$topic['id']." && idUser = ".(int)$idUser);
    }
  }
  // Aggiorno i messaggi da leggere
  $messaggiManager->updateCounter($idUser);

  // Devo richiamare eventuali miei rinforzi sugli altri player
  $rinfo = $db->getData("SELECT * FROM ".RINFORZI." WHERE idUser = ".(int)$idUser);
  foreach ((array)$rinfo as $rinf)
    $troopManager->ritiraTutto($rinf['id'],'','',$idUser);
  
  // Devo rimandare a casa i rinforzi degli altri sui miei villaggi
  $vills = $db->getData("SELECT * FROM ".VILLAGE." WHERE idUser = ".(int)$idUser);
  foreach ($vills as $vill)
  {
    $rinfo = $db->getData("SELECT * FROM ".RINFORZI." WHERE idVillaggio = ".(int)$vill['id']);
    foreach ((array)$rinfo as $rinf)
      $troopManager->rimandaTutto($rinf['id']);
  }
  
  // Se sono il fondatore devo cedere il mio ruolo
  if ($fondatore)
  {
    // Ottengo quale è il ruolo di fondatore
    $fond = $db->query("SELECT * FROM ".ALL_RUOLI." WHERE fondatore = 1 && idAlleanza = ".(int)$idAlly,true);
    // In questo caso devo trovare uno che abbia i poteri giusti
    $sql = "SELECT ".USERS.".id ";
    $sql .= " FROM ".ALL_RUOLI." JOIN ".USERS." ON ".ALL_RUOLI.".id = ".USERS.".idRuolo ";
    $sql .= " WHERE ".ALL_RUOLI.".poteri = 1 && ".ALL_RUOLI.".idAlleanza = ".(int)$idAlly." ";
    $sql .= " ORDER BY ".USERS.".id LIMIT 0,1";
    $ut = $db->query($sql,true);
    if ($ut['id'] == '')
    {
      $sql = "SELECT ".USERS.".id FROM ".USERS." WHERE idAlleanza = ".(int)$idAlly." ORDER BY idRuolo DESC,id DESC";
      $ut = $db->query($sql,true);
    }
		if ($ut['id'] > 0) $db->query("UPDATE ".USERS." SET idRuolo = ".(int)$fond['id']." WHERE id = ".(int)$ut['id']);
  }
}

function logAll($testo)
{
  global $db_log;
  global $debug;
  
  $msg = $testo;
  $msg .= "\n\n";
  $msg .= print_r($db_log,true);
  $msg .= "\n\n";
  $msg .= $debug->getDebugInfo('');
  logga($msg);
}

?>
