<?php
class StatsData
{
	public $title;
	public $data_x = array();
	public $data_y = array();
	public $name_x = '';
	public $name_y = '';
	public function __construct($title = '')
	{
		$this->title = $title;
	}
	public function addX($x)
	{
		$this->data_x[] = $x;
		return $this;
	}
	public function addY($y)
	{
		$this->data_y[] = $y;
		return $this;
	}
	public function addPoint($x,$y)
	{
		$this->data_x[] = $x;
		$this->data_y[] = $y;
		return $this;
	}
	public function setXName($name)
	{
		$this->name_x = $namme;
		return $this;
	}
	public function setYName($name)
	{
		$this->name_y = $name;
		return $this;
	}
}
function stats_update($serv)
{
	global $db;
	$db->query("TRUNCATE TABLE stats_iscritti");
	$db->query("INSERT INTO stats_iscritti (idUser,ref) (SELECT idUser,ref FROM stats_banner WHERE idUser > 0 GROUP BY idUser)");
	$db->query("INSERT INTO stats_iscritti (idUser,ref) (SELECT id,ref FROM players WHERE ref IN (SELECT DISTINCT(banner) FROM stats_banner) && id NOT IN (SELECT DISTINCT idUser FROM stats_iscritti))");
	$db->query("UPDATE stats_iscritti SET ref = 'Altro' WHERE ref IN ('','direct','osilion','oscar')");
	// Rielaboro tutti gli iscritti
	$sqlUpd = "UPDATE stats_iscritti LEFT JOIN osilion_".$serv.".users ON osilion_".$serv.".users.idPlayer = stats_iscritti.idUser ";
	$sqlUpd .= " SET stats_iscritti.punti = osilion_".$serv.".users.punti ";
	$db->query($sqlUpd);
	
	$timer = new Timer();
  // Svuoto la tabella
  $timer->Start('all');

	$db->query("TRUNCATE TABLE stats_users ");

	// Riempio la tabella con la lista utenti
	$sqlInt = "SELECT id,idPlayer,lastLogin FROM osilion_".$serv.".".USERS." ";
	$db->query("INSERT INTO stats_users (idUser,idPlayer,lastLogin) (".$sqlInt.")");

	// Calcolo quando è la data del primo login e il numero di login
	$sqlInt = "SELECT idUser,idPlayer,MIN(time) as firstLogin,COUNT(*) as numLogin FROM osilion_".$serv.".".LOG_LOGIN." GROUP BY idUser,idPlayer ";
	$sql = "UPDATE stats_users  JOIN (".$sqlInt.") as first_login ON ";
	$sql .= " (stats_users.idPlayer = first_login.idPlayer && stats_users.idUser = first_login.idUser ) ";
	$sql .= " SET stats_users.firstLogin = first_login.firstLogin, stats_users.numLogin = first_login.numLogin ";
	$db->query($sql);

	// Aggiungo il ref dalla tabella players
	$sqlInt = "SELECT id as idPlayer,ref FROM ".PLAYERS." ";
	$sql = "UPDATE stats_users JOIN (".$sqlInt.") as players ON (stats_users.idPlayer = players.idPlayer) ";
	$sql .= " SET stats_users.ref = players.ref ";
	$db->query($sql);
}

function stats_click_banner()
{
	global $db;
	$data = new StatsData('Click per ogni Banner');
	
	$rows = $db->getData("SELECT COUNT(*) as num,banner FROM stats_banner GROUP BY banner ORDER BY num DESC");
	foreach ((array)$rows as $row)
		$data->addPoint($row['num'],$row['num'].' - '.$row['banner']);

	return $data;
}
function stats_iscr_banner()
{
	global $db;
	$data = new StatsData('Iscrizioni per ogni Banner');
	
	$rows = $db->getData("SELECT COUNT(*) as num,ref FROM stats_iscritti GROUP BY ref ORDER BY num DESC");
	foreach ((array)$rows as $row)
		$data->addPoint($row['num'],$row['num'].' - '.$row['ref']);

	return $data;
}
function stats_punti_banner($punti)
{
	global $db;
	$data = new StatsData('Iscritti con almeno '.$punti.' punti');
	
	$rows = $db->getData("SELECT COUNT(*) as num,ref FROM stats_iscritti WHERE punti >= ".$punti." GROUP BY ref ORDER BY num DESC");
	foreach ((array)$rows as $row)
		$data->addPoint($row['num'],$row['num'].' - '.$row['ref']);

	return $data;
}
function stats_online_ora($serv)
{
	global $db;
	$data = new StatsData('Utenti Online - Per Ora');
	$data->setYName('Utenti Online')
		->setXName('Ora');
		
	// Estraggo tutti gli utenti online nelle ultime ore
	for ($i = 24; $i > 0; $i--)
	{
		$ora = date('G')-$i;
		$begin = mktime(($ora-1),0,0,date('m'),date('d'),date('Y'));
		$end = mktime($ora,0,0,date('m'),date('d'),date('Y'));
		
		$num = $db->query("SELECT COUNT(DISTINCT(idUser)) as num FROM osilion_".$serv.".".LOG_LOGIN." WHERE time >= ".$begin." && time < ".$end." ",true);
		if ($ora < 0) $ora = 24+$ora;
		$data->addPoint($num['num'],$ora);
	}
	return $data;
}
function stats_online_day($serv)
{
	global $db;
	$data = '';
	if ($_GET['day'] != '')
		$data = new StatsData('Utenti Online - Mensile');
	else
		$data = new StatsData('Utenti Online - Giornaliero');
	$data->setYName('Utenti Online')
		->setXName('Giorno');
		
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
		
		$num = $db->query("SELECT COUNT(DISTINCT(idUser)) as num FROM osilion_".$serv.".".LOG_LOGIN." WHERE time >= ".$begin." && time < ".$end." ",true);
		$vals[$i]['val'] = $num['num'];
		$nome = '';
		if ($i%$stepPerDay == 0)
			$nome = date('d',$end);
		$data->addPoint($num['num'],$nome);
	}

	return $data;
}
function stats_accessi($serv)
{
	global $db;
	$data = new StatsData('Numero di accessi - Giornaliero');
	$data->setYName('Num Player')
		->setXName('Online (min)');
		
	// Estraggo il numero di login effettuati negli ultimi "numGiorni" giorni
	// E li divido per "numGiorni"
	$numDay = $_GET['day'];
	if ($numDay == '') $numDay = 2;
		
	$begin = mktime(0,0,0,date('m'),date('d')-$numDay,date('Y'));
	$end = mktime(0,0,0,date('m'),date('d'),date('Y'));
			
	$sqlIn = "SELECT COUNT(*) as numAcc,AVG(end-time) as durata FROM osilion_".$serv.".".LOG_LOGIN." WHERE time >= ".$begin." && time < ".$end." && end > 0 && info = '' GROUP BY idPlayer ";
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

	return $data;
}
function stats_getGraph($ajax = 0)
{
  $graf = array();
  $graf['values'] = st_getValue();
  $graf['type'] = 'line';

  if ($_GET['t'] == 'reg')
  {
    $graf['title'] = 'Registazioni - Tutti i server';
    $graf['nomi'] = array('Registrazioni');
    $graf['nome_col'] = 'Giorno';
  }
  elseif ($_GET['t'] == 'keep')
  {
    $graf['title'] = 'Giorni di gioco ( in basso )  - Server : '.$_GET['s'];
    $graf['nomi'] = array('Iscritti','Login al Giorno');
    $graf['type'] = 'bars';
    $graf['nome_col'] = 'Giorni di gioco';
  }
  elseif ($_GET['t'] == '0day')
  {
    $graf['type'] = 'table';
  }
  if ($ajax)
    return $graf;
  else
    gra_makeGraph($graf);
}
?>
