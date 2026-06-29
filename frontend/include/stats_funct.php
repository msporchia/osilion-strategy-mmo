<?php
function st_chooseGroup($num,$group)
{
	foreach ((array)$group as $id => $gr)
	{
		if (is_numeric($gr))
		{
			if (intval($gr) == $num)
				return $id;
		}
		elseif (strpos($gr,'-') !== false)
		{
			$minMax = explode("-",$gr);
			if (($num >= intval($minMax[0])) && ($num <= intval($minMax[1])))
				return $id;
		}
		elseif (strpos($gr,'+') !== false)
		{
			$val = intval(str_replace('+','',$gr));
			if ($num >= $val)
				return $id;
		}
	}
	return -1;
}
		
function st_getValue()
{
	global $db;

	$vals = array();
	if ($_GET['s'] != '')
	{
		$ser = $db->query("SELECT * FROM ".SERVER." WHERE num = '".$_GET['s']."' ",true);
		$db = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$ser['num'], false);
	}
	if ($_GET['t'] == 'online')
	{
		// Estraggo tutti gli utenti online nelle ultime ore
		for ($i = 24; $i > 0; $i--)
		{
			$ora = 24-$i;
			$begin = mktime(($ora-1),0,0,date('m'),date('d'),date('Y'));
			$end = mktime($ora,0,0,date('m'),date('d'),date('Y'));
			
			$num = $db->query("SELECT COUNT(DISTINCT(idUser)) as num FROM ".LOG_LOGIN." WHERE time >= ".$begin." && time < ".$end." ",true);
			$vals[$i]['val'] = $num['num'];
			if ($ora < 0) $ora = 24+$ora;
			$vals[$i]['nome'] = $ora.'';
		}
	}
	elseif ($_GET['t'] == 'online_d')
	{
		// Estraggo tutti gli utenti online nelle ultime ore
		if ($_GET['day'] == '') $_GET['day'] = 7;
		if ($_GET['point'] == '') $_GET['point'] = 35;
		
		$giorni = $_GET['day'];
		$stepPerDay = round($_GET['point']/$_GET['day']);
		$ore = 24/$stepPerDay;
		$totCicli = $giorni*$stepPerDay;
		for ($i = $totCicli; $i > 0; $i--)
		{
			$giorno = date('d')-intval($i/$stepPerDay);
			$ora = date('G')-$ore*($i%$stepPerDay);
			$begin = mktime(($ora-$ore),0,0,date('m'),$giorno,date('Y'));
			$end = mktime($ora,0,0,date('m'),$giorno,date('Y'));
			
			$num = $db->query("SELECT COUNT(DISTINCT(idUser)) as num FROM ".LOG_LOGIN." WHERE time >= ".$begin." && time < ".$end." ",true);
			$vals[$i]['val'] = $num['num'];
			if ($i%$stepPerDay == 0)
				$vals[$i]['nome'] = date('d',$end);
			else
				$vals[$i]['nome'] = '';
			
		}
	}
	elseif ($_GET['t'] == 'reg')
	{
		// Estraggo tutti gli utenti online nelle ultime ore
		if ($_GET['day'] == '') $_GET['day'] = 15;
		if ($_GET['point'] == '') $_GET['point'] = 45;
		
		$giorni = $_GET['day'];
		$stepPerDay = round($_GET['point']/$_GET['day']);
		$ore = 24/$stepPerDay;
		$totCicli = $giorni*$stepPerDay;
		for ($i = $totCicli; $i > 0; $i--)
		{
			$giorno = date('d')-intval($i/$stepPerDay);
			$ora = date('G')-$ore*($i%$stepPerDay);
			$begin = mktime(($ora-$ore),0,0,date('m'),$giorno,date('Y'));
			$end = mktime($ora,0,0,date('m'),$giorno,date('Y'));
			
			$num = $db->query("SELECT COUNT(*) as num FROM ".PLAYERS." WHERE register >= ".$begin." && register < ".$end." ",true);
			$vals[$i]['val'] = $num['num'];
			if ($i%$stepPerDay == 0)
				$vals[$i]['nome'] = date('d',$end);
			else
				$vals[$i]['nome'] = '';
			
		}
	}
	elseif ($_GET['t'] == 'accessi')
	{
		// Estraggo il numero di login effettuati negli ultimi "numGiorni" giorni
		// E li divido per "numGiorni"
		$numDay = $_GET['d'];
		if ($numDay == '') $numDay = 2;
		
		$begin = mktime(0,0,0,date('m'),date('d')-$numDay,date('Y'));
		$end = mktime(0,0,0,date('m'),date('d'),date('Y'));
			
		$sqlIn = "SELECT COUNT(*) as numAcc,AVG(end-time) as durata FROM ".LOG_LOGIN." WHERE time >= ".$begin." && time < ".$end." && end > 0 && info = '' GROUP BY idPlayer ";
		$sql = "SELECT COUNT(*) as num, AVG(durata) as durata,numAcc FROM (".$sqlIn.") as source GROUP BY numAcc ORDER BY numAcc ";
		$group = $db->getData($sql);
		
		$vals = array();
		$gVals = array();
		$g = array('0-1','2','3','4','5','6-7','8-10','10-15','15+');
		foreach ($group as $gr)
		{
			$num = round($gr['numAcc']/$numDay);
			$id = st_chooseGroup($num,$g);
			$gVals[$id][] = $gr;
		}
		foreach ($gVals as $id => $valori)
		{
			$num = 0;
			$media = 0;
			foreach ((array)$valori as $val)
			{
				$num += $val['num'];
				$media += ($val['durata']/60)*$val['num'];
			}
			$vals[$id]['val'] = $num;
			$vals[$id]['val2'] = round($media/$num);
			$vals[$id]['nome'] = $g[$id];
		}
	}
	elseif ($_GET['t'] == 'keep')
	{
		// Estraggo il numero di login effettuati negli ultimi "numGiorni" giorni
		// E li divido per "numGiorni"
		$ref = $_GET['ref'];
		if ($ref != '') $ref = " && ref LIKE '".$_GET['ref']."' ";
		
		$numDay = $_GET['d'];
		if ($numDay == '') $numDay = 2;
		$begin = mktime(0,0,0,date('m'),date('d')-$numDay,date('Y'));
		
		
		// 1 ora = 3600 sec, 1 giorno = 86400
		$day = 86400;
		
		// Calcolo i giorni di gioco
		$sql = "SELECT COUNT(*) as num, TRUNCATE((lastLogin-firstLogin)/".$day.",0) as durata,AVG(numLogin) as numLogin ";
		$sql .= " FROM stats_users WHERE lastLogin < ".$begin." ".$ref." GROUP BY durata ";
		$group = $db->getData($sql);
		
		// Estraggo il numero di quelli ancora attivi
		$att = $db->query("SELECT COUNT(*) as num,AVG(numLogin) as numLogin,AVG((lastLogin-firstLogin)/".$day.") as durata FROM stats_users WHERE lastLogin >= ".$begin." ".$ref,true);


		$vals = array();
		$gVals = array();
		$g = array('0','1-2','3-6','7-12','13-23','24-59','60+');
		foreach ($group as $gr)
		{
			$id = st_chooseGroup($gr['durata'],$g);
			$gVals[$id][] = $gr;
		}
		foreach ($gVals as $id => $valori)
		{
			$num = 0;
			$media = 0;
			$numMed = 1;
			foreach ((array)$valori as $val)
			{
				$num += $val['num'];
				$media += $val['numLogin'];
				$numMed += $val['durata'];
			}
			$vals[$id]['val'] = $num;
			$vals[$id]['val2'] = round($media/$numMed);
			$vals[$id]['nome'] = $g[$id];
		}
		$val = array();
		$val['val'] = $att['num'];
		if ($att['durata'] <= 0) $att['durata'] = 1;
		$val['val2'] = round($att['numLogin']/$att['durata']);
		$val['nome'] = 'Attivi';
		$vals[] = $val;
	}
	elseif ($_GET['t'] == '0day')
	{
		$day = 86400;
		$sqlIn = "SELECT idUser,(lastLogin-firstLogin) as minuti FROM stats_users WHERE (lastLogin-firstLogin) < '.$day.' ";
		$sql = "SELECT quest ,(COUNT(".EDIFICI.".id)-1) as 'Numero Edifici',AVG(".EDIFICI.".livello) as 'Livello Medio Edifici  ' ";
		$sql .= " , prod_argilla,prod_pietra,prod_legno,prod_ferro ";
		$sql .= " FROM ".USERS." JOIN ".VILLAGE." ON ".USERS.".id = ".VILLAGE.".idUser ";
		$sql .= " JOIN ".EDIFICI." ON ".VILLAGE.".id = ".EDIFICI.".idVillaggio ";
		$sql .= " JOIN (".$sqlIn.") as inatt ON inatt.idUser = ".VILLAGE.".idUser ";
		$sql .= " GROUP BY ".USERS.".id ";
		$sql .= " ORDER BY quest ";
		$vals = $db->getData($sql);
	}
	return $vals;
}

?>
