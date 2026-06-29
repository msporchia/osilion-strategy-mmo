<?
class MLogin
{
	// TODO: Quando crei l'utente inviare 1 mail
	// TODO: Fare la conferma della ricezione della mail

	var $logged = false;
	var $user = array();
	var $db = '';
	
	function MLogin($dbN = '')
	{
		global $db;
		if ($dbN == '')
			$this->db = $db;
		else
			$this->db = $dbN;
	}

	// Verifica se un utente è loggato, valorizza anche tutti i dati dell'utente
	function isLogged()
	{
		$updateLogin = false;

		// Se non è già loggato.. verifichiamo
		if (!$this->logged)
			$this->logged = $this->checkSession();
		// Se le session son vuote verifico nei cookie
		if (!$this->logged)
		{
			$updateLogin = true;
			$this->logged = $this->checkCookie();
		}
		
		// Se sono loggato, ed evo fare un update
		if (($this->logged) && ($updateLogin))
			$this->db->query("UPDATE ".PLAYERS." SET lastLogin = ".time()." WHERE id = ".(int)$this->user['id']);

		return $this->logged;
	}

	// Crea un utente, dando come input utente e password
	function createUser($email,$password,$doRedirect = true)
	{
		// Verifico che mi abbia mandato dei dati
		$username = trim($username);
		$email = trim($email);

		if (($password == '') || ($email == ''))
			return 'Inserisci username,password ed e-mail';

		// Verifico che i dati vadano bene
		if (!filter_var($email,FILTER_VALIDATE_EMAIL))
			return 'Inserisci un indirizzo e-mail ('.$email.') valido';

		// Verifico che nn esiste già un utente con la stessa e-mail
		$user = $this->db->query("SELECT * FROM ".PLAYERS." WHERE email LIKE '".addslashes($email)."' ",true);
		if ($user['id'] != '')
			return 'Ti sei gi&agrave; registrato con questa e-mail! se non ricordi la password premi su "Password Dimenticata"';

		// Verifico che la password sia almeno di 3 caratteri
		if (strlen($password) < 3)
			return 'La tua password &agrave; troppo corta,inseriscine una di ALMENO 3 caratteri';

		if (strtoupper($password) == strtoupper($username))
			return 'La password non pu&ograve; essere uguale all\'username per una questione di VOSTRA sicurezza';

		// Creo l'utente
		$sql = "INSERT INTO ".PLAYERS." SET password = '".md5($password)."', email = '".$email."', ref = '".$_SESSION['ref']."', register = ".time();
		if ($_POST['nl_abil'] != '')
			$sql .= ", nl_info = 1, nl_server = 1";
		$this->db->query($sql);

		$idUser = $this->db->getLastId(PLAYERS);

		// Invio una mail
		$mailer = new Mailer();
		$sMailer = $mailer->getSmarty();
		$user['password'] = $password;
		$user['email'] = $email;
		$user['id'] = $idUser;
		$user['code'] = substr(md5($user['email']),0,8);
		
		$sMailer->assign('user',$user);
		$sMailer->assign('server',SERVERPATH);
		$sMailer->assign('registrazione',true);
		$testo = $sMailer->fetch('mail.tpl');
		$mailer->invia(array('noreply@osilion.com' => 'Osilion - NoReply'),$user['email'],'Osilion - Registrazione',$testo,'','Osilion.com');
		
		// Effettuo l'auto-login
		$_POST['email'] = $email;
		$_POST['password'] = $password;
		$this->doLogin();
		if ($doRedirect)
		{
			// Devo verificare quale è il server di default
			$serv = $this->db->query("SELECT * FROM ".SERVER." ORDER BY test,public_test,multyaccount,end,def DESC,start DESC LIMIT 0,1",true);
			redirect('/server_'.$serv['num'].'.html');
		}
		
		return true;
	}

	// Controllo se le session sono attive
	// Se ci sono, si copia i dati
	private function checkSession()
	{
		global $db;
		
		// Verifico se c'è qualche dato nelle session
		if (($_SESSION['idPlayer'] != '-1') && ($_SESSION['idPlayer'] != ''))
		{
			// Se c'è 1 dato significativo, verifico che sia veritiero
			$userdata = $this->db->query('SELECT * FROM ' . PLAYERS . ' WHERE id = ' . (int) $_SESSION['idPlayer'],true);
			if ($userdata['id'] != '')
			{
				// Verifico che la password sia corretta
				if (md5($userdata['password'].PASSCRIPT) == $_SESSION['password'])
				{
					// Copio i dati dell'utente
					$this->user = $userdata;
					return true;
				}
				else
					return false;
			}
		}
		else
			return false;
	}

	// Controllo se ci sono i dati nei cookie
	private function checkCookie()
	{
		global $db;

		// Verifico se c'è qualche dato nei cookie
		if (($_COOKIE['idPlayer'] != '-1') && ($_COOKIE['idPlayer'] != ''))
		{
			// Se c'è 1 dato significativo, verifico che sia veritiero
			$userdata = $this->db->query('SELECT * FROM ' . PLAYERS . ' WHERE id = ' . (int) $_COOKIE['idPlayer'],true);
			if ($userdata['id'] != '')
			{
				// Verifico che la password sia corretta
				if (md5($userdata['password'].PASSCRIPT) == $_COOKIE['password'])
				{
					// Se è così.. rinnovo i cookie
					setcookie('idPlayer',$userdata['id'], time()+31536000,'/',$_SERVER['HTTP_HOST']);
					setcookie('password',md5($userdata['password'].PASSCRIPT), time()+31536000,'/',$_SERVER['HTTP_HOST']);
					// Aggiorno i dati dell'utente
					$this->user = $userdata;
					// Inserisco i dati nelle session così evito i cookie
					$_SESSION['idPlayer'] = $userdata['id'];
					$_SESSION['password'] = md5($userdata['password'].PASSCRIPT);
					return true;
				}
				else
					return false;
			}
		}
		else
			return false;
	}

	function forceLogin($idUser)
	{
		$userdata = $this->db->query("SELECT * FROM ".PLAYERS." WHERE id = ".(int)$idUser,true);
			
		// Inserisco i dati nelle session
		$_SESSION['idPlayer'] = $userdata['id'];
		$_SESSION['password'] = md5($userdata['password'].PASSCRIPT);
		// Aggiorno i dati dell'utente
		$this->user = $userdata;
		// Segno che è loggato
		$this->logged = true;

		// Aggiorno l'ultimo login
		$this->db->query("UPDATE ".PLAYERS." SET lastLogin = ".time()." WHERE id = ".(int)$userdata['id']);
		return true;
	}
	
	// Effettuo il login
	function doLogin()
	{
		global $db;
		if (($_POST['email'] != '') && ($_POST['password'] != ''))
		{
			// Ottengo i dati per l'username desiderato
			$userdata = $this->db->query("SELECT * FROM ".PLAYERS." WHERE email LIKE '".addslashes($_POST['email'])."'",true);
			if (($userdata['id'] != '') && ($userdata['password'] == md5($_POST['password'])))
			{
				// Se il login è avvenuto con successo..
				// Inserisco i dati nei cookie
				if ($_POST['remember'] != '')
				{
					setcookie('idPlayer',$userdata['id'], time()+31536000,'/',$_SERVER['HTTP_HOST']);
					setcookie('password',md5($userdata['password'].PASSCRIPT), time()+31536000,'/',$_SERVER['HTTP_HOST']);					
				}
				// Inserisco i dati nelle session
				$_SESSION['idPlayer'] = $userdata['id'];
				$_SESSION['password'] = md5($userdata['password'].PASSCRIPT);
				// Aggiorno i dati dell'utente
				$this->user = $userdata;
				// Segno che è loggato
				$this->logged = true;

				// Aggiorno l'ultimo login
				$this->db->query("UPDATE ".PLAYERS." SET lastLogin = ".time()." WHERE id = ".(int)$userdata['id']);
				return true;
			}
			else
			{
				$this->logged = false;
				return false;
			}
		}
		else
		{
			$this->logged = false;
			return false;
		}
	}
	function logout()
	{
		$this->logged = false;
		setcookie('idPlayer',false,0,'/',$_SERVER['HTTP_HOST']);
		setcookie('password',false,0,'/',$_SERVER['HTTP_HOST']);
		$_SESSION['idPlayer'] = '';
		$_SESSION['password'] = '';
		$this->data = array();
	}
}
?>
