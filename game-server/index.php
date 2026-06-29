<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

if ($_GET['mode'] == 'remind')
{

	$user = $db->query("SELECT * FROM ".USERS." WHERE id = ".(int)$_GET['idUser'],true);
	if ($user['options'] != '') $opt = json_decode($user['options'],true);
	$type = $_GET['type'];
	
	if (($opt['reminder'] != '') && ($opt['reminder'][$type] == $_GET['code']))
	{
		if ($type == 'remind_1')
		{
			$db->query("UPDATE ".USERS." SET gibli = gibli+1000 WHERE id = ".(int)$user['id']);
		}
		elseif ($type == 'remind_2')
		{
			$db->query("UPDATE ".USERS." SET gibli = gibli+10000,gold = gold+10 WHERE id = ".(int)$user['id']);
			
		}
		elseif ($type == 'remind_3')
		{
			$db->query("UPDATE ".USERS." SET gibli = gibli+10000,gold = gold+20 WHERE id = ".(int)$user['id']);
		}
		// Segno che non deve più poter usare questo codice
		$opt['reminder'][$type] = 'used!'.substr(md5(rand(0,1000)),0,10);;
		$opt = json_encode($opt);
		$db->query("UPDATE ".USERS." SET options = '".addslashes($opt)."' WHERE id = ".(int)$user['id']);
			
		// Mi segno nelle statistiche che qualcuno ha usato un codice ed è andato a buon fine
		$db->query("INSERT INTO log_reminder SET idUser = ".(int)$user['id'].", type='".$type."', data = ".time());
		
		if (!$loginManager->isLogged())
		{
			// Se non sono loggato, forzo il login, visto che il codice è giusto possiamo anche concludere che va tutto bene
			// e non è un grande rischio auto-loggarlo
			$loginManager->forceLogin($user['id']);
		}
	}
}

if ($_POST['mode'] != '')
   $_GET['mode'] = $_POST['mode'];
if ($_GET['mode'] == '')
   $_GET['mode'] = 'login';

if ($_GET['mode'] == 'logout')
{
  $loginManager->logout();
  $smarty->assign("logout",true);
  $smarty->assign("login",true);
}

if ($loginManager->isLogged())
{
  // Verifico se è il suo primo login
	if ($_SESSION[SERVERNAME]['firstLogin'] == 1)
		redirect("quest.php");
	else
		redirect("village.php");
}
else
  redirect(LOGIN_URL);
?>
