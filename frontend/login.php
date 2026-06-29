<?php				
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');



if ($_POST['mode'] != '')
   $_GET['mode'] = $_POST['mode'];
if ($_GET['mode'] == '')
   $_GET['mode'] = 'login';

if ($_GET['mode'] == 'validate')
{
	$user = $db->query("SELECT * FROM ".PLAYERS." WHERE id = ".(int)$_GET['idUtente'],true);
	$valid = substr(md5($user['email']),0,8);
	if ($valid == $_GET['code'])
	{
		// Ok tutto validato
		$db->query("UPDATE ".PLAYERS." SET validato = 1 WHERE id =".(int)$_GET['idUtente']);
		$smarty->assign('info','Account validato, grazie per aver verificato la tua e-mail');
	}
	else
	{
		// Non validato :(
		$smarty->assign('errore','Codice o username non valido, verifica di aver copiato correttamente il link');
	}
}

// Cambio e-mail
if ($_GET['mode'] == 'changeEmail')
{
  $error = '';
  
  if (!isSetID($_GET['idUtente'])) $error = 'ID Utente non presente, verifica di aver copiato correttamente il link';
  if (($error == '') && (!isSetID($_GET['code']))) $error = 'Codice non presente, verifica di aver copiato correttamente il link';
  if ($error == '')
  {
    // Verifico che esista l'utente di cui stiamo parlando
    $play = $db->query("SELECT * FROM ".PLAYERS." WHERE id = ".(int)$_GET['idUtente'],true);
    if ($play['id'] == '') $error = 'ID Utente non valido, verifica di aver copiato correttamente il link';
    
    // Verifico se il codice è corretto
    $code = substr(md5($play['email']),0,8);
    if (($error == '') && ($code != $_GET['code'])) $error = 'Codice non valido, verifica di aver copiato correttamente il link';
    if (($error == '') && ($play['new_email'] == '')) $error = 'Hai gi&agrave; eseguito il cambio di e-mail';
    if ($error == '')
    {
      // Verifico se posso cambiare l'e-mail.. magari qualcuno nel mentre ha già occupato quella mail
      $altro = $db->query("SELECT * FROM ".PLAYERS." WHERE email LIKE '".$play['new_email']."' ",true);
      if ($altro['id'] != '')
        $error = 'Esiste gi&agrave; un account con questa e-mail!, Operazione annullata';
    }
    
    if ($error == '')
    {
      // Se è tutto ok, effettuo il cambio di e-mail, segno che l'e-mail è da convalidare
      $db->query("UPDATE ".PLAYERS." SET email = '".$play['new_email']."', new_email = '', validato = 0 WHERE id = ".(int)$play['id']);
      // Invio l'e-mail al nuovo indirizzo spiegandogli che deve convalidare

      $utente = $play;
      $utente['code'] = substr(md5($play['new_email']),0,8);;
    
      include('include/mailer.php');
      $mailer = new Mailer();
      $mSmarty = $mailer->getSmarty();
      $mSmarty->assign('user',$utente);
      $mSmarty->assign('rimanda',true);
      $testo = $mSmarty->fetch('mail.tpl');
      $mailer->invia(array('noreply@osilion.com' => 'Osilion - NoReply'),$play['new_email'],'Osilion - Convalida nuova e-mail',$testo);
      
      // Segnalo che è andato tutto bene
      $error = 'Cambio e-mail effettuato con successo, ti &agrave; stata inviata un e-mail al nuovo indirizzo ('.$play['new_email'].')';
      $error .= '<br>Convalida la nuova e-mail utilizzando il link al suo interno';
      $error .= '<br><strong>N.B.</strong>: ricordati che da ora dovrai utilizzare questo indirizzo per effettuare il login!';
			$smarty->assign('info',$error);
			$error = '';
    }
  }
  $smarty->assign('errore',$error);
}
if ($_GET['mode'] == 'modificaPass')
{
	// Verifico se utente e confirm code corrispondono
	$user = $db->query("SELECT * FROM ".PLAYERS." WHERE id = ".(int)$_GET['idUser']." && confirm = '".addslashes($_GET['confirm'])."' ",true);
	if ($user['id'] != '')
	{
		if (isset($_POST['newPass']))
		{
			$db->query("UPDATE ".PLAYERS." SET password = '".md5($_POST['newPass'])."', confirm = '' WHERE id = ".(int)$user['id']);
			$smarty->assign('info','Cambio password eseguito con successo');
			$smarty->assign('cambiato',true);
		}
		// Ok, è lui
		$smarty->assign('ruser',$user);
		$smarty->assign('modificaPass',true);
	}
	else
		$smarty->assign('errore','Verifica di aver copiato correttamente il link, che non sia stato modificato o troncato durante la copia, se hai richiesto pi&ugrave; volte di modificare la password rimane valida solo l\'ultima richiesta e solo finche non avrai eseguito il cambio della password, prova a farti rimandare il codice');
}

if ($_GET['mode'] == 'recovery')
{
	if ((isset($_POST['email'])) && ($_POST['email'] != ''))
	{
		// Verifico se esiste un utente con questa mail
		$user = $db->query("SELECT * FROM ".PLAYERS." WHERE email LIKE '".addslashes($_POST['email'])."' ",true);
		if ($user['id'] != '')
		{
			// Genero il confirm code
			$confirm = substr(md5(rand(0,100).'gflagsdhjagk'),0,10);
			$db->query("UPDATE ".PLAYERS." SET confirm = '".addslashes($confirm)."' WHERE id = ".$user['id']);

			// Genero l'e-mail
			$user['confirm'] = $confirm;

			include('include/mailer.php');
			$mailer = new Mailer();
			$smartyInt = $mailer->getSmarty();
			$smartyInt->assign('user',$user);
			$smartyInt->assign('server',SERVERPATH);
			$smartyInt->assign('recovery',true);
			$testo = $smartyInt->fetch('mail.tpl');
			$ret = $mailer->invia(array('noreply@osilion.com' => 'Osilion - NoReply'),$user['email'],'Osilion - Recupero e-mail',$testo);
			$smarty->assign('info','Vi &egrave; stata spedita un e-mail, premi sul link per modificare la tua password');
		}
		else
			$smarty->assign('errore','Nessun account &egrave; stato registrato con questa e-mail : '.$_POST['email']);
	}
	$smarty->assign('recovery',true);
}

if ($_GET['mode'] == 'logout')
{
  $masterLogin->logout();
  $smarty->assign("logout",true);
  $smarty->assign("login",true);
	redirect('/');
	exit;
}
if ($_GET['mode'] == 'login')
{
  if (!($masterLogin->isLogged() || $masterLogin->doLogin()))
  {
    // Se ho inviato l'email, vuol dire che c'è stato 1 errore
    if (isset($_POST['email']))
		{
			$smarty->assign("errore","Username o password errati");
		}
    // Nessun errore, semplicemente ho aperto ora la schermata
    $smarty->assign("login",true);
  }
	else
		redirect("/");
}
head();

// Mostro la pagina di presentazione
$smarty->display("login.tpl");
?>
