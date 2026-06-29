<?php				
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');
include('include/mailer.php');

define('FACEBOOK_APP_ID', '528609717164922');
define('FACEBOOK_SECRET', '2d779ab9b41073e8c2becac8fa0acaeb');

function parse_signed_request($signed_request, $secret)
{
  list($encoded_sig, $payload) = explode('.', $signed_request, 2); 

  // decode the data
  $sig = base64_url_decode($encoded_sig);
  $data = json_decode(base64_url_decode($payload), true);

  if (strtoupper($data['algorithm']) !== 'HMAC-SHA256')
	{
    error_log('Unknown algorithm. Expected HMAC-SHA256');
    return null;
  }

  // check sig
  $expected_sig = hash_hmac('sha256', $payload, $secret, $raw = true);
  if ($sig !== $expected_sig)
	{
    error_log('Bad Signed JSON signature!');
    return null;
  }

  return $data;
}
function base64_url_decode($input) { return base64_decode(strtr($input, '-_', '+/')); }

if (($_POST['email'] != '') && ($_SESSION['ref'] == ''))
{
	// Nn ho nessun refer selezionato, cerco se è già presente nella lista tracker
	// In quel caso il refer è la newsletter
	$nl_ut = $db->query("SELECT * FROM ".NL_UTENTI." WHERE email LIKE '".$_POST['email']."' ",true);
	if ($nl_ut['id'] != '')
	{
		// Verifico se è presente nel tracking
		$nl_track = $db->query("SELECT * FROM ".NL_TRACK." WHERE idUtente = ".(int)$nl_ut['id'],true);
		if ($nl_track['id'] != '')
			$_SESSION['ref'] = 'nl_view';
		else
			$_SESSION['ref'] = 'old_user';
	}
}
if ($_POST['password'] != '')
{
	$info = $masterLogin->createUser($_POST['email'],$_POST['password'],false);
	if ($info === true)
	{
		// Devo scoprire quale è l'ultimo server 'utile'
		redirect('/');
	}
	else	$smarty->assign('error',$info);
}
if ($_REQUEST['signed_request'] != '')
{
	$response = parse_signed_request($_REQUEST['signed_request'], FACEBOOK_SECRET);
	if ($response != '')
	{
		$reg = $response['registration'];
		$fb_user_id = $response['user_id'];
		printr($reg,'reg data');
		printr($fb_user_id,'user id su fb');
		exit;
	}
}

$regField = array();
$regField[]['name'] = 'name';
$regField[]['name'] = 'email';
$regField[]['name'] = 'password';
/*
$serv = array();
$serv['name'] = 'server';
$serv['description'] = 'Server';
$serv['type'] = 'select';
$servers = array();
$servers['s1'] = 'Server 1';
$servers['s2'] = 'Server 2';
$servers['s3'] = 'Server 3';
$serv['options'] = json_encode($servers);

$regField[] = $serv;
*/
$fbReg = "https://www.facebook.com/plugins/registration?client_id=528609717164922&redirect_uri=";
$fbReg .= urlencode("http://test.osilion.com/register.html");
$fbReg .= "&fields=".str_replace("\"","'",json_encode($regField));
// [{'name':'name'},{'name':'email'},{'name':'password'},
// {'name':'server','description':'Server','type':'select','options':{'s1':'s1 - Server Ufficiale','a1':'s2 - Server velocità 10x'}}]

$smarty->assign('fbReg',$fbReg);
// Mostro la pagina di presentazione
$smarty->display("register.tpl");
?>
