<?php
ini_set('session.cookie_domain','.osilion.com');
$_SERVER['HTTP_HOST'] = '.osilion.com';

ob_start("ob_gzhandler");
session_start();
include_once('../login/include/mconst.php');  // Master Login
include_once('../login/include/mlogin.php');  // Master Login
include_once('include/debug.php');      		// Debug, aggiunta di errori da memorizzare nel db, echo a video dell'errore con backtrace
include_once('server/detail.php');
include_once('server/listaParam.php');				 // Lista parametri di gioco ( tempi fissi,percentuali di produzione etc )
include_once('include/constants.php');     // Costanti, nomi delle tabelle, tipi di attacco etc..
include_once('include/functions.php');     // Funzioni varie che nn ha senso inserire in classi

$debug = new Debug();
error_reporting (E_ALL ^ E_NOTICE); // E_USER_ERROR | E_USER_WARNING | E_USER_NOTICE);
set_error_handler('error');
register_shutdown_function('shutdown_check');
$memUsage = '';
function shutdown_check()
{
	global $db;
	$err = error_get_last();
	if ($err['type'] == '1')
	{
		global $db_log;
		logga('DB-Log '.print_r($err,true));
		logga($db_log);
	}
	/*
	global $memUsage;
	if ($memUsage == '')
		$memUsage = mb_peak_memory_usage();

	if ($memUsage > 10)
	{
		global $db_log;
		logga(print_r($err,true),'Tempo Esecuzione : '.$memUsage);
		$db->query("INSERT INTO log_mem SET id = '', mem = ".(int)$memUsage);
	}
	*/
}

$time_begin = microtime_float();

include_once('include/db.php');            // Gestione del db
include_once('include/cron.php');          // Cron, parte fondamentale del gioco,esegue le azioni nella giusta sequenza
include_once('include/troop.php');         // Gestione delle truppe, invio truppe, ritorno, aggiunta esercito..
include_once('include/spy.php');         	// Gestione delle spie, invio spie, ritorno, missioni..
include_once('include/messaggi.php');      // Messaggi, invio/ricezione/elaborazione/report..
include_once('include/resources.php');     // Gestore delle risorse, calcolo risorse attuali, produzione..
include_once('include/buildings.php');    	// Gestore delle stutture, calcolo tempi costruzione, verifica risorse..
include_once('include/abuildings.php');    // Gestore delle stutture dell'alleanza, calcolo tempi costruzione, verifica risorse..
include_once('include/research.php');    	// Gestore delle ricerche, calcolo tempi di ricerca, verifica risorse..
include_once('include/aresearch.php');    	// Gestore delle ricerche dell'alleanza, calcolo tempi di ricerca, verifica risorse..
include_once('include/caserma.php');      	// Gestore della caserma, produzione delle truppe, calcolo tempi produzione..
include_once('include/casermaSpy.php');		// Gestore delle caserma per le spie, produzione delle spie, calcolo tempi produzione..
include_once('include/mappa.php');					// Gestore delle mappa, fonda villaggi, verifica fondabilità..
include_once('include/login.php');         // Controllo validità utente, registrazione utente..
include_once('include/mercato.php');       // Gestione del mercato, compra/vendita risorse per ghibli
include_once('include/plus.php');       		// Gestione dei plus vari, li fa scadere, li aggiunge, toglie i gold..
include_once('include/osCode.php');       		// Encoding dei messaggi

// Connessione al DB
$db = new Db(DB_HOST,DB_USER,DB_PASS,DB_NAME, false);
$dbM = new Db(DB_HOST,DB_USER,DB_PASS,'osilion_users',false);

if(!$db->db)
	die("Could not connect to the database");
if(!$dbM->db)
	die("Could not connect to the database");


// Istanziazione delle varie classi
$mLogin = new MLogin($dbM);
$cron = new Cron();
$troopManager = new Troop();
$messaggiManager = new Messaggi();
$resourcesManager = new Resources();
$casermaManager = new Caserma();
$casermaSpyManager = new CasermaSpy();
$spyManager = new Spy();
$loginManager = new Login();
$buildManager = new Buildings();
$all_buildManager = new ABuildings();
$researchManager = new Research();
$all_researchManager = new AResearch();
$plusManager = new Plus();
$mappa = new Mappa();
$mercato = new Mercato();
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

// Creo la classe per gestire la chat
$chatCode = new OsCode();
$chatCode->setMaxLen(60);
$chatCode->disableImg(true);

// Predispongo le variabili in modo che siano disponibili in ogni pagina
// Se poi viene richiamato 'inizializza()' allora vengono valorizzate
$vill = array();
$res = array();
$coda = array();
$build = array();

// Faccio il check del cron, attivo tutto quel che era in sospeso
// Lo faccio nel common tanto viene comodo per diluire le azioni che deve fare per ogni player
// Così me lo attiva anche se qualcuno visita il sito -> meno carico per ogni utente
$check = $cron->wait($isBot);
if (!$check)
	exit;
?>
