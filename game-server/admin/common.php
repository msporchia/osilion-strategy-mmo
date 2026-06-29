<?php
include('../include/debug.php');      		// Debug, aggiunta di errori da memorizzare nel db, echo a video dell'errore con backtrace
include('../include/constants.php');     // Costanti, nomi delle tabelle, tipi di attacco etc..
include('../include/functions.php');     // Funzioni varie che nn ha senso inserire in classi

$debug = new Debug();
set_error_handler('error');

include('../include/db.php');            // Gestione del db
include('../include/cron.php');          // Cron, parte fondamentale del gioco,esegue le azioni nella giusta sequenza
include('../include/troop.php');         // Gestione delle truppe, invio truppe, ritorno, aggiunta esercito..
include('../include/spy.php');         	// Gestione delle spie, invio spie, ritorno, missioni..
include('../include/messaggi.php');      // Messaggi, invio/ricezione/elaborazione/report..
include('../include/resources.php');     // Gestore delle risorse, calcolo risorse attuali, produzione..
include('../include/research.php');    	// Gestore delle ricerche, calcolo tempi di ricerca, verifica risorse..
include('../include/caserma.php');      	// Gestore della caserma, produzione delle truppe, calcolo tempi produzione..
include('../include/casermaSpy.php');		// Gestore delle caserma per le spie, produzione delle spie, calcolo tempi produzione..
include('../include/mappa.php');					// Gestore delle mappa, fonda villaggi, verifica fondabilità..
include('../include/login.php');         // Controllo validità utente, registrazione utente..
include('../include/mercato.php');       // Gestione del mercato, compra/vendita risorse per ghibli
include('../include/plus.php');       		// Gestione dei plus vari, li fa scadere, li aggiunge, toglie i gold..
include('../include/buildings.php');    // Gestore delle stutture dell'alleanza, calcolo tempi costruzione, verifica risorse..
include('../include/abuildings.php');    // Gestore delle stutture dell'alleanza, calcolo tempi costruzione, verifica risorse..
include('../include/aresearch.php');    	// Gestore delle ricerche dell'alleanza, calcolo tempi di ricerca, verifica risorse..

include('../server/detail.php');

// Connessione al DB
$db = new Db("localhost",DB_USER,DB_PASS,DB_NAME, false);
if(!$db->db_connect_id)
	die("Could not connect to the database");

// Istanziazione delle varie classi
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
$memcache->connect('localhost', 11211) or die ("Could not connect to memcache");

$stopDebug = 0;							// Controllo per evitare un loop interno al debugger se nn riesce a inserire il record nel db

// Faccio il check del cron, attivo tutto quel che era in sospeso
// Lo faccio nel common tanto viene comodo per diluire le azioni che deve fare per ogni player
// Così me lo attiva anche se qualcuno visita il sito -> meno carico per ogni utente
$cron->check();

// Configurazione di smarty
require('../smarty/Smarty.class.php');
$smarty = new Smarty;
$smarty->template_dir = '../template/admin';
$smarty->compile_dir = '../smarty/template_c/admin';
$smarty->config_dir = '../smarty/config';
$smarty->cache_dir = '../smarty/cache';
$smarty->left_delimiter = '<!--{';
$smarty->right_delimiter = '}-->';
?>
