<?php
// Crypt per le password nei cookie
define('PASSCRIPT','CHANGE_ME_COOKIE_CRYPT_KEY');

// Durata di una sessione
define('SESSION_TIME',300); // 5 minuti

// Quest
define('Q_INCODA',7); // Possibilit� di incodare anche senza requsiti
define('Q_PROPORZIONA',30); // Possibilit� di usare proporziona/ottimizza
define('Q_MENUSX',8); // Abilita tutte le voci del menu a sx
define('Q_RINOMINA',4); // Devo rinominare il villaggio
define('Q_PLUSCODA',5); // Devo abilitare la coda del plus

// Table
define('USERS','users');
define('CRON','cron');
define('DEBUGTRACE','debug');
define('VILLAGE','villaggio');
define('TRUPPE','truppe');
define('EDIFICI','edifici');
define('CASERMA','caserma');
define('LOG','log');
define('RICERCHE','ricerche');
define('CODASTRUTTURE','coda_strutture');
define('CODARICERCHE','coda_ricerche');
define('MERCATO','mercato');
define('RINFORZI','rinforzi');
define('SPIE','spie');
define('SPY_STATUS','stato_spie');
define('SPY_CASERMA','caserma_spie');
define('PLUS','plus');

// Classifica
define('CLASS_USER','class_user');
define('CLASS_VILL','class_vill');
define('CLASS_ALLY','class_ally');
define('CLASS_ATT','class_att');
define('CLASS_DIF','class_dif');
define('CLASS_RICERCHE','class_ric');
define('CLASS_ESERCITO','class_ese');

define('CLASS_USER_UPD_TIME',30);	// Tempo ogni quanto la classifica si deve aggiornare
define('CLASS_VILL_UPD_TIME',239); // Aggiornamento della classifica villaggi
define('CLASS_ALLY_UPD_TIME',119); // Aggiornamento della classifica alleanze
define('CLASS_ATT_UPD_TIME',238); // Aggiornamento della classifica attaccanti
define('CLASS_DIF_UPD_TIME',237); // Aggiornamento della classifica attaccanti
define('CLASS_RICERCHE_UPD_TIME',236); // Aggiornamento della classifica ricerche
define('CLASS_ESERCITO_UPD_TIME',235); // Aggiornamento della classifica esercito
define('CLASS_ATT_UPD_TIME',14); // Aggiornamento della classifica attacco
define('CLASS_DIF_UPD_TIME',13); // Aggiornamento della classifica difesa


// Alleanze
define('ALLEANZE','alleanze');
define('ALL_RUOLI','all_ruoli');
define('ALL_DIPLOMAZIA','all_diplomazia');
define('ALL_INVITI','all_inviti');
define('ALL_RICERCHE','all_ricerche');
define('ALL_CODARICERCHE','all_coda_ricerche');
define('ALL_CODASTRUTTURE','all_coda_strutture');

// Coordinati
define('COORDINATO','coordinato');
define('COORD_PARTEC','coordinato_partec');

// BOT Action
define('BOT','bot');
define('SESSION','session');

// Cron Action
define('CRON_TRUPPE',1);
define('CRON_STRUTTURE',2);
define('CRON_FINETRUPPA',3);
define('CRON_RICERCHE',4);
define('CRON_CODASTRUTTURE',5);
define('CRON_FONDAZIONE',6);
define('CRON_CODARICERCHE',7);
define('CRON_SPIE',8);
define('CRON_FINESPY',9);
define('CRON_PLUS',10);
define('CRON_DELETE',11);
define('CRON_ALL_RICERCHE',12);
define('CRON_ALL_CODARICERCHE',13);
define('CRON_ALL_STRUTTURE',14);
define('CRON_ALL_CODASTRUTTURE',15);
define('CRON_CODACASERMA',16);

// Attack Type
define('RAIDA',1);
define('CAMPALE',2);
define('ATTACCA',3);
define('RINFORZA',6);
define('TRASPORTA',15);
define('RITORNA',10);
define('FONDA',11);
define('COLONIZZA',12);
define('CATAPULTA',13);
define('COORDINATO',15);
define('ASSEDIO',16);

// Spy Mission
define('SPIA_POSIZIONATI',1);
define('SPIA_RITIRATI',2);
define('SPIA_MISSIONE',3);

// Compressione truppe
define('TROOP_DIVIDER','+');
define('TROOP_IDSEP',',');

// Tipi di villaggi
define('VILL_FONDATO','F');
define('VILL_CONQUISTATO','O');
define('VILL_COLONIZZATO','C');

// Tipi di plus
define('PLUS_CODA',1);
define('PLUS_CODAR',2);
define('PLUS_CAMBIOUSERNAME',3);
define('PLUS_MERCATO',4);
define('PLUS_RISORSE',5);
define('PLUS_POPOLAZIONE',6);
define('PLUS_CODAA',7);

// Messaggistica
define('REPORT','report');
define('FORUM_NAME','mess_forum');
define('FORUM_MESS','mess_messaggi_forum');
define('FORUM_TOPIC','mess_topic_forum');
define('PRIVATE_MESS','mess_messaggi_private');
define('PRIVATE_TOPIC','mess_topic_private');
define('MESS_NOTIFY','mess_notify');
define('MESS_NOTE','mess_note');
define('MESS_SYS','mess_sys');
define('MESS_REPORT','mess_report');

define('MESS_TYPE_PRIVATE',1);
define('MESS_TYPE_REPORT',2);
define('MESS_TYPE_SPY',3);
define('MESS_TYPE_FORUM',4);
define('MESS_TYPE_NOTE',5);
define('MESS_TYPE_SYS',6);

define('REP_INFO_CONQUISTA','conq');
define('REP_INFO_NOTALENTI','noTal');
define('REP_INFO_FORCE_ANNULLA','anForce');
define('REP_INFO_ANNULLA','annu');

define('MESS_REP_ATT','A');
define('MESS_REP_SPY','S');
define('MESS_REP_RAZ','R');
define('MESS_REP_DIS','D');
define('MESS_REP_ASS','C');

// Missione
define('MISS_MISSIONE','miss_missione');
define('MISS_STEP','miss_step');
define('MISS_STATUS','miss_status');
define('MISS_MAPPA','miss_mappa');
define('MISS_PATH','miss_path');

define('INFINITE',10000000);
?>
