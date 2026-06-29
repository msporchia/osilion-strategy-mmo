<?php				
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

function reg_checkEmail($email)
{
	global $db;
	if (!filter_var($email,FILTER_VALIDATE_EMAIL)) return 'Inserisci un indirizzo e-mail ('.$email.') valido';
	$user = $db->query("SELECT * FROM ".PLAYERS." WHERE email LIKE '".addslashes($email)."' ",true);
	if ($user['id'] != '') return 'Ti sei gi&agrave; registrato con questa e-mail! Accedi al tuo account da it.osilion.com';
	return true;
}
function reg_checkUsername($username)
{
	global $dbs;
	$username = trim($username);
  if (!preg_match('/^[a-z\d_]{3,15}$/i', $username)) return 'L\'username non pu&ograve; contenere spazi o caratteri speciali, solo lettere non accentate, numeri o "_", deve essere lungo almeno 3 caratteri, massimo 15';
	$user = $dbs->query("SELECT * FROM ".USERS." WHERE username LIKE '".addslashes($username)."' ",true);
	if ($user['id'] != '') return 'Esiste gi&agrave; un account con lo stesso nome, scegline un altro';
	return true;
}
function reg_checkPassword($password)
{
	if (strlen($password) < 3)	return 'La password &egrave; troppo corta, minimo 3 caratteri';
	else	return true;
}

if ($_GET['mode'] == 'reg')
{
  $ser = $db->query("SELECT * FROM ".SERVER." WHERE num = '".$_GET['num']."' ",true);
	$dbs = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$ser['num'], false);
    
	$info = array();
	$info['email'] = reg_checkEmail($_GET['email']);
	$info['username'] = reg_checkUsername($_GET['username']);
	
	echo json_encode($info);
	exit;
}
elseif ($_GET['mode'] == 'reg_do')
{
	include('include/mailer.php');
  $ser = $db->query("SELECT * FROM ".SERVER." WHERE num = '".$_GET['num']."' ",true);
	$dbs = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$ser['num'], false);
    
	$info = array();
	$info['email'] = reg_checkEmail($_POST['email']);
	$info['username'] = reg_checkUsername($_POST['username']);
	$info['password'] = reg_checkPassword($_POST['password']);
	if (($info['email'] == true) && ($info['username'] == true) && ($info['password'] == true))
	{
		// Registro l'e-mail
		$masterLogin->createUser($_POST['email'],$_POST['password'],false);
		// Ottengo l'id del player
		$idPlayer = $db->getLastId(PLAYERS);
		// Creo l'utente su quel server
		$_SESSION[$ser['num']]['username'] = $_POST['username'];
    $_SESSION[$ser['num']]['action'] = 'register';
		// Se va tutto bene segno che è andato tutto bene e procedo a fare il redirect

		// Mi segno che mi son registrato
		stats_action('register',$idPlayer);
		
		$info['reg'] = true;
		$info['redirect'] = 'http://'.$ser['num'].'.osilion.com/';
	}
	else
		$info['reg'] = false;
	echo json_encode($info);
	exit;
}



// Mostro la pagina di presentazione
$smarty->display("index.tpl");
?>
