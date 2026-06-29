<?php				
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');
include('include/mailer.php');

head();

// Global Unlock, dopo 10 minuti di lock
$maxLock = time()-(60*10);
$db->query("UPDATE ".TICK_TOPIC." SET lock_idPlayer = 0, lock_date = 0 WHERE lock_date > 0 AND lock_date < ".$maxLock);

if ($_GET['mode'] == '')
{
	$_GET['mode'] = 'add';
	if ($masterLogin->isLogged() && (($masterLogin->user['admin'] > 0) || ($masterLogin->user['supporter'] > 0)))
		$_GET['mode'] = 'list';
}
$adminMail = 'frankye76@hotmail.it';
$adminMail = 'sporchiamarco@gmail.com';
if ($_GET['mode'] == 'ins')
{
	$info = '';
	if (isset($_POST['Invia']))
	{
		$topic = new Lista(TICK_TOPIC);
		$messaggi = new Lista(TICK_MSG);
		$type = new Lista(TICK_TYPE);
		
		if (!isSetID($_POST['idTipologia'])) $info = 'Seleziona l\'argomento';
		if (($info == '') && (strlen($_POST['testo']) < 10)) $info = 'Inserisci qualche altro dettaglio nel tuo messaggio';
		if (($info == '') && (!isSetID($_POST['server']))) $info = 'Seleziona il server';
		if (($info == '') && (!is_email($_POST['email'])) && (!$masterLogin->isLogged())) $info = 'Inserisci un e-mail valida';
		if (($info == '') && ($_SESSION['lastTicket'] != '') && (time()-$_SESSION['lastTicket'] < 60))
		{
			$info = 'Hai gi&agrave; inviato un ticket meno di un minuti fa, permettici di rispondere a quello prima!';
			$info .= '<br>Se stavi cercando di aggiungere informazioni utili rispondi al vecchio ticket invece';
		}

		$user = $masterLogin->user;
		if (!$masterLogin->isLogged() && ($info == ''))
		{
			$user['id'] = 0;
			// Verifico se c'è 1 mail iscritta così
			$ut = $db->query("SELECT * FROM ".PLAYERS." WHERE email LIKE '".$_POST['email']."' LIMIT 0,1",true);
			if ($ut['id'] != '') $user['id'] = $ut['id'];
		}
		$tipo = array();
		if (isSetID($_POST['idTipologia']))	$tipo = $type->getDetail($_POST['idTipologia']);
		
		
		$top = array();
		$top['server'] = $_POST['server'];
		$top['idTipologia'] = $_POST['idTipologia'];
		if (trim($_POST['titolo']) == '')	$_POST['titolo'] = $tipo['nome'];
		$top['titolo'] = $_POST['titolo'];
		$top['email'] = $_POST['email'];
		$top['idPlayer'] = (int)$user['id'];
		$top['data'] = time();
		$top['userRead'] = 1;
		$top['adminRead'] = 0;
		$top['num'] = 1;
		$top['code'] =	substr(md5(rand(0,1000)),0,5);
		$top['tipologia'] = $tipo['nome'];
		
		$msg = array();
		$msg['testo'] = $_POST['testo'];
		$msg['sender'] = (int)$user['id'];
		$msg['data'] = time();
		if ($info == '')
		{
			$_SESSION['lastTicket'] = time();
			$topic->add($top);
			$idTopic = $topic->getLastId();
			$msg['idTopic'] = $idTopic;
			$messaggi->add($msg);
			$info = 'Il tuo ticket &egrave; stato inserito, la risposta ti verr&agrave; inoltrata per e-mail ( ricordati di controllare anche la casella spam! )';
			$smarty->assign('info',$info);
			$info = '';
			$mailer = new Mailer();
			$mSmarty = $mailer->getSmarty();
			$mSmarty->assign('newTicket',true);
			$msg['testo'] = stripslashes($msg['testo']);
			$top['titolo'] = stripslashes($top['titolo']);
			$mSmarty->assign('msg',$msg);
			$mSmarty->assign('top',$top);
			$testo = $mSmarty->fetch('ticket_mail.tpl');
			$mailer->invia(array('noreply@osilion.com' => 'Osilion - NoReply'),$adminMail,'Osilion::Nuovo Ticket',$testo);
			$_GET['mode'] = 'add';
			
			// Se non sei loggato, ti mando un e-mail di conferma, è evidente che se nn sei loggato
			// nn vedi la lista ticket, quindi giusto per tenerti tranquillo ti mando 1 mail
			if (!$masterLogin->isLogged())
			{
				$mSmarty->clear_all_assign();
				$mSmarty->assign('msg',$msg);
				$mSmarty->assign('top',$top);
				$mSmarty->assign('newTicket_nonLoggato',true);
				$testo = $mSmarty->fetch('ticket_mail.tpl');
				$mailer->invia(array('noreply@osilion.com' => 'Osilion - NoReply'),$_POST['email'],'Osilion::Nuovo Ticket',$testo);
			}
		}
		else
		{
			$top['testo'] = $msg['testo'];
			$smarty->assign('dati',$top);
			$_GET['mode'] = 'add';
		}
	}
	else
		$_GET['mode'] = 'add';
	$smarty->assign('errore',$info);
}
if ($_GET['mode'] == 'add')
{
	// Estraggo le varie problematiche
	$type = new Lista(TICK_TYPE);
	$ser = new Lista(SERVER);
	$smarty->assign('arg',$type->getSelect('nome','id','','ORDER BY ordine DESC',true));
	// Estraggo la lista di server 'visibili'
	$smarty->assign('serv',$ser->getSelect('nome','num','','WHERE test = 0',true));
	$smarty->assign('add',true);
	
	// Estraggo i ticket di questo utente ( se è loggato si intende )
	if ($masterLogin->isLogged())
	{
		$sql = "SELECT ".TICK_TOPIC.".*, ".TICK_MSG.".testo, ".TICK_TYPE.".nome as tipologia ";
		$sql .= " FROM ".TICK_TOPIC." JOIN ".TICK_MSG." ON (".TICK_TOPIC.".id = ".TICK_MSG.".idTopic)";
		$sql .= " LEFT JOIN ".TICK_TYPE." ON (".TICK_TOPIC.".idTipologia = ".TICK_TYPE.".id) ";
		$sql .= " WHERE ".TICK_TOPIC.".idPlayer = ".(int)$masterLogin->user['id'];
		$sql .= " GROUP BY ".TICK_TOPIC.".id ";
		$sql .= " ORDER BY ".TICK_TOPIC.".data ";
		$sql .= " LIMIT 0,20";
		$ticket = $db->getData($sql);

		$smarty->assign('ticket',$ticket);
	}
}

if ($_GET['mode'] == 'reply')
{
	if (isSetID($_POST['id']))
	{
		$_GET['id'] = $_POST['id'];
		$_GET['code'] = $_POST['code'];
		
		$type = new Lista(TICK_TYPE);
		$topic = new Lista(TICK_TOPIC);
		$messaggi = new Lista(TICK_MSG);
		
		$tick = $topic->getDetail($_GET['id']);
	
		$canRead = false;
		$sender = false;
		// Verifico se è autorizzato a leggerlo
		if ($masterLogin->isLogged())
		{
			if ($masterLogin->user['id'] == $tick['idPlayer'])	$canRead = $sender = true;
			if ($masterLogin->user['email'] == $tick['email'])	$canRead = $sender = true;
			if ($masterLogin->user['admin'] == 1)	$canRead = true;
			if ($masterLogin->user['supporter'] == 1)	$canRead = true;
		}
		else
		{
			// Verifico se il codice che gli ho inviato per email è corretto
			if ($_GET['code'] == $tick['code']) $canRead = $sender = true;
		}
		if (!isSetID($_GET['id'])) $canRead = false;
		if (!isSetID($tick['id'])) $canRead = false;
		
		if (!$canRead)
		{
			$smarty->assign('errore','Verifica di aver copiato correttamente il link');
		}
		else
		{
			$info = '';
			if (($info == '') && (strlen($_POST['testo']) < 10)) $info = 'Inserisci qualche altro dettaglio nel tuo messaggio';
		
			$msg = array();
			$msg['testo'] = $_POST['testo'];
			$msg['sender'] = (int)$masterLogin->user['id'];
			$msg['data'] = time();
			$msg['idTopic'] = $tick['id'];
			if ($info == '')
			{
				$messaggi->add($msg);
				// Aggiorno il topic
				$count = $db->query("SELECT COUNT(*) as num FROM ".TICK_MSG." WHERE idTopic = ".(int)$tick['id'],true);
				if ($sender)
				{
					$tick['adminRead'] = 0;
					$tick['userRead'] = 1;
				}
				else
				{
					$tick['userRead'] = 0;
					$tick['adminRead'] = 1;
				}
				$tick['num'] = $count['num'];
				$tick['lock_idPlayer'] = 0;
				$tick['lock_date'] = 0;
				$topic->update($tick['id'],$tick);
				
				// Estraggo i messaggi da inserire nella mail
				$sql = "SELECT ".TICK_MSG.".* , ".PLAYERS.".admin,".PLAYERS.".supporter ";
				$sql .= " FROM ".TICK_MSG." LEFT JOIN ".PLAYERS." ON (".TICK_MSG.".sender = ".PLAYERS.".id)";
				$sql .= " WHERE ".TICK_MSG.".idTopic = ".(int)$_GET['id'];
				$sql .= " ORDER BY data";
				$msg = $db->getData($sql);

				$mailer = new Mailer();
				$mSmarty = $mailer->getSmarty();
				$mSmarty->assign('msg',$msg);
				$mSmarty->assign('top',$tick);
				
				// Verifico se sono il sender o il receiver
				if ($sender)
				{
					// Notifico all'admin
					$mSmarty->assign('adminNotify',true);
					$testo = $mSmarty->fetch('ticket_mail.tpl');
					$mailer->invia(array('noreply@osilion.com' => 'Osilion - NoReply'),$adminMail,'Osilion::Risposta al Ticket',$testo);
				}
				else
				{
					// Notifico all'utente
					$mSmarty->assign('userNotify',true);
					$testo = $mSmarty->fetch('ticket_mail.tpl');
					
					if ($tick['email'] == '')
					{
						// Devo estrarre l'utente
						$ut = $db->query("SELECT * FROM ".PLAYERS." WHERE id = ".(int)$tick['idPlayer'],true);
						$tick['email'] = $ut['email'];
					}
					$mailer->invia(array('noreply@osilion.com' => 'Osilion - NoReply'),$tick['email'],'Osilion::Lo staff ha risposto ad un tuo ticket!',$testo);
				}
				$info = 'Messaggio inserito correttamente';
			}
			$_GET['mode'] = 'detail';
			$smarty->assign('info',$info);
		}
		
	}
}
if ($_GET['mode'] == 'unlock')
{
	if (isSetID($_GET['id']))
	{
		if (($masterLogin->user['admin'] > 0) || ($masterLogin->user['supporter'] > 0))
		{
			$tick = $db->query("SELECT * FROM ".TICK_TOPIC." WHERE id = ".(int)$_GET['id'],true);
			if (($tick['lock_idPlayer'] == $masterLogin->user['id']) || ($tick['lock_idPlayer'] == 0))
			{
				$db->query("UPDATE ".TICK_TOPIC." SET lock_idPlayer = 0, lock_date = 0 WHERE id =".(int)$_GET['id']);
				$smarty->assign('errore','Ticket Sbloccato');
			}
			else
			{
				$smarty->assign('errore','Il ticket non &egrave; bloccato da te!');
			}
		}
	}
}
if ($_GET['mode'] == 'close')
{
	if (isSetID($_GET['id']))
	{
		if (($masterLogin->user['admin'] > 0) || ($masterLogin->user['supporter'] > 0))
		{
			$db->query("UPDATE ".TICK_TOPIC." SET adminRead = 1 WHERE id =".(int)$_GET['id']);
			$smarty->assign('errore','Ticket chiuso con successo.');
		}
	}
}
if ($_GET['mode'] == 'detail')
{
	// Estraggo i dettagli del ticket
	$type = new Lista(TICK_TYPE);
	$topic = new Lista(TICK_TOPIC);
	
	$tick = $topic->getDetail($_GET['id']);
	
	$canRead = false;
	// Verifico se è autorizzato a leggerlo
	if ($masterLogin->isLogged())
	{
		if ($masterLogin->user['id'] == $tick['idPlayer'])	$canRead = $sender = true;
		if ($masterLogin->user['email'] == $tick['email'])	$canRead = $sender = true;
		if ($masterLogin->user['admin'] == 1)	$canRead = true;
		if ($masterLogin->user['supporter'] == 1)	$canRead = true;
	}
	else
	{
		// Verifico se il codice che gli ho inviato per email è corretto
		if ($_GET['code'] == $tick['code']) $canRead = $sender = true;
	}
	if (!isSetID($_GET['id'])) $canRead = false;
	if (!isSetID($tick['id'])) $canRead = false;
	
	if (!$canRead)
	{
		$smarty->assign('errore','Verifica di aver copiato correttamente il link');
	}
	else
	{
		$tipo = $type->getDetail($tick['idTipologia']);
		$tick['tipologia'] = $tipo['nome'];
		$smarty->assign('tick',$tick);
		
		$sql = "SELECT ".TICK_MSG.".* , ".PLAYERS.".admin,".PLAYERS.".supporter ";
		$sql .= " FROM ".TICK_MSG." LEFT JOIN ".PLAYERS." ON (".TICK_MSG.".sender = ".PLAYERS.".id)";
		$sql .= " WHERE ".TICK_MSG.".idTopic = ".(int)$_GET['id'];
		$sql .= " ORDER BY data";
		$msg = $db->getData($sql);
		$smarty->assign('msg',$msg);
		$smarty->assign('detail',true);
		
		if ($sender)
		{
			$db->query("UPDATE ".TICK_TOPIC." SET userRead = 1 WHERE id = ".(int)$_GET['id']);
		}
		else
		{
			// Verifico se è già lokkato
			if ($tick['lock_idPlayer'] > 0)
			{
				// Verifico se sono io a fare il lock
				if ($tick['lock_idPlayer'] == $masterLogin->user['id'])
					$smarty->assign('myLock',true);
				else
					$smarty->assign('lock',true);
			}
			else
			{
				$smarty->assign('myLock',true);
				$db->query("UPDATE ".TICK_TOPIC." SET lock_idPlayer = ".$masterLogin->user['id'].", lock_date = ".time()." WHERE id = ".(int)$_GET['id']);
			}
			if ($tick['adminRead'] == 0) $smarty->assign('close',true);
		}
	}
}
if ($_GET['mode'] == 'list')
{
	// Estraggo i ticket di questo utente ( se è loggato si intende )
	if (!$masterLogin->isLogged()) redirect('/ticket.html');
	if ((!$masterLogin->user['admin'] > 0) && (!$masterLogin->user['supporter'] > 0)) redirect('/ticket.html');
		
	$sql = "SELECT ".TICK_TOPIC.".*, ".TICK_MSG.".testo, ".TICK_TYPE.".adm as tipologia ";
	$sql .= " FROM ".TICK_TOPIC." JOIN ".TICK_MSG." ON (".TICK_TOPIC.".id = ".TICK_MSG.".idTopic)";
	$sql .= " LEFT JOIN ".TICK_TYPE." ON (".TICK_TOPIC.".idTipologia = ".TICK_TYPE.".id) ";
	$sql .= " WHERE ".TICK_TOPIC.".adminRead = 0 ";
	$sql .= " GROUP BY ".TICK_TOPIC.".id ";
	$sql .= " ORDER BY ".TICK_TOPIC.".data ";
	$sql .= " LIMIT 0,50";
	$ticket = $db->getData($sql);

	$smarty->assign('ticket',$ticket);
	$smarty->assign('list',true);
}
// Mostro la pagina di presentazione
$smarty->display("ticket.tpl");
?>
