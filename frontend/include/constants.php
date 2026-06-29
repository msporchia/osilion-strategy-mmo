<?php
define('MAX_SITTER',3);

define('NL_CATEGORIE' , 'nl_categorie');
define('NL_UTENTI','nl_utenti');
define('NL_UTENTI_CATEGORIE','nl_utenti_cat');
define('NL_MAIL','nl_mail');
define('NL_QUEQUE','nl_queque');
define('NL_STYLE','nl_style');
define('NL_LIST','nl_list');
define('NL_TRACK','nl_track');
define('NL_CATBASE','1'); // Id della categoria a cui un utente è già iscritto, 0 per nessuna categoria
define('NL_MAILPERCRON','50'); // e-mail per ogni giro di cron
define('NL_AUTOREGISTER',true); // Dopo la registrazione, registro l'utente automaticamente all NL
define('NL_DEBUG',false);
define('NL_DEBUG_MAIL','sviluppo@enreal.it');
define('NL_TRACKURL',LOGIN_PAGE.'nl.php?url=');
define('NL_UNSCRIBEURL',LOGIN_PAGE.'nl.php?mode=unscribe');
define('NL_TRACKIMG',LOGIN_PAGE.'nl/');
define('NL_ABSOLUTEURL',LOGIN_PAGE);

define('TRANSAZIONI','transazioni');
define('MAIL_SORGENTE','info@osilion.com');
define('MAIL_SORGENTE_NAME','Osilion');
?>
