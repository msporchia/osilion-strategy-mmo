<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');
include('include/mailer.php');

$count = 0;
if ($_GET['numPage'] == '')
{
	$_SESSION['util']['elaborati'] = 0;
	$_SESSION['util']['time'] = 0;
	$_GET['numPage'] = 0;
	$_SESSION['util']['query'] = 0;
}

$time_begin = microtime_float();
$fileName = 'util.php';
$redir = '';

if ($_GET['mode'] == 'reminder')
{
	$day1 = 3;
	$day2 = 7;
	$day3 = 30;
	$day4 = 90;
	
	function util_getRemindPlayer($from,$to = '',$type = '',$force = false)
	{
		global $db;
		
		$min = '';
		$max = time()-($from*24*3600);
		if ($to != '') $min = time()-($to*24*3600);
			
		$sql = "SELECT ".USERS.".options,".USERS.".idPlayer,".USERS.".id ";
		$sql .= " FROM ".USERS." ";
		$sql .= " WHERE lastLogin < ".$max." ";
		if ($min != '') $sql .= " && lastLogin > ".$min;
		$player = $db->getData($sql);
		if (($type == '') || ($force))	return $player;
		
		$ret = array();
		foreach ($player as $play)
		{
			// Verifico se le opzioni son compilate
			if ($play['options'] == '')
			{
				// Se nn è compilato, va sicuramente bene
				$ret[] = $play;
			}
			else
			{
				// Esplodo le opzione
				$opt = json_decode($play['options'],true);
				// Se il campo nn è valorizzato, va bene
				if ($opt['reminder'][$type] == '')
					$ret[] = $play;
 			}
		}
		return $ret;
	}
	function util_sendMail($idPlayer,$titolo,$testo)
	{
		global $dbM;
		$sql = "INSERT INTO nl_cron_mail SET titolo = '".addslashes($titolo)."' ";
		$sql .= " , testo = '".addslashes($testo)."' ";
		$sql .= " , idPlayer = ".(int)$idPlayer;
		$dbM->query($sql);	
	}
	function util_sendReminderPlayer($player,$type)
	{
		// Creo il mailer
		global $db;
		
		$mailer = new Mailer();
		$smarty = $mailer->getSmarty();
		
		// Per tutti questi utenti, mando 1 e-mail
		foreach ((array)$player as $play)
		{
			// Genero il codice
			$code = substr(md5(rand(0,1000)),0,5);
			// Aggiorno le opzioni
			$opt = array();
			if ($play['options'] != '') $opt = json_decode($play['options'],true);
			$opt['reminder'][$type] = $code;
			
			$smarty->assign($type,true);
			$smarty->assign('code',$code);
			$smarty->assign('idUser',$play['id']);
			$testo = $smarty->fetch('reminder.tpl');
			
			util_sendMail($play['idPlayer'],'Osilion :: La tua popolazione e\' in rivolta',$testo);
			
			// Devo aggiornare le opzioni
			$opt = json_encode($opt);
			$db->query("UPDATE ".USERS." SET options = '".addslashes($opt)."' WHERE id = ".(int)$play['id']);
		}
		
	}
	// Estraggo tutti gli utenti che nn si collegano da 3 a 7 giorni
	$player = util_getRemindPlayer($day1,$day4,'remind_1');
	util_sendReminderPlayer($player,'remind_1');

	$player = util_getRemindPlayer($day2,$day3,'remind_2');
	util_sendReminderPlayer($player,'remind_2');

	$player = util_getRemindPlayer($day4,$day4,'remind_4');
	util_sendReminderPlayer($player,'remind_3');
	
	// Questi utenti sono da eliminare
	$player = util_getRemindPlayer($day4);	
}
elseif ($_GET['mode'] == 'fixProduzione')
{
	$count = 0;
	$result = $db->getData("SELECT id FROM ".VILLAGE." LIMIT ".($_GET['numPage']*100).",100");
	foreach ((array)$result as $vill)
	{
		$count++;
		echo "<br>".$count." - ".$vill['id'].",";
		$resourcesManager->updateProduction($vill['id']);
	}
	if ($count > 0)
		$redir = $fileName."?mode=".$_GET['mode']."&numPage=".($_GET['numPage']+1);
}
elseif ($_GET['mode'] == 'fixCron')
{
	// Estraggo tutte le truppe in viaggio
	$viaggio = $db->getData("SELECT * FROM truppe WHERE end < ".time()." ");
	foreach ($viaggio as $viagg)
	{
		$cron->add(time(),CRON_TRUPPE,$viagg['id']);
		echo '<br>Troop '.$viagg['id'];
	}
	// Estraggo tutte le strutture che avrebbero già dovuto essere concluse
	$viaggio = $db->getData("SELECT * FROM villaggio WHERE stru_end < ".time()." && stru_end > 0 ");
	foreach ($viaggio as $viagg)
	{
		$cron->add(time(),CRON_STRUTTURE,$viagg['id']);
		echo '<br>Villaggio '.$viagg['id'];
	}
	// Estraggo le ricerche non concluse
	$viaggio = $db->getData("SELECT * FROM users WHERE ric_end < ".time()." && ric_end > 0 ");
	foreach ($viaggio as $viagg)
	{
		$cron->add(time(),CRON_RICERCHE,$viagg['id']);
		echo '<br>Ricerca '.$viagg['id'];
	}
	// Estraggo le spie che dovevano arrivare ma non sono arrivate
	$viaggio = $db->getData("SELECT * FROM ".SPIE." WHERE end < ".time()." ");
	foreach ($viaggio as $viagg)
	{
		$cron->add(time(),CRON_SPIE,$viagg['id']);
		echo '<br>Spie in viaggio '.$viagg['id'];
	}
	// Aggiorno tutte le unità in produzione che nn sono finite
	$viaggio = $db->getData("SELECT * FROM ".CASERMA." WHERE end < ".time()." ");
	foreach ($viaggio as $viagg)
	{
		$cron->add(time(),CRON_FINETRUPPA,$viagg['id']);
		echo '<br>Unità in costruzione '.$viagg['id'];
	}
	// Aggiorno tutte le spie in produzione che nn sono finite
	$viaggio = $db->getData("SELECT * FROM ".SPY_CASERMA." WHERE end < ".time()." ");
	foreach ($viaggio as $viagg)
	{
		$cron->add(time(),CRON_FINESPY,$viagg['id']);
		echo '<br>Spia in costruzione '.$viagg['id'];
	}
	echo '<br>Done';
}
elseif ($_GET['mode'] == 'fixMessaggi')
{
	$result = $db->getData("SELECT id FROM ".USERS." LIMIT ".($_GET['numPage']*50).",50");
	$count = 0;
	foreach ((array)$result as $vill)
	{
		$count++;
		echo '<br>'.$count.' - '.$vill['id'].",";
		$messaggiManager->updateCounter($vill['id']);
	}
	if ($count > 0)
		$redir = $fileName."?mode=".$_GET['mode']."&numPage=".($_GET['numPage']+1);
	
}
elseif ($_GET['mode'] == 'fixDimensione')
{
	$result = $db->getData("SELECT id FROM ".VILLAGE." LIMIT ".($_GET['numPage']*100).",100");
	$count = 0;
	foreach ((array)$result as $vill)
	{
		$count++;
		echo $vill['id'].",";
		$buildManager->updateDimVill($vill['id']);
	}
	if ($count > 0)
		$redir = $fileName."?numPage=".($_GET['numPage']+1)."&mode=".$_GET['mode'];
}
elseif ($_GET['mode'] == 'fixCountAlleanza')
{
	$result = $db->getData("SELECT id FROM ".ALLEANZE." LIMIT ".($_GET['numPage']*100).",100");
	$count = 0;
	foreach ((array)$result as $vill)
	{
		$count++;
		echo $ally['id'].",";
		$num = $db->query("SELECT COUNT(*) as num FROM ".USERS." WHERE idAlleanza = ".(int)$ally['id'],true);
		$db->query("UPDATE ".ALLEANZE." SET player = ".(int)$num['num']." WHERE id = ".(int)$ally['id']);
		$all_buildManager->updateProdPolvere($ally['id']);
	}
	if ($count > 0)
		$redir = $fileName."?numPage=".($_GET['numPage']+1)."&mode=".$_GET['mode'];
}

elseif ($_GET['mode'] == 'convert')
{
  function convertTable($table_name,$execute = true,$convData = true)
  {
		global $db;
		
    $ret = array();
    
    $text_words = array('text','char','blob'); //columns with one of these in the column type will have a collation set
    $text_columns = array();
    $primary_key = null;
    $result = $db->getData("SHOW COLUMNS FROM `$table_name`");
    foreach ((array)$result as $row)
    {
      if ($row['Key'] == 'PRI') $primary_key = $row['Field'];
      foreach ($text_words as $word)
      {
        //look to see if this column contains text (and therefore will need to be converted to UTF-8)
        if (stripos($row['Type'],$word) !== false)
        {
          $text_columns[] = array('field'=>$row['Field'],'type'=>$row['Type']);
          break;
        }
      }
    }

    //update the default collation for your table
    $sql = "ALTER TABLE `$table_name` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci";
    $ret[] = $sql;
    if ($execute)
      $db->query($sql);

    //that last query doesn't affect existing text rows, so you'll have to update them separately...
    foreach ($text_columns as $col)
    {
      $sql = "ALTER TABLE `$table_name` CHANGE `".$col['field']."` `".$col['field']."` ".strtoupper($col['type'])." CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL";
      $ret[] = $sql;
      if ($execute)
        $db->query($sql);
    }

    if (!$convData)
      return $ret;
    
    //if you already have data in your table, it needs to be converted to UTF-8 so that it will display properly
    //but, this can't happen unless there is a primary key set
    if (!$primary_key) { echo "<br />Could not update data within table because there is no primary key set. You can get around this by editing the query at the bottom of the function."; return; }
    $result = $db->getData("SELECT * FROM `$table_name`");
    foreach ((array)$result as $row)
    {
      $updates = array();
      foreach ($text_columns as $col)
      {
        $field = $col['field'];
        if ($row[$field])
        {
          $original = stripslashes($row[$field]);
          $new = $original;
          //$new = utf8_decode($new);
          //$new = htmlentities($new); //note: if that doesn't work, try this: $new = htmlentities($new, ENT_COMPAT, "UTF-8");
          $new = utf8_encode($new);
          
          if ($original != $new)
            $updates[] = "`$field`='".addslashes($new)."'"; 
        }
      }
      if (count($updates) > 0)
      {
        $sql = "UPDATE `$table_name` SET ".implode($updates)." WHERE `$primary_key` = '".$row[$primary_key]."' LIMIT 1";
        $ret[] = $sql;
        if ($execute)
          $db->query($sql);
      }
    }
    return $ret;
  }
	
	$tables = $db->getData("SHOW TABLES");
	$tbls = array();
	foreach ((array)$tables as $table)
		$tbls[] = $table['Tables_in_osilion_a2'];
	
	foreach ((array)$tbls as $tbl)
		echo '<br>'.implode(";<br>",convertTable($tbl,true,false)).';';

}
$time_end = microtime_float();
$time = round($time_end - $time_begin,4);
$_SESSION['util']['elaborati'] += $count;
$_SESSION['util']['time'] += $time;
$_SESSION['util']['query'] += $db->num_queries;

echo "<br><br>Eseguito in:".$_SESSION['util']['time'];
echo "<br>Passaggi:".$_SESSION['util']['elaborati'] ;
echo "<br>Numero query:".$_SESSION['util']['query'];
if ($redir != '')	redirect($redir);

?>