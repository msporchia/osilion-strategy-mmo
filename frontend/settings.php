<?php				
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

head();

if (!$masterLogin->isLogged()) redirect("/login.html");

// newsletter
if ($_GET['mode'] == 'validate')
{
	$valid = substr(md5($masterLogin->user['email']),0,8);
	if ($valid == $_POST['code'])
	{
		// Ok tutto validato
		$db->query("UPDATE ".PLAYERS." SET validato = 1 WHERE id =".(int)$masterLogin->user['id']);
		$smarty->assign('errore','Account validato, grazie per aver verificato la tua e-mail');
    $masterLogin->user['validato'] = 1;
    $smarty->assign('user',$masterLogin->user);
	}
	else
	{
		// Non validato :(
		$smarty->assign('errore','Codice non valido, verifica di aver copiato correttamente il codice');
	}
}

if ($_GET['mode'] == 'rimanda')
{
	$valid = substr(md5($masterLogin->user['email']),0,8);

	$utente = $masterLogin->user;
	$utente['id'] = $masterLogin->user['id'];
	$utente['code'] = $valid;

	include('include/mailer.php');
	$mailer = new Mailer();
	$mSmarty = $mailer->getSmarty();
	$mSmarty->assign('user',$utente);
	$mSmarty->assign('rimanda',true);
	$testo = $mSmarty->fetch('mail.tpl');
	$mailer->invia(array('noreply@osilion.com' => 'Osilion - NoReply'),$masterLogin->user['email'],'Osilion - Reinvio Codice',$testo);
	$smarty->assign('errore','E-Mail inviata a '.$masterLogin->user['email'].', se l\'indirizzo fosse errato modificalo tramite il campo sotto');
}

if (isset($_POST['Salva']))
{
  // Verifico se l'e-mail è cambiata
  $error = '';
  $info = '';
  if (($_POST['email'] != '') && ($_POST['email'] != $masterLogin->user['email']))
  {
    // Verifico se la nuova e-mail è valida
		if (!filter_var($_POST['email'],FILTER_VALIDATE_EMAIL))
			$error = 'Inserisci un indirizzo e-mail ('.$_POST['email'].') valido';

    // Verifico che non esista già un accuont con questa e-mail
    if ($error == '')
    {
      $altro = $db->query("SELECT * FROM ".PLAYERS." WHERE email LIKE '".$_POST['email']."' ",true);
      if ($altro['id'] != '')
        $error = 'Esiste gi&agrave; un account con questa e-mail!';
    }
    
    // Verifico se è già stata convalidata
    if ($error == '')
    {
      if ($masterLogin->user['validato'] == 0)
      {
        $db->query("UPDATE ".PLAYERS." SET email = '".$_POST['email']."' WHERE id = ".(int)$masterLogin->user['id']." ");
        // In questo caso cambio direttamente la mail
        $info = 'La tua e-mail &egrave; stata cambiata, ti &egrave; stato inoltre inviato nuovamente il codice di attivazione<br>Attenzione: il tuo login &egrave; cambiato, usa la nuova e-mail per effettuare il login';
        $masterLogin->user['email'] = $_POST['email'];
        $smarty->assign('user',$masterLogin->user);
      }
      else
      {
        // Inserisco in memoria il nuovo indirizzo
        $db->query("UPDATE ".PLAYERS." SET new_email = '".$_POST['email']."' WHERE id = ".(int)$masterLogin->user['id']);

        // Invio un e-mail al vecchio indirizzo
        $valid = substr(md5($masterLogin->user['email']),0,8);

        $utente = $masterLogin->user;
        $utente['code'] = $valid;
        
        include('include/mailer.php');
        $mailer = new Mailer();
        $mSmarty = $mailer->getSmarty();
        $mSmarty->assign('user',$utente);
        $mSmarty->assign('cambioEmail',true);
        $testo = $mSmarty->fetch('mail.tpl');
        $mailer->invia(array('noreply@osilion.com' => 'Osilion - NoReply'),$masterLogin->user['email'],'Osilion - Cambio E-Mail',$testo);
        
        // In questo caso devo mandare una mail al vecchio indirizzo di conferma
        $info = 'Ti &egrave; stata mandata un e-mail al tuo vecchio indirizzo ('.$masterLogin->user['email'].').';
        $info .= '<br>Per la tua sicurezza ti chiediamo di confermare il cambio e-mail tramite il codice che hai ricevuto';
        $info .= '<br>Una volta premuto sul link e confermata la tua identit&agrave; il cambio e-mail avr&agrave; effetto';
      }
      
    }

  }
  // Verifico se mi ha passato 1 nuova password
  if (isset($_POST['newPass']))
  {
    if (md5($_POST['newPass']) == $masterLogin->user['password'])
    {
      if ($error == '') $error = 'La tua nuova password coincide con la vecchia!';
      else $error .= '<br>La tua nuova password coincide con la vecchia!';
    }
    elseif ($_POST['newPass'] != $_POST['re_newPass'])
    {
      if ($error == '') $error = 'La password che hai \'ri-scritto\' non coincide con la tua nuova password';
      else $error .= '<br>La password che hai \'ri-scritto\' non coincide con la tua nuova password';     
    }
    elseif (md5($_POST['old_pass']) != $masterLogin->user['password'])
    {
      if ($error == '') $error = 'La tua vecchia password non &egrave; corretta!';
      else $error .= '<br>La tua vecchia password non &egrave; corretta!';       
    }
    elseif (strlen($_POST['newPass']) < 5)
    {
      if ($error == '') $error = 'La password deve essere di almeno 5 caratteri';
      else $error .= '<br>La password deve essere di almeno 5 caratteri';            
    }
    else
    {
      $db->query("UPDATE ".PLAYERS." SET password = '".md5($_POST['newPass'])."' WHERE id = ".(int)$masterLogin->user['id']);
      // Devo sistemare i cookie dato che ho cambiato la password
      $_SESSION['password'] = md5(md5($_POST['newPass']).PASSCRIPT);
      setcookie('password',md5(md5($_POST['newPass']).PASSCRIPT), time()+31536000,'/',$_SERVER['HTTP_HOST']);
      if ($info == '') $info = 'Password modificata con successo';
      else $info .= '<br>Password modificata con successo';
    }
  }
  
  // Verifico se è cambiato qualcosa nei settaggi newsletter
  $us = $masterLogin->user;
  if (($_POST['nl_info'] != $us['nl_info']) || ($_POST['nl_server'] != $us['nl_server']))
  {
    $db->query("UPDATE ".PLAYERS." SET nl_info = ".(int)$_POST['nl_info'].", nl_server = ".(int)$_POST['nl_server']." WHERE id = ".(int)$us['id']);
    if ($info == '') $info = 'Settaggi newsletter modificati con successo';
    else $info .= '<br>Settaggi newsletter modificati con successo';
    
    $masterLogin->user['nl_info'] = $_POST['nl_info'];
    $masterLogin->user['nl_server'] = $_POST['nl_server'];
    $smarty->assign('user',$masterLogin->user);    
  }
  if ($error != '') $smarty->assign('errore',$error);
  if ($info != '') $smarty->assign('info',$info);
}

// Mostro la pagina di presentazione
$smarty->display("settings.tpl");
?>
