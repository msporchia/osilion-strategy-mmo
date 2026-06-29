<?php

ini_set('session.cookie_domain','.osilion.com');
$_SERVER['HTTP_HOST'] = '.osilion.com';

ob_start("ob_gzhandler");
session_start();

include_once('include/debug.php');      		// Debug, aggiunta di errori da memorizzare nel db, echo a video dell'errore con backtrace
include_once('server/detail.php');
include_once('include/mconst.php');     // Costanti, nomi delle tabelle, tipi di attacco etc..
include_once('include/constants.php');     // Costanti, nomi delle tabelle, tipi di attacco etc..
include_once('include/functions.php');     // Funzioni varie che nn ha senso inserire in classi
include_once('include/list.php');

include_once('include/listaGold.php');


$debug = new Debug();
error_reporting (E_ALL ^ E_NOTICE); // E_USER_ERROR | E_USER_WARNING | E_USER_NOTICE);
set_error_handler('error');

$time_begin = microtime_float();

include_once('include/db.php');            // Gestione del db
include_once('include/mlogin.php');        // Master Login: Controllo validità utente, registrazione utente..

// Connessione al DB
$db = new Db(DB_HOST,DB_USER,DB_PASS,DB_NAME, false);

if(!$db->db_connect_id) die("Could not connect to the database");

// Istanziazione delle varie classi
$masterLogin = new MLogin($db);
$memcache = new Memcache();

$stopDebug = 0;							// Controllo per evitare un loop interno al debugger se nn riesce a inserire il record nel db

// Configurazione di smarty
require('smarty/Smarty.class.php');
$smarty = new Smarty;
$smarty->template_dir = 'template';
$smarty->compile_dir = 'smarty/template_c';
$smarty->config_dir = 'smarty/config';
$smarty->cache_dir = 'smarty/cache';
$smarty->left_delimiter = '<!--{';
$smarty->right_delimiter = '}-->';

// Mi collego a memcache
$memcache->connect('localhost', 11211) or die ("Could not connect to memcache");

function canView($user,$serv)
{
  $canView = true;
  if ($serv['test'] > 0)
  {
    if (($user['admin'] > 0) || ($user['tester'] > 0))
      $canView = true;
    else
      $canView = false;
  }
  if ($serv['public_test'] > 0)
  {
    if ($user['validato'] > 0)
      $canView = true;
    else
      $canView = false;
  }
  return $canView;
}
function getServer()
{
	global $db;
	global $masterLogin;
	
	// Estraggo le info sui vari server
	$server = $db->getData("SELECT * FROM ".SERVER." ORDER BY ordine ");
	foreach ($server as $id => $serv)
	{
		// Connessione al DB
		$dbs = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$serv['num'], false);
		if($dbs->db_connect_id)
		{
			if (canView($masterLogin->user,$serv))
			{
				$info = $dbs->query("SELECT COUNT(*) as num FROM ".USERS,true);
				$server[$id]['utenti'] = $info['num'];
				if (!$serv['test'])
				{
					$user = array();
					if ($masterLogin->isLogged())
						$user = $dbs->query("SELECT * FROM ".USERS." WHERE idPlayer = ".$masterLogin->user['id'],true);
					$server[$id]['utente'] = $user;        
				}
				if ($serv['start'] < time())
				{
					$info = $dbs->query("SELECT COUNT(*) as num FROM ".SESSION,true);
					$server[$id]['online'] = $info['num'];
				}
				else
					$server[$id]['online'] = 0;  
			}
			else
				unset($server[$id]);
			
		}
		else
		{
			$server[$id]['offline'] = true;
		}
	}
	
	return $server;
}

function head()
{
  global $smarty;
  global $masterLogin;
  global $db;
  
  // Verifico se l'utente è loggato
  $smarty->assign('logged',$masterLogin->isLogged());
  $smarty->assign('user',$masterLogin->user);

  // Verifico se sono admin/supporter
  if (($masterLogin->user['admin'] > 0) || ($masterLogin->user['supporter'] > 0))
  {
    $tick = $db->query("SELECT COUNT(id) as num FROM ".TICK_TOPIC." WHERE adminRead = 0",true);
    $smarty->assign('tick_unread',$tick['num']);
  }
	elseif ($masterLogin->isLogged())
	{
		// Verifico se per questo username ci sono ticket non letti
		$tick = $db->query("SELECT COUNT(id) as num FROM ".TICK_TOPIC." WHERE idPlayer = ".(int)$masterLogin->user['id']." && userRead = 0",true);
	}
	else
	{
		stats_action();
	}
  
  $server = getServer();
  $smarty->assign('server',$server);
  
  if ($_GET['ref'] != '')
	{
		$_SESSION['ref'] = $_GET['ref'];
		stats_action('view');
	}
  if ($_SESSION['ref'] == '')
  {
    // Verifico se posso ottenere un altro refer
    $_SESSION['ref'] = $_SERVER['HTTP_REFERER'];
  }

}
?>
