<?
class Login
{
	// TODO: Quando crei l'utente inviare 1 mail
	// TODO: Fare la conferma della ricezione della mail

	var $logged = false;
	var $user = array();
	var $data = array();
	var $vill = array();
	var $sessionUpdated = false;

	// Verifica se un utente � loggato, valorizza anche tutti i dati dell'utente
	function isLogged()
	{
		global $smarty;
		global $db;
		global $mLogin;

		$updateLogin = false;
		
		// Verifico se � loggato con il master login
		if (!$mLogin->isLogged())
			return false;
		
		// Verifico se devo fare qualche operazione su questo server
		if ($_SESSION[SERVERNAME]['action'] == 'login')
		{
			$updateLogin = true;
			$_SESSION[SERVERNAME]['action'] = '';
			$this->changeUser($_SESSION[SERVERNAME]['idUser']);
		}
		elseif ($_SESSION[SERVERNAME]['action'] == 'register')
		{
			$updateLogin = true;
			$_SESSION[SERVERNAME]['action'] = '';
			$info = $this->createUser($_SESSION[SERVERNAME]['username']);
			if ($info != '')
			{
				$_SESSION[SERVERNAME]['error'] = $info;
				return false;
			}
		}
		
		if ((SERVER_START > time()) && ($mLogin->user['admin'] <= 0))
			return false;


		// Se non � gi� loggato.. verifichiamo
		if (!$this->logged)
			$this->logged = $this->checkSession();
		// Se le session son vuote verifico nei cookie
		if (!$this->logged)
		{
			$updateLogin = true;
			$this->logged = $this->checkCookie();
		}

		// Controllo il villaggio in cui � in questo momento
		// Se non ha selezionato nessun villaggio ne seleziono 1 io di default
		if ($this->logged)
		{
			if ($this->user['lastLogin'] <= 0)
				$_SESSION[SERVERNAME]['firstLogin'] = true;
			else
				$_SESSION[SERVERNAME]['firstLogin'] = false;
			
				
			$this->selectVillage();
			// Aggiorno l'ultimo login
			if ($updateLogin)
			{
				$ip = getIp();
				$time = time();
				$lInfo = '';
				
				// Verifico se sono sitter
				if ($_SESSION[SERVERNAME]['sitter'])
				{
					// Aggiorno il login del sitter
					$db->query("UPDATE ".SITTER." SET lastLogin = ".$time.", lastIp = '".$ip."' WHERE id = ".(int)$_SESSION[SERVERNAME]['sitter_id']);
					$lInfo = 'S';
				}
				else
				{
					// Verifico se son admin
					if ($mLogin->user['admin'] > 0)
					{
						// S�..sono admin, ma questo � il mio acco o sto usando un altro?
						if ($mLogin->user['id'] == $this->user['idPlayer'])
							$db->query("UPDATE ".USERS." SET lastLogin = ".$time.", lastIp = '".$ip."' WHERE id = ".(int)$this->user['id']);
						else
							$lInfo = 'A';
					}
					else
					{
						// Utente normale che accede al suo normalissimo account
						$db->query("UPDATE ".USERS." SET lastLogin = ".$time.", lastIp = '".$ip."' WHERE id = ".(int)$this->user['id']);
					}
				}
				if (!SERVER_TEST) $db->query("INSERT INTO ".LOG_LOGIN." SET time = ".$time.",ip = '".$ip."', idUser = ".$this->user['id'].", idPlayer = ".$mLogin->user['id'].", info = '".$lInfo."' ");
			}
		}
		$this->updateSession();

		$smarty->assign("logged",$this->logged);
		return $this->logged;
	}
	
  function isAdmin()
  {
    if (SERVER_TEST)
      return true;  

    global $mLogin;
    if ($mLogin->user['admin'] > 0)
      return true;
    return false;
  }
  
	function forceLogin($idUser)
	{
		global $mLogin;
    
		$this->isLogged = true;
		$this->changeUser($idUser);
    $this->user = $this->getUserdata($idUser);
		$this->updateSession();
		$mLogin->forceLogin($this->user['idPlayer']);
	}
	
	function updateSession()
	{
		global $db;
		global $mLogin;
		global $memcache;
		
		
		if (!$this->logged)	return;
		
		$mUser = $mLogin->user;
		
		if ($this->sessionUpdated) return;
		$this->sessionUpdated = true;
		
		// Aggiorno le informazioni sulle session
		$sess = $db->query("SELECT idUser FROM ".SESSION." WHERE idUser = ".(int)$this->user['id']." LIMIT 0,1",true);
		if ($sess['idUser'] != '')
			$db->query("UPDATE ".SESSION." SET time = ".time()." WHERE idUser = ".(int)$this->user['id']);
		else
		{
		  $ip = getIp();
			// Se non esiste la devo creare, cerco il log dell'ultimo login
			$log = $db->query("SELECT id FROM ".LOG_LOGIN." WHERE idUser = ".(int)$this->user['id']." && idPlayer = ".(int)$mUser['id']." && ip = '".$ip."' ORDER BY id DESC LIMIT 0,1",true);
      if (!isSetID($log['id']))
      {
        logga('updateSession - not valid log_login');
      }
			$db->query("INSERT INTO ".SESSION." SET time = ".time().", idUser = ".(int)$this->user['id'].", idLog = ".(int)$log['id']);
		}
		
		// Verifico gli utenti online ogni 60 secondi, serve solo per pulire ed evitare che la tabella diventi enorme
		// rallentando quindi ogni cosa
		if ($memcache->get(SERVERNAME.':bot:lastCheckSession') < (time()-SESSION_TIME))
		{
			$memcache->set(SERVERNAME.':bot:lastCheckSession',time(), false, 0);
			// Estraggo le session in 'scadenza'
			$scad = $db->getData("SELECT * FROM ".SESSION." WHERE time < ".(time()-SESSION_TIME));
			foreach ((array)$scad as $sca)
				$db->query("UPDATE ".LOG_LOGIN." SET end = ".(int)$sca['time']." WHERE id = ".(int)$sca['idLog']);
			
			// Pulisco la cache delle session che � pi� di 1 minuto che non vengono aggiornate
			$db->query("DELETE FROM ".SESSION." WHERE time < ".(time()-SESSION_TIME));
		}
	}
	
	// Controllo se le session sono attive
	// Se ci sono, si copia i dati
	private function checkSession()
	{
		// Verifico se c'� qualche dato nelle session
		if (isSetID($_SESSION[SERVERNAME]['idUser']))
		{
			// Se c'� 1 dato significativo, verifico che sia veritiero
      $userdata = $this->getUserdata((int) $_SESSION[SERVERNAME]['idUser']);
			if ($this->checkUser($userdata))
			{
				// Copio i dati dell'utente
				$this->user = $userdata;
				return true;
			}
			else
				return false;
		}
		else
			return false;
	}

	// Controllo se ci sono i dati nei cookie
	private function checkCookie()
	{
		// Verifico se c'� qualche dato nei cookie
		if (isSetID($_COOKIE[SERVERNAME.'_idUser']))
		{
			// Se c'� 1 dato significativo, verifico che sia veritiero
			$userdata = $this->getUserdata((int) $_COOKIE[SERVERNAME.'_idUser']);
			if ($this->checkUser($userdata))
			{
				// Copio i dati dell'utente
				$this->user = $userdata;
				$_SESSION[SERVERNAME]['idUser'] = $userdata['id'];
				setcookie(SERVERNAME.'_idUser',$userdata['id'], time()+31536000,'/',$_SERVER['HTTP_HOST']);
				return true;
			}
			else
				return false;
		}
		else
			return false;
	}
	
	// Aggiorno i dati dell'utente
	function updateLogin()
	{
		$this->logged = false;
		$this->isLogged();
	}

	// Crea un utente, dando come input utente e password
	function createUser($username)
	{

		global $db;
		global $mLogin;
		global $resourcesManager;

		// Verifico che mi abbia mandato dei dati
		$username = trim($username);
		$idPlayer = $mLogin->user['id'];
		
		// Verifico che username e password vadano bene
		if (!preg_match('/^[a-z\d_]{3,15}$/i', $username))
			return utf8_encode('L\'username non pu� contenere spazi o caratteri speciali, solo lettere non accentate, numeri o "_", deve essere lungo almeno 3 caratteri, massimo 15');

		// Verifico che nn esiste gi� un utente con lo stesso nome
		$user = $db->query("SELECT * FROM ".USERS." WHERE username LIKE '".addslashes($username)."' ",true);
		if ($user['id'] != '')
			return utf8_encode('Esiste gi� un account con lo stesso username, scegline un altro');

		// Verifico che nn esiste gi� un utente con lo stesso MasterId
		$user = $db->query("SELECT * FROM ".USERS." WHERE idPlayer = ".(int)$idPlayer,true);
		if (($user['id'] != '') && (!SERVER_MULTY) && (!SERVER_TEST) && ($mLogin->user['admin'] <= 0))
			return utf8_encode('Hai gi� un account su questo server');

		// Creo l'utente
		$db->query("INSERT INTO ".USERS." SET username = '".$username."', idPlayer = '".(int)$idPlayer."' , quest = 1");

		$idUser = $db->getLastId(USERS);
		if (SERVER_START < time())
		{
			$coord = $this->generaCoordinate();
			$x = $coord['x'];
			$y = $coord['y'];

			if (($x < 0) || ($y < 0))
			{
				logga("Erorre nella registrazione! ho dovuto fare un nuovo tentativo!!");
				// Provo a rigenerare con un nuovo fattore di riempimento
				$newFatt = FATT_RIEMPIMENTO+0.3;
				$coord = $this->generaCoordinate($newFatt);
				$x = $coord['x'];
				$y = $coord['y'];
			}

			if (($x < 0) || ($y < 0))
			{
				logga("Erorre nella registrazione! non � stato possibile trovare delle coordinate adeguate! - ".addslashes($username)." - ".$email);
				return utf8_encode('Si � verificato un problema nella registrazione, riprova, se il problema persiste contatta gli amministratori');
			}

			// Creo il villaggio
			$idVill = $this->createVillage($idUser,$username,$x,$y);
		}
		
		$this->changeUser($idUser);
		
		// Ricalcolo la classifica
		global $memcache;
		$memcache->set(SERVERNAME.':bot:last_'.CLASS_USER,0, false, 0);
		$memcache->set(SERVERNAME.':bot:last_'.CLASS_VILL,0, false, 0);
		$memcache->set(SERVERNAME.':bot:last_'.CLASS_RICERCHE,0, false, 0);
		$memcache->set(SERVERNAME.':bot:last_'.CLASS_ESERCITO,0, false, 0);
		$memcache->set(SERVERNAME.':bot:last_'.CLASS_ATT,0, false, 0);
		$memcache->set(SERVERNAME.':bot:last_'.CLASS_DIF,0, false, 0);
		
		return '';
	}

	// Setto i cookie/session per cambiare utente
	private function changeUser($idUser)
	{
		$this->logged = false;
		$_SESSION[SERVERNAME]['idUser'] = $idUser;
		setcookie(SERVERNAME.'_idUser',$idUser, time()+31536000,'/',$_SERVER['HTTP_HOST']);
	}

	// Verifico se l'utente corrente va bene per questo masterUser
	private function checkUser($user)
	{
		global $mLogin;
		global $db;
		
		// Segno che nn sono sitter, se poi lo sono cambier� idea :D
		$_SESSION[SERVERNAME]['sitter'] = false;
		$_SESSION[SERVERNAME]['sitter_username'] = '';
		
		// Se nn ho trovato l'utente.. beh � ovvio che nn va bene
		if ($user['id'] == '')
			return false;
		
		// Se � un server di test, solo i tester e gli admin possono accedere
		if ((SERVER_TEST) && ($mLogin->user['tester'] <= 0) && ($mLogin->user['admin'] <= 0))
			return false;
		
		// Se � il suo account.. beh suppongo vada bene no?
		if ($user['idPlayer'] == $mLogin->user['id'])
			return true;
		
		// Non � il suo acco, ma sono admin, ovviamente.. va bene
		if ($mLogin->user['admin'] > 0)
			return true;
		
		// Sono tester,ed � un server di test, direi che va tutto bene
		if (($mLogin->user['tester'] > 0) && (SERVER_TEST))
			return true;
			 
		// Non � il mio acco, nn sono admin, nn � un server di test..
		// Sono sitter per caso?
		$sitt = $db->query("SELECT * FROM ".SITTER." WHERE idUser = ".(int)$user['id']." && idPlayer = ".(int)$mLogin->user['id'],true);
		if ($sitt['id'] != '')
		{
			$_SESSION[SERVERNAME]['sitter'] = true;
			$_SESSION[SERVERNAME]['sitter_perm'] = $sitt['permessi'];
			$_SESSION[SERVERNAME]['sitter_id'] = $sitt['id'];
			return true;
		}
		
		// Evidentemente ho cercato di barare.. cattivo cattivo
		return false;
	}
	
	function getSitterUsername()
	{
		global $db;
		
		if ($_SESSION[SERVERNAME]['sitter_username'] == '')
		{
			$sitt = $db->query("SELECT * FROM ".SITTER." WHERE id = ".$_SESSION[SERVERNAME]['sitter_id'],true);
			$user = $db->query("SELECT username FROM ".USERS." WHERE idPlayer = ".(int)$sitt['idPlayer']." LIMIT 0,1",true);
			return $_SESSION[SERVERNAME]['sitter_username'] = $user['username'];
		}
	  return $_SESSION[SERVERNAME]['sitter_username'];
	}

	// Verifica se � selezionato un villaggio, se non lo � ne seleziona uno lui
	function selectVillage()
	{
		global $db;
		global $resourcesManager;

		if ($_GET['idVillaggio'] != '')
			$_SESSION[SERVERNAME]['idVillaggio'] = $_GET['idVillaggio'];

		$vill = '';
		$this->user['idVillaggio'] = $_SESSION[SERVERNAME]['idVillaggio'];
		// Verifico che se ha selezionato 1 villaggio questo esista
		if ($this->user['idVillaggio'] != '')
		{
			// Verifico che il villaggio sia suo
			$vill = $db->query("SELECT id,idUser,idAlleanza FROM ".VILLAGE." WHERE id = ".(int)$this->user['idVillaggio']." ",true);
			if (($vill['idUser'] == $this->user['id']) || (($vill['idAlleanza'] == $this->user['idAlleanza']) && ($vill['idAlleanza'] > 0)))
			{
				// Me lo segno anche nelle session
				$this->user['idVillaggio'] = $vill['id'];
				$_SESSION[SERVERNAME]['idVillaggio'] = $vill['id'];
				$this->user['villAlleanza'] = ($vill['idAlleanza'] > 0);
			}
			else
			{
				$_SESSION[SERVERNAME]['idVillaggio'] = '';
				$this->user['idVillaggio'] = '';
			}
		}

		// Verifico se ho gi� qualche villaggio selezionato
		if ($this->user['idVillaggio'] == '')
		{
			// Se non ne ho, devo selezionarne uno
			// Scelgo il primo che mi capita nella lista dei villaggi del player
			$vill = $db->query("SELECT id FROM ".VILLAGE." WHERE idUser = ".(int)$this->user['id']." LIMIT 0,1",true);
			// Me lo segno anche nelle session
			$this->user['idVillaggio'] = $vill['id'];
			$_SESSION[SERVERNAME]['idVillaggio'] = $vill['id'];
		}

		// Se non ho villaggi vuol dire che � 1 pre-registrazione o che son rimasto con 0 villi
		// Gli creo il villo
		if ($this->user['idVillaggio'] == '')
		{
			$coord = $this->generaCoordinate();
			$x = $coord['x'];
			$y = $coord['y'];

			if (($x < 0) || ($y < 0))
			{
				logga("Erorre nella registrazione! ho dovuto fare un nuovo tentativo!!");
				// Provo a rigenerare con un nuovo fattore di riempimento
				$newFatt = FATT_RIEMPIMENTO+0.3;
				$coord = $this->generaCoordinate($newFatt);
				$x = $coord['x'];
				$y = $coord['y'];
			}

			if (($x < 0) || ($y < 0))
			{
				logga("Erorre nella registrazione! non � stato possibile trovare delle coordinate adeguate! - ".addslashes($username)." - ".$email);
				return utf8_encode('Si � verificato un problema nella registrazione, riprova, se il problema persiste contatta gli amministratori');
			}

			// Creo il villaggio
			$this->createVillage($this->user['id'],$this->user['username'],$x,$y);
		}
	}
	
	function getUserdata($idUser)
	{
		global $db;

		if (!$this->data[$idUser])
		{
			// Se non c'�, estraggo da db
			$user = $db->query("SELECT * FROM ".USERS." WHERE id = ".(int)$idUser."",true);
			$user['punti'] = sprintf ("%.0f",$user['punti']);
      if ($user['avatar'] == '') $user['avatar'] = 'default';
      else $user['avatar'] = $user['id'];
      $this->data[$idUser] = $user;
			noCache();
		}
		else
			cache();

		return $this->data[$idUser];
	}

	function getUserdataByVill($idVill)
	{
		global $db;

		if (!$this->vill[$idVill])
		{
			// Se non c'�, estraggo da db
			$sql = "SELECT ".USERS.".* FROM  ";
			$sql .= USERS." JOIN ".VILLAGE." ON ".USERS.".id = ".VILLAGE.".idUser ";
			$sql .= " WHERE ".VILLAGE.".id = '".(int)$idVill."'";
			$info = $db->query($sql,true);
			$info['punti'] = sprintf ("%.0f",$info['punti']);
      if ($info['avatar'] == '') $info['avatar'] = 'default';
      else $user['avatar'] = $info['id'];
			$this->vill[$idVill] = $info;
			$this->user[$user['id']] = $this->vill[$idVill];
			noCache();
		}
		else
			cache();
		return $this->vill[$idVill];
	}

	function invalidate($idUser)
	{
		global $db;

		// Ottengo tutti i villaggi dell'utente e ne elimino i dati
		$result = $db->getData("SELECT id FROM ".VILLAGE." WHERE idUser = '".(int)$idUser."' ");
		foreach ((array)$result as $vill)
			$this->destroyVill($vill['id']);

		// Elimino i dati dell'utente
		$this->destroyUser($idUser);
	}

	function invalidateByVill($idVill)
	{
		global $db;

		$idUser = -1;
		// Ottengo tutti i villaggi dell'utente e ne elimino i dati
		$user = $db->query("SELECT idUser FROM ".VILLAGE." WHERE id =".(int)$idVill,true);
		$vills = $db->getData("SELECT id,idUser FROM ".VILLAGE." WHERE idUser = ".(int)$user['id']);
		foreach ((array)$vills as $vill) $this->destroyVill($vill['id']);

		// Elimino i dati dell'utente
		$this->destroyUser($user['id']);
	}

	function logout()
	{
		$this->logged = false;
		setcookie(SEVRERNAME.'_idUser',false,0,'/',$_SERVER['HTTP_HOST']);
		unset($_SESSION[SERVERNAME]);
		$_COOKIE[SERVERNAME.'_idUser'] = '';
		$this->data = array();
		$this->vill = array();
	}

	function destroyUser($idUser)
	{
		unset($this->data[$idUser]);
	}

	function destroyVill($idVill)
	{
		unset($this->vill[$idVill]);
	}

	function generaCoordinate($fattRiempimento = 0,$xCentr = -1, $yCentr = -1)
	{
		global $db;

		if ($fattRiempimento == 0)
			$fattRiempimento = FATT_RIEMPIMENTO;

		// Vedo quanti villaggi ci sono in un dato range
		$x = -1;
		$y = -1;
		$tentativo = 1;
		if ($xCentr < 0)
		{
			$xCentr = MAPPA_DIMX/2;
			$yCentr = MAPPA_DIMY/2;
		}
		$dimQuad = 4;
		while (($x < 0) && ($tentativo < 40))
		{
			$xInf = ($xCentr-$tentativo*$dimQuad);
			$xSup = ($xCentr+$tentativo*$dimQuad);
			$yInf = ($yCentr-$tentativo*$dimQuad);
			$ySup = ($yCentr+$tentativo*$dimQuad);

			$xInfInt = ($xCentr-($tentativo-1)*$dimQuad);
			$xSupInt = ($xCentr+($tentativo-1)*$dimQuad);
			$yInfInt = ($yCentr-($tentativo-1)*$dimQuad);
			$ySupInt = ($yCentr+($tentativo-1)*$dimQuad);

			$sql = " SELECT COUNT(*) as num FROM ".VILLAGE." ";
			$sql .= " WHERE x > ".$xInf." && x < ".$xSup." ";
			$sql .= " && y > ".$yInf." && y < ".$ySup." ";
			$count = $db->query($sql,true);
			$totCelle = ($tentativo*$dimQuad)*($tentativo*$dimQuad);
			if ($count['num'] < $totCelle*$fattRiempimento)
			{
				// Se posso registrarmi ancora..
				$tentPos = 0;
				while (($tentPos < 100) && ($x < 0))
				{
					$tentPos++;
					// Estraggo delle posizioni a caso e vedo se ci entro
					$newX = mt_rand($xInf,$xSup);
					$newY = mt_rand($yInf,$ySup);


					/*
					$newX = mt_rand(-$dimQuad,$dimQuad);
					$newY = mt_rand(-$dimQuad,$dimQuad);
					if ($newX > 0)
						$newX = $xInf + $newX;
					else
						$newX = $xSup + $newX;

					if ($newY > 0)
						$newY = $yInf + $newY;
					else
						$newY = $ySup + $newY;
												 */

					// Vedo se c'� gi� qualcuno in queste coordinate
					if (($newX < $xInfInt) || ($newX > $xSupInt) || ($newY < $yInfInt) || ($newY > $ySupInt))
					{
						$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE x = ".$newX." && y = ".$newY." ",true);
						if (($vill['id'] == '') && ($newX > 0) && ($newX < MAPPA_DIMX) && ($newY > 0) && ($newY < MAPPA_DIMY))
						{
							$x = $newX;
							$y = $newY;
						}
					}

				}
				$tentativo++;
			}
			else
				$tentativo++;
		}

		$coord = array();
		$coord['x'] = $x;
		$coord['y'] = $y;
		return $coord;
	}
	
	function createVillage($idUser,$nomeVill,$x,$y)
	{
		global $db;
		global $resourcesManager;
		
		$sql = "INSERT INTO ".VILLAGE." SET ";
		$sql .= " x = '".(int)$x."' ";
		$sql .= " , y = '".(int)$y."' ";
		$sql .= " , idUser = '".$idUser."' ";
		$sql .= " , nome = '".$nomeVill."' ";
		$sql .= " , popolazione = '".BASE_POPOLAZIONE."'";
		$sql .= " , legno = 250 ";
		$sql .= " , ferro = 250 ";
		$sql .= " , pietra = 250 ";
		$sql .= " , argilla = 250 ";
		$sql .= " , perc_legno = 0.25 ";
		$sql .= " , perc_ferro = 0.25 ";
		$sql .= " , perc_pietra = 0.25 ";
		$sql .= " , perc_argilla = 0.25 ";
		$sql .= " , max_legno = 1000 ";
		$sql .= " , max_ferro = 1000 ";
		$sql .= " , max_pietra = 1000 ";
		$sql .= " , max_argilla = 1000 ";
		$sql .= " , max_popolazione = '".BASE_POPOLAZIONE."'";
		$sql .= " , prod_popolazione = 0.001 ";
		$sql .= " , tipo = '".VILL_FONDATO."' ";
		$sql .= " , tipoFond = '".VILL_FONDATO."' ";
		$sql .= " , idFondatore = '".$idUser."' ";
		$sql .= " , ris_lastUpdate = '".time()."' ";
		$db->query($sql);
		
		// Ottengo l'id del villaggio
		$idVill = $db->getLastId(VILLAGE);
		
		// Ci aggiungo le mura
		$sql = "INSERT INTO ".EDIFICI." SET ";
		$sql .= " idVillaggio = ".(int)$idVill.", idStruttura = 9";
		$sql .= " , status = 100, livello = 1";
		$db->query($sql);
		
		// Una volta creato il villaggio aggiorno la sua produzione
		// In modo da fornirgli la capienza minima e la produzione minima
		$resourcesManager->updateProduction($idVill);
	}
	
	function getVillInfo($x,$y,$update = false)
	{
		global $db;
		return $db->query("SELECT * FROM ".VILLAGE." WHERE ( (x = ".(int)$x." ) && (y= ".(int)$y." ) ) ",true);
	}
	function getVillInfoByID($id,$update = false)
	{
		global $db;
		return $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$id,true);
	}

	function clearAll()
	{
		global $buildManager;
		global $all_buildManager;
		global $researchManager;
		global $all_researchManager;
		$buildManager->clear();
		$all_buildManager->clear();
		$researchManager->clear();
		$all_researchManager->clear();
		$this->clear();
	}

	function clear()
	{
		$this->user = array();
		$this->data = array();
		$this->vill = array();
	}
}
?>
