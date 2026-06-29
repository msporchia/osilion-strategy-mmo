<?php
header('charset=utf-8');
// Minimale, solo la connessione al server
// e sapere che utente � che scrive
include_once('server/detail.php');

// Se non devo ritornare niente non sto manco ad includere tutti gli altri parametri etc, risparmio un sacco di tempo
// visto il numero di richieste a questa pagina
$memcache = new Memcache();
$memcache->connect('localhost', 11211) or die ("Could not connect to memcache");
if ($_GET['mode'] == 'get')
{
  $idLast = $memcache->get(SERVERNAME.':bot:chat_lastMsg');
  if ($_GET['id'] > $idLast)
  {
    $mess = array();
    echo json_encode($mess);
    exit;
  }
}

include_once('server/listaParam.php');
include_once('include/db.php');            // Gestione del db
include_once('include/functions.php');            // Gestione del db
include_once('include/debug.php');      		// Debug, aggiunta di errori da memorizzare nel db, echo a video dell'errore con backtrace
include_once('include/osCode.php');       		// Encoding dei messaggi

$debug = new Debug();
error_reporting (E_ALL ^ E_NOTICE); // E_USER_ERROR | E_USER_WARNING | E_USER_NOTICE);
set_error_handler('error');

$db = new Db(DB_HOST,DB_USER,DB_PASS,DB_NAME, false);
if(!$db->db)
	die("Could not connect to the database");

$chatCode = new OsCode();
$chatCode->setMaxLen(15);
$chatCode->disableImg(true);

define('CHAT','chat');
define('USERS','users');

$maxLast = 60*CHAT_MAX_TIME;
$lastDel = $memcache->get(SERVERNAME.':bot:chat_lastDelete');
if (($lastDel == '') || (time()-$lastDel > $maxLast))
{
	$db->query("DELETE FROM ".CHAT." WHERE time < ".(time()-$maxLast));
	$memcache->set(SERVERNAME.':bot:chat_lastDelete',time(), false, 0);
}

if ($_GET['mode'] == 'get')
{
  $idLast = $memcache->get(SERVERNAME.':bot:chat_lastMsg');
  $mess = $db->getData("SELECT * FROM ".CHAT." WHERE id > ".(int)$_GET['id']." LIMIT 0,10");
  foreach ($mess as $id => $me)
    $mess[$id]['messaggio'] = chat_elaboraMsg($me['messaggio']);
  echo json_encode($mess);
  exit;
}

if ($_GET['mode'] == 'add')
{
	session_start();
	$idUser = $_SESSION[SERVERNAME]['idUser'];
	if (($idUser > 0) && (strlen(trim($_GET['msg'])) > 0))
	{
		$username = '';
		if ($_SESSION[SERVERNAME]['sitter'])
		{
			if ($_SESSION[SERVERNAME]['sitter_username'] != '')
				$username = $_SESSION[SERVERNAME]['sitter_username'];
			else
			{
				include_once('../login/include/mconst.php');
				include_once('include/login.php');
				include_once('include/constants.php');
				$loginManager = new Login();
				$username = $loginManager->getSitterUsername();
			}
		}
		else
		{
			$user = $db->query("SELECT * FROM ".USERS." WHERE id = ".(int)$idUser,true);
			$username = $user['username'];
		}

		// Verifico se � un user bannato
		$ban = $db->query("SELECT * FROM chat_ban WHERE idUser = ".(int)$idUser,true);
		if ($ban['id'] != '') return;

		$db->query("INSERT INTO ".CHAT." SET username = '".$username."' , messaggio = '".$_GET['msg']."' , time = '".time()."' ");
		$idLast = $db->getLastId(CHAT);
		$memcache->set(SERVERNAME.':bot:chat_lastMsg',$idLast);
	}
	exit;
}

?>
