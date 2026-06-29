<?php
// ** Parametri da non toccare **
// SQL codes
define('BEGIN_TRANSACTION', 1);
define('END_TRANSACTION', 2);

// Crypt per le password nei cookie
define('PASSCRIPT','CHANGE_ME_COOKIE_CRYPT_KEY');

// Durata di una sessione
define('SESSION_TIME',300); // 5 minuti

// Prefisso per i vari db dei vari server
define('BASE_DB','osilion_');

// Table
define('SERVER','server');
define('PLAYERS','players');
define('USERS','users');
define('DEBUGTRACE','debug');
define('ALLEANZE','alleanze');
define('LOG','log');
define('SESSION','session');
define('SITTER','sitter');
define('LOG_LOGIN','log_login');
define('CRON','cron');
define('VILLAGE','villaggio');
define('TRUPPE','truppe');
define('EDIFICI','edifici');
define('CASERMA','caserma');
define('MESSAGGI','messaggi');
define('RICERCHE','ricerche');
define('CODASTRUTTURE','coda_strutture');
define('CODARICERCHE','coda_ricerche');
define('MERCATO','mercato');
define('RINFORZI','rinforzi');
define('SPIE','spie');
define('SPY_STATUS','stato_spie');
define('SPY_CASERMA','caserma_spie');
define('PLUS','plus');
define('COUPON','coupon');
define('COUPON_USER','coupon_user');
define('CHAT','chat');
define('GOLD_TRANS','transazioni_gold');
define('LOGIN_PAGE','http://it.osilion.com/');
define('FAQ','faq');


// Sistema ticket
define('TICK_TOPIC','ticket_topic');
define('TICK_TYPE','ticket_tipologia');
define('TICK_MSG','ticket_msg');

// Missione
define('MISS_MISSIONE','miss_missione');
define('MISS_STEP','miss_step');
define('MISS_STATUS','miss_status');
define('MISS_MAPPA','miss_mappa');
define('MISS_PATH','miss_path');
?>
