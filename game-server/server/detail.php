<?php
define('SERVERNAME','a2');
define('DB_PASS','CHANGE_ME_DB_PASSWORD');
define('SERVER_VERSION','Alpha v2.0a');
define('LOGIN_URL',LOGIN_PAGE.'server_'.SERVERNAME.'.html');

define('STATIC1','template');
define('STATIC2','template');
define('STATIC_IMG','image');
define('STATIC_CSS','template/css');
define('STATIC_JS','template/js');


define('DB_NAME','osilion_'.SERVERNAME);
define('DB_USER','osilion_'.SERVERNAME);
define('DB_HOST','localhost');
define('FOLDER','/var/www/osilion/'.SERVERNAME.'/');

define('SERVERPATH','http://'.SERVERNAME.'.osilion.com');
define('SERVER_START',mktime(20,0,0,12,4,2011));
define('SERVER_SPEED',1);
define('SERVER_TEST',false);
define('SERVER_MULTY',true);

// Debug/Testing
define('DEBUG', 1); // Debugging on
define('DEBUG_MOVE_TIME',1); // Se 1 i tempi di attacchi raid etc diventano di 5 secondi
define('DEBUG_CODA',0); // Se 1, non c'� limite alle strutture/ricerche/addestratori in coda
define('DEBUG_SPY_TIME',0); // Se 1 i tempi di spionaggio diventano di 5 secondi
define('DEBUG_LOCAL',1); // Debug in locale senza sfruttare il bot
define('DEBUG_AJAX',0); // Negli ajax non viene pi� eseguito il cron per evitare di avere le info di debug nelle richieste ajax
define('DEBUG_ADDESTRA',0); // Se 1, non c'� limite alla quantit� addestrabile
define('DEBUG_PROTEZIONE',1); // Se 1, la protezione nabbi nn funziona
define('DEBUG_DELETE',1); // Se 1, il delete avviene dopo 60 secondi e non dopo 64h
define('DEB_SPOST_TIME',30);
define('DEB_TURN_TIME',50);
define('DEB_TURN_NIGHT',70);
define('DEB_RAID',0); // Mostra debug raid
define('DEB_NO_END',1);  // 1 = Il server non finisce
define('ABIL_GLOBAL_GOLD',0); // 1 = Possono spendere i gold acquistati in euro
define('ABIL_CHAT',0);  // Abilitazione chat, 1 = Chat abilitata
?>
