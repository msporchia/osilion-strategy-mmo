<?
class Plus
{
	private $motivo = '';
	private $gold_serv = 0;
	private $gold_acco = 0;
	public function cron($idUser,$time = '')
	{
		// E' finita una qualche forma di plus, ricalcolo tutto
		$this->ricalcolaPlus($idUser,$time);
	}
	public function ricalcolaPlus($idUser,$time = '')
	{
		global $db;
		global $cron;
		global $resourcesManager;

		if ($time == '')
			$time = time();

		// Verifico quanti spazi ho per la coda
		$attivi = $db->getData("SELECT * FROM ".PLUS." WHERE idUser = ".(int)$idUser." && end > ".$time);
		$numCoda = 0;
		$numCodaR = 0;
		$numCodaA = 0;
		$plusMercato = 0;
		$plusPopolazione = 0;
		$plusRisorse = 0;
		$minEnd = 0;
		foreach ($attivi as $plus)
		{
			// Se ho un plus di tipo coda attivo me lo segno
			if ($plus['tipo'] == PLUS_CODA)
				$numCoda++;
			elseif ($plus['tipo'] == PLUS_CODAR)
				$numCodaR++;
			elseif ($plus['tipo'] == PLUS_CODAA)
				$numCodaA++;
			elseif ($plus['tipo'] == PLUS_MERCATO)
				$plusMercato = 1;
			elseif ($plus['tipo'] == PLUS_RISORSE)
				$plusRisorse = 1;
			elseif ($plus['tipo'] == PLUS_POPOLAZIONE)
				$plusPopolazione = 1;

			// Mi segno quale sarà il prossimo plus a finire
			if (($plus['end'] < $minEnd) || ($minEnd == 0))
				$minEnd = $plus['end'];
		}

		// Estraggo i dati dell'utente prima
		$user = $db->query("SELECT * FROM ".USERS." WHERE id = ".(int)$idUser,true);

		// Aggiorno i dati dell'utente
		$sql = "UPDATE ".USERS." SET ";
		$sql .= " plus_coda = ".(int)$numCoda." ";
		$sql .= " , plus_codar = ".(int)$numCodaR." ";
		$sql .= " , plus_codaa = ".(int)$numCodaA." ";
		$sql .= " , plus_mercato = ".(int)$plusMercato." ";
		$sql .= " , plus_ris = ".(int)$plusRisorse." ";
		$sql .= " , plus_pop = ".(int)$plusPopolazione." ";
		$sql .= " WHERE id = ".(int)$idUser;
		$db->query($sql);

		if (($user['plus_ris'] != $plusRisorse) || ($user['plus_pop'] != $plusPopolazione))
		{
			// Estraggo tutti i villaggi dell'utente e aggiorno la produzione
			$vills = $db->getData("SELECT id FROM ".VILLAGE." WHERE idUser = ".$idUser);
			foreach ((array)$vills as $vill)
				$resourcesManager->updateProduction($vill['id']);
		}

		// Se ho un plus in scadenza allora lo metto nel cron
		// Elimino prima un altro cron se esiste già per il plus
		$db->query("DELETE FROM ".CRON." WHERE tipologia = ".CRON_PLUS." && id_link = ".(int)$idUser);
		if ($minEnd > 0)
			$cron->add($minEnd,CRON_PLUS,$idUser);
	}

	private function addPlus($type,$pay,$idUser,$id = '',$forceId = false)
	{
		global $db;

		// Verifico se ho abbastanza gold ( se li ho, li scala in automatico )
		$info = $this->checkGold($idUser,$pay);
		if ($info != '') return $info;
		$plus = array();
		
		if (($forceId) && (!isSetID($id)))
		{
			// Devo verificare che non ce ne sia già uno attivo, in questo caso devo aggiungere a quello
			global $db;
			$plus = $db->query("SELECT id FROM ".PLUS." WHERE tipo = ".$type." && end > ".time()." && idUser = ".(int)$idUser,true);
			if ($plus['id'] > 0)	$id = $plus['id'];
		}
		
		if (isSetID($id))
		{
			// Verifico quale è il plus che devo rinnovare
			$plus = $db->query("SELECT * FROM ".PLUS." WHERE tipo = ".$type." && idUser = ".$idUser." && id = ".(int)$id,true);
			if ($plus['id'] == '')
				return "Verifica di aver copiato correttamente il link, in caso tu abbia clikkato su qualche link presente segnala agli amministratori il problema";

			// Se è già scaduto, parte da ora, non da 3-4 giorni fa
			if ($plus['end'] < time())
				$plus['end'] = time();

			// Calcolo quando finirà questo plus
			$end = $plus['end']+(3600*24*PLUS_DAY);
			// Aggiorno il plus in questione
			$db->query("UPDATE ".PLUS." SET end = ".$end." WHERE id = ".(int)$plus['id']);
		}
		else
		{
			// Calcolo quando finirà questo plus
			$end = time()+(3600*24*PLUS_DAY);
			//Se è tutto ok, procedo ad incodare
			$db->query("INSERT INTO ".PLUS." SET tipo = ".$type.", end = ".$end." , idUser = ".$idUser);
		}

		$this->logTransition($type,isSetID($id));
		
		// Ricalcolo quando dovrò controllare e aggiorno i dati con questi plus attivi
		$this->ricalcolaPlus($idUser);
	}
	public function logTransition($type,$rinnovo = false)
	{
		global $loginManager;
		global $mLogin;
		global $dbM;
		
		$trans = array();
		$trans['gold_acco'] = (int)$this->gold_acco;
		$trans['gold_serv'] = (int)$this->gold_serv;
		$trans['idUser'] = (int)$loginManager->user['id'];
		$trans['idPlayer'] = (int)$mLogin->user['id'];
		$trans['type'] = $type;
		$trans['server'] = SERVERNAME;
		$trans['rinn'] = 0;
		if ($rinnovo) $trans['rinn'] = 1;
		
		$sql = "INSERT INTO ".GOLD_TRANS." SET ";
		$sql .= " time = ".time();
		foreach ((array)$trans as $key => $val)
			$sql .= " , ".$key." = '".$val."' ";
		$dbM->query($sql);
	}
	public function addCoda($idUser,$id = '')
	{
		return $this->addPlus(PLUS_CODA,PLUS_CODA_PAY,$idUser,$id);
	}

	public function addCodaR($idUser,$id = '')
	{
		return $this->addPlus(PLUS_CODAR,PLUS_CODAR_PAY,$idUser,$id);
	}

	public function addCodaA($idUser,$id = '')
	{
		return $this->addPlus(PLUS_CODAA,PLUS_CODAA_PAY,$idUser,$id);
	}

	public function plusMercato($idUser,$id = '')
	{
		return $this->addPlus(PLUS_MERCATO,PLUS_MERCATO_PAY,$idUser,$id,true);
	}

	public function plusRisorse($idUser,$id = '')
	{
		return $this->addPlus(PLUS_RISORSE,PLUS_RISORSE_PAY,$idUser,$id,true);
	}

	public function plusPopolazione($idUser,$id = '')
	{
		return $this->addPlus(PLUS_POPOLAZIONE,PLUS_POPOLAZIONE_PAY,$idUser,$id,true);
	}

	public function cambioUsername($idUser,$username)
	{
		global $db;

		// Verifico se l'username che vuole mettere è decente
		if (!preg_match('/^[a-z\d_]{3,15}$/i', $username))
			return utf8_encode('L\'username non può contenere spazi o caratteri speciali, solo lettere non accentate, numeri o "_", deve essere lungo almeno 3 caratteri, massimo 15');

		// Verifico che non sia già di qualcuno
		$user = $db->query("SELECT * FROM ".USERS." WHERE username LIKE '".addslashes($username)."' ",true);
		if ($user['id'] != '')
			return utf8_encode('Un altro utente utilizza già questo username, scegline un altro');

		// Se anche qui è tutto ok.. beh è tempo di scalare! yuppy!
		// Verifico se ho abbastanza gold ( se li ho, li scala in automatico )
		$info = $this->checkGold($idUser,PLUS_CAMBIOUSERNAME_PAY);
		if ($info != '')
			return $info;

		// Se è tutto ok.. si proceda
		// Mi segno l'username di prima per inserirlo nel messaggio
		$user = $db->query("SELECT * FROM ".USERS." WHERE id = ".(int)$idUser,true);
		// Aggiorno
		$db->query("UPDATE ".USERS." SET username = '".addslashes($username)."' WHERE id = ".(int)$idUser);

		// Aggiungo i log
		//Se è tutto ok, procedo ad incodare
		$infoPlus = 'Vecchio username : <b>'.$user['username'].'</b> , Nuovo : <b>'.$username.'</b>';
		$db->query("INSERT INTO ".PLUS." SET tipo = ".PLUS_CAMBIOUSERNAME.", end = ".time()." , idUser = ".$idUser." , info = '".addslashes($infoPlus)."' ");
		return '';
	}
	
	public function checkGold($idUser,$numGold,$scala = true)
	{
		global $db;
		global $loginManager;
		global $dbM;

		$user = $loginManager->getUserdata($idUser);
		$player = $dbM->query("SELECT * FROM ".PLAYERS." WHERE id = ".(int)$user['idPlayer'],true);
		if (!ABIL_GLOBAL_GOLD) $player['gold'] = 0;
		$this->gold_acco = 0;
		$this->gold_serv = 0;
		
		if (($user['gold']+$player['gold']) >= $numGold)
		{
			// Scalo i gold
			if ($user['gold'] > 0)
			{
				if ($user['gold'] > $numGold)
				{
					$this->gold_serv = $numGold;
					$db->query("UPDATE ".USERS." SET gold = gold - ".(int)$numGold." WHERE id = ".(int)$idUser);
					$numGold = 0;
				}
				else
				{
					$db->query("UPDATE ".USERS." SET gold = 0 WHERE id = ".(int)$idUser);
					$numGold -= $user['gold'];
				}
			}
			// Se dopo aver scalato all'utente ne rimangono ancora da scalare, procedo a scalarli dal credito del player
			if (($numGold > 0) && ABIL_GLOBAL_GOLD)
			{
				$this->gold_acco = $numGold;
				$dbM->query("UPDATE ".PLAYERS." SET gold = gold - ".(int)$numGold." WHERE id = ".(int)$user['idPlayer']);
			}

			$loginManager->invalidate($idUser);
			return '';
		}
		else
			return 'Ti servono altri '.($numGold-($user['gold']+$player['gold'])).' diamanti per attivare questa funzione';
	}

}
?>