<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

if ($_POST['mode'] != '')
   $_GET['mode'] = $_POST['mode'];
if ($_GET['mode'] == '')
   $_GET['mode'] = '';

if ($_GET['mode'] == '')
{
	echo '<a href="util.php?mode=clone">Clone</a>';
	echo '<br><a href="util.php?mode=clean">Clean</a>';
	echo '<br><a href="util.php?mode=nonvalid">Clean Non Validato</a>';
	echo '<br><a href="util.php?mode=email">Fill E-Mail</a>';
}
if ($_GET['mode'] == 'clean')
{
	$db->query("TRUNCATE TABLE ".PLAYERS);
	$server = $db->getData("SELECT * FROM ".SERVER." ORDER BY ordine ");
	foreach ($server as $id => $serv)
	{
		// Connessione al DB
		$dbs = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$serv['num'], false);
		if($dbs->db_connect_id)
		{
			$dbs->query("UPDATE ".USERS." SET idPlayer = 0");
		}
	}
	echo 'Clean Done';
	echo '<br><a href="util.php">Back</a>';
}
if ($_GET['mode'] == 'email')
{
	// Estraggo i vari server
	if ($_GET['serv'] == '')
	{
		// Estraggo le info sui vari server
		$server = $db->getData("SELECT * FROM ".SERVER." ORDER BY ordine ");
		foreach ($server as $id => $serv)
		{
			// Connessione al DB
			$dbs = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$serv['num'], false);
			if($dbs->db_connect_id)
			{
				$info = $dbs->query("SELECT COUNT(*) as num FROM ".USERS,true);
				echo '<br><a href="util.php?mode=email&serv='.$serv['id'].'">'.$serv['nome'].' ('.$info['num'].' users)</a>';
			}
		}
	}
	else
	{
		$players = new Lista('email');
		$adds = 0;
		$edit = 0;
		// Estraggo il server di cui parliamo
		$serv = $db->query("SELECT * FROM ".SERVER." WHERE id = ".$_GET['serv'],true);
		// Estraggo gli utenti di questo server
		$dbs = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$serv['num'], false);
		if($dbs->db_connect_id)
		{
			$users = $dbs->getData("SELECT * FROM ".USERS." WHERE email != '' ORDER BY id");
			foreach ($users as $user)
			{
				// Verifico se è già in lista
				$play = $db->query("SELECT * FROM email WHERE email LIKE '".addslashes(trim($user['email']))."' ",true);
				if ($play['email'] == '')
				{
					// Devo creare un nuovo utente
					$play = array();
					$play['email'] = $user['email'];
					$players->add($play);
					$adds++;
				}
				else
				{
					$edit++;
				}
			}
		}
		echo 'Add : '.$adds;
		echo '<br>Edit : '.$edit;
		echo '<br><br><a href="util.php">Back</a>';
	}
}
if ($_GET['mode'] == 'nonvalid')
{
	$db->query("DELETE FROM ".PLAYERS." WHERE validato = 0");
	$num = $db->numrows();
	echo 'Righe elimiante: '.$num.'<br><br>';
	echo 'Clean NOn Valid Done';
	echo '<br><a href="util.php">Back</a>';
}
if ($_GET['mode'] == 'clone')
{
	// Estraggo i vari server
	if ($_GET['serv'] == '')
	{
		// Estraggo le info sui vari server
		$server = $db->getData("SELECT * FROM ".SERVER." ORDER BY ordine ");
		foreach ($server as $id => $serv)
		{
			// Connessione al DB
			$dbs = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$serv['num'], false);
			if($dbs->db_connect_id)
			{
				$info = $dbs->query("SELECT COUNT(*) as num FROM ".USERS,true);
				echo '<br><a href="util.php?mode=clone&serv='.$serv['id'].'">'.$serv['nome'].' ('.$info['num'].' users)</a>';
			}
		}
	}
	else
	{
		$players = new Lista(PLAYERS);
		$adds = 0;
		$edit = 0;
		// Estraggo il server di cui parliamo
		$serv = $db->query("SELECT * FROM ".SERVER." WHERE id = ".$_GET['serv'],true);
		// Estraggo gli utenti di questo server
		$dbs = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$serv['num'], false);
		if($dbs->db_connect_id)
		{
			$users = $dbs->getData("SELECT * FROM ".USERS." WHERE idPlayer <= 0 ORDER BY id");
			foreach ($users as $user)
			{
				// Verifico se è già in lista
				$play = $db->query("SELECT * FROM ".PLAYERS." WHERE email LIKE '".addslashes(trim($user['email']))."' ",true);
				if ($play['username'] == '')
				{
					// Devo creare un nuovo utente
					$play = array();
					$play['username'] = $user['username'];
					$play['email'] = $user['email'];
					$play['lastLogin'] = $user['lastLogin'];
					$play['confirm'] = $user['confirm'];
					$play['validato'] = $user['validato'];
					$play['password'] = $user['password'];
					$players->add($play);
					$idPlay = $players->getLastId();
					// Aggiorno l'utente di quel server
					$dbs->query("UPDATE ".USERS." SET idPlayer = ".(int)$idPlay." WHERE id = ".(int)$user['id']);
					$adds++;
				}
				else
				{
					// Aggiorno l'utente di quel server
					$dbs->query("UPDATE ".USERS." SET idPlayer = ".(int)$play['id']." WHERE id = ".(int)$user['id']);
					$edit++;
				}
			}
		}
		echo 'Add : '.$adds;
		echo '<br>Edit : '.$edit;
		echo '<br><br><a href="util.php">Back</a>';
	}
}



?>
