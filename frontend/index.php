<?php				
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');



if ($_POST['mode'] != '')
   $_GET['mode'] = $_POST['mode'];
if ($_GET['mode'] == '')
   $_GET['mode'] = 'home';

head();
if ($_GET['mode'] == 'home')
{
  $smarty->assign('home',true);
}
if ($_GET['mode'] == 'regServ')
{
  if (!$masterLogin->isLogged())
    redirect("/");
    
  $ser = $db->query("SELECT * FROM ".SERVER." WHERE num = '".$_GET['num']."' ",true);
  if ($ser['id'] == '')
    redirect('/');
  if (!canView($masterLogin->user,$ser))
    redirect('/');
    
  // Verifico se mi ha passato l'username che vuole..
  if (isSetID($_POST['username']))
  {
    $dbs = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$ser['num'], false);
    
    $username = trim($_POST['username']);
		
    // Verifico che nn esiste già un utente con lo stesso MasterId
		$user = $dbs->query("SELECT * FROM ".USERS." WHERE idPlayer = ".(int)$masterLogin->user['id'],true);
		if (($user['id'] != '') && ($ser['multyaccount'] == 0) && ($ser['test'] == 0))
			$error = 'Hai gi&agrave; un account su questo server';
    
    // Verifico se è possibile iscriverlo a questo server..
    if (($error == '') && (!preg_match('/^[a-z\d_]{3,15}$/i', $username)))
			$error = 'L\'username non pu&ograve; contenere spazi o caratteri speciali, solo lettere non accentate, numeri o "_", deve essere lungo almeno 3 caratteri, massimo 15';

		// Verifico che nn esiste già un utente con lo stesso nome
		$user = $dbs->query("SELECT * FROM ".USERS." WHERE username LIKE '".addslashes($username)."' ",true);
		if ((($error == '') && $user['id'] != ''))
			$error = 'Esiste gi&agrave; un account con la stessa e-mail, scegline un altro';

		// Creo l'utente
    if ($error == '')
    {
      // Eseguo il login!
      $_SESSION[$ser['num']]['username'] = $username;
      $_SESSION[$ser['num']]['action'] = 'register';
      redirect('http://'.$ser['num'].'.osilion.com/');
			
			// Verifico se per caso devo aggiornare le stats_banner
			$ban = $db->query("SELECT id FROM stats_banner WHERE sid = '".addslashes(session_id()).'"');
			if ($ban['id'] != '')
				$db->query("UPDATE stats_banner SET action = 'R' WHERE sid = '".addslashes(session_id()).'"');
    }
    else
    {
      $smarty->assign('errore',$error);
      $_GET['mode'] = 'serv';
    }
  }
  else
  {
    $_GET['mode'] = 'serv';
  }
}

if ($_GET['mode'] == 'loginServ')
{
  if (!$masterLogin->isLogged())
    redirect("/");

  // Estraggo i dettagli del server che mi ha passato
  $ser = $db->query("SELECT * FROM ".SERVER." WHERE num = '".$_GET['num']."' ",true);
  if ($ser['id'] == '')
    redirect('/');
  if (!canView($masterLogin->user,$ser))
    redirect('/');
    
  // Verifico se mi ha già passato l'id o devo estrarlo
  if (!isSetID($_GET['idUser']))
  {
    // Allora lo ottengo
    if ($_POST['username'] != '')
    {
      // Mi ha passato l'username, estraggo l'id dato l'username..
      $dbs = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$ser['num'], false);
      $user = $dbs->query("SELECT * FROM ".USERS." WHERE username LIKE '".$_POST['username']."' ",true);
      $_GET['idUser'] = $user['id'];
      // Segno che serve mi ha chiesto in get, così da nn far confusione
      $_GET['serv'] = $ser['num'];
    }
		else
		{
			// Se non mi specifica nulla, scelgo il primo account che mi capita
			$dbs = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$ser['num'], false);
      $user = $dbs->query("SELECT * FROM ".USERS." WHERE idPlayer =  ".(int)$masterLogin->user['id'].' ORDER BY lastLogin DESC',true);
      $_GET['idUser'] = $user['id'];
      // Segno che serve mi ha chiesto in get, così da nn far confusione
      $_GET['serv'] = $ser['num'];
		}
  }
    
  if (isSetID($_GET['idUser']))
  {

    // Eseguo il login!
    $_SESSION[$ser['num']]['idUser'] = $_GET['idUser'];
    $_SESSION[$ser['num']]['action'] = 'login';
    redirect('http://'.$ser['num'].'.osilion.com/');
  }
  else
  {
    $_GET['mode'] = 'serv';
  }
}
if ($_GET['mode'] == 'delSitter')
{
  if (!$masterLogin->isLogged())
    redirect("/");

  // Estraggo i dettagli del server che mi ha passato
  $ser = $db->query("SELECT * FROM ".SERVER." WHERE num = '".$_GET['num']."' ",true);
  if ($ser['id'] == '')
    redirect('/');
  if (!canView($masterLogin->user,$ser))
    redirect('/');
  
  $error = '';
    
  // Verifico se mi ha già passato l'username
  if (isSetID($_GET['id']))
  {
    $dbs = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$ser['num'], false);
    // Verifico che non sia già sitter.. nn si sa mai
    $sitt = $dbs->query("SELECT * FROM ".SITTER." WHERE id = ".(int)$_GET['id']." ",true);
    if ($sitt['id'] == '')
      $error = 'Hai gi&agrave; eliminato questo sitter.';
    if ($error == '')
    {
      // Verifico se posso togliere questo sitter..
      $ut = $dbs->query("SELECT * FROM ".USERS." WHERE id = ".(int)$sitt['idUser'],true);
      if (($ut['idPlayer'] != $masterLogin->user['id']) && ($sitt['idPlayer'] != $masterLogin->user['id']))
        $error = 'Non hai i permessi per eliminare questo sitter.';
    }
    if ($error == '')
    {
      // Elimino il sitting
      $dbs->query("DELETE FROM ".SITTER." WHERE id = ".(int)$sitt['id']);
      $error = 'Sitter eliminato con successo.';
    }
  }
  else
    $error = 'Link non valido';
  
  if ($error != '')
    $smarty->assign('errore',$error);
    
  $_GET['mode'] = 'serv';
}
if ($_GET['mode'] == 'acceptSitter')
{
  if (!$masterLogin->isLogged())
    redirect("/");

  // Estraggo i dettagli del server che mi ha passato
  $ser = $db->query("SELECT * FROM ".SERVER." WHERE num = '".$_GET['num']."' ",true);
  if ($ser['id'] == '')
    redirect('/');
  if (!canView($masterLogin->user,$ser))
    redirect('/');
  
  $error = '';
    
  // Verifico se mi ha già passato l'username
  if (isSetID($_GET['id']))
  {
    $dbs = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$ser['num'], false);
    // Verifico che non sia già sitter.. nn si sa mai
    $sitt = $dbs->query("SELECT * FROM ".SITTER." WHERE id = ".(int)$_GET['id']." ",true);
    if ($sitt['id'] == '')
      $error = 'La richiesta &egrave; stata annullata.';
    if (($error == '') && ($sitt['idPlayer'] != $masterLogin->user['id']))
      $error = 'Non hai i permessi per accettare questo sitter.';

    if ($error == '')
    {
      // Conto quanti sono il numero massimo di sitter per ogni account
      $sit = $dbs->query("SELECT COUNT(*) as num FROM ".SITTER." WHERE idPlayer = ".(int)$masterLogin->user['id']." && accettato = 1",true);
      if ($sit['num'] >= MAX_SITTER)
        $error = 'Hai gi&agrave; '.MAX_SITTER.' sitter, togline uno se vuoi aggiungere qualcun\'altro';
    }
    
    if ($error == '')
    {
      // Acetto il sitter
      $dbs->query("UPDATE ".SITTER." SET accettato = 1 WHERE id = ".(int)$sitt['id']);
      $error = 'Sitter accettato con successo.';
    }
  }
  else
    $error = 'Link non valido';
  
  if ($error != '')
    $smarty->assign('errore',$error);
    
  $_GET['mode'] = 'serv';
}
if ($_GET['mode'] == 'addSitter')
{
  if (!$masterLogin->isLogged())
    redirect("/");

  // Estraggo i dettagli del server che mi ha passato
  $ser = $db->query("SELECT * FROM ".SERVER." WHERE num = '".$_GET['num']."' ",true);
  if ($ser['id'] == '')
    redirect('/');
  if (!canView($masterLogin->user,$ser))
    redirect('/');
  
  $error = '';
    
  // Verifico se mi ha già passato l'username
  if (isSetID($_POST['username']))
  {
    $dbs = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$ser['num'], false);
    
    // Verifico che l'account sia suo almeno..
    $ut = $dbs->query("SELECT * FROM ".USERS." WHERE id = ".(int)$_GET['idUser']." ",true);
    if ($ut['id'] == '')
      $error = 'Nessun utente selezionato';
    if (($error == '') && ($ut['idPlayer'] != $masterLogin->user['id']))
      $error = 'Non puoi assegnare sitter ad account che non sono tuoi';
      
    // Mi ha passato l'username, estraggo l'id dato l'username..
    $user = $dbs->query("SELECT * FROM ".USERS." WHERE username LIKE '".$_POST['username']."' ",true);
    if (($error == '') && ($user['id'] == ''))
      $error = 'Nessun utente con questo username sul server';
    if (($error == '') && ($user['idPlayer'] == $masterLogin->user['id']))
      $error = 'Non puoi essere sitter di te stesso..';
    if ($error == '')
    {
      // Conto quanti sono il numero massimo di sitter per ogni account
      $sitt = $dbs->query("SELECT COUNT(*) as num FROM ".SITTER." WHERE idUser = ".(int)$ut['id'],true);
      if ($sitt['num'] >= MAX_SITTER)
        $error = 'Hai gi&agrave; '.MAX_SITTER.' sitter per questo account, togline uno se vuoi aggiungere qualcun\'altro';
    }
    if ($error == '')
    {
      // Verifico che non sia già sitter.. nn si sa mai
      $sitt = $dbs->query("SELECT * FROM ".SITTER." WHERE idUser = ".(int)$ut['id']." && idPlayer = ".(int)$user['idPlayer'],true);
      if ($sitt['id'] != '')
        $error = 'Il player '.$user['username'].' &egrave; gi&agrave; tuo sitter.';
    }
    
    if ($error == '')
    {
      // Lo assegno come sitter
      $dbs->query("INSERT INTO ".SITTER." SET idUser = ".(int)$ut['id'].", idPlayer = ".(int)$user['idPlayer']);
      $error = 'La richiesta &egrave; stata inoltrata a '.$user['username'].', appena avr&agrave; confermato potr&agrave; accedere al tuo account';
    }
  }
  else
    $error = 'Inserisci l\'username del player che vuoi che faccia da sitter per il tuo account';
  
  if ($error != '')
    $smarty->assign('errore',$error);
    
  $_GET['mode'] = 'serv';
}
if ($_GET['mode'] == 'serv')
{
	if ($_GET['ref'] != '')
		redirect('registrati_'.$_GET['num'].'.html');
		
  $smarty->assign('lServ',true);

  // Estraggo i dettagli del server che mi ha passato
  $ser = $db->query("SELECT * FROM ".SERVER." WHERE num = '".$_GET['num']."' ",true);
  if ($ser['id'] == '')
    redirect('/');
  if (!canView($masterLogin->user,$ser))
    redirect('/');
  else
  {
    $dbs = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$ser['num'], false);
    if ($ser['test']) $ser['canChoose'] = true;
      
    $users = array();
    $sUser = array();
    $lastLogin = 0;
    $idLastLogin = 0;
    
    if ($masterLogin->isLogged())
      $users = $dbs->getData("SELECT * FROM ".USERS." WHERE idPlayer = ".$masterLogin->user['id'].' ORDER BY lastLogin DESC');
    foreach ((array)$users as $idUt => $user)
    {
      // Verifico se ha un alleanza
      if ($user['idAlleanza'] > 0)
      {
        $ally = $dbs->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$user['idAlleanza'],true);
        $user['alleanza'] = $ally['nome'];
      }
      else
        $user['alleanza'] = 'Nessun Alleanza';
      
      // Verifico se ho dei sitter per questo account
      $sitter = $dbs->getData("SELECT * FROM ".SITTER." WHERE idUser = ".$user['id']);
      foreach ((array)$sitter as $id => $sitt)
      {
        $ut = $dbs->query("SELECT * FROM ".USERS." WHERE idPlayer = ".(int)$sitt['idPlayer'],true);
        $sitter[$id]['username'] = $ut['username'];
      }
      $user['sitter'] = $sitter;
      $user['maxSitter'] = (sizeof($sitter) >= MAX_SITTER);
      
      if ($user['lastLogin'] > $lastLogin) $lastLogin = $user['lastLogin'];

      $users[$idUt] = $user;
    }
    
    // Verifico se sono sitter di qualcuno
    if ($masterLogin->isLogged())
      $sUser = $dbs->getData("SELECT * FROM ".SITTER." WHERE idPlayer = ".$masterLogin->user['id'].' ORDER BY lastLogin DESC');
    foreach ((array)$sUser as $idSUt => $sitt)
    {
      // Estraggo l'utente in questione
      $user = $dbs->query("SELECT * FROM ".USERS." WHERE id = ".(int)$sitt['idUser'],true);
      $user['isSitter'] = true;
      // Verifico se ha un alleanza
      if ($user['idAlleanza'] > 0)
      {
        $ally = $dbs->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$user['idAlleanza'],true);
        $user['alleanza'] = $ally['nome'];
      }
      else
        $user['alleanza'] = 'Nessun Alleanza';
      
      if ($sitt['lastLogin'] > $lastLogin) $lastLogin = $sitt['lastLogin'];
      
      $user['sitt'] = $sitt;
      $users[] = $user;
    }
    
    foreach ($users as $idUt => $ut)
      if ((!$ut['isSitter']) && ($ut['lastLogin'] == $lastLogin))
        $users[$idUt]['show'] = true;
      elseif (($ut['isSitter']) && ($ut['sitt']['lastLogin'] == $lastLogin))
        $users[$idUt]['show'] = true;

    $ser['utenti'] = $users;  
      
    if ($masterLogin->user['admin'] > 0)
    {
      $ser['canChoose'] = true;
      $ser['canRegister'] = true;
    }
    if (($ser['multyaccount'] > 0) || ($ser['test'] > 0))
      $ser['canRegister'] = true;
      
  }
  
  $smarty->assign('ser',$ser);
	$smarty->display("server.tpl");
	exit;
}



// Mostro la pagina di presentazione
$smarty->display("index.tpl");
?>
