<?
class Cron
{
	public $time = 0;
	// ** Funzioni Pubbliche **
	// Verifica azioni da fare
	public function wait($isBot = false)
	{
		global $db;
		global $memcache;

		if ($isBot)
			return true;


		if (DEBUG_LOCAL)
		{
			$this->check();
			return true;
		}

		$time = time();
		// Ottengo l'ultimo check quando � stato
		$checkOk = false;
		$failCheck = 0;
		while (!$checkOk)
		{
			if ($memcache->get(SERVERNAME.':bot:lastCheck') >= $time)
				$checkOk = true;
			else
			{
				$failCheck++;
				if ($failCheck > 6)
				{
					echo 'Il gioco e\' fermo, probabilmente per manutenzione o per qualche problema tecnico da '.($time-$memcache->get(SERVERNAME.':bot:lastCheck')).' secondi';
					return false;
				}

				// Attendo 100ms in modo che la prossima volta sia tutto ok
				usleep(100000);
			}
		}
		
		return true;
	}

	public function check()
	{
		global $troopManager;
		global $buildManager;
		global $all_buildManager;
		global $casermaManager;
		global $db;
		global $researchManager;
		global $all_researchManager;
		global $spyManager;
		global $mappa;
		global $casermaSpyManager;
		global $plusManager;
		global $memcache;

		$done = false;
		if (($_GET['mode'] == 'update') && (DEBUG_AJAX))
			return true;

		// Aggiorno le classifiche ( lo faccio qui, cos� se fanno un lock poi possono andare in contemporanea )
		$this->updateClass_user();
		$this->updateClass_ally();
		$this->updateClass_vill();
		$this->updateClass_ric();
		$this->updateClass_ese();
		$this->updateClass_att();
		$this->updateClass_dif();

		$end = $memcache->get(SERVERNAME.':bot:server_end');
		if (($end != '') && ($end > 0) && ($end <= time()) && (DEB_NO_END == 0))
		{
			if (END_PAGE != '1')
				redirect('/end.php');
			else
				return true;
		}
		
		if ($memcache->get(SERVERNAME.':bot:lastCheck') >= time())
			return true;

		$lockTable = array(USERS,DEBUGTRACE,VILLAGE,TRUPPE,EDIFICI,
											 CASERMA,LOG,RICERCHE,CODASTRUTTURE,
											 CODARICERCHE,RINFORZI,SPIE,SPY_STATUS,
											 SPY_CASERMA,PLUS,REPORT,
											 COORDINATO,ALLEANZE,ALL_CODARICERCHE,
											 ALL_RICERCHE,ALL_CODASTRUTTURE,ALL_DIPLOMAZIA,
											 SITTER,ALL_INVITI,ALL_RUOLI,CRON,FORUM_NAME,
											 FORUM_MESS,FORUM_TOPIC,PRIVATE_MESS,PRIVATE_TOPIC,
											 MESS_NOTIFY,MESS_REPORT,MESS_SYS,'log_truppe');

		$sql = "LOCK TABLES ".implode(" WRITE, ",$lockTable)." WRITE ";
		$db->query($sql);

		if ($memcache->get(SERVERNAME.':bot:lastCheck') >= time())
		{
			$db->query("UNLOCK TABLES");
			return true;
		}
		
		if ($end == '')
		{
			$all = $db->query("SELECT end_polvere FROM ".ALLEANZE." WHERE end_polvere > 0 ORDER BY end_polvere LIMIT 0,1",true);
      $memcache->set(SERVERNAME.':bot:server_end',$all['end_polvere'], false, 0);
			$end = $all['end_polvere'];
			if (($end != '') && ($end > 0) && ($end <= time() && (DEB_NO_END == 0)))
				redirect('/end.php');
		}

		$numEv = 0;
		// Finche non ho fatto.. continuo a ciclare
		while ($done == false)
		{
			// Verifico quali altri compiti mi rimangono da fare
			$action = $db->query("SELECT * FROM ".CRON." WHERE cron.cron < ".time()." ORDER BY cron,id LIMIT 0,1",true);
			
			// Non faccio 1 while perch� nell'eseguire 1 compito potrei aver inserito altre operazioni
			// Dato che vanno fatte in sequenza potrebbe creare problemi

			// Esempio di Problema:
			// Pianeta A attacca pienta B, ora arrivo 10.00.00
			// Flotta da B torna ad A alle ore 10.00.10
			// Pianeta C attacca Piantea B alle ore 10.00.20
			// Se il cron viene eseguito alle 10.00.30, eseguirebbe solo la prima e la 3� istruzione
			// Visto che la 2� azione viene generata dalla prima, in questo modo C nn falangia A
			// Ovviamente 1 errore..
			if ($action['id'] > 0)
			{
				$numEv++;
				
				// Elimino il record attuale, non serve pi�
				$db->query("DELETE FROM ".CRON." WHERE id = ".$action['id']);
				if ($_SESSION['adminDebug'])
					echo '<BR>Cron: Nuova Azione '.$action['id'];
				if ($_GET['debug'] == '1')
					printr($action,'action - '.$numEv);
				// Imposto l'orario attuale come se tornassi indietro nel tempo
				// ! MOLTO IMPORTANTE !
				// E tutti si riferiranno a questo di tempo, mai a time() altrimenti si creano incongruenze
				// Come nell'esempio di prima e in molti altri
				// Se c'� qualcosa da fare verifico quale � la tipologia
				if ($action['tipologia'] == CRON_TRUPPE)
					$troopManager->cron($action['id_link'],$action['cron']);
				elseif ($action['tipologia'] == CRON_STRUTTURE)
					$buildManager->cron($action['id_link'],$action['cron'],CRON_STRUTTURE);
				elseif ($action['tipologia'] == CRON_FINETRUPPA)
					$casermaManager->cron($action['id_link'],$action['cron'],CRON_FINETRUPPA);
				elseif ($action['tipologia'] == CRON_CODACASERMA)
					$casermaManager->cron($action['id_link'],$action['cron'],CRON_CODACASERMA);	
				elseif ($action['tipologia'] == CRON_CODASTRUTTURE)
					$buildManager->cron($action['id_link'],$action['cron'],CRON_CODASTRUTTURE);
				elseif ($action['tipologia'] == CRON_RICERCHE)
					$researchManager->cron($action['id_link'],$action['cron'],CRON_RICERCHE);
				elseif ($action['tipologia'] == CRON_CODARICERCHE)
					$researchManager->cron($action['id_link'],$action['cron'],CRON_CODARICERCHE);
				elseif ($action['tipologia'] == CRON_FONDAZIONE)
					$mappa->cron($action['id_link'],$action['cron']);
				elseif ($action['tipologia'] == CRON_SPIE)
					$spyManager->cron($action['id_link'],$action['cron']);
				elseif ($action['tipologia'] == CRON_FINESPY)
					$casermaSpyManager->cron($action['id_link'],$action['cron']);
				elseif ($action['tipologia'] == CRON_PLUS)
					$plusManager->cron($action['id_link'],$action['cron']);
				elseif ($action['tipologia'] == CRON_ALL_RICERCHE)
					$all_researchManager->cron($action['id_link'],$action['cron']);
				elseif ($action['tipologia'] == CRON_ALL_CODARICERCHE)
					$all_researchManager->checkCoda($action['id_link'],$action['cron']);
				elseif ($action['tipologia'] == CRON_ALL_STRUTTURE)
					$all_buildManager->cron($action['id_link'],$action['cron']);
				elseif ($action['tipologia'] == CRON_ALL_CODASTRUTTURE)
					$all_buildManager->checkCoda($action['id_link'],$action['cron']);
				elseif ($action['tipologia'] == CRON_DELETE)
					$this->deleteAccount($action['id_link']);
				else
					logga("Cron: Problema, azione non riconosciuta:".$action['tipologia']);
					
				if ($numEv > 200)
				{
					$crons = $db->getData("SELECT * FROM ".CRON." WHERE cron.cron < ".time()." ORDER BY cron,id LIMIT 0,50");
					$db->query("UNLOCK TABLES");
					logga($crons,'Max Eventi - 50');
					echo 'Troppi Eventi.';

					if ($_GET['debug'] == '1')
						printr($crons);
					exit;
				}
			}
			else
			{
				// Se non c'� altro da fare ho concluso
				$done = true;
			}
		}
		$db->query("UNLOCK TABLES");
		$memcache->set(SERVERNAME.':bot:lastCheck',time(), false, 0);
		if ($_GET['numEv'] != '')	echo $numEv;
	}

	// Aggiunta azioni da fare
	public function add($clock,$tipo,$id_link)
	{
		global $db;
		// Aggiungo l'azione al db
		$db->query("INSERT INTO ".CRON." SET id='',cron='".$clock."',tipologia='".$tipo."',id_link='".$id_link."'");
	}

	public function deleteAccount($idUser)
	{
		global $db;
		global $messaggiManager;

		// Estraggo tutti i villaggi
		$villaggi = $db->getData("SELECT id FROM ".VILLAGE." WHERE idUser = ".$idUser);
		foreach ((array)$villaggi as $vill)
			deleteVill($vill['id']);

		$db->query("DELETE FROM ".RICERCHE." WHERE idUser = ".$idUser);
		$db->query("DELETE FROM ".RINFORZI." WHERE idUser = ".$idUser);
		$db->query("DELETE FROM ".TRUPPE." WHERE idUser = ".$idUser);
		$db->query("DELETE FROM ".SPIE." WHERE idUser = ".$idUser);
		$db->query("DELETE FROM ".SPY_STATUS." WHERE idUser = ".$idUser);
		$db->query("DELETE FROM ".ALL_INVITI." WHERE idUser = ".$idUser);
		$db->query("DELETE FROM ".CODARICERCHE." WHERE idUser = ".$idUser);
		$db->query("DELETE FROM ".PLUS." WHERE idUser = ".$idUser);
		$db->query("DELETE FROM ".SITTER." WHERE idUser = ".$idUser);

		// Devo eliminare tutti i coordinati che ha creato
		$coord = $db->getData("SELECT id FROM ".COORDINATO." WHERE idCreatore = ".$idUser);
		foreach ((array)$coord as $coor)
			$db->query("DELETE FROM ".COORD_PARTEC." WHERE idCoordinato = ".(int)$coor['id']);
		$db->query("DELETE FROM ".COORDINATO." WHERE idCreatore = ".$idUser);
		
		// Elimino tutti i topic con la sua notifica
		$notify = $db->getData("SELECT * FROM ".NOTIFY." WHERE idUser = ".$idUser);
		foreach ((array)$notify as $notif)
		{
			if ($notif['idTopic'] > 0)
				$messaggiManager->deleteTopic($notif['idTopic'],$idUser);
			else
				$messaggiManager->deleteReport($notif['idReport'],$idUser);
		}

		// Lascio l'alleanza
		// Ottengo le info sull'utente
		$user = $db->query("SELECT * FROM ".USERS." WHERE id = ".$idUser,true);

		$idAlly = $user['idAlleanza'];
		$idRuolo = $user['idRuolo'];

		if ($idAlly > 0)
		{
			// Lascio l'alleanza
			$sql = " UPDATE ".USERS." SET idAlleanza = 0, idRuolo = 0 ";
			$sql .= " WHERE id = ".(int)$idUser;
			$db->query($sql);

			$deleteAlly = false;

			// Verifico se ci sono altri player nell'alleanza
			$player = $db->query("SELECT id FROM ".USERS." WHERE idAlleanza = ".(int)$idAlly." LIMIT 0,1",true);
			if ($player['id'] == '')
				$deleteAlly = true;

			// Verifico se il ruolo era quello di fondatore ( in caso sciolgo )
			$ruolo = $db->query("SELECT fondatore FROM ".ALL_RUOLI." WHERE id = ".(int)$idRuolo,true);
			if ($ruolo['fondatore'] == '1')
				$deleteAlly = true;

			if ($deleteAlly)
				deleteAlly($idAlly);
		}

		// Elimino l'utente
		$db->query("DELETE FROM ".USERS." WHERE id = ".$idUser);
	}


	function updateClass_user()
	{
		global $memcache;
		global $db;

		if ($memcache->get(SERVERNAME.':bot:last_'.CLASS_USER) > (time()-CLASS_USER_UPD_TIME))
			return true;

		$db->query("LOCK TABLES ".USERS." WRITE , debug WRITE");
		if ($memcache->get(SERVERNAME.':bot:last_'.CLASS_USER) >= time())
		{
			$db->query("UNLOCK TABLES");
			return true;
		}

		// Creo una tabella temporanea
		$sql = "CREATE TEMPORARY TABLE `".CLASS_USER."` (
			`id` int(11) NOT NULL auto_increment,
			`idUser` int(11) NOT NULL,
			PRIMARY KEY  (`id`)
		) ENGINE=MEMORY ";
		$db->query($sql);
		// Lock anche su questa tabella
		$db->query("LOCK TABLES ".USERS." WRITE , debug WRITE,".CLASS_USER." WRITE");

		// Aggiorno
		$sqlClass = "SELECT '' as id, ".USERS.".id as idUser FROM ".USERS." ORDER BY punti DESC";
		$sql = "INSERT INTO ".CLASS_USER." ";
		$sql .= " (".$sqlClass.") ";
		$db->query($sql);

		// Aggiorno anche la lista utenti, segnando in che punto della classifica sono
		$sql = "UPDATE ".USERS.",".CLASS_USER." SET ".USERS.".posiz = ".CLASS_USER.".id ";
		$sql .= " WHERE ".CLASS_USER.".idUser = ".USERS.".id ";
		$db->query($sql);

		// Sblocco la tabella
		$db->query("UNLOCK TABLES");

		// Aggiorno il counter
		$memcache->set(SERVERNAME.':bot:last_'.CLASS_USER,time(), false, 0);
	}

	function updateClass_ally()
	{
		global $memcache;
		global $db;

		if ($memcache->get(SERVERNAME.':bot:last_'.CLASS_ALLY) > (time()-CLASS_ALLY_UPD_TIME))
			return true;

		$begin = microtime_float();

		$db->query("LOCK TABLES ".ALLEANZE." WRITE ,".USERS." READ, debug WRITE");
		if ($memcache->get(SERVERNAME.':bot:last_'.CLASS_ALLY) >= time())
		{
			$db->query("UNLOCK TABLES");
			return true;
		}

		// Creo una tabella temporanea
		$sql = "CREATE TEMPORARY TABLE `".CLASS_ALLY."` (
			`id` int(11) NOT NULL auto_increment,
			`idAlly` int(11) NOT NULL,
			`pAlly` float NOT NULL,
			PRIMARY KEY  (`id`)
		) ENGINE=MEMORY ";
		$db->query($sql);
		// Lock anche su questa tabella
		$db->query("LOCK TABLES ".ALLEANZE." WRITE ,".USERS." READ, debug WRITE,".CLASS_ALLY." WRITE");

		// Aggiorno
		$sqlClass = "SELECT '' as id,".ALLEANZE.".id as idAlly , SUM(".USERS.".punti) as pAlly ";
		$sqlClass .= " FROM ".ALLEANZE." LEFT JOIN ".USERS." ON ";
		$sqlClass .= " ".ALLEANZE.".id = ".USERS.".idAlleanza ";
		$sqlClass .= " GROUP BY ".ALLEANZE.".id ";
		$sqlClass .= " ORDER BY pAlly DESC ";
		$sql = "INSERT INTO ".CLASS_ALLY." ";
		$sql .= " (".$sqlClass.") ";
		$db->query($sql);

		// Aggiorno anche la lista alleanze, segnando in che punto della classifica sono
		$sql = "UPDATE ".ALLEANZE.",".CLASS_ALLY." ";
		$sql .= " SET ".ALLEANZE.".posizAlly = ".CLASS_ALLY.".id ";
		$sql .= " , ".ALLEANZE.".pAlly = ".CLASS_ALLY.".pAlly ";
		$sql .= " WHERE ".CLASS_ALLY.".idAlly = ".ALLEANZE.".id ";
		$db->query($sql);

		// Sblocco la tabella
		$db->query("UNLOCK TABLES");

		// Aggiorno il counter
		$memcache->set(SERVERNAME.':bot:last_'.CLASS_ALLY,time(), false, 0);
	}


	function updateClass_vill()
	{
		global $memcache;
		global $db;

		if ($memcache->get(SERVERNAME.':bot:last_'.CLASS_VILL) > (time()-CLASS_VILL_UPD_TIME))
			return true;

		$begin = microtime_float();

		$db->query("LOCK TABLES ".VILLAGE." WRITE , debug WRITE");
		if ($memcache->get(SERVERNAME.':bot:last_'.CLASS_VILL) >= time())
		{
			$db->query("UNLOCK TABLES");
			return true;
		}

		// Creo una tabella temporanea
		$sql = "CREATE TEMPORARY TABLE `".CLASS_VILL."` (
			`id` int(11) NOT NULL auto_increment,
			`idVill` float NOT NULL,
			PRIMARY KEY  (`id`)
		) ENGINE=MEMORY ";
		$db->query($sql);
		// Lock anche su questa tabella
		$db->query("LOCK TABLES ".VILLAGE." WRITE , debug WRITE,".CLASS_VILL." WRITE");

		// Aggiorno
		$sqlClass = "SELECT '' as id,".VILLAGE.".id as idVill FROM ".VILLAGE." ORDER BY dimensione DESC ";
		$sql = "INSERT INTO ".CLASS_VILL." ";
		$sql .= " (".$sqlClass.") ";
		$db->query($sql);

		// Aggiorno anche la lista alleanze, segnando in che punto della classifica sono
		$sql = "UPDATE ".VILLAGE.",".CLASS_VILL." ";
		$sql .= " SET ".VILLAGE.".posiz_vill = ".CLASS_VILL.".id ";
		$sql .= " WHERE ".CLASS_VILL.".idVill = ".VILLAGE.".id ";
		$db->query($sql);

		// Sblocco la tabella
		$db->query("UNLOCK TABLES");

		// Aggiorno il counter
		$memcache->set(SERVERNAME.':bot:last_'.CLASS_VILL,time(), false, 0);
	}

	function updateClass_ric()
	{
		global $memcache;
		global $db;

		if ($memcache->get(SERVERNAME.':bot:last_'.CLASS_RICERCHE) > (time()-CLASS_RICERCHE_UPD_TIME))
			return true;

		$db->query("LOCK TABLES ".USERS." WRITE , debug WRITE");
		if ($memcache->get(SERVERNAME.':bot:last_'.CLASS_RICERCHE) >= time())
		{
			$db->query("UNLOCK TABLES");
			return true;
		}

		// Creo una tabella temporanea
		$sql = "CREATE TEMPORARY TABLE `".CLASS_RICERCHE."` (
			`id` int(11) NOT NULL auto_increment,
			`idUser` int(11) NOT NULL,
			PRIMARY KEY  (`id`)
		) ENGINE=MEMORY ";
		$db->query($sql);
		// Lock anche su questa tabella
		$db->query("LOCK TABLES ".USERS." WRITE , debug WRITE,".CLASS_RICERCHE." WRITE");

		// Aggiorno
		$sqlClass = "SELECT '' as id, ".USERS.".id as idUser FROM ".USERS." ORDER BY p_ricerche DESC";
		$sql = "INSERT INTO ".CLASS_RICERCHE." ";
		$sql .= " (".$sqlClass.") ";
		$db->query($sql);

		// Aggiorno anche la lista utenti, segnando in che punto della classifica sono
		$sql = "UPDATE ".USERS.",".CLASS_RICERCHE." SET ".USERS.".posiz_ricerche = ".CLASS_RICERCHE.".id ";
		$sql .= " WHERE ".CLASS_RICERCHE.".idUser = ".USERS.".id ";
		$db->query($sql);

		// Sblocco la tabella
		$db->query("UNLOCK TABLES");

		// Aggiorno il counter
		$memcache->set(SERVERNAME.':bot:last_'.CLASS_RICERCHE,time(), false, 0);
	}
	function updateClass_ese()
	{
		global $memcache;
		global $db;

		if ($memcache->get(SERVERNAME.':bot:last_'.CLASS_ESERCITO) > (time()-CLASS_ESERCITO_UPD_TIME))
			return true;

		$db->query("LOCK TABLES ".USERS." WRITE , debug WRITE");
		if ($memcache->get(SERVERNAME.':bot:last_'.CLASS_ESERCITO) >= time())
		{
			$db->query("UNLOCK TABLES");
			return true;
		}

		// Creo una tabella temporanea
		$sql = "CREATE TEMPORARY TABLE `".CLASS_ESERCITO."` (
			`id` int(11) NOT NULL auto_increment,
			`idUser` int(11) NOT NULL,
			PRIMARY KEY  (`id`)
		) ENGINE=MEMORY ";
		$db->query($sql);
		// Lock anche su questa tabella
		$db->query("LOCK TABLES ".USERS." WRITE , debug WRITE,".CLASS_ESERCITO." WRITE");

		// Aggiorno
		$sqlClass = "SELECT '' as id, ".USERS.".id as idUser FROM ".USERS." ORDER BY p_esercito DESC";
		$sql = "INSERT INTO ".CLASS_ESERCITO." ";
		$sql .= " (".$sqlClass.") ";
		$db->query($sql);

		// Aggiorno anche la lista utenti, segnando in che punto della classifica sono
		$sql = "UPDATE ".USERS.",".CLASS_ESERCITO." SET ".USERS.".posiz_esercito = ".CLASS_ESERCITO.".id ";
		$sql .= " WHERE ".CLASS_ESERCITO.".idUser = ".USERS.".id ";
		$db->query($sql);

		// Sblocco la tabella
		$db->query("UNLOCK TABLES");

		// Aggiorno il counter
		$memcache->set(SERVERNAME.':bot:last_'.CLASS_ESERCITO,time(), false, 0);
	}
	function updateClass_att()
	{
		global $memcache;
		global $db;

		if ($memcache->get(SERVERNAME.':bot:last_'.CLASS_ATT) > (time()-CLASS_ATT_UPD_TIME))
			return true;

		$db->query("LOCK TABLES ".USERS." WRITE , debug WRITE");
		if ($memcache->get(SERVERNAME.':bot:last_'.CLASS_ATT) >= time())
		{
			$db->query("UNLOCK TABLES");
			return true;
		}

		// Creo una tabella temporanea
		$sql = "CREATE TEMPORARY TABLE `".CLASS_ATT."` (
			`id` int(11) NOT NULL auto_increment,
			`idUser` int(11) NOT NULL,
			PRIMARY KEY  (`id`)
		) ENGINE=MEMORY ";
		$db->query($sql);
		// Lock anche su questa tabella
		$db->query("LOCK TABLES ".USERS." WRITE , debug WRITE,".CLASS_ATT." WRITE");

		// Aggiorno
		$sqlClass = "SELECT '' as id, ".USERS.".id as idUser FROM ".USERS." ORDER BY p_att DESC";
		$sql = "INSERT INTO ".CLASS_ATT." ";
		$sql .= " (".$sqlClass.") ";
		$db->query($sql);

		// Aggiorno anche la lista utenti, segnando in che punto della classifica sono
		$sql = "UPDATE ".USERS.",".CLASS_ATT." SET ".USERS.".posiz_att = ".CLASS_ATT.".id ";
		$sql .= " WHERE ".CLASS_ATT.".idUser = ".USERS.".id ";
		$db->query($sql);

		// Sblocco la tabella
		$db->query("UNLOCK TABLES");

		// Aggiorno il counter
		$memcache->set(SERVERNAME.':bot:last_'.CLASS_ATT,time(), false, 0);
	}
	function updateClass_dif()
	{
		global $memcache;
		global $db;

		if ($memcache->get(SERVERNAME.':bot:last_'.CLASS_DIF) > (time()-CLASS_DIF_UPD_TIME))
			return true;

		$db->query("LOCK TABLES ".USERS." WRITE , debug WRITE");
		if ($memcache->get(SERVERNAME.':bot:last_'.CLASS_DIF) >= time())
		{
			$db->query("UNLOCK TABLES");
			return true;
		}

		// Creo una tabella temporanea
		$sql = "CREATE TEMPORARY TABLE `".CLASS_DIF."` (
			`id` int(11) NOT NULL auto_increment,
			`idUser` int(11) NOT NULL,
			PRIMARY KEY  (`id`)
		) ENGINE=MEMORY ";
		$db->query($sql);
		// Lock anche su questa tabella
		$db->query("LOCK TABLES ".USERS." WRITE , debug WRITE,".CLASS_DIF." WRITE");

		// Aggiorno
		$sqlClass = "SELECT '' as id, ".USERS.".id as idUser FROM ".USERS." ORDER BY p_dif DESC";
		$sql = "INSERT INTO ".CLASS_DIF." ";
		$sql .= " (".$sqlClass.") ";
		$db->query($sql);

		// Aggiorno anche la lista utenti, segnando in che punto della classifica sono
		$sql = "UPDATE ".USERS.",".CLASS_DIF." SET ".USERS.".posiz_dif = ".CLASS_DIF.".id ";
		$sql .= " WHERE ".CLASS_DIF.".idUser = ".USERS.".id ";
		$db->query($sql);

		// Sblocco la tabella
		$db->query("UNLOCK TABLES");

		// Aggiorno il counter
		$memcache->set(SERVERNAME.':bot:last_'.CLASS_DIF,time(), false, 0);
	}
}
?>
