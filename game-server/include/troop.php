<?
class Troop
{

	public $time;
	private $memAlly;

	// Metodo richiamato dalla classe CRON per gestire 1 evento
	function cron($id,$time = 0)
	{
		global $db;

		$troop = $db->query("SELECT * FROM ".TRUPPE." WHERE id = ".$id,true);

		// Aggiorno l'orario attuale
		$this->time = $troop['end'];
		if ($_SESSION['adminDebug'])
			echo '<br>Cron - Troop : '.$troop['id'];
		// Guardo di che tipo � il record
		switch ($troop['mission'])
		{
			case RAIDA:
				$this->updateRaida($troop);
				break;
			case ASSEDIO:
				$this->updateAssedio($troop);
				break;
			case ATTACCA:
				$this->updateRaida($troop);
				break;
			case CATAPULTA:
				$this->updateAssedio($troop);
				break;
			case RINFORZA:
				$this->updateRinforza($troop);
				break;
			case RITORNA:
				$this->updateRitorno($troop);
				break;
			default:
				logga("Troop, Cron: Problema, missione non riconosciuta, ".print_r($troop,true).' - id: '.$id);
				break;
		}
		// Elimino il record, � gi� stato elaborato, se cos� non fosse � x� manca la funzione e devo cmq eliminare il record
		// Altrimenti continuo ad eseguirlo inutilmente
		$db->query("DELETE FROM ".TRUPPE." WHERE id = ".$id);
	}

	// Aggiunta di un movimento di truppe
	// Il metodo si occupa di fare tutti i controlli e tornare la pagina gi� elaborata per displayarla
	function add(&$troop)
	{
		global $loginManager;
		// Per ora il tempo � questo.. se lo chiamo da cron dovr� variare
		// per esempio in caso di una coda di cose, 1 plus o qualcosa di simile

		$this->time = time();

		// Discriminazione tipo di invio, ogni invio ha le sue prolematiche e i suoi controlli
		// Quindi viene gestito da una funzione diversa

		// Ottengo le info dell'utente riguardo al bypass

		$ut = $loginManager->user;
		$bypass = $ut['bypassAttacchi'];

		if ($troop['mission'] == RAIDA)
			return $this->addRaida($troop,$bypass);
		if ($troop['mission'] == ASSEDIO)
			return $this->addAssedio($troop,$bypass);
		if ($troop['mission'] == CATAPULTA)
			return $this->addAssedio($troop,$bypass);
		if ($troop['mission'] == ATTACCA)
			return $this->addAttacca($troop,$bypass);
		if ($troop['mission'] == RINFORZA)
			return $this->addRinforza($troop,$bypass);
		if ($troop['mission'] == FONDA)
			return $this->addFonda($troop,$bypass);
		if ($troop['mission'] == COLONIZZA)
			return $this->addColonizza($troop,$bypass);



		logga("Troop, Add: Problema, missione non riconosciuta, missione:".$troop['mission']);
		return "Non Implementato (".$troop['mission'].")";
	}

	public function addAttPoint($eserciti)
	{
		global $db;
		global $loginManager;
		foreach ((array)$eserciti as $ese)
		{
			$db->query("UPDATE ".USERS." SET p_att = p_att + ".(float)$ese['punti']." WHERE id = ".(int)$ese['idUser']);
			$loginManager->invalidate($ese['idUser']);
		}
	}

	public function addDifPoint($eserciti)
	{
		global $db;
		global $loginManager;
		foreach ((array)$eserciti as $ese)
		{
			if ($ese['idUser'] > 0)
			{
				$db->query("UPDATE ".USERS." SET p_dif = p_dif + ".(float)$ese['punti']." WHERE id = ".(int)$ese['idUser']);
				$loginManager->invalidate($ese['idUser']);
			}
		}
	}

	// Aggiunta di un coordinato
	public function addCoordinato($idCoordinato,$time = 0)
	{
		global $resourcesManager;
		global $loginManager;
		global $db;

		$retInfo = array();
		$retInfo['extra'] = array();
		$info = '';

		$this->time = time();
		if ($time != 0)
			$this->time = $time;

		// Estraggo le info sul coordinato
		$coord = $db->query("SELECT * FROM ".COORDINATO." WHERE id = ".(int)$idCoordinato,true);

		$mov = array();
		$mov['mission'] = COORDINATO;
		$mov['d_x'] = $coord['xDest'];
		$mov['d_y'] = $coord['yDest'];

		$targ = $loginManager->getVillInfo($coord['xDest'],$coord['yDest']);
		$targU = $loginManager->getUserdata($targ['idUser']);
		$mov['idTarget'] = $targ['idUser'];

		$dAlly = 0;
		if ($targ['idAlleanza'] > 0)	$dAlly = $targ['idAlleanza'];
		else $dAlly = $targU['idAlleanza'];

		// Verifico i dati sulla destinazione / partenza
		$info = $this->checkDestination($mov);
		if ($info != '')
		{
			$retInfo['error'] = $info;
			return $retInfo;
		}

		// Estraggo tutti i partecipanti
		$sql = "SELECT ".COORD_PARTEC.".* , ".VILLAGE.".x as s_x ,".VILLAGE.".y as s_y ,".VILLAGE.".idUser ";
		$sql .= " FROM ".COORD_PARTEC." JOIN ".VILLAGE." ON ".COORD_PARTEC.".idVillaggio = ".VILLAGE.".id ";
		$sql .= " WHERE idCoordinato = ".(int)$idCoordinato;
		$att = $db->getData($sql);

		if (sizeof($att) <= 0)
		{
			$retInfo['error'] = 'Deve essere presente almeno un partecipante';
			return $retInfo;
		}

		$att2 = array();
		$moveTime = 0;
		$maker = $loginManager->getUserdata($coord['idCreatore']);
		// Verifico che abbia truppe
		foreach ((array)$att as $partec)
		{
			$partec['troop'] = $this->troopToArray($partec['troop_array']);
			$partec['user'] = $loginManager->getUserdata($partec['idUser']);
			// Verifico che non ci siano padri fondatori
			unset($partec['troop'][100]);
			// Verifico che ci siano truppe
			$this->checkTroop($partec);
			if ($partec['amount'] >= MIN_TRUPPE_PER_ATT)
			{
				// In questo caso verifico che nn sia alleato con il destinatario
				if (!$this->checkAlly($partec['user']['idAlleanza'],$dAlly))
				{
					// Verifico che sia alleato con il creato dell'attacco
					if ($this->checkAlly($partec['user']['idAlleanza'],$maker['idAlleanza'],true))
					{
						// Preparo i dati correttamente per calcolare il tempo e per inviare poi le truppe
						$troop['s_x'] = $partec['s_x'];
						$troop['s_y'] = $partec['s_y'];
						$troop['d_x'] = $mov['d_x'];
						$troop['d_y'] = $mov['d_y'];
						$troop['mission'] = $coord['mission'];
						$troop['idUser'] = $partec['idUser'];
						$troop['amount'] = $partec['amount'];
						$troop['troop'] = $partec['troop'];
						// idVillaggio mi serve per togliere le truppe
						$troop['idVillaggio'] = $partec['idVillaggio'];

						// Lo aggiungo alla lista di chi parte
						$att2[] = $troop;

						// Verifico il tempo solo se partecipa.. risparmiamo istruzioni!
						$tempo = $this->calcolaTempi($troop,$coord['mission']);
						if ($tempo > $moveTime)
							$moveTime = $tempo;
					}
					else
						$retInfo['extra'][] = $partec['user']['username'].utf8_encode(' non partecipa all\'attacco in quanto non � alleato con ').$maker['username'];
				}
				else
					$retInfo['extra'][] = $partec['user']['username'].utf8_encode(' non partecipa all\'attacco in quanto ha dei patti di alleanza / pnb con il bersaglio');
			}
			else
				$retInfo['extra'][] = $partec['user']['username'].utf8_encode(' non partecipa all\'attacco in quanto non ha truppe disponibili in questo momento');
		}
		if (DEBUG_MOVE_TIME) $moveTime = DEB_SPOST_TIME;


		// Verifico chi � il master
		$att = $att2;
		$idMaster = -1;
		$idMaxAmount = -1;
		$maxAmount = 0;
		if (sizeof($att) <= 0)
		{
			$retInfo['error'] = utf8_encode('Nessuno dei partecipanti pu� eseguire l\'attacco');
			return $retInfo;
		}
		foreach ((array)$att as $partec)
		{
			if ($partec['idUser'] == $coord['idCreatore'])
			{
				$idMaster = $partec['idUser'];
				$masterFound = true;
			}
			if ($partec['amount'] > $maxAmount)
			{
				$maxAmount = $partec['amount'];
				$idMaxAmount = $partec['idUser'];;
			}
		}
		// Se non c'� il creatore, uso chi ha il maggior numero di truppe
		if ($idMaster < 0)	$idMaster = $idMaxAmount;

		foreach ((array)$att as $partec)
		{
			$partec['start'] = $this->time;
			$partec['end'] = $this->time+$moveTime;
			$partec['idCoordinato'] = $idCoordinato;
			$this->sendTroop($partec,($partec['idUser'] == $idMaster));
			// Tolgo le truppe dal pianeta di partenza
			$this->addTroop($partec['idVillaggio'],$partec,"-");
		}

		// Elimino il coordinato
		$db->query("DELETE FROM ".COORDINATO." WHERE id = ".(int)$idCoordinato);
		$db->query("DELETE FROM ".COORD_PARTEC." WHERE idCoordinato = ".(int)$idCoordinato);

		$retInfo['done'] = 'Attacco inviato';

		return $retInfo;
	}

	// Aggiunta di un raid
	public function addRaida($troop,$bypass = true)
	{
		global $resourcesManager;

		$info = '';

		// Verifico i dati sulla destinazione / partenza
		$info = $this->checkDestination($troop,$bypass);
		if ($info != '')
			return $info;

		if ($bypass <= 0)
		{
			if (!$this->checkPunteggio($troop['idSender'],$troop['idTarget']))
				return $this->getErrore($troop,'Punteggio');
		}

		// Verifico che ci siano truppe
		$info = $this->checkTroop($troop);
		if ($info != '')
			return $info;

		// Verifico che non ci siano catapulte o padri fondatori
		if (($troop['troop'][17] != '') && ($troop['troop'][17] != 0))
			return utf8_encode("Nei raid non è possibile portare catapulte");
		if (($troop['troop'][100] != '') && ($troop['troop'][100] != 0))
			return utf8_encode("Nei raid non è possibile portare padri fondatori");

    // Verifico il totale delle truppe
    if ($troop['amount'] < MIN_TRUPPE_PER_ATT)
      return "Devi inviare almeno ".MIN_TRUPPE_PER_ATT." truppe.";
    
		// Calcolo quanto ci metto
		$moveTime = TEMPO_RAID+$this->calcolaTempi($troop);// Mezz'ora + tempo di viaggio

		if (DEBUG_MOVE_TIME)
			$moveTime = DEB_SPOST_TIME;

		$troop['start'] = $this->time;
		$troop['end']= $this->time+$moveTime;

		// Inserisco dentro smarty le variabili che mi servono
		$this->sendingReport($troop);

		// Invio la truppa
		$this->sendTroop($troop);
		// Tolgo le truppe dal pianeta di partenza
		$this->addTroop($troop['idVillaggio'],$troop,"-");

		return '';
	}

	// Aggiunta di un attacco
	public function addAttacca($troop,$bypass = true)
	{
		global $resourcesManager;

		$info = '';

		// Verifico i dati sulla destinazione / partenza
		$info = $this->checkDestination($troop,$bypass);
		if ($info != '')
			return $info;

		if ($bypass <= 0)
		{
			// Se non devo bypassare, � il caso che faccio il controllo sui punti
			if (!$this->checkPunteggio($troop['idSender'],$troop['idTarget']))
				return $this->getErrore($troop,'Punteggio');
		}

		// Verifico che ci siano truppe
		$info = $this->checkTroop($troop);
		if ($info != '')
			return $info;

		// Verifico che non ci siano padri fondatori
		if (($troop['troop'][100] != '') && ($troop['troop'][100] != 0))
			return utf8_encode("Negli attacchi non � possibile portare padri fondatori");

		// Calcolo quanto ci metto
		$moveTime = TEMPO_ATTACCO+$this->calcolaTempi($troop);// Mezz'ora + tempo di viaggio

		if (DEBUG_MOVE_TIME)
			$moveTime = DEB_SPOST_TIME;

		$troop['start'] = $this->time;
		$troop['end']= $this->time+$moveTime;

		// Inserisco dentro smarty le variabili che mi servono
		$this->sendingReport($troop);

		// Invio la truppa
		$this->sendTroop($troop);
		// Tolgo le truppe dal pianeta di partenza
		$this->addTroop($troop['idVillaggio'],$troop,"-");

		return '';
	}

	// Aggiunta di un assedio
	public function addAssedio($troop,$bypass = true)
	{
		global $resourcesManager;
		global $loginManager;

		$info = '';

		// Verifico i dati sulla destinazione / partenza
		$info = $this->checkDestination($troop,$bypass);
		if ($info != '')
			return $info;

		if ($bypass <= 0)
		{
			// Se non devo bypassare, � il caso che faccio il controllo sui punti
			$villaggio = $loginManager->getVillInfo($troop['d_x'],$troop['d_y']);
			$ally = false;
			if ($villaggio['idAlleanza'] > 0)	$ally = true;
			// Se non devo bypassare, � il caso che faccio il controllo sui punti
			if (!$this->checkPunteggio($troop['idSender'],$troop['idTarget'],false,$ally))
				return $this->getErrore($troop,'Punteggio');
		}

		// Verifico che ci siano truppe
		$info = $this->checkTroop($troop);
		if ($info != '')
			return $info;

		// Verifico che non ci siano padri fondatori
		if (($troop['troop'][100] != '') && ($troop['troop'][100] != 0))
			return "Negli attacchi non è possibile portare padri fondatori";

    // Verifico il totale delle truppe
    if ($troop['amount'] < MIN_TRUPPE_PER_ATT)
      return "Devi inviare almeno ".MIN_TRUPPE_PER_ATT." truppe.";
    
		$moveTime = 0;
		// Se � il primo scontro, aggiungo semplicemente l'attacco con il tempo di percorrenza
		if (($troop['turno'] == '') || ($troop['turno'] == '0'))
		{
			// Calcolo quanto ci metto
			$moveTime = TEMPO_ASSEDIO+$this->calcolaTempi($troop);// Mezz'ora + tempo di viaggio
		}
		else
		{
			// Se invece � la continuazione di un attacco, il tempo � deciso a priori
			$moveTime = TEMPO_TRA_ATTACCHI/SERVER_SPEED;
		}
		if (DEBUG_MOVE_TIME)
			$moveTime = DEB_SPOST_TIME;

		$troop['start'] = $this->time;
		$troop['end']= $this->time+$moveTime;

		// Inserisco dentro smarty le variabili che mi servono
		$this->sendingReport($troop);

		// Invio la truppa
		$this->sendTroop($troop);
		// Tolgo le truppe dal pianeta di partenza
		$this->addTroop($troop['idVillaggio'],$troop,"-");

		return '';
	}

	// Aggiunta di un rinforzo
	public function addRinforza($troop,$bypass = true)
	{
		global $resourcesManager;
		global $loginManager;

		$info = '';

		// Verifico i dati sulla destinazione / partenza
		$info = $this->checkDestination($troop,$bypass);
		if ($info != '')
			return $info;

		// Verifico che ci siano truppe
		$info = $this->checkTroop($troop);
		if ($info != '')
			return $info;

		// Calcolo quanto ci metto
		$moveTime = TEMPO_RINFORZO+$this->calcolaTempi($troop);
		if (DEBUG_MOVE_TIME)
			$moveTime = DEB_SPOST_TIME;

    // Verifico il totale delle truppe
    if ($troop['amount'] < MIN_TRUPPE_PER_ATT)
    {
      // Se è un rinforzo a me stesso non c'è problema
      $vill = $loginManager->getVillInfo($troop['d_x'],$troop['d_y']);
      if ($vill['idUser'] != $loginManager->user['id'])
        return "Devi inviare almeno ".MIN_TRUPPE_PER_ATT." truppe.";
    }
      
    
		$troop['start'] = $this->time;
		$troop['end']= $this->time+$moveTime;

		// Inserisco dentro smarty le variabili che mi servono
		$this->sendingReport($troop);

		// Invio la truppa
		$this->sendTroop($troop);
		// Tolgo le truppe dal pianeta di partenza
		$this->addTroop($troop['idVillaggio'],$troop,"-");

		return '';
	}

	// Creazione di un nuovo villaggio
	public function addFonda($troop,$bypass = true)
	{
		global $resourcesManager;
		global $loginManager;
		global $db;

		$info = '';

		// Verifico che ci siano truppe
		$info =  $this->checkTroop($troop);
		if ($info != '')
			return $info;

		// Verifico che ci sia la truppa utile a fondare
		if ($troop['troop'][100] < BASE_POPOLAZIONE)
			return "Necessiti di almeno ".BASE_POPOLAZIONE." Padri Fondatori per fondare";

		// Verifico che sia nei limiti della mappa
		if (($troop['d_x'] > MAPPA_DIMX) || ($troop['d_y'] > MAPPA_DIMY))
			return utf8_encode("Il villaggio � oltre i limiti della mappa (".MAPPA_DIMX.'|'.MAPPA_DIMY.')');

		// Verifico i dati sulla destinazione / partenza
		$info = $this->checkDestination($troop);
		if ($info != '')
			return $info;

		// Estraggo i dati per il villaggio di partenza
		$sql = "SELECT * FROM ".VILLAGE." WHERE";
		$sql .= " ( ";
			$sql .= " (x = ".$troop['s_x']." ) && ";
			$sql .= " (y = ".$troop['s_y']." ) ";
		$sql .= " ) ";
		$vill = $db->query($sql,true);

		// Verifico di avere abbastanza talenti
		$user = $loginManager->getUserdata($vill['idUser']);
		$numTalenti = $resourcesManager->calcolaTalenti($vill['idUser'],VILL_FONDATO);
		if ($user['talenti'] < $numTalenti)
			return utf8_encode('Necessiti di almeno '.$numTalenti.' talenti per fondare');

		// Calcolo quanto ci metto
		$moveTime = TEMPO_FONDA+$this->calcolaTempi($troop);
		if (DEBUG_MOVE_TIME)
			$moveTime = DEB_SPOST_TIME;

		$troop['start'] = $this->time;
		$troop['end']= $this->time+$moveTime;

		// Inserisco dentro smarty le variabili che mi servono
		$this->sendingReport($troop);

		// Invio la truppa
		$this->sendTroop($troop);
		// Tolgo le truppe dal pianeta di partenza
		$this->addTroop($troop['idVillaggio'],$troop,"-");

		return '';
	}

	// Creazione di un nuovo villaggio
	public function addColonizza($troop,$bypass = true)
	{
		global $resourcesManager;
		global $loginManager;
		global $db;

		$info = '';

		// Verifico che ci siano truppe
		$info = $this->checkTroop($troop);
		if ($info != '')
			return $info;

		// Verifico che ci sia la truppa utile a fondare
		if ($troop['troop'][100] < BASE_COLONIA)
			return utf8_encode('Necessiti di almeno '.BASE_COLONIA.' Padri Fondatori per colonizzare');

		// Verifico che sia nei limiti della mappa
		if (($troop['d_x'] > MAPPA_DIMX) || ($troop['d_y'] > MAPPA_DIMY))
			return utf8_encode('Il villaggio � oltre i limiti della mappa');

		// Verifico i dati sulla destinazione / partenza
		$info = $this->checkDestination($troop);
		if ($info != '')
			return $info;

		// Estraggo i dati per il villaggio di partenza
		$sql = "SELECT * FROM ".VILLAGE." WHERE";
		$sql .= " ( ";
			$sql .= " (x = ".$troop['s_x']." ) && ";
			$sql .= " (y = ".$troop['s_y']." ) ";
		$sql .= " ) ";
		$vill = $db->query($sql,true);

		// Verifico di avere abbastanza talenti
		$user = $loginManager->getUserdata($vill['idUser']);
		$numTalenti = $resourcesManager->calcolaTalenti($vill['idUser'],VILL_COLONIZZATO);
		if ($user['talenti'] < $numTalenti)
			return utf8_encode('Necessiti di almeno '.$numTalenti.' talenti per colonizzare');

		// Calcolo quanto ci metto
		$moveTime = TEMPO_COLONIZZA+$this->calcolaTempi($troop);
		if (DEBUG_MOVE_TIME)
			$moveTime = DEB_SPOST_TIME;

		$troop['start'] = $this->time;
		$troop['end']= $this->time+$moveTime;

		// Inserisco dentro smarty le variabili che mi servono
		$this->sendingReport($troop);

		// Invio la truppa
		$this->sendTroop($troop);
		// Tolgo le truppe dal pianeta di partenza
		$this->addTroop($troop['idVillaggio'],$troop,"-");

		return '';
	}

	// Esecuzione di 1 raid
	public function updateRaida($troop)
	{

		// Se un attacco � arrivato, aggiorno la situazione su quel villaggio
		global $resourcesManager;
		global $messaggiManager;
		global $casermaManager;
		global $researchManager;
		global $buildManager;
		global $db;
		global $loginManager;

		// ** Algoritmo per l'attacco **

		// Verifico se pu� avvenire l'attacco
		$info = $this->checkDestination($troop,false);
		if ($info != '')
		{
			$this->annullaAttacco($troop,$info);
			return false;
		}

		// Aggiorno la situazione su quel villaggio
		$resourcesManager->updateResource($villDif['id'],$this->time);
		// Estraggo i record aggiornati
		$villDif  = $loginManager->getVillInfo($troop['d_x'],$troop['d_y']);


		$difBuild = $buildManager->getBuildings($villDif['id']);
		// Calcolo le truppe in difesa
		$dif = $this->getDifInfo($villDif,$villDif['imp_raid']);

		// Ottengo le difese fisse del difensore
		$difeseFisse = $this->getDifeseFisse($villDif['id']);

		// Estraggo i dati del villaggio di partenza
		$villAtt = $loginManager->getVillInfo($troop['s_x'],$troop['s_y']);
		$att = $this->getAttInfo($troop);


		// Verifico il punteggio ( lo faccio qui x� mi serve l'id del difensore e nn spreco 1 query solo per questo )
		foreach ($att as $idAtt => $attaccante)
		{

			if (!$this->checkPunteggio($attaccante['idUser'],$villDif['idUser'],false,$ally))
			{
				$msg = $this->getErrore($troop,'Punteggio');
				$this->annullaAttacco($troop,$msg);
					return false;
			}
			// Verifico se pu� colpire questo bersaglio - il bersaglio esiste etc etc, � gi� stato verificato prima
			// l'unica cosa che nn sappiamo � se i vari alleati hanno alleanze o pnb con il bersaglio, quindi � quelle che devo verificare
			// Inoltre potrebbe non essere alleato con chi manda l'attacco perch� � uscito a met�
			if ($idAtt > 0)
			{
				if ($this->checkAlly($attaccante['user']['idAlleanza'],$dif[0]['user']['idAlleanza']))
				{
					$msg = $this->getErrore($troop,'AllyTarget');
					$this->annullaAttacco($troop,$msg);
					return false;
				}
				if (!$this->checkAlly($attaccante['user']['idAlleanza'],$att[0]['user']['idAlleanza'],true))
				{
					$msg = $this->getErrore($troop,'AllyPlayer');
					$this->annullaAttacco($troop,$msg);
					return false;
				}
			}
		}

		$this->cleanCoord($troop);

		$numAtt = $numDif = 0;
		$fineScontro = false;
		$mortiAtt = $mortiDif = array();
		$report = $messageAtt = $messageDif = $messageFin = '';

		$report = $this->eseguiTrappole($dif,$att,$difeseFisse,$mortiAtt,$difBuild,$villDif['id']);

		$tipoAttacco = 'raid';
		if ($troop['mission'] == ATTACCA)
			$tipoAttacco = 'attacco';

		// Ciclo finche nn finisco lo scontro
		$numTurni = 0;
		while (!$fineScontro)
		{
			$repTurno = $this->eseguiTurno($dif,$att,$difeseFisse,$mortiDif,$mortiAtt,$numTurni,$tipoAttacco);
			$report .= REPORT_TURN.$repTurno;

			// Calcolo le truppe dell'attaccante e del difensore
			$numAtt = $this->contaTruppeRinforzi($att);
			$numDif = $this->contaTruppeRinforzi($dif);

			if (($numAtt <= 0) || ($numDif <= 0))
				$fineScontro = true;

			if ($numTurni < 2)
				$fineScontro = false;


			if ((($tipoAttacco == 'raid') && ($numTurni >= TURNI_RAIDA))
					|| (($tipoAttacco == 'attacco') && ($numTurni >= TURNI_ATTACCO)))
					$fineScontro = true;

			$numTurni++;
		}


		// Si leccano le ferite
		$this->arrotondaTruppeRinforzi($att);
		$this->arrotondaTruppeRinforzi($dif);

		// Aggiungo i punti
		$this->addAttPoint($att);
		$this->addDifPoint($dif);

		// Calcolo le truppe dell'attaccante e del difensore
		$numAtt = $this->contaTruppeRinforzi($att);

		// Ottengo username del mittente e del destinatario
		$infoAtt = $loginManager->getUserdata($troop['idUser']);
		$infoDif = $loginManager->getUserdataByVill($villDif['id']);

		$mess = array();
		$mess['tipo'] = MESS_REP_RAZ;
		if ($troop['mission']  == ATTACCA)
			$mess['tipo'] = MESS_REP_ATT;
		$mess['idVillDif'] = $villDif['id'];
		$mess['idVillAtt'] = $villAtt['id'];
		$mess['idAttaccante'] = $villAtt['idUser'];
		$mess['idDifensore'] = $villDif['idUser'];
		$mess['villAtt'] = $villAtt['nome'];
		$mess['villDif'] = $villDif['nome'];
		$mess['titolo'] = $infoAtt['username']." (".$troop['s_x']."|".$troop['s_y'].") vs ".$infoDif['username']." (".$troop['d_x']."|".$troop['d_y'].") ";
		$mess['numAtt'] = $numAttIn;
		$mess['xAtt'] = $villAtt['x'];
		$mess['yAtt'] = $villAtt['y'];
		$mess['xDif'] = $villDif['x'];
		$mess['yDif'] = $villDif['y'];
		$mess['idRinforzi'] = array();
		foreach ((array)$dif as $idDif => $rinfo)
			if ($idDif > 0)
			  $mess['idRinforzi'][] = $rinfo['idUser'];
		$mess['idAttaccanti'] = array();
		foreach ((array)$att as $idAtt => $attaccante)
			if ($idAtt > 0)
				$mess['idAttaccanti'][] = $attaccante['idUser'];

		// Se l'attaccante ha ancora qualcosa..
		if ($numAtt > 0)
		{
			// Calcolo la capienza
			$capacity = $this->getCapacity($att[0]);

			// Assegno le risorse razziate
			$this->effettuaRazzia($att[0],$villDif['id'],$capacity);

			$mess['legno'] = (int)$att[0]['legno'];
			$mess['argilla'] = (int)$att[0]['argilla'];
			$mess['ferro'] = (int)$att[0]['ferro'];
			$mess['pietra'] = (int)$att[0]['pietra'];
			$mess['capacity'] = (int)$capacity;
		}

		// Uso i guaritori e rimando a casa le truppe
		foreach ((array)$att as $idAtt => $attaccante)
		{
			$this->effettuaGuaritori($att[$idAtt],$mortiAtt[$attaccante['idUser']],true);
			$attaccante = $att[$idAtt];
			$numAtt = $this->contaTruppe($attaccante);
			if ($numAtt > 0)
			{
				// Inverto le coordinate di partenza e di arrivo
				$attaccante['troop_array'] = '';
				$this->invertiCoordinate($attaccante);
				$moveTime = $this->calcolaTempi($attaccante);

				if (DEBUG_MOVE_TIME)
					$moveTime = DEB_SPOST_TIME;

				$attaccante['start'] = $this->time;
				$attaccante['end']= $this->time+$moveTime;
				$attaccante['mission'] = RITORNA;

				// Invio le truppe
				$this->sendTroop($attaccante);
			}
		}


		// Aggiorno i dati nella tabella
		$rinforzi = array();
		if ($villDif['imp_raid'])
		{
			foreach ($dif as $idDif => $difensore)
			{
				$this->effettuaGuaritori($dif[$idDif],$mortiDif[$difensore['idUser']],false);
				if ($idDif > 0)
					$rinforzi[] = $difensore;
			}
			$this->aggiornaTruppe($dif[0],$villDif['id']);
			$this->aggiornaTruppeRinforzi($rinforzi,$villDif['id']);
		}

		// Aggiorno lo stato delle torri
		$this->aggiornaDifeseFisse($difeseFisse,$villDif['id']);


		$mess['report'] = $report;
		$mess['infoAtt'] = $messageAtt;
		$mess['infoDif'] = $messageDif;
		// $mess['mortiAtt'] = $this->contaTruppeRinforzi($mortiAtt);

		// Aggiorno la dimensione del villaggio, potrei infatti aver abbattuto qualche torre/trappola
		$buildManager->updateDimVill($villDif['id']);

		$messaggiManager->sendAttReport($mess,$this->time);
	}

	// Esecuzione di 1 assedio
	public function updateAssedio($troop)
	{

		// Se un attacco � arrivato, aggiorno la situazione su quel villaggio
		global $resourcesManager;
		global $casermaManager;
		global $researchManager;
		global $buildManager;
		global $all_buildManager;
		global $db;
		global $loginManager;

		// ** Algoritmo per l'attacco **

		// Visto che parliamo di un assedio, devo verificare se ci sono altri che stanno assediando
		if (!$this->checkConcorrenze($troop))
			return false;

		// Devo estrarre subito i dati del report, mi serve sapere infatti se � il primo turno

		// Inizializzo le varie variabili
		$mortiAtt = $mortiDif = $keepInfo = array();
		$report = $messageAtt = $messageDif = $messageFin = '';
		$numAtt = $numDif = 0;
		$fineScontro = $fineScontroDef = false;

		// Decomprimo i vecchi dati
		$rep = array();
		$rep = unserialize(base64_decode($troop['dati']));
		$annulla = '';
		$firstRound = true;
		if ($rep['turno'] == '')
		{
			$rep['turno'] = 0;
			$rep['report'] = '';
			$rep['mortiAtt'] = '';
			$rep['mortiDif'] = '';
			$rep['keepInfo'] = array();
			$rep['shoot'] = 0;
		}
		else
		{
			$firstRound = false;
			$mortiAtt = $rep['mortiAtt'];
			$mortiDif = $rep['mortiDif'];
			$report = $rep['report'];
			$messageAtt = $rep['messageAtt'];
			$messageDif = $rep['messageDif'];
			$keepInfo = $rep['keepInfo'];
			$messageFin = $rep['messageFin'];
		}

		// Se � gi� iniziato, nn controllo pi�, se annullo a met� � 1 gran gran puttanaio

		// Verifico se pu� avvenire l'attacco
		$info = $this->checkDestination($troop,false);
		if (($info != '') && (!$firstRound))
			$annulla = $info;
		elseif ($info != '')
		{
			$this->annullaAttacco($troop,$info);
			return false;
		}

		// Estraggo i record aggiornati
		$villDif  = $loginManager->getVillInfo($troop['d_x'],$troop['d_y']);
		$bManager = $buildManager;
		$ally = false;
		if ($villDif['idAlleanza'] > 0)
		{
			$ally = true;
			$bManager = $all_buildManager;
		}
		// Aggiorno la situazione su quel villaggio
		if (!$ally)
		{
			$resourcesManager->updateResource($villDif['id'],$this->time);
			$villDif = $loginManager->getVillInfoByID($villDif['id'],true);
		}

		$difBuild = $bManager->getBuildings($villDif['id']);
    
    Report::begin($rep['idReport']);
    Report::time($this->time);
    Report::mura_pre($difBuild[9]['livello'],$difBuild[9]['status']);
      
		$difeseFisse = array();
		if (!$ally) $difeseFisse = $this->getDifeseFisse($villDif['id']);

		$dif = $this->getDifInfo($villDif);

		// Estraggo i dati del villaggio di partenza
		$villAtt = $loginManager->getVillInfo($troop['s_x'],$troop['s_y']);
		$att = $this->getAttInfo($troop);

    Report::target($troop['d_x'],$troop['d_y']);
    Report::maker($troop['idUser']);
    foreach ((array)$att as $attacco)
      Report::att_pre($attacco['idUser'],$attacco['troop']);
      
    foreach ((array)$dif as $difesa)
      Report::dif_pre($difesa['idUser'],$difesa['troop']);
    
    // Verifico il punteggio ( lo faccio qui xè mi serve l'id del difensore e nn spreco 1 query solo per questo )
		foreach ($att as $idAtt => $attaccante)
		{
			if ($annulla != '') break;

			// Verifico il punteggio
			if (!$this->checkPunteggio($attaccante['idUser'],$villDif['idUser'],false,$ally))
			{
				$msg = $this->getErrore($troop,'Punteggio');
				if ($firstRound)
				{
					$this->annullaAttacco($troop,$msg);
					return false;
				}
				else
				{
					$annulla = $msg;
					break;
				}
			}
			// Verifico se pu� colpire questo bersaglio - il bersaglio esiste etc etc, � gi� stato verificato prima
			// l'unica cosa che nn sappiamo � se i vari alleati hanno alleanze o pnb con il bersaglio, quindi � quelle che devo verificare
			// Inoltre potrebbe non essere alleato con chi manda l'attacco perch� � uscito a met�
			if ($idAtt > 0)
			{
				if ($this->checkAlly($attaccante['user']['idAlleanza'],$dif[0]['user']['idAlleanza']))
				{
					$msg = $this->getErrore($troop,'AllyTarget');
					if ($firstRound)
					{
						$this->annullaAttacco($troop,$msg);
						return false;
					}
					else
					{
						$annulla = $msg;
						break;
					}
				}
				if (!$this->checkAlly($attaccante['user']['idAlleanza'],$att[0]['user']['idAlleanza'],true))
				{
					$msg = $this->getErrore($troop,'AllyPlayer');
					if ($firstRound)
					{
						$this->annullaAttacco($troop,$msg);
						return false;
					}
					else
					{
						$annulla = $msg;
						break;
					}
				}
			}
		}

		$this->cleanCoord($troop);

		// Inizializzo le variabili
    if ($rep['turno'] == 0)
		{
			$keepInfo['mura']['livello'] = $difBuild[9]['livello'];
			$keepInfo['mura']['status'] = $difBuild[9]['status'];
			$keepInfo['cata'] = array();
	  }

		// Lo eseguo anche se nn � il primo turno, qualche attaccante potrebbe aver aggiunto nuove catapulte
		foreach ($att as $attacco)
    {
      if ($attacco['dati'] == '')
      {
        if ($troop['mission'] == CATAPULTA)
          $rep['shoot'] += $attacco['troop'][17]*NUM_COLPI_CAT_DEMOLIZ;
        else
          $rep['shoot'] += $attacco['troop'][17]*NUM_COLPI_CAT_ASSEDIO;
        
      }
    }
    Report::imp_raid($keepInfo['imp_raid']);
    Report::cata_colpi_begin($rep['shoot']);
    Report::imp_mission($troop['mission']);
    

		// Lo eseguo anche se nn � il primo turno, qualche attaccante potrebbe non aver ancora incontrato le trappole
		// perch� arrivato in ritardo
		if ($annulla == '')
      $this->eseguiTrappole($dif,$att,$difeseFisse,$mortiAtt,$difBuild,$villDif['id'],$rep['turno'],$ally);

		// Ciclo finche nn finisco lo scontro
		$numTurni = $rep['turno'];
		$numTurniAtt = 0;
		$tipoAttacco = '';

		while (!$fineScontro)
		{
			if ($annulla != '')
			{
				$fineScontro = true;
				$fineScontroDef = true;
				break;
			}
			if ($troop['mission'] == CATAPULTA)
			{
				$tipoAttacco = 'catapulta_nomura';
				if ($difBuild[9]['livello'] > 0)
					$tipoAttacco = 'catapulta';

				if ($villDif['imp_raid'])
					$tipoAttacco = 'catapulta_nomura';
			}
			else
			{
				$tipoAttacco = 'assedio_nomura';
				// Verifico se ha le mura alte
				if ($difBuild[9]['livello'] > 0)
					$tipoAttacco = 'assedio';

				// Mura alte o meno, se escono i difensori sparo a colpo pieno
				if ($villDif['imp_raid'])
					$tipoAttacco = 'assedio_nomura';
			}

			$repTurno = $this->eseguiTurno($dif,$att,$difeseFisse,$mortiDif,$mortiAtt,$numTurni,$tipoAttacco,$villDif['id']);

			// Calcolo le truppe dell'attaccante e del difensore
			$numAtt = $this->contaTruppeRinforzi($att);
			$numDif = $this->contaTruppeRinforzi($dif);
			$numTurni++;
			$numTurniAtt++;

			if ($numAtt <= 0)
			{
				$fineScontroDef = true;
				$fineScontro = true;
			}

			if ($troop['mission'] == CATAPULTA)
			{
				if ($numTurni > TURNI_CATAPULTE)
				{
					$fineScontro = true;
					$fineScontroDef = true;
				}
				if ($numTurniAtt >= TURNI_OGNI_CATAPULTA)
					$fineScontro = true;
			}
			else
			{
				if ($numTurni > TURNI_ASSEDIO)
				{
					$fineScontroDef = true;
					$fineScontro = true;
				}
				if ($numTurniAtt >= TURNI_OGNI_ASSEDIO)
					$fineScontro = true;
			}
		}

		// Si leccano le ferite
		$this->arrotondaTruppeRinforzi($att);
		$this->arrotondaTruppeRinforzi($dif);
    
    // Segnalo nel report
    foreach ((array)$att as $attacco)
      Report::att_post($attacco['idUser'],$attacco['troop']);
      
    foreach ((array)$dif as $difesa)
      Report::dif_post($difesa['idUser'],$difesa['troop']);
    
		// Aggiungo i punti
		$this->addAttPoint($att);
		$this->addDifPoint($dif);

		$this->aggiornaTruppe($dif[0],$villDif['id']);
		$rinforzi = array();
		foreach ($dif as $idDif => $difensore)
			if ($idDif > 0) $rinforzi[] = $difensore;
		$this->aggiornaTruppeRinforzi($rinforzi,$villDif['id']);

		// Spacco tutto se � 1 demolizione
		if (($troop['mission'] == CATAPULTA) && ($annulla == ''))
		{
			$cataResult = array();
			$cataUsate = 0;
			foreach ((array)$att as $attacco)
			{
				$numCata = $attacco['troop'][17];
				// Calcolo il numero di cata che posso utilizzare
				if ($numCata+$cataUsate > LIMITE_CAT_DEMOLIZ)
					$numCata = LIMITE_CAT_DEMOLIZ-$cataUsate;
				if ($numCata > $rep['shoot'])
					$numCata = $rep['shoot'];
				$rep['shoot'] -= $numCata;
				$cataUsate += $numCata;
				$this->eseguiCatapulteRandom($villDif['id'],$numCata,$cataResult,$dif[0]['aric'],$ally);

			}
      Report::cata_colpi_end($rep['shoot']);
      Report::cata_danni($cataResult);

			// Se ho finito i colpi, oppure non ho pi� catapulte, non si va avanti
			// L'assedio finisce qui e tanti saluti
		  if (($rep['shoot'] <= 0) || ($cataUsate == 0))
				$fineScontroDef = true;

			if ($fineScontroDef)
			  Report::cata_no_shoot();
		}
		elseif ($annulla == '')
		{
			$infoCat = '';
			$cataUsate = 0;
			foreach ((array)$att as $attacco)
			{
				$numCata = ceil($attacco['troop'][17]);
				// Calcolo il numero di cata che posso utilizzare
				if ($numCata+$cataUsate > LIMITE_CAT_ASSEDIO)
					$numCata = LIMITE_CAT_ASSEDIO-$cataUsate;
				if ($numCata > $rep['shoot'])
					$numCata = $rep['shoot'];
				$rep['shoot'] -= $numCata;
				$cataUsate += $numCata;
			}
			$infoCat = $this->eseguiCatapulte($villDif['id'],$cataUsate,$dif[0]['aric']);
      $livMura = $infoCat['livello'];
      
      Report::cata_colpi_end($rep['shoot']);
      Report::mura_post($infoCat['livello'],$infoCat['status']);
      
      // Verifico a che livello sono le mura ora
      $difBuild = $buildManager->getBuildings($villDif['id']);
      
			// Se ho finito i colpi, oppure non ho pi� catapulte, non si va avanti
			// L'assedio finisce qui e tanti saluti
			if ((($rep['shoot'] <= 0) || ($cataUsate == 0)) && ($livMura > 0))
			{
			  Report::cata_no_shoot();
				$fineScontroDef = true;
			}

			if (($numDif <= 0) && ($livMura <= 0))
			{
				$fineScontroDef = true;
				$fineScontro = true;
			}
		}

		
		if (!$ally)
    {
      // Aggiorno lo stato delle torri
      $this->aggiornaDifeseFisse($difeseFisse,$villDif['id']);
      // Aggiorno la produzione, potrei aver demolito qualcosa, qualcosa si è abbassato di livello etc
      $resourcesManager->updateProduction($villDif['id'],$this->time);
    } 

		// Verifico se � veramente finito
		if ((!$fineScontroDef) && ($rep['annulla'] == ''))
		{
			// Non � ancora finito lo scontro!
			// Salvo solo i dati temporaneamente e aspetto qualche minuto
			$rep['mortiAtt'] = $mortiAtt;
			$rep['mortiDif'] = $mortiDif;
			$rep['report'] = $report;
			$rep['messageAtt'] = $messageAtt;
			$rep['messageDif'] = $messageDif;
			$rep['messageFin'] = $messageFin;
			$rep['turno'] = $numTurni;
			$rep['keepInfo'] = $keepInfo;

			$mess['report'] = $report;
			$mess['infoAtt'] = $messageAtt;
			$mess['infoDif'] = $messageDif;
			$rep['idReport'] = Report::send(false);

	    $toSend = true;
			// Rimando a fare la stessa missione i miei amichetti
			foreach ((array)$att as $idAtt => $attaccante)
			{
				// Mi segno che ha subito le trappole / aggiorno i dati
				if ($toSend)
					$att[$idAtt]['dati'] = base64_encode(serialize($rep));
				else
					$att[$idAtt]['dati'] = 'trappole';

				$attaccante = $att[$idAtt];
				/*
				$numAtt = $this->contaTruppe($attaccante);
				if ($numAtt > 0)
				{
					 */
					// Inverto le coordinate di partenza e di arrivo
					$attaccante['troop_array'] = '';
					$moveTime = TEMPO_TRA_ATTACCHI/SERVER_SPEED;
					if ($this->isNight())
						$moveTime = TEMPO_TRA_ATTACCHI_NOTTE/SERVER_SPEED;

					if (DEBUG_MOVE_TIME)
					{
						if ($this->isNight())
							$moveTime = DEB_TURN_NIGHT;
						else
							$moveTime = DEB_TURN_TIME;
					}

					$attaccante['start'] = $this->time;
					$attaccante['end']= $this->time+$moveTime;
					$attaccante['mission'] = $troop['mission'];

					// Invio le truppe
					$this->sendTroop($attaccante,$toSend,true);
					$toSend = false;
				/*} */
			}

			return;
		}

    // Uso i guaritori
		foreach ((array)$att as $idAtt => $attaccante)
			$this->effettuaGuaritori($att[$idAtt],$mortiAtt[$attaccante['idUser']],true);

    
		// Aggiorno i dati nella tabella
		$rinforzi = array();
		$userOk = array();
		foreach ($dif as $idDif => $difensore)
		{
			$this->effettuaGuaritori($dif[$idDif],$mortiDif[$difensore['idUser']],false);
			if ($idDif > 0)
				$rinforzi[] = $dif[$idDif];
			$userOk[$difensore['idUser']] = true;
		}
		// Se un morto nn � stato calcolato, lo devo calcolare qui, aggiungendolo ai rinforzi
		foreach ((array)$mortiDif as $idUser => $morti)
			if ($userOk[$idUser] == '')
			{
				// In questo caso questo simpatico pezzo di merda ha ritirato prima che finisse
				$rinf = array();
				$rinf['ric'] = $researchManager->getResearchByUser($idUser);
				$rinf['troop'] = array();
				$rinf['idVillaggio'] = $villDif['id'];
				$rinf['idUser'] = $idUser;
				$this->effettuaGuaritori($rinf,$morti,false);
				$rinforzi[] = $rinf;
			}

		$this->aggiornaTruppe($dif[0],$villDif['id']);
		$this->aggiornaTruppeRinforzi($rinforzi,$villDif['id']);

		$conquistaOk = false;

		if (($annulla == '') && ($troop['mission'] == ASSEDIO) && ($numDif <= 0) && ($numAtt > 0) && ($difBuild[9]['livello'] <= 0) && ($rep['annulla'] == ''))
		{
			// Verifico quindi di avere i talenti per conquistare
			$numTalenti = $resourcesManager->calcolaTalenti($att[0]['idUser'],VILL_CONQUISTATO);
			$infoFond = $resourcesManager->togliTalenti($att[0]['idUser'],$numTalenti);

			$difBuild = $buildManager->getBuildings($villDif['id']);
			if ($infoFond == '')
			{
				// Conquisto il villaggio
				$sql = " UPDATE ".VILLAGE." SET idUser = '".(int)$att[0]['idUser']."' ";
				$sql .= " , tipo = '".VILL_CONQUISTATO."' ";
				$sql .= " , argilla = ".CONQ_ARGILLA_I.",legno = ".CONQ_LEGNO_I.", ferro = ".CONQ_FERRO_I.", pietra = ".CONQ_PIETRA_I." ";
				$sql .= " , mag_argilla = 0,mag_legno = 0, mag_ferro = 0, mag_pietra = 0 ";
				$sql .= " , ris_lastUpdate = '".$this->time."' ";
				$sql .= " , perc_argilla = 0.25, perc_ferro = 0.25, perc_legno = 0.25, perc_pietra = 0.25 ";
				$sql .= " , imp_raid = 0, troop_array = '' ";
				$sql .= " , popolazione = popolazione/5 ";
				$sql .= " WHERE id = ".(int)$villDif['id'];
				$db->query($sql);
				$buildManager->changePlayer($villDif['id']);
				$researchManager->changePlayer($villDif['id'],$villDif['idUser']);
				$casermaManager->changePlayer($villDif['id']);

				$buildManager->deleteStr($villDif['id']);

				// Se ho conquistato, i guaritori hanno fatto rinascere 1 po di truppe
				// sia del villaggio che dei rinforzi, � quindi il caso di rimandare tutti a casina quelli che sono rinati
				$troopVill = array();
				$troopVill['idUser'] = $villDif['idUser'];
				$troopVill['troop'] = $dif[0]['troop'];
				$numDif = $this->contaTruppe($troopVill);
				if ($numDif > 0)
					$this->rimandaTruppe($troopVill,$villDif['x'],$villDif['y']);

				// Rimando i rinforzi
				foreach ((array)$rinforzi as $dif)
				{
					$rinfo = $db->query("SELECT * FROM ".RINFORZI." WHERE idVillaggio = ".(int)$dif['idVillaggio']." && idUser = ".(int)$dif['idUser'],true);
					$this->rimandaTutto($rinfo['id'],$villDif['x'],$villDif['y']);
				}

				// Aggiungo ai messaggi la notizia
				Report::info(REP_INFO_CONQUISTA,$villDif['nome']);

				// Aggiorno la produzione.. ho conquistato quindi si � abbassato tutto
				$resourcesManager->updateProduction($villDif['id'],$this->time);

				// Inserisco le truppe come rinforzi
				foreach ((array)$att as $idAtt => $attaccante)
				{
					$attaccante['troop_array'] = '';
					$numAtt = $this->contaTruppe($attaccante);
					if ($numAtt > 0)
					{
						$attaccante['mission'] = RINFORZA;
						$attaccante['idCoordinato'] = 0;
						$this->updateRinforza($attaccante);
					}
				}
				$conquistaOk = true;
			}
			else
			  Report::info(REP_INFO_NOTALENTI,$infoFond);
		}

		if ((!$conquistaOk) || ($annulla != ''))
		{
			// Rimando le truppe dell'attaccante
			foreach ((array)$att as $idAtt => $attaccante)
			{
				$numAtt = $this->contaTruppe($attaccante);
				if ($numAtt > 0)
				{
					// Inverto le coordinate di partenza e di arrivo
					$attaccante['troop_array'] = '';
					$this->invertiCoordinate($attaccante);
					$moveTime = $this->calcolaTempi($attaccante);

					if (DEBUG_MOVE_TIME)
						$moveTime = DEB_SPOST_TIME;

					$attaccante['start'] = $this->time;
					$attaccante['end']= $this->time+$moveTime;
					$attaccante['mission'] = RITORNA;

					// Invio le truppe
					$this->sendTroop($attaccante);
				}
			}
		}

		if ($annulla != '')
		  Report::info(REP_INFO_FORCE_ANNULLA,$annulla);
		elseif ($rep['annulla'] != '')
		  Report::info(REP_INFO_ANNULLA,'');

    Report::send(true);
    
		// Aggiorno la dimensione del villaggio, potrei infatti aver abbattuto qualche torre/trappola
		// Aggiorno i dati degli utenti, ovviamente se ha conquistato potrebbero esserci decisamente delle variazioni
		if (!$ally)
		{
			$buildManager->updateDimVill($villDif['id']);
			$resourcesManager->updatePoints('',$villDif['idUser']);
		}
		$resourcesManager->updatePoints('',$villAtt['idUser']);
	}

	// Elaborazione di una truppa in rinforzo
	public function updateRinforza($troop)
	{
		global $resourcesManager;
		global $buildManager;
		global $researchManager;
		global $casermaManager;
		global $db;

		// Trovo l'id del pianeta di arrivo
		$sql = "SELECT * FROM ".VILLAGE." WHERE ((x = ".$troop['d_x']." ) && (y = ".$troop['d_y']." )) ";
		$villaggio = $db->query($sql,true);


		// Verifico di chi � il villaggio
		if ($villaggio['idUser'] == $troop['idUser'])
		{
			// Faccio comparire le truppe
			$this->addTroop($villaggio['id'],$troop,"+");

			// Aggiungo le risorse che stavo trasporando
			$resourcesManager->addResources($villaggio['id'],$troop,"+");

			// Aggiorno la coda delle strutture ( visto che potrei aver trasportato risorse )
			$buildManager->checkCoda($villaggio['id'],$this->time);
			// Potrei aver risorse per fare qualchericercha
			$researchManager->checkCoda($villaggio['idUser'],$this->time);
			// Potrei aver qualche truppa in coda in attesa di risorse
			$casermaManager->checkCoda($villaggio['id'],$this->time);
		}
		else
		{
			// Se non � suo il villaggio
			// Le inserisco come rinforzo, solo se � alleato
			$info = $this->checkDestination($troop,false);
			if ($info != '')
			{
				$this->annullaAttacco($troop,$info);
				return false;
			}
			$this->addTroopRinforzo($villaggio['id'],$troop,"+");
		}
	}

	// Elaborazione di una truppa di ritorno
	public function updateRitorno($troop)
	{
		global $resourcesManager;
		global $buildManager;
		global $researchManager;
		global $casermaManager;
		global $db;

		// Trovo l'id del villaggio di arrivo
		$sql = "SELECT * FROM ".VILLAGE." WHERE";
		$sql .= " ( ";
			$sql .= " (x = ".$troop['d_x']." ) && ";
			$sql .= " (y = ".$troop['d_y']." ) ";
		$sql .= " ) ";
		$villaggio = $db->query($sql,true);

		// Verifico se � ancora "mio" il villaggio
		if ($villaggio['idUser'] == $troop['idUser'])
		{
			// E' ancora mio!

			// Faccio tornare le truppe
			$this->addTroop($villaggio['id'],$troop,"+");

			// Aggiungo le risorse che stavo trasporando
			$resourcesManager->addResources($villaggio['id'],$troop,"+");

			// Aggiorno la coda delle strutture
			$buildManager->checkCoda($villaggio['id'],$this->time);
			// Potrei aver risorse per fare qualchericercha
			$researchManager->checkCoda($villaggio['id'],$this->time);
			// Potrei aver qualche truppa in coda in attesa di risorse
			$casermaManager->checkCoda($villaggio['id'],$this->time);
		}
		else
			$this->rimandaTruppe($troop);
	}

	function checkConcorrenze(&$troop)
	{
		global $db;

		// Verifico se io ho gi� qualche turno all'attivo
		if ($troop['dati'] != '')
		{
			// Se ho qualche turno all'attivo, allora sono gli altri che nn devono rompere a me
			// io posso fare come mi pare
			$rep = unserialize(base64_decode($troop['dati']));
			if ($rep['turno'] > 0)
				return true;
		}

		// Verifico se esistono altri assedi in corso per questo villaggio
		$sql = "SELECT * FROM ".TRUPPE." ";
		$sql .= " WHERE d_x = ".(int)$troop['d_x']." && d_y = ".(int)$troop['d_y']." ";
		$sql .= " && id != ".$troop['id']." && mission = ".$troop['mission'];
		if ($troop['idCoordinato'] > 0)
			$sql .= " && idCoordinato != ".(int)$troop['idCoordinato'];
		$sql .= " ORDER BY id ";
		$conc = $db->getData($sql);

		// Devo vedere quale di questi ha gi� iniziato l'assedio
		foreach ((array)$conc as $con)
		{
			// Verifico se ha gi� qualche turno all'attivo
			if ($con['dati'] != '')
			{
				$rep = unserialize(base64_decode($con['dati']));
				if ($rep['turno'] > 0)
				{
					// Ho trovato il mio avversario.. allora, facciamo a botte! yuppy!
					return $this->updateScontro($con,$troop);
				}
			}
		}

		// Se nulla ha dato buon esito, allora si prosegua felicemente
		return true;
	}

	function updateScontro($dife,&$atta)
	{
		global $db;
		global $loginManager;

		// Non sar� mica lo stesso player?
		if ($atta['idUser'] == $dife['idUser'])
		{
			$this->unisciAttacco($atta,$dife);
			return false;
		}

		// Intanto vediamo se sono alleati, se lo sono, faccio tornare a casa l'attaccante
		$uAtt = $loginManager->getUserdata($atta['idUser']);
		$uDif = $loginManager->getUserdata($dife['idUser']);
		if ($uAtt['idAlleanza'] != 0)
		{
			// Hum.. ho un alleanza, se non l'avessi sicuramente non potevo essere alleato
			if ($uAtt['idAlleanza'] == $uDif['idAlleanza'])
			{
				// Vabbeh, allora ditelo! siete alleati e che diamine
				$this->unisciAttacco($atta,$dife);
				return false;
			}
			else
			{
				// Beh potrebbero essere alleati, verifico i patti

				$sql = "SELECT idAlleanza1,tipo FROM ".ALL_DIPLOMAZIA." WHERE ";
				$sql .= " ( idAlleanza1 = ".$uAtt['idAlleanza']." || idAlleanza1 = ".$uDif['idAlleanza']." ) ";
				$sql .= " && ( idAlleanza2 = ".$uAtt['idAlleanza']." || idAlleanza2 = ".$uDif['idAlleanza']." )";
				$sql .= " && (( tipo = 'alleanza') || (tipo = 'pnb'))";
				$patto = $db->query($sql,true);
				if ($patto['idAlleanza1'] != '')
				{
					// Vediamo se � alleanza o pnb va..
					if ($patto['tipo'] == 'alleanza')
					{
						$this->unisciAttacco($atta,$dife);
						return false;
					}
					else
					{
						$this->annullaAttacco($atta,utf8_encode('Su questo villaggio � gi� presente un assedio da parte di un giocatore con cui hai un pnb'));
						return false;
					}
				}
			}
		}

		$this->annullaAttacco($atta,'Un esercito ostile sta assediando il villaggio, il tuo esercito si ritira ');
		return false;
	}

	function getAttInfo($troop)
	{
		global $researchManager;
		global $all_researchManager;
		global $loginManager;
		global $db;

		// Ottengo eventuali altre truppe in coordinato con questa
		$troops = array();
		$troops[0] = $troop;
		if ($troop['idCoordinato'] > 0)
		{
			$att = $db->getData("SELECT * FROM ".TRUPPE." WHERE idCoordinato = ".(int)$troop['idCoordinato']." && id != ".$troop['id']." ORDER BY id ");
			foreach ((array)$att as $attacco)
			{
				//$db->query("DELETE FROM ".TRUPPE." WHERE id = ".(int)$attacco['id']);
				$troops[] = $attacco;
			}
		}

		// Mi faccio dare le ricerche dell'attaccante
		foreach ((array)$troops as $id => $troop)
		{
			if ($troop['idUser'] > 0)
			{
				$troop['user'] = $loginManager->getUserdata($troop['idUser']);
				$troop['troop'] = $this->troopToArray($troop['troop_array']);
				if ($troop['user']['id'] <= 0)
				{
					logAll('Troop:getAttInfo: idUser(1) = 0 '.print_r($troop,true));
				}
				if ($troop['user']['id'] > 0)
				{
					$troop['aric'] = $all_researchManager->getResearch($troop['user']['idAlleanza']);
					$troop['ric'] = $researchManager->getResearchByUser($troop['user']['id']);
					$troop['up'] = $this->getTroopUp($troop['troop'],$troop['ric'],$troop['aric'],true);
				}
			}
			else
			{
				logAll('Troop:getAttInfo: idUser(2) = 0 '.print_r($troop,true));
			}
			$troops[$id] = $troop;
		}

		return $troops;
	}
	function getDifInfo($villDif,$getTroop = true)
	{
		global $researchManager;
		global $all_researchManager;
		global $loginManager;
		global $db;

		$troops = array();
		$troops[0]['troop_array'] = $villDif['troop_array'];
		$troops[0]['idUser'] = $villDif['idUser'];

		// Ottengo i rinforzi
		$rinfo = $db->getData("SELECT * FROM ".RINFORZI." WHERE idVillaggio = '".(int)$villDif['id']."' ORDER BY id");
		foreach ((array)$rinfo as $rin)
			$troops[] = $rin;

		// Mi faccio dare le ricerche del difensore
		foreach ((array)$troops as $id => $troop)
		{
			if ($getTroop)
			{
				$troops[$id]['troop'] = $this->troopToArray($troop['troop_array']);
				if ($troop['idUser'] > 0)
				{
					$user = $loginManager->getUserdata($troop['idUser']);
					$troops[$id]['aric'] = $all_researchManager->getResearch($user['idAlleanza']);
					$troops[$id]['ric'] = $researchManager->getResearchByUser($troop['idUser']);
					$troops[$id]['up'] = $this->getTroopUp($troops[$id]['troop'],$troops[$id]['ric'],$troops[$id]['aric'],false);
					$troops[$id]['user'] = $user;
				}
				else if ($villDif['idAlleanza'] > 0)
				{
					$troops[$id]['aric'] = $all_researchManager->getResearch($villDif['idAlleanza']);
					$troops[$id]['ric'] = $researchManager->getResearchByUser(-1);
					$troops[$id]['up'] = $this->getTroopUp($troops[$id]['troop'],$troops[$id]['ric'],$troops[$id]['aric'],false);
					$troops[$id]['user'] = array();
					$troops[$id]['user']['idAlleanza'] = $villDif['idAlleanza'];

				}
				else
				{
					logga('Troop:getDifInfo 1 - idUser = 0, idAlly = 0');
				}
			}
			else
			{
				$troops[$id]['troop'] = array();
				if ($troop['idUser'] > 0)
				{
					$user = $loginManager->getUserdata($troop['idUser']);
				}
				else if ($villDif['idAlleanza'] > 0)
				{
					$troops[$id]['user'] = array();
					$troops[$id]['user']['idAlleanza'] = $villDif['idAlleanza'];
				}
				else
				{
					logga('Troop:getDifInfo 2 - idUser = 0, idAlly = 0');
				}

			}

		}

		return $troops;
	}

	function annullaAttacco($troop,$motivo = '',$all = true)
	{
		global $messaggiManager;
		global $db;

		// Inverto le coordinate di partenza e di arrivo
		$troops = array();
		$troops[] = $troop;

		// Estraggo eventuali altri attacchi coonnessi a questo
		if (($all) && ($troop['idCoordinato'] > 0))
		{
			$troops = array();
			$att = $db->getData("SELECT * FROM ".TRUPPE." WHERE idCoordinato = ".(int)$troop['idCoordinato']);
			foreach ((array)$att as $attacco)
				$troops[] = $attacco;
		}

		// Compilo il testo
		$testo = "Il tuo attacco &grave;stato annullato \n";
		if ($motivo != '') $testo = $motivo;

		foreach ((array)$troops as $troop)
		{
			// Invio un messaggio dove lo informo del perch� � stato annullatio
			$messaggiManager->sendSystemMessage($testo,'Attacco annullato',$troop['idUser'],$this->time);
			if ($troop['troop_array'] != '')
				$troop['troop'] = $this->troopToArray($troop['troop_array']);
			$this->invertiCoordinate($troop);
			$moveTime = $this->calcolaTempi($troop);

			if (DEBUG_MOVE_TIME)
				$moveTime = DEB_SPOST_TIME;

			$troop['start'] = $this->time;
			$troop['end']= $this->time+$moveTime;
			$troop['mission'] = RITORNA;

			// Invio le truppe
			$this->sendTroop($troop);

			// Lo elimino dalla lista ( in particolare se � 1 coordinato � utile )
			$db->query("DELETE FROM ".TRUPPE." WHERE id = ".$troop['id']);
		}
	}

	function cleanCoord($troop)
	{
		global $db;
		if ($troop['idCoordinato'] > 0)
			$db->query("DELETE FROM ".TRUPPE." WHERE idCoordinato = ".(int)$troop['idCoordinato']);
	}

	function unisciAttacco($troop,$dest)
	{
		global $db;
		global $loginManager;
		global $all_researchManager;

		// Intanto, fammi 1 po capire.. era gi� 1 coordinato?
		$idCoordinato = $dest['idCoordinato'];
		// Se quello che c'� gi� in assedio non era un coordinato, da ora lo �
		if ($idCoordinato == 0)
		{
			// E ti pareva?
			// Creiamone 1 noi.. sfaticati!
			$db->query("INSERT INTO ".COORDINATO." SET idCreatore = 0");
			$idCoordinato = $db->getLastId(COORDINATO);
			// Lo elimino, non deve esistere, mi serviva solo 1 id che nn poteva essere gi� stato utilizzato
			$db->query("DELETE FROM ".COORDINATO." WHERE id = ".(int)$idCoordinato);
			$db->query("UPDATE ".TRUPPE." SET idCoordinato = ".(int)$idCoordinato." WHERE id = ".(int)$dest['id']);
		}

		// Estraggo eventuali altri attacchi coonnessi a questo
		$troops = array();
		if ($troop['idCoordinato'] > 0)
		{
			$att = $db->getData("SELECT * FROM ".TRUPPE." WHERE idCoordinato = ".(int)$troop['idCoordinato']);
			foreach ((array)$att as $attacco)
				$troops[] = $attacco;
		}
		else
			$troops[] = $troop;

		// Verifico il massimo dei partecipanti al coordinato
		$part = $db->query("SELECT COUNT(*) as num FROM ".TRUPPE." WHERE idCoordinato = ".(int)$idCoordinato,true);
		$uDest = $loginManager->getUserdata($dest['idUser']);
		$ric = $all_researchManager->getResearch($uDest['idAlleanza']);
		$max = $ric[14]['livello']+2;

		foreach ((array)$troops as $troop)
		{
			// Per ogni partecipante ora va fatta un analisi per sapere se pu� partecipare
			// Sono gi� un partecipante? se cos� �
			$isPart = $db->query("SELECT * FROM ".TRUPPE." WHERE idCoordinato = ".(int)$idCoordinato." && idUser = ".(int)$troop['idUser'],true);
			if (isSetID($isPart['id']))
			{
				// Non importa in quanti sono, sono sempre il benvenuto
				// Devo solo sommare le truppe

				$troop['troop'] = $this->troopToArray($troop['troop_array']);
				$isPart['troop'] = $this->troopToArray($isPart['troop_array']);
				foreach ($troop['troop'] as $idTr => $tr)
					if ($isPart['troop'][$idTr] != '')
						$isPart['troop'][$idTr] += $tr;
					else
						$isPart['troop'][$idTr] = $tr;

				$isPart['troop_array'] = $this->troopToString($isPart['troop']);

				$db->query("UPDATE ".TRUPPE." SET troop_array = '".addslashes($isPart['troop_array'])."' WHERE id = ".(int)$isPart['id']);
				$db->query("DELETE FROM ".TRUPPE." WHERE id = ".(int)$troop['id']);

				// Se aggiungo delle cata, devo aggiornare il numero di colpi a disposizione
				// Vediamo se � necessario
				if ($troop['troop'][17] > 0)
				{
					// Direi che � necessario, sommo quindi le cata
					$rep = unserialize(base64_decode($dest['dati']));
					if ($troop['mission'] == CATAPULTA)
						$rep['shoot'] += $troop['troop'][17]*NUM_COLPI_CAT_DEMOLIZ;
					else
						$rep['shoot'] += $troop['troop'][17]*NUM_COLPI_CAT_ASSEDIO;
					// Aggiorno
					$dati = base64_encode(serialize($rep));
					$db->query('UPDATE '.TRUPPE.' SET dati = "'.addslashes($dati).'" WHERE id = '.(int)$dest['id']);
				}
			}
			else if (($part['num']+1) <= $max)
			{
				// Posso entrare, entriamo dunque
				// Elimino l'attacco attuale e ne creo uno nuovo
				// L'attacco principale tra 1 po viene eliminato, meglio sdoppiarlo
				$troop['idCoordinato'] = $idCoordinato;
				$troop['end'] = $dest['end'];
				$troop['troop'] = $this->troopToArray($troop['troop_array']);
				$this->sendTroop($troop,false);
				$part['num']++;
				$db->query("DELETE FROM ".TRUPPE." WHERE id = ".(int)$troop['id']);
			}
			else
			{
				// Con me siamo in troppi, devo tornare a casa
				$this->annullaAttacco($troop,utf8_encode('A questo attacco partecipano gi� '.$max.' giocatori, aumenta il livello della ricerca ').$ric[14]['nome'],false);
				return;
			}
		}



	}

	function rimandaTruppe(&$troop,$s_x = '',$s_y = '')
	{
		global $db;

		// Argh!, o non � mio.. oppure � stato falciato.. sob sob
		// Cerco 1 villaggio vicino per il player
		$dest = array();
		$troop['mission'] = RITORNA;

		$troop['s_x'] = $troop['d_x'];
		$troop['s_y'] = $troop['d_y'];
		if ($s_x != '')
			$troop['s_x'] = $s_x;
		if ($s_y != '')
			$troop['s_y'] = $s_y;

		$sql = "SELECT id,x,y FROM ".VILLAGE." WHERE idUser = ".(int)$troop['idUser']." ";
		$villaggi = $db->getData($sql);
		foreach ((array)$villaggi as $vill)
		{
			$troop['d_x'] = $vill['x'];
			$troop['d_y'] = $vill['y'];
			// Calcolo la distanza
			$dist = $this->calcolaTempi($troop);
			if (($dest['x'] == '') || ($dest['dist'] > $dist))
			{
				$dest['x'] = $vill['x'];
				$dest['y'] = $vill['y'];
				$dest['dist'] = $dist;
			}
		}

		if ($dest['x'] != '')
		{
			$troop['d_x'] = $dest['x'];
			$troop['d_y'] = $dest['y'];

			if (DEBUG_MOVE_TIME)
				$dest['dist'] = DEB_SPOST_TIME;
			$troop['end'] = $this->time+$dest['dist'];
			$this->sendTroop($troop);
		}
		else
			logga('Troop: Sucidio truppe..'.print_r($troop,true));
	}


	// Calcolo il tempo di percorrenza date le coordinate
	public function calcolaTempi(&$troop,$missione = '')
	{
		global $casermaManager;

		if (!$troop['troop'])
			$troop['troop'] = $this->troopToArray($troop['troop_array']);


		$tempoBase = 0;
		if ($missione != '')
		{
			if ($missione == RAIDA)
				$tempoBase = TEMPO_RAID;
			elseif ($missione == ATTACCA)
				$tempoBase = TEMPO_ATTACCO;
			elseif ($missione == CATAPULTA)
				$tempoBase = TEMPO_ASSEDIO;
			elseif ($missione == ASSEDIO)
				$tempoBase = TEMPO_ASSEDIO;
		}

		$velocita = 100;

		foreach ((array)$troop['troop'] as $id => $quantita)
			if (($id != '') && ($quantita > 0))
				if ($casermaManager->dati[$id]['speed'] < $velocita)
					$velocita = $casermaManager->dati[$id]['speed'];

		if ($velocita < 1)
			$velocita = 1;
		if ($velocita == 100)
			return $tempoBase;

		$velocita *= SERVER_SPEED;

		$x = abs($troop['s_x']-$troop['d_x']);
		$y = abs($troop['s_y']-$troop['d_y']);


		return (pow((pow($x,2)+pow($y,2)),0.5)*3600)/$velocita+$tempoBase;
	}

	// Verifica che esista il il villaggio di destinazione
	// e che non sia uguale a quello di partenza
	function checkDestination(&$coord,$soloEsistenza = true)
	{
		global $db;
		global $loginManager;

		// Verifico che non sia lo stesso villaggio
		if (($coord['s_x'] == $coord['d_x']) && ($coord['s_y'] == $coord['d_y']))
			return utf8_encode("\nIl villaggio di partenza e di destinazione coincidono");

		// Verifico che esista il villaggio di destinazione
		$villaggio = $loginManager->getVillInfo($coord['d_x'],$coord['d_y'],true);
		if ($villaggio['id'] == '')
		{
			// Se non esiste il villagigo, devo vedere se sto colonizzando o fondando
			// Oppure sto facendo altro
			if (($coord['mission'] == FONDA) || ($coord['mission'] == COLONIZZA)) return '';
			else return utf8_encode("\nIl villaggio di destinazione (".$coord['d_x']."|".$coord['d_y'].") non esiste.");
		}
		if ($soloEsistenza) return '';

		// Dato che la estraggo.. perch� non aggiornarla e tenerla buona per il futuro?
		$coord['idTarget'] = $villaggio['idUser'];

		if ($coord['mission'] == COORDINATO) return '';

		// Devo vedere chi sono io
		$partenza = $loginManager->getVillInfo($coord['s_x'],$coord['s_y'],true);

		// Dato che la estraggo.. perch� non aggiornarla e tenerla buona per il futuro?
		$coord['idSender'] = $partenza['idUser'];


		// Verifico se � un attacco di qualche tipo
		if ((($coord['mission'] == FONDA) || ($coord['mission'] == COLONIZZA)) && ($villaggio['id'] != ''))
			return utf8_encode("Puoi fondare / colonizzare solo negli spazi vuoti!");
		elseif (($coord['mission'] == ASSEDIO) || ($coord['mission'] == RAIDA) || ($coord['mission'] == ATTACCA) || ($coord['mission'] == CATAPULTA))
		{
			// Non posso auto-attaccarmi
			if ($partenza['idUser'] == $villaggio['idUser'])
				return utf8_encode("Il bersaglio non pu� essere un tuo villaggio  (".$coord['d_x']."|".$coord['d_y'].")");

			// Verifico se ho un alleanza
			$mitt = $loginManager->getUserdata($partenza['idUser']);
			if ($mitt['idAlleanza'] > 0)
			{
				// Verifico se � un villaggio alleanza quello che sto attaccando
				if ($villaggio['idAlleanza'] > 0)
				{
					// Potrebbe essere un villaggio alleanza alleato o addirittura un mio villaggio alleanza
					if ($villaggio['idAlleanza'] == $mitt['idAlleanza'])
						return utf8_encode("Non puoi attaccare un avamposto della tua alleanza! (".$coord['d_x']."|".$coord['d_y'].") ".$villaggio['nome']." ");

					// Ok nn sono la stessa alleanza.. ma potrebbero avere dei patti di alleanza
					if ($this->checkAlly($mitt['idAlleanza'],$villaggio['idAlleanza'],false))
						return utf8_encode("Il bersaglio non pu� essere un tuo alleato o un alleanza con cui hai un patto di non belligeranza (".$coord['d_x']."|".$coord['d_y'].") ");
				}
				else
				{
					// Se ho un alleanza devo verificare che non si un mio alleato quello che sto attaccando
					$dest = $loginManager->getUserdata($villaggio['idUser']);
					// Se non ha alleanza non  � un mio alleato
					if ($dest['idAlleanza'] > 0)
					{
						if ($mitt['idAlleanza'] == $dest['idAlleanza'])
							return utf8_encode("Il bersaglio non pu� essere il villaggio di un tuo alleato  (".$coord['d_x']."|".$coord['d_y'].") ".$dest['username']);

						if ($this->checkAlly($mitt['idAlleanza'],$dest['idAlleanza'],false))
							return utf8_encode("Il bersaglio non pu� essere un tuo alleato o un alleanza con cui hai un patto di non belligeranza (".$coord['d_x']."|".$coord['d_y'].") ").$dest['username'];
					}
				}
			}

			// Non posso conquistare 1 villaggio alleanza
			if ((($coord['mission'] == ASSEDIO) || ($coord['mission'] == RAIDA) || ($coord['mission'] == ATTACCA)) && ($villaggio['idAlleanza'] > 0))
				return utf8_encode("Non � possibile razziare / attaccare / conquistare un avamposto. (".$coord['d_x']."|".$coord['d_y'].") ");
		}
		elseif (($coord['mission'] == RITORNA) && ($villaggio['idUser'] != $coord['idUser']))
			return utf8_encode("Il bersaglio deve essere un tuo villaggio (".$coord['d_x']."|".$coord['d_y'].")");
		elseif ($coord['mission'] == RINFORZA)
		{
			// Nei rinforzi devo assicurarmi che il bersaglio sia un mio villo o un villo alleato
			if (($villaggio['idUser'] == 0) && ($villaggio['idAlleanza'] > 0))
			{
				// Si tratta di un villaggio alleanza, verifico se � della mia alleanza
				$mitt = $loginManager->getUserdata($partenza['idUser']);
				if ($villaggio['idAlleanza'] == $mitt['idAlleanza'])
					return ''; // Tutto ok, � la mia alleanza
				// Magari � un alleanza alleata alla mia
				if (!$this->checkAlly($mitt['idAlleanza'],$villaggio['idAlleanza'],true))
					return utf8_encode("Puoi rinforzare solo i tuoi avamposti, o quelli delle alleanza a te alleate");
			}
			elseif ($partenza['idUser'] != $villaggio['idUser'])
			{
				// Se non � mio, potrebbe essere alleato
				// Se per� io o lui non abbiamo alleanza � evidente che nn possiamo essere alleati
				$mitt = $loginManager->getUserdata($partenza['idUser']);
				if ($mitt['idAlleanza'] <= 0)
					return utf8_encode("Puoi rinforzare solo i tuoi villaggi o i villaggi dei tuoi alleati  (".$coord['d_x']."|".$coord['d_y'].") ").$dest['username'];
				$dest = $loginManager->getUserdata($villaggio['idUser']);
				if ($dest['idAlleanza'] <= 0)
					return utf8_encode("Puoi rinforzare solo i tuoi villaggi o i villaggi dei tuoi alleati  (".$coord['d_x']."|".$coord['d_y'].") ").$dest['username'];
				// Ok abbiamo entrambi 1 alleanza..
				if ($mitt['idAlleanza'] != $dest['idAlleanza'])
				{
					if (!$this->checkAlly($mitt['idAlleanza'],$dest['idAlleanza'],true))
						return utf8_encode("Puoi rinforzare solo i tuoi villaggi o i villaggi dei tuoi alleati  (".$coord['d_x']."|".$coord['d_y'].") ").$dest['username'];
				}
			}
		}
		return '';
	}

	// Verifico che ci sia almeno un ometto
	// Adeguo anche la quantit� di truppe alla disponibilit� del villaggio
	function checkTroop(&$troop)
	{
		global $resource;
		global $db;
		global $loginManager;

		$numTruppe = 0;
		$troop['troop_array'] = '';

		// Estraggo i dati per il villaggio di partenza
		$vill = $loginManager->getVillInfo($troop['s_x'],$troop['s_y'],true);
		$vill['troop'] = $this->troopToArray($vill['troop_array']);

		// Adeguo la quantit� di truppe alla disponibilit�
		foreach ((array)$troop['troop'] as $id => $quantita)
			if ($quantita > 0)
			{
				if ($quantita < $vill['troop'][$id])
					$numTruppe += $quantita;
				else
				{
					$numTruppe += $vill['troop'][$id];
					$troop['troop'][$id] = $vill['troop'][$id];
				}
			}

		// Mi segno il totale di truppe
		$troop['amount'] = $numTruppe;

		// Nessuna truppa
		if ($numTruppe == 0)
			return 'Non ci sono truppe da inviare';

		// Tutto apposto
		return '';
	}

	// Crea la pagina per mostrare i dettagli del viaggio
	function sendingReport(&$troop)
	{
		global $smarty;

		if ($troop['mission'] == ATTACCA)
			$troop['missione'] = 'Attacco';
		if ($troop['mission'] == RAID)
			$troop['missione'] = 'Raid';
		if ($troop['mission'] == FONDA)
			$troop['missione'] = 'Fonda';
		if ($troop['mission'] == RINFORZA)
			$troop['missione'] = 'Rinforza';
		if ($troop['mission'] == RITORNA)
			$troop['missione'] = 'Ritorno';
		if ($troop['mission'] == ASSEDIO)
			$troop['missione'] = 'Assedia';

		$troop['capacita'] = $this->getCapacity($troop);
		$troop['arrivo'] = date("d-m H:i:s",$troop['end']);
		$troop['partenza'] = date("d-m H:i:s",$troop['start']);
		$troop['durata'] = $troop['end']-$troop['start'];

		$smarty->assign("send",true);
		$smarty->assign("report",$troop);
	}

	// Tolgo/Aggiungo truppe di 1 villaggio
	function addTroop($idVill,&$troop,$operation = "+")
	{
		global $resource;
		global $db;


		// Se mi viene passata una stringa, la trasformo in array
		// Altrimenti non serve
		if ($troop['troop_array'] != '')
			$troop['troop'] = $this->troopToArray($troop['troop_array']);

		// Ottengo le truppe del villaggio
		$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id='".(int)$idVill."'",true);
		// Trasformo le truppe attuali in array
		$vill['troop'] = $this->troopToArray($vill['troop_array']);

		// Creo un nuovo array
		$result = array();
		// Faccio il merge dei due array

		if ($vill['troop'])
			foreach ($vill['troop'] as $id => $quantita)
				if (($id != '') && ($quantita > 0))
					$result['troop'][$id] = $quantita;

		if ($troop['troop'])
			foreach ($troop['troop'] as $id => $quantita)
				if (($id != '') && ($quantita > 0))
					if ($operation == '+')
						$result['troop'][$id] += $quantita;
					else
						$result['troop'][$id] -= $quantita;

		// Aggiorno i dati del villaggio
		$sql = "UPDATE ".VILLAGE." ";
		$sql .= " SET troop_array = '".$this->troopToString($result['troop'])."'";
		$sql .= " WHERE id = ".(int)$idVill;
		$db->query($sql);
	}

	// Tolgo/Aggiungo truppe in rinforzo di 1 villaggio
	function addTroopRinforzo($idVill,&$troop,$operation = "+")
	{
		global $resource;
		global $db;

		// Se mi viene passata una stringa, la trasformo in array
		// Altrimenti non serve
		if ($troop['troop_array'] != '')
			$troop['troop'] = $this->troopToArray($troop['troop_array']);


		// Vedo se il player in questione ha gi� qualche truppa su quel villaggio
		$rinfo = $db->query("SELECT * FROM ".RINFORZI." WHERE idUser = '".$troop['idUser']."' && idVillaggio = '".(int)$idVill."'",true);
		if ($rinfo['id'] != '')
		{
			// Se ho gi� truppe, devo semplicemente aggiungerle

			// Trasformo le truppe attuali in array
			$rinfo['troop'] = $this->troopToArray($rinfo['troop_array']);

			// Creo un nuovo array
			$result = array();

			// Faccio il merge dei due array
			foreach ((array)$rinfo['troop'] as $id => $quantita)
				if (($id != '') && ($quantita > 0))
					$result['troop'][$id] = $quantita;

			foreach ((array)$troop['troop'] as $id => $quantita)
				if (($id != '') && ($quantita > 0))
					if ($operation == '+')
						$result['troop'][$id] += $quantita;
					else
						$result['troop'][$id] -= $quantita;

			if ($operation == '-')
			{
				// Se sto sottraendo, � possibile che io abbia tolto tutti i rinforzi
				// Conto il numero di truppe che rimarrebbero
				$numTruppe = $this->contaTruppe($result);
				if ($numTruppe <= 0)
				{
					// Nel caso non ci siano pi� truppe, � il caso che il record venga eliminato
					$db->query("DELETE FROM ".RINFORZI." WHERE id = ".(int)$rinfo['id']);
					// Fine
					return;
				}

				// Nel caso in cui mi rimangano truppe, proseguo con il codice, aggiornando quindi le truppe
			}

			// Aggiorno i dati del rinforo
			$sql = "UPDATE ".RINFORZI." ";
			$sql .= " SET troop_array = '".$this->troopToString($result['troop'])."'";
			$sql .= " WHERE id = ".(int)$rinfo['id'];
			$db->query($sql);

		}
		else
		{
			if ($operation == '-')
			{
				// Se non ho il record, devo sottrarre.. qui gatta ci cova
				logga("Troop: addTroopRinforzo, tentativo di sottrarre truppe che non esistono, idUser:".$troop['idUser'].",vill:".$idVill);
				return;
			}

			// Se non ho truppe gi� in rinforzo al villaggio.. devo creare un nuovo record con queste truppe
			$sql = " INSERT INTO ".RINFORZI." SET ";
			$sql .= " troop_array = '".$this->troopToString($troop['troop'])."'";
			$sql .= " ,idVillaggio = '".(int)$idVill."' ";
			$sql .= " ,idUser = '".$troop['idUser']."' ";
			$db->query($sql);
		}
	}

	// Inserisco il record relativo alla flotta ( e cron )
	function sendTroop(&$troop,$enableCron = true,$assedio = false)
	{
		global $cron;
		global $db;

		$troop_array = $this->troopToString($troop['troop'],$assedio);

		$sql = "INSERT INTO log_truppe SET ";
		$sql .= "idUser='".$troop['idUser']."', ";
		$sql .= "mission='".$troop['mission']."', ";
		$sql .= "amount='".$troop['amount']."', ";
		$sql .= "troop_array='".$troop_array."', ";
		$sql .= "start= '".$troop['start']."', ";
		$sql .= "end='".$troop['end']."', ";
		$sql .= "legno='".$troop['legno']."', ";
		$sql .= "argilla='".$troop['argilla']."', ";
		$sql .= "ferro='".$troop['ferro']."', ";
		$sql .= "pietra='".$troop['pietra']."', ";
		$sql .= "s_x='".$troop['s_x']."', ";
		$sql .= "s_y='".$troop['s_y']."', ";
		$sql .= "d_x='".$troop['d_x']."', ";
		$sql .= "d_y='".$troop['d_y']."', ";
		$sql .= "dati='".$troop['dati']."', ";
		$sql .= "idCoordinato=".(int)$troop['idCoordinato'].",";
		$sql .= "data=".time().", ";
		$sql .= "t_data=".(int)$this->time." ";
		$db->query($sql);


		// Faccio partire la truppa
		$sql = "INSERT INTO ".TRUPPE." SET ";
		$sql .= "idUser='".$troop['idUser']."', ";
		$sql .= "mission='".$troop['mission']."', ";
		$sql .= "amount='".$troop['amount']."', ";
		$sql .= "troop_array='".$troop_array."', ";
		$sql .= "start= '".$troop['start']."', ";
		$sql .= "end='".$troop['end']."', ";
		$sql .= "legno='".$troop['legno']."', ";
		$sql .= "argilla='".$troop['argilla']."', ";
		$sql .= "ferro='".$troop['ferro']."', ";
		$sql .= "pietra='".$troop['pietra']."', ";
		$sql .= "s_x='".$troop['s_x']."', ";
		$sql .= "s_y='".$troop['s_y']."', ";
		$sql .= "d_x='".$troop['d_x']."', ";
		$sql .= "d_y='".$troop['d_y']."', ";
		$sql .= "dati='".$troop['dati']."', ";
		$sql .= "idCoordinato=".(int)$troop['idCoordinato'];
		$db->query($sql);

		if ($enableCron)
		{
			// Aggiungo il cron all'arrivo
			if (($troop['mission'] == FONDA) || ($troop['mission'] == COLONIZZA))
				$cron->add($troop['end'],CRON_FONDAZIONE,$db->getLastId(TRUPPE));
			else
				$cron->add($troop['end'],CRON_TRUPPE,$db->getLastId(TRUPPE));
		}
	}

	// Inverto le coordinate di partenza e di arrivo
	function invertiCoordinate(&$troop)
	{
		$x = $troop['d_x'];
		$y = $troop['d_y'];

		$troop['d_x'] = $troop['s_x'];
		$troop['d_y'] = $troop['s_y'];

		$troop['s_x'] = $x;
		$troop['s_y'] = $y;
	}

	// Arrotondo le truppe
	public function arrotondaTruppe(&$troop)
	{
		if ($troop['troop'])
			foreach ($troop['troop'] as $id => $quantita)
				if (($id != '') && ($quantita > 0))
				{
					// Arrotondo
					$morti = ($quantita*10)%10;
					$quantita = floor($quantita);
					if ($morti >= 8)
						$quantita += 1;
					$troop['troop'][$id] = $quantita;
				}
				else
					$troop['troop'][$id] = 0;
	}
	// Arrotondo le truppe
	public function arrotondaTruppeRinforzi(&$rinforzi)
	{
		foreach ((array)$rinforzi as $rinfo)
			$this->arrotondaTruppe($rinfo);
	}

	// Torna un array con tutti i rinforzi
	function getRinforzi($idVill,$decimali = false)
	{
		global $db;

		// Ottengo i rinforzi
		$rinfo = $db->getData("SELECT * FROM ".RINFORZI." WHERE idVillaggio = '".(int)$idVill."'");

		$count = 0;
		$rinforzi = array();
		foreach ($rinfo as $rin)
		{
			$rinforzi[$count]['idRinforzo'] = $rin['id'];
			$rinforzi[$count]['idUser'] = $rin['idUser'];
			$rinforzi[$count]['troop'] = $this->troopToArray($rin['troop_array'],$decimali);
			$count++;
		}
		return $rinforzi;
	}

	// Applica la percentuale di guaritura alle truppe
	function calcolaSopravvissuti(&$troop,$percentuale)
	{
		// logga(print_r($troop,true).' - percentuale : '.$percentuale);
		foreach ((array)$troop as $id => $quantita)
			$troop[$id] = $quantita*((float)$percentuale);
	}

	// Valorizza $troop['troop'] partendo da $troop['troop_array']
	function troopToArray($stringa,$decimali = false)
	{
		$truppa = explode(TROOP_DIVIDER, $stringa);
		$troop = array();
		foreach($truppa as $truppe)
		{
			$dettagli = explode(TROOP_IDSEP,$truppe);
			if ($dettagli[0] != '')
				if ($decimali)
					$troop[$dettagli[0]] = $dettagli[1];
				else
					$troop[$dettagli[0]] = floor($dettagli[1]);
		}
		return $troop;
	}

	// Valorizza $troop['troop_array'] partendo da $troop['troop']
	function troopToString(&$array,$decimali = false)
	{
		$stringa = '';

		foreach ((array)$array as $id => $quantita)
			if (($id != '') && ($quantita > 0))
				if ($decimali)
					$stringa .= $id.TROOP_IDSEP.$quantita.TROOP_DIVIDER;
				else
					$stringa .= $id.TROOP_IDSEP.floor($quantita).TROOP_DIVIDER;
		return $stringa;
	}

	// Conta il numero di truppe partendo da $troop['troop']
	function contaTruppe(&$troop,$assedio = false)
	{
		global $casermaManager;

		$num = 0;
		foreach ((array)$troop['troop'] as $id => $quantita)
			if (($id != '') && ($quantita > 0))
				if ((!$assedio) || (($assedio) && ($casermaManager->dati[$id]['assedio'] == true)))
					$num += $quantita;

		return floor($num);
	}

	function contaTruppeRinforzi(&$rinforzi,$assedio = false)
	{
		$num = 0;
		foreach ((array)$rinforzi as $rinfo)
			$num += $this->contaTruppe($rinfo,$assedio);

		return floor($num);
	}

	// Date le truppe nell'array $troop['troop'], assegna queste truppe al villaio
	function aggiornaTruppe(&$troop,$idVill)
	{
		global $db;

		$sql = "UPDATE ".VILLAGE." SET ";
		$sql .= " troop_array = '".$this->troopToString($troop['troop'])."' ";
		$sql .= " WHERE id = ".(int)$idVill;
		$db->query($sql);
	}

	function aggiornaTruppeRinforzi(&$rinforzi,$idVill)
	{
		global $db;
		foreach ((array)$rinforzi as $rinfo)
		{
			// Verifico se ho ancora truppe
			$num = $this->contaTruppe($rinfo);
			if ($num > 0)
			{
				$rin = $db->query("SELECT * FROM ".RINFORZI." WHERE idUser = '".(int)$rinfo['idUser']."' && idVillaggio = '".(int)$idVill."'",true);
				if ($rin['id'] != '')
				{
					// Aggiorno
					$sql = "UPDATE ".RINFORZI." SET ";
					$sql .= " troop_array = '".$this->troopToString($rinfo['troop'])."' ";
					$sql .= " WHERE id = ".(int)$rin['id'];
				}
				else
				{
					// Aggiungo
					$sql = "INSERT INTO ".RINFORZI." SET ";
					$sql .= " troop_array = '".$this->troopToString($rinfo['troop'])."', idUser = '".(int)$rinfo['idUser']."', idVillaggio = '".(int)$idVill."'";
				}
				$db->query($sql);
			}
			else
			{
				// Elimino il rinforzo
				$sql = "DELETE FROM ".RINFORZI." WHERE idUser = '".(int)$rinfo['idUser']."' && idVillaggio = '".(int)$idVill."' ";
				$db->query($sql);
			}
		}
	}


	// Calcola quanto pu� razziare ed effettua la razzia sottraendo le risorse dal villaggio destinazione
	function effettuaRazzia(&$troop,$idVill,$capacity)
	{
		global $db;

		// Calcolo quante risorse sto gi� trasportando
		$capacity -= $troop['legno'];
		$capacity -= $troop['ferro'];
		$capacity -= $troop['argilla'];
		$capacity -= $troop['pietra'];

		// Se ho ancora spazio nella stiva
		if ($capacity > 0)
		{

			// Ottengo le risorse del pianeta
			$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$idVill,true);

			$maxResources = $vill['mag_legno']+$vill['mag_ferro']+$vill['mag_argilla']+$vill['mag_pietra'];
			if ($maxResources > 0)
				$percent = $capacity/$maxResources;
			else
				$percent = 0;

			if ($percent > 1)
				$percent = 1;

			$razziato['legno'] = floor($vill['mag_legno']*$percent);
			$razziato['ferro'] = floor($vill['mag_ferro']*$percent);
			$razziato['argilla'] = floor($vill['mag_argilla']*$percent);
			$razziato['pietra'] = floor($vill['mag_pietra']*$percent);

			// Aggiorno le risorse del villaggio
			$sql = " UPDATE ".VILLAGE." SET ";
			$sql .= " mag_legno = mag_legno - ".(int)$razziato['legno'];
			$sql .= " , mag_ferro = mag_ferro - ".(int)$razziato['ferro'];
			$sql .= " , mag_argilla = mag_argilla - ".(int)$razziato['argilla'];
			$sql .= " , mag_pietra = mag_pietra - ".(int)$razziato['pietra'];
			$sql .= " WHERE id = ".(int)$vill['id'];
			$db->query($sql);

			// Aggiungo queste risorse alle truppe
			$troop['legno'] += $razziato['legno'];
			$troop['ferro'] += $razziato['ferro'];
			$troop['argilla'] += $razziato['argilla'];
			$troop['pietra'] += $razziato['pietra'];
		}
	}

	// Richiede in ingresso $troop['troop'], se non � valorizzato prova a convertirlo da troop_array e torna un intero che definisce la capienza
	function getCapacity(&$troop)
	{
		global $casermaManager;

		if ($troop['troop'] == '')
			$troop['troop'] = $this->troopToArray($troop['troop_array']);

		$capienza = 0;

		if ($troop['troop'])
			foreach ($troop['troop'] as $id => $quantita)
				if (($id != '') && ($quantita > 0))
					$capienza += ((int)$quantita)*($casermaManager->dati[$id]['capienza']);

		return $capienza;
	}

	// Esecuzione di un turno di combattimento
	function eseguiTurno(&$difesa,&$attaccante,&$difeseFisse,&$mortiDifese,&$mortiAttacco,$turno,$tipoAttacco = 'raid',$idVillaggio = '')
	{
		global $casermaManager;
		global $messaggiManager;
		global $buildManager;

		$first = false;
		if ($turno == 0)
			$first = true;

		$assedio = false;
		$raid = false;
		$attacco = false;
		$assedio = false;
		$muraAlte = false;

		if ($tipoAttacco == 'raid')
			$raid = true;
		elseif ($tipoAttacco == 'attacco')
			$attacco = true;
		elseif ($tipoAttacco == 'catapulta')
		{
			$attacco = true;
			$muraAlte = true;
		}
		elseif ($tipoAttacco == 'catapulta_nomura')
			$attacco = true;
		elseif ($tipoAttacco == 'assedio')
		{
			$assedio = true;
			$muraAlte = true;
		}
		elseif ($tipoAttacco == 'assedio_nomura')
			$assedio = true;

		// Copio le truppe del difensore,attaccante e rinforzo
		// Mi servono per fare in modo che nessuno dei 2 abbia la precedenza, ad attaccare son sempre le truppe
		// Vecchie e mai quelle gi� decimate, analogamente mi serve x il report
		$oldDif = $difesa;
		$oldAtt = $attaccante;
		$oldDifeseFisse = $difeseFisse;

		// Faccio 1 giro di danno fisso

		// Calcolo le truppe dell'attaccante e del difensore
		$numAtt = $this->contaTruppeRinforzi($attaccante,false);
		$numDif = $this->contaTruppeRinforzi($difesa,false);

		$info = '';

		// Difese fisse
		foreach ((array)$difeseFisse as $idDif => $difes)
		{
			// Il numero di attacchi dipende dal livello
			// E il livello dipende dalle vite..
			$status = $buildManager->calcolaLivello($idDif,$difes['vite']);
			$numAttacchi = $status['livello'];
			// Ogni colpo vale come 10 ometti..
			$numDif += $numAttacchi*PESO_DIFESEFISSE;

      Report::torri_pre($status['livello'],$status['status']);
		  for ($i = 0; $i < $numAttacchi; $i++ )
			{
				// Ok, presa la difesa, decido la truppa offensiva
				$kill = $this->getRandomTroop($attaccante,$muraAlte);
				if ($kill['idAtt'] > 0)
				{
					// Vedo che tipo di truppe c'� in ballo
					$tipoAtt = $casermaManager->dati[$kill['idAtt']]['difesa']['tipo'];
					// Ok, scontro!
					$morti = $casermaManager->difese[$idDif]['attacco'][$tipoAtt]/$casermaManager->dati[$kill['idAtt']]['difesa']['valore'];

					if ($morti > 1)	$morti = floor($morti);
					else	$morti = ceil($morti);

					// Uccido..
					$mortiAttacco[$kill['idPlayer']][$kill['idAtt']] += $morti;
					$attaccante[$kill['idPlayer']]['troop'][$kill['idAtt']] -= $morti;
          
          Report::torri_shot($attaccante[$kill['idPlayer']]['idUser'],$kill['idAtt'],$morti);

					// Concedo i punti
				  $difesa[0]['punti'] += $morti;
				}
			}
		}

		// Ciclo per le truppe dell'attaccante
		foreach ((array)$oldAtt as $idAtt => $attac)
		foreach ((array)$attac['troop'] as $idTroop => $quantitaAtt)
		{
			if ($quantitaAtt > 0)
				// Ciclo per le torrette
				foreach ((array)$difeseFisse as $idDif => $difes)
				{
					$tipoDif = 'edifici';
					$status = $buildManager->calcolaLivello($idDif,$difes['vite']);
					if ($status['livello'] == 0)
						$status['livello'] = 1;
					$quantitaDif = $status['livello'] * PESO_DIFESEFISSE;
          $preStatus = $status;
          
					// Ok, scontro!
					$morti = $quantitaAtt*($casermaManager->dati[$idTroop]['attacco'][$tipoDif]/$casermaManager->difese[$idDif]['difesa']['valore']);
					if ($numDif != 0)
						$morti *= ($quantitaDif/$numDif);
					else
						$morti = 0;
					if ($muraAlte)
						$morti *= ASS_LIMITATORE_DIF;
					if ($raid)
						$morti *= LIMITATORE_RAID;

					if ($morti > 1)	$morti = floor($morti);
					else	$morti = ceil($morti);

					// Uccido..
					$difeseFisse[$idDif]['vite'] -= $morti;

					$status = $buildManager->calcolaLivello($idDif,$difeseFisse[$idDif]['vite']);

					$difeseFisse[$idDif]['livello'] = $status['livello'];
					$difeseFisse[$idDif]['status'] = $status['status'];
          
          Report::att_torri($attac['idUser'],$idTroop,$morti,$preStatus['livello'],$preStatus['status'],$status['livello'],$status['status']);
          Report::torri_post($status['livello'],$status['status']);
				}
		}
    

		$this->combattimento($attaccante,$oldAtt,$difesa,$mortiDifese,$numDif,$raid,$muraAlte,$first);
		$this->combattimento($difesa,$oldDif,$attaccante,$mortiAttacco,$numAtt,$raid,$muraAlte,$first,true);
	}

	function combattimento(&$realAtt,&$attaccante,&$difensore,&$mortiDifensore,$numDif,$raid = true, $muraAlte = false,$first = false,$roundDifesa = false)
	{
		global $casermaManager;

		foreach ((array)$attaccante as $idAttaccante => $attac)
		foreach ((array)$attac['troop'] as $idAtt => $quantitaAtt)
		{
			if (($quantitaAtt > 0) && ((!$first) || ($casermaManager->dati[$idAtt]['first'])) && ((!$muraAlte) || (($muraAlte) && ($casermaManager->dati[$idAtt]['assedio'] == true))))
			{
				// Ok, presa la truppa devo ciclare per tutte le truppe del difensore
				foreach ((array)$difensore as $idDifensore => $difens)
				foreach ((array)$difens['troop'] as $idDif => $quantitaDif)
				{
					if ($quantitaDif > 0)
					{
						// Vedo che tipo di truppe c'� in ballo
						$tipoDif = $casermaManager->dati[$idDif]['difesa']['tipo'];
						// Ok, scontro!
						$valAtt = $casermaManager->dati[$idAtt]['attacco'][$tipoDif]*(1+$attac['up'][$idAtt]*0.01);
						$valDif = $casermaManager->dati[$idDif]['difesa']['valore']*(1+$difens['up'][$idDif]*0.01);

						$morti = 0; 

						if (($valDif > 0) && ($numDif > 0))
							$morti = $quantitaAtt*($valAtt/$valDif)*($quantitaDif/$numDif);;
						if (($muraAlte) && ($roundDifesa))
							$morti *= ASS_LIMITATORE_DIF;
						if (($muraAlte) && (!$roundDifesa))
							$morti *= ASS_LIMITATORE_ATT;
						if ($raid)
							$morti *= LIMITATORE_RAID;

						if ($morti > 1)	$morti = floor($morti);
						else	$morti = ceil($morti);

						// Mi assicuro di non uccidere pi� truppe di quante ce ne sono
						// Altrimenti quando riporto in vita ne riporto in vita di pi�!
						if ($morti > $quantitaDif)
							$morti = $quantitaDif;

						$mortiDifensore[$difens['idUser']][$idDif] += $morti;
						$difensore[$idDifensore]['troop'][$idDif] -= $morti;

						debugInfo('<br>'.$quantitaAtt.' ['.$idAtt.'] attacca '.$quantitaDif.' ['.$idDif.'] - Morti: '.$morti);

            if ($roundDifesa)
              Report::dif_kill($attac['idUser'],$idAtt,$difens['idUser'],$idDif,$morti);
            else
              Report::att_kill($attac['idUser'],$idAtt,$difens['idUser'],$idDif,$morti);
            
						// Aggiungo i punti
						$realAtt[$idAttaccante]['punti'] += $morti;
					}
					else
						debugInfo('<br>nessun difensore.. '.$idAtt.' vs '.$idDif);
				}
			}
			else
				debugInfo('<br>nessun attaccante.. '.$idAtt);
		}
	}

	function getRandomTroop(&$attaccante,$assedio = false)
	{
		global $casermaManager;

		$numTruppe = $this->contaTruppeRinforzi($attaccante);

		// Calcolo la percentuale per ogni truppa
		$kill = array();
		$kill['idAtt'] = 0;
		$kill['idPlayer'] = 0;

		$perc = array();
		if ($numTruppe > 0)
		{
			foreach ($attaccante as $idPlayer => $troop)
				foreach ($troop['troop'] as $id => $quantita)
					if ((!$assedio) || (($assedio) && ($casermaManager->dati[$id]['assedio'] == true)))
						$perc[$idPlayer][$id] = $quantita/$numTruppe;
		}
		else
			return $kill;


		// Tiro un random da 0 a 100
		$random = mt_rand(1,100);
		if ($random > 0)
			$random /= 100.0;
		else
			$random = 1;

		$somma = 0;
		foreach ((array)$perc as $idPlayer => $percs)
			foreach ((array)$percs as $id => $percentuale)
			{
				$somma += $percentuale;
				if ($random <= $somma)
				{
					$kill['idAtt'] = $id;
					$kill['idPlayer'] = $idPlayer;
					return $kill;
				}
			}

		// Se per qualche motivo nn entra nel random di prima, becco il primo che capita e colpisco lui
		foreach ($attaccante as $idPlayer => $troop)
				foreach ($troop['troop'] as $id => $quantita)
					if ((!$assedio) || (($assedio) && ($casermaManager->dati[$id]['assedio'] == true)))
					{
						$kill['idAtt'] = $id;
						$kill['idPlayer'] = $idPlayer;
						return $kill;
					}

		// Qualcosa non ha funzionato nel random
		return $kill;
	}

	// Eseguo i danni delle catapulte
	function eseguiCatapulte($idVill,$numCata,&$difRic)
	{
		global $casermaManager;
		global $buildManager;

		if ($numCata > LIMITE_CAT_ASSEDIO)
			$numCata = LIMITE_CAT_ASSEDIO;

		$fatt = $casermaManager->dati[17]['attacco']['edifici']*(1-0.005*$difRic[8]['livello']);
		$danno = $numCata*$fatt;
		$status = $buildManager->danneggia($idVill,9,$danno,$this->time);

    return $status;
	}
  
	// Eseguo i danni delle catapulte
	function eseguiCatapulteRandom($idVill,$numCata,&$result,&$difRic,$ally = false)
	{
		global $casermaManager;
		global $buildManager;
		global $all_buildManager;

		if ($numCata <= 0)
			return '';
		if ($numCata > LIMITE_CAT_DEMOLIZ)
			$numCata = LIMITE_CAT_DEMOLIZ;

		$ob = array();
		$muraFake = 0;
		$idMura = 9;
		if (!$ally)
		{
			$mura = '';
			$builds = $buildManager->getBuildings($idVill,$this->time);
			foreach ($builds as $build)
				$ob[] = $build;

			// Aggiungo 5 fake target
			for ($i = 0; $i < FAKE_TARGET; $i++)
				$ob[] = array();

			// Verifico se le mura sono alte, in quel caso, aggiunto tot target mura
			// In questo modo le mura sono 1 target privilegiato
			if ($builds[$idMura]['livello'] > 0)
			{
				$muraFake = MURA_TARGET+$builds[$idMura]['livello'];
				for ($i = 0; $i < $muraFake; $i++)
					$ob[] = $builds[$idMura];
			}
		}
		else
		{
			$builds = $all_buildManager->getBuildings($idVill,$this->time);
			foreach ($builds as $build)
				$ob[] = $build;

			// Aggiungo 5 fake target
			for ($i = 0; $i < FAKE_TARGET_ALLY; $i++)
				$ob[] = array();

			// Verifico se le mura sono alte, in quel caso, aggiunto tot target mura
			// In questo modo le mura sono 1 target privilegiato
			$idMura = 1;
			if ($builds[$idMura]['livello'] > 0)
			{
				$muraFake = MURA_TARGET_ALLY+$builds[$idMura]['livello'];
				for ($i = 0; $i < $muraFake; $i++)
					$ob[] = $builds[$idMura];
			}
		}

		$numOb = sizeof($ob)-$muraFake;

		$totColpi = (int)($numCata/CATA_PER_BERSAGLIO);
		// Se fossero 0, ne metto almeno 1
		if ($numCata < CATA_PER_BERSAGLIO)
			$totColpi++;

		$fatt = $casermaManager->dati[17]['attacco']['edifici']*(1-RIDUZIONE_FORTIFICA*$difRic[8]['livello']);
		$danno = ($numCata*$fatt)/$totColpi;

		// Cerco 3 bersagli random
		for ($i = 0; $i < $totColpi; $i++)
		{
			$target = rand(0,$numOb+$muraFake);
			$obb = $ob[$target];

			// logga("Target : ".$target."/".$numOb." , obb:".print_r($obb,true).' , '.print_r($ob,true));
			if (($obb != array()) && ($obb['livello'] > 0))
			{
				$status = $buildManager->danneggia($idVill,$obb['id'],$danno,$this->time,$ally);
				if ($status['oldLivello'] > 0)
				{
					if ($result[$obb['id']]['old'] == '')
					{
						$result[$obb['id']]['old'] = $status['oldLivello'];
						$result[$obb['id']]['nome'] = $obb['nome'];
					}
					$result[$obb['id']]['num']++;
					$result[$obb['id']]['act'] = $status['livello'];
					$result[$obb['id']]['sta'] = round($status['status'],2);
				}
				else
				{
					$result['miss']['num']++;
					$result['miss']['nome'] = 'miss';
				}
			}
			else
			{
				$result['miss']['num']++;
				$result['miss']['nome'] = 'miss';
			}

			if ($obb['id'] == $idMura)
			{
				if ($result[$idMura]['act'] > 0)
					$muraFake = MURA_TARGET_ALLY+$result[$idMura]['act'];
				else
					$muraFake = 0;
			}
		}
		return $result;
	}

	function comprimiCataResult($cataResult)
	{
		$info = array();
		foreach ((array)$cataResult as $result)
		{
			if ($result['nome'] == 'miss')
			{
				$info[] = "Non viene danneggiato nulla di rilvante [b]".$result['num']."[/b] volte";
			}
			else
			{
				if ($result['act'] == 0)
				{
					$txt = "[b]".$result['nome']."[/b] viene raso al suolo ";
					$txt .= " dal livello [b]".$result['old']."[/b] in [b]".$result['num']."[/b] colpi";
					$info[] = $txt;
				}
				else
				{
					$txt = "[b]".$result['nome']."[/b] ";
					$txt .= " dal livello [b]".$result['old']."[/b] al livello [b]".$result['act']."[/b] (".round($result['sta'],2)."%)";
					$txt .= " in [b]".$result['num']."[/b] colpi";
					$info[] = $txt;
				}
			}
		}
		if (sizeof($info) > 0)
			return "[cata]Le catapulte danneggiano: \n[size=1]".implode("\n",$info).'[/size][/cata]';
		else
			return '';

	}
	function mergeCataResult($cata1,$cata2)
	{
		foreach ((array)$cata2 as $id => $cat)
		{
			if ($cata1[$id])
			{
				// Se esiste gi� devo fare il merge

				// Prendo il livello vecchio pi� alto
				if ($cata1[$id]['old'] < $cat['old'])	$cata1[$id]['old'] = $cat['old'];
				// Prendo il nuovo livello, pi� basso, a parit� di livello prendo lo status pi� basso
				if ($cata1[$id]['act'] > $cat['act'])
				{
					$cata1[$id]['act'] = $cat['act'];
					$cata1[$id]['sta'] = $cat['sta'];
				}
				elseif (($cata1[$id]['act'] == $cat['act']) && ($cata1[$id]['sta'] > $cat['sta']))
					$cata1[$id]['sta'] = $cat['sta'];
				// Sommo il numero di colpi necessari
				$cata1[$id]['num'] += $cat['num'];
			}
			else
			{
				// Se manca, lo aggiungo
				$cata1[$id] = $cat;
			}
		}

		return $cata1;
	}

	// Esegue il calcolo dei morti per le trappole
	function eseguiTrappole(&$dif,&$att,$difeseFisse,&$mortiAtt,$difBuild,$idVillaggio,$numTurno = 0,$ally = false)
	{
		global $messaggiManager;
		global $buildManager;

		$info = '';

		$oldAtt = $att;
		// 8 -> esperto
		// 10 -> trappole

		/*
		 * trappole = fattEdificio * fattDifens * fattAttacc  * fattRand
		 ** fattEdificio = (lvlTrap*TRAP_CONST_LVL)
		 ** fattDifens = 1+(difRic/100)+(lvlTrap/100)
		 ** fattRand = +- TRAPP_CONST_RAND%
		 * fattAttacc = ((TRAP_CONST_DIF+difRic)-attRic)/(TRAP_CONST_ATT-difRic)
		 */

		$lvlTrap = $difBuild[10]['livello'];
 		if ($lvlTrap <= 0)
			return '';

		$numMortiTrappole = 0;
		$numPlayer = 0;

		// Verifico la vita delle trappole
		$maxDanno = ceil($buildManager->calcolaVite(10,$difBuild[10]['livello'],$difBuild[10]['status'],$ally));

		$trapp = array();
		$actDanno = 0;
		// Calcolo i danni teorici


		$difRic = $dif[0]['ric'][8]['livello'];
		if ($ally) $difRic = ALL_LIV_RICERCA_TRAPPOLE;

		$fattEdificio = $lvlTrap*0.02+0.1;
		if ($lvlTrap > 20)
			$fattEdificio = ($lvlTrap-20)/10+0.7;

		$fattDifens = 1+($difRic/100)+($lvlTrap/100);

		$fattRand = (100-TRAP_CONST_RAND*0.5+rand(0,TRAP_CONST_RAND))/100.0;
		foreach ($att as $idAtt => $attaccante)
		{
			if ($attaccante['dati'] == '')
			{
				$numPlayer++;
				$attRic = $attaccante['ric'][9]['livello'];

				$fattAttac = ((TRAP_CONST_DIF+$difRic)-$attRic)/(TRAP_CONST_ATT-$difRic);
				$fattTrappola = $fattEdificio*$fattDifens*$fattAttac+$fattRand;
				if ($fattTrappola > 0)
				{
					// Uccido in base alla percentuale che ho tirato fuori
					foreach ($attaccante['troop'] as $idTroop => $quantitaAtt)
						if ($quantitaAtt > 0)
						{
							// Ok ne devono morire in quantit� come deciso prima
							$morti = $quantitaAtt * $fattTrappola/100;
							if ($morti > 1)	$morti = floor($morti);
							else	$morti = ceil($morti);

							$trapp[$idAtt][$idTroop] = $morti;
							$actDanno += $morti;
						}
				}
			}
		}

		// Se supero la vita delle trappole, riproporziono la cosa
		$fattMorti = 1.0;
		if ($actDanno > $maxDanno)
			$fattMorti = $maxDanno/$actDanno;

		foreach ($att as $idAtt => $attaccante)
		{
			if ($attaccante['dati'] == '')
			{
				// Uccido in base alla percentuale che ho tirato fuori
				foreach ($attaccante['troop'] as $idTroop => $quantitaAtt)
					if (($quantitaAtt > 0) && ($trapp[$idAtt][$idTroop] > 0))
					{
						$morti = (int)($trapp[$idAtt][$idTroop]*$fattMorti);
						$mortiAtt[$attaccante['idUser']][$idTroop] += $morti;
						$att[$idAtt]['troop'][$idTroop] -= $morti;
			      $numMortiTrappole += $morti;
            // Aggiungo le info al report
            Report::trap_morti($attaccante['idUser'],$idTroop,$morti);
					}
			}
		}

		// Per assicurarmi che nn ci siano errori di approssimazione, se ho superato il cap
		// segno che ho ucciso il numero 'corretto' di truppe
		if ($actDanno > $maxDanno)
			$numMortiTrappole = $maxDanno;

		if (($numPlayer <= 0) && ($numTurno > 0))
			return '';

		if ($numMortiTrappole > 0)
		{
		  // Estraggo le trappole prima
      $build = $buildManager->getBuildings($idVillaggio);
      // Le danneggio
      $trapp = $buildManager->danneggia($idVillaggio,10,$numMortiTrappole,$this->time,$ally);
      // Aggiungo le info al report
      Report::trap_danno($build[10]['livello'], $build[10]['status'], $trapp['livello'], $trapp['status']);
      
      // Concedo i punti
			$dif[0]['punti'] += $numMortiTrappole;
		}
    
		return $messaggiManager->comprimiReport($dif,$att,$difeseFisse,$dif,$oldAtt,$difeseFisse,utf8_encode($info));
	}

	function rimandaTutto($idRinforzo,$s_x = '',$s_y = '')
	{
		global $db;
		global $mappa;

		$rinfo = array();
		if (($s_x == '') || ($s_y == ''))
		{
			$sql = "SELECT ".VILLAGE.".x, ".VILLAGE.".y ,".RINFORZI.".* ";
			$sql .= " FROM ".VILLAGE." JOIN ".RINFORZI." ON ".VILLAGE.".id = ".RINFORZI.".idVillaggio ";
			$sql .= " WHERE ".RINFORZI.".id = ".(int)$idRinforzo;
			$rinfo = $db->query($sql,true);
			$s_x = $rinfo['x'];
			$s_y = $rinfo['y'];
		}
		else
			$rinfo = $db->query("SELECT * FROM ".RINFORZI." WHERE id = ".(int)$idRinforzo,true);

		$troop['s_x'] = $s_x;
		$troop['s_y'] = $s_y;

		// Devo trovare il villaggio di chi mi ha mandato i rinforzi che � pi� vicino a me
		$dest = $mappa->getNearVillage($rinfo['idUser'],$s_x,$s_y);
		if ($dest['x'] != '')
			$this->ritiraTutto($idRinforzo,$dest['x'],$dest['y'],$rinfo['idUser'],$this->time);
		else
		{
			logga('Troop: Sucidio rinforzi..'.print_r($rinfo,true));
			$db->query("DELETE FROM ".RINFORZI." WHERE id = ".(int)$idRinforzo);
		}
	}

	function ritiraTutto($idRinforzo,$x = '',$y = '',$idUser = '',$time = 0)
	{
		global $db;
		global $mappa;

		$this->time = $time;
		if ($this->time == 0)
			$this->time = time();

		$sql = "SELECT ".RINFORZI.".*, ".VILLAGE.".x,".VILLAGE.".y ";
		$sql .= " FROM ".RINFORZI." JOIN ".VILLAGE." ON ".RINFORZI.".idVillaggio = ".VILLAGE.".id WHERE ";
		$sql .= " ".RINFORZI.".id = '".(int)$idRinforzo."' && ".RINFORZI.".idUser = '".(int)$idUser."'";
		$rinfo = $db->query($sql,true);

		// Se st� cercando di fregarmi, gli rispondo che non � aria
		if ($rinfo['id'] == '')
			return 'Non vi sono truppe da richiamare.';

		// Se x e y sono vuote, devo trovare il villaggio pi� vicino
		if (($x == '') || ($y == ''))
		{
			$dest = $mappa->getNearVillage($idUser,$rinfo['x'],$rinfo['y']);
			$x = $dest['x'];
			$y = $dest['y'];
		}

		// Mando le truppe in ritorno
		$troop = array();
		$troop['s_x'] = $rinfo['x'];
		$troop['s_y'] = $rinfo['y'];
		$troop['d_x'] = (int)$x;
		$troop['d_y'] = (int)$y;
		$troop['idUser'] = $idUser;
		$troop['mission'] = RITORNA;
		$troop['troop'] = $this->troopToArray($rinfo['troop_array']);
		$troop['amount'] = $this->contaTruppe($troop);

		$info = $this->checkDestination($troop);
		if ($info != '')
			return $info;

		$moveTime = $this->calcolaTempi($troop);
		if (DEBUG_MOVE_TIME)
			$moveTime = DEB_SPOST_TIME;

		$troop['start'] = $this->time;
		$troop['end']= $this->time+$moveTime;


		// Elimino il rinforzo
		$sql = "DELETE FROM ".RINFORZI." WHERE id = ".(int)$idRinforzo;
		$db->query($sql);

		// Invio le truppe
		$this->sendTroop($troop);
		// Mostro a video il report di invio truppe
		$this->sendingReport($troop);
	}
	function ritira($idRinforzo,$x,$y,$idUser,$troop,$time = '')
	{
		global $db;
		global $loginManager;
		global $mappa;

		$this->time = $time;
		if ($this->time == '')
			$this->time = time();

		$sql = "SELECT ".RINFORZI.".*, ".VILLAGE.".x,".VILLAGE.".y ";
		$sql .= " FROM ".RINFORZI." JOIN ".VILLAGE." ON ".RINFORZI.".idVillaggio = ".VILLAGE.".id WHERE ";
		$sql .= " ".RINFORZI.".id = '".(int)$idRinforzo."' && ".RINFORZI.".idUser = '".(int)$idUser."'";
		$rinfo = $db->query($sql,true);

		// Se st� cercando di fregarmi, gli rispondo che non � aria
		if ($rinfo['id'] == '')
			return "Non vi sono truppe da richiamare.";

    if (($x == '') || ($y == ''))
		{
			$dest = $mappa->getNearVillage($idUser,$rinfo['x'],$rinfo['y']);
			$x = $dest['x'];
			$y = $dest['y'];
		}

		// Mando le truppe in ritorno
		$troop['s_x'] = $rinfo['x'];
		$troop['s_y'] = $rinfo['y'];
		$troop['d_x'] = (int)$x;
		$troop['d_y'] = (int)$y;
		$troop['idUser'] = $idUser;
		$troop['mission'] = RITORNA;

		$ut = $loginManager->user;
		$bypass = $ut['bypassAttacchi'];

		$info = $this->checkDestination($troop,$bypass);
		if ($info != '')
			return $info;

		// Guardo se ho truppe a sufficienza
		$rinfo['troop'] = $this->troopToArray($rinfo['troop_array']);
		$numTruppe = 0;
		if (($troop['troop'] != '') && (sizeof($troop['troop']) > 0))
			foreach ($troop['troop'] as $id => $quantita)
				if ($quantita > 0)
				{
					if ($quantita > $rinfo['troop'][$id])
					{
						$troop['troop'][$id] = $rinfo['troop'][$id];
						$numTruppe += $rinfo['troop'][$id];
					}
					else
						$numTruppe += $quantita;
				}

		$troop['amount'] = $numTruppe;

		$moveTime = $this->calcolaTempi($troop);
		if (DEBUG_MOVE_TIME)
			$moveTime = DEB_SPOST_TIME;

		$troop['start'] = $this->time;
		$troop['end']= $this->time+$moveTime;

		// Aggiorno il rinforzo
		$this->addTroopRinforzo($rinfo['idVillaggio'],$troop,"-");

		// Invio le truppe
		$this->sendTroop($troop);
		// Mostro a video il report di invio truppe
		$this->sendingReport($troop);
	}

	function getDifeseFisse($idVill)
	{
		global $buildManager;
		global $casermaManager;

		// Ottengo le strutture del villaggio
		$buildings = $buildManager->getBuildings($idVill);
		$difese = array();

		// Ciclo per tutte le possibili difese e vedo se son presenti
		foreach ((array)$casermaManager->difese as $id => $difesa)
			if ($buildings[$id]['livello'] > 0)
			{
				$difesa = $buildings[$id];
				$difese[$id] = $difesa;
				$difese[$id]['id'] = $id;
				$difese[$id]['viteBase'] = $buildManager->calcolaVite($id,$difesa['livello'],$difesa['status']);
				$difese[$id]['vite'] = $difese[$id]['viteBase'];
			}

		return $difese;
	}

	function aggiornaDifeseFisse(&$difese,$idVill)
	{
		global $buildManager;
		foreach ((array)$difese as $idDif => $difesa)
		{
			$danno = $difesa['viteBase']-$difesa['vite'];
			if ($danno > 0)
				$buildManager->danneggia($idVill,$idDif,$danno,$this->time);
		}
	}

	function contaDifeseFisse(&$difese)
	{
		global $buildManager;

		foreach ((array)$difese as $idDif => $dif)
		{
			$status = $buildManager->calcolaLivello($idDif,$dif['vite']);
			if ($status['livello'] > 0)
				return 1;
		}

		return 0;
	}

	function effettuaGuaritori(&$truppe,&$morti,$idAtt = true)
	{
		$mess = '';

		// Dal numero di morti posso far ricomparire 1 po di truppine
		// 5 -> guaritori 0.01*lvl
		$percGuaritori = 0.01*$truppe['ric'][5]['livello'];

		if ($percGuaritori > 0)
		{
			// Faccio rivivere i morti
			$this->calcolaSopravvissuti($morti,$percGuaritori);

			foreach ((array)$morti as $id => $quantita)
				if ($quantita > 0)
        {
          $truppe['troop'][$id] += $quantita;
          if ($idAtt)
            Report::att_guaritori($truppe['idUser'],$id,$quantita);
          else
            Report::dif_guaritori($truppe['idUser'],$id,$quantita);
        }
      
      $this->arrotondaTruppe($truppe);
		}
	}

	function getTroopUp($troop,&$research,&$aresearch,$attacco = true)
	{
		global $casermaManager;

		$up = array();
		foreach ((array)$troop as $id => $truppa)
		{
			$up[$id] = $research[$casermaManager->dati[$id]['idRicerca']]['livello'];
			if ($attacco) $up[$id] += $aresearch[6]['livello']*0.5;
			else $up[$id] += $aresearch[7]['livello']*0.5;
		}

		return $up;
	}
	function checkPunteggio($idAtt,$idDif,$coordinato = false,$ally = false)
	{
		global $loginManager;
		$att = $loginManager->getUserdata($idAtt);
		$dif = $loginManager->getUserdata($idDif);

		if (DEBUG_PROTEZIONE)
			return true;

		// Se � un villo alleanza si pu� sempre attaccare
		if ($ally)
			return true;

		if ($att['punti'] == '')
			return false;
		if ($dif['punti'] == '')
			return false;

		$minPunti = $dif['punti'];
		if ($att['punti'] < $dif['punti'])
			$minPunti = $att['punti'];

		if ($minPunti >= 100000)
			return true;

		$fattPunti = DIFF_MAX_PUNTI;
		if ($minPunti >= 50000)
			$fattPunti -= ($minPunti-50000)/100000;
		if (($att['punti']*$fattPunti < $dif['punti']) && ($att['punti']*(1/$fattPunti) > $dif['punti']))
			return true;
		else
			return false;
	}

	function getErrore($coord,$tipo = '')
	{
		global $db;
		global $loginManager;

		$msg = '';
		if ($tipo == 'Punteggio')
		{
			$dest = $loginManager->getVillInfo($coord['d_x'],$coord['d_y'],true);
			$sourc = $loginManager->getVillInfo($coord['s_x'],$coord['s_y'],true);
			$user_dest = $loginManager->getUserdata($dest['idUser']);
			$user_sourc = $loginManager->getUserdata($sourc['idUser']);
			$miss = $this->idMissToStr($coord['mission']);

			$msg = 'La tua missione [b]'.$miss.'[/b], in partenza da [b]'.$sourc['nome'].' ('.$sourc['x'].'|'.$sourc['y'].')[/b],';
			$msg .= ' in arrivo sul villaggio [b]'.$dest['nome'].' ('.$dest['x'].'|'.$dest['y'].')[/b] di [b]'.$user_dest['username'].'[/b]';
			if ($coord['end'] > 0) $msg .= ' alle [b]'.date('h:i:s',$coord['end']).'[/b] del [b]'.date('d-m-Y',$coord['end']).'[/b] ';
			$msg .= "\n".'E\' stata annullata a causa della differenza punti troppo elevata ';

			if ($coord['idCoordinato'] > 0)
			{
				// E' un coordinato.. quindi devo passarli tutti
				$out = array();
				$users = $db->getData("SELECT idUser FROM ".TRUPPE." WHERE idCoordinato = ".(int)$coord['idCoordinato']);
				foreach ((array)$users as $ut)
				{
					if (!$this->checkPunteggio($ut['idUser'],$user_dest['id']))
						$out[] = $ut['idUser'];
				}
				if (sizeof($out) > 1)
				{
					$msg .= "\n".'I seguenti player sono fuori punteggio: ';
					foreach ((array)$out as $idUt)
					{
						$user_out = $loginManager->getUserdata($idUt);
						if ($user_out['punti'] > $user_dest['punti'])
							$msg .= "\n".'[b]'.$user_out['username'].'[/b] ha troppi punti ([i]'.prettyNumber($user_out['punti']).'[/i])';
						else
						$msg .= "\n".'[b]'.$user_out['username'].'[/b] ha pochi punti ([i]'.prettyNumber($user_out['punti']).'[/i])';
					}
					$msg .=  "\n".'Rispetto a [b]'.$user_dest['username'].'[/b] che ne ha [b]'.prettyNumber($user_dest['punti']).'[/b]';

				}
				else
				{
					$user_out = $loginManager->getUserdata($out[0]);
					if ($user_out['punti'] > $user_dest['punti'])
						$msg .= ' [b]'.$user_dest['username'].'[/b] con i suoi [b]'.prettyNumber($user_dest['punti']).'[/b] punti � troppo debole per '.$user_out['username'].' che ne ha gi� [b]'.prettyNumber($user_out['punti']).'[/b]';
					else
						$msg .= ' [b]'.$user_dest['username'].'[/b] con i suoi [b]'.prettyNumber($user_dest['punti']).'[/b] punti � troppo forte per '.$user_out['username'].' che ne ha solo [b]'.prettyNumber($user_out['punti']).'[/b]';

				}
				$msg .= "\n".'Per questo motivo il coordinato � stato annullato e tutti i giocatori sono tornati al villaggio di partenza';
			}
			else
			{
				// Non � un coordinato
				if ($user_sourc['punti'] > $user_dest['punti'])
					$msg .= ' [b]'.$user_dest['username'].'[/b] con i suoi [b]'.prettyNumber($user_dest['punti']).'[/b] punti � troppo debole per te che ne hai gi� [b]'.prettyNumber($user_sourc['punti']).'[/b]';
				else
					$msg .= ' [b]'.$user_dest['username'].'[/b] con i suoi [b]'.prettyNumber($user_dest['punti']).'[/b] punti � troppo forte per te che ne hai solo [b]'.prettyNumber($user_sourc['punti']).'[/b]';
			}
			$msg .= "\n\n".'Per evitare squilibri nel gioco non � possibile attaccare chi � troppo debole/forte rispetto a te';
			$msg .= "\n".'Ricordati che il controllo sul punteggio viene effettuato al momento dell\'arrivo, quindi evita di attaccare i player ';
			$msg .= 'che sono al limite della protezione, per evitare di incorrere in questi problemi (si nota facilmente dalla classifica player)';

			return utf8_encode($msg);
		}
		elseif ($tipo == 'AllyTarget')
		{
			$dest = $loginManager->getVillInfo($coord['d_x'],$coord['d_y'],true);
			$sourc = $loginManager->getVillInfo($coord['s_x'],$coord['s_y'],true);
			$user_dest = $loginManager->getUserdata($dest['idUser']);
			$user_sourc = $loginManager->getUserdata($sourc['idUser']);
			$miss = $this->idMissToStr($coord['mission']);

			$msg = 'La tua missione [b]'.$miss.'[/b], in partenza da [b]'.$sourc['nome'].' ('.$sourc['x'].'|'.$sourc['y'].')[/b],';
			$msg .= ' in arrivo sul villaggio [b]'.$dest['nome'].' ('.$dest['x'].'|'.$dest['y'].')[/b] di [b]'.$user_dest['username'].'[/b]';
			if ($coord['end'] > 0) $msg .= ' alle [b]'.date('h:i:s',$coord['end']).'[/b] del [b]'.date('d-m-Y',$coord['end']).'[/b] ';

			// Verifico se il bersaglio � 1 villaggio alleanza
			if ($dest['idAlleanza'] > 0)	$user_dest['idAlleanza'] = $dest['idAlleanza'];

			$out = array();
			if ($coord['idCoordinato'] > 0)
			{
				// E' un coordinato.. quindi devo passarli tutti
				$out = array();
				$users = $db->getData("SELECT idUser FROM ".TRUPPE." WHERE idCoordinato = ".(int)$coord['idCoordinato']);
				foreach ((array)$users as $ut)
				{
					$ut = $loginManager->getUserdata($ut['idUser']);
					if ($this->checkAlly($ut['idAlleanza'],$user_dest['idAlleanza']))
						$out[] = $ut;
				}
			}
			if (sizeof($out) > 1)
			{
				$msg .= "\n".'E\' stata annullata a causa dei seguenti player in quanto le loro alleanze hanno un patto di pnb / un alleanza, con il bersaglio';
				foreach ((array)$out as $ou)
					$msg .= "\n".'[b]'.$ou['username'].'[/b]';
			}
			else
			{
				$msg .= "\n".'E\' stata annullata a causa di [b]'.$out[0]['username'].'[/b] in quanto la sua alleanza ha un patto di pnb / un alleanza, con il bersaglio';
			}
			return utf8_encode($msg);
		}
		elseif ($tipo == 'AllyPlayer')
		{
			$dest = $loginManager->getVillInfo($coord['d_x'],$coord['d_y'],true);
			$sourc = $loginManager->getVillInfo($coord['s_x'],$coord['s_y'],true);
			$user_dest = $loginManager->getUserdata($dest['idUser']);
			$user_sourc = $loginManager->getUserdata($sourc['idUser']);
			$miss = $this->idMissToStr($coord['mission']);

			$msg = 'La tua missione [b]'.$miss.'[/b], in partenza da [b]'.$sourc['nome'].' ('.$sourc['x'].'|'.$sourc['y'].')[/b],';
			$msg .= ' in arrivo sul villaggio [b]'.$dest['nome'].' ('.$dest['x'].'|'.$dest['y'].')[/b] di [b]'.$user_dest['username'].'[/b]';
			if ($coord['end'] > 0) $msg .= ' alle [b]'.date('h:i:s',$coord['end']).'[/b] del [b]'.date('d-m-Y',$coord['end']).'[/b] ';

			$out = array();
			if ($coord['idCoordinato'] > 0)
			{
				// E' un coordinato.. quindi devo passarli tutti
				$out = array();
				$users = $db->getData("SELECT idUser FROM ".TRUPPE." WHERE idCoordinato = ".(int)$coord['idCoordinato']);
				foreach ((array)$users as $ut)
				{
					$ut = $loginManager->getUserdata($ut['idUser']);
					if (!$this->checkAlly($ut['idAlleanza'],$user_sourc['idAlleanza'],true))
						$out[] = $ut;
				}
			}
			if (sizeof($out) > 1)
			{
				$msg .= "\n".'E\' stata annullata a causa dei seguenti player in quanto non sono pi� in alleanza / alleati con l\'organizzatore del coordinato';
				foreach ((array)$out as $ou)
					$msg .= "\n".'[b]'.$ou['username'].'[/b]';
			}
			else
			{
				$msg .= "\n".'E\' stata annullata a causa [b]'.$out[0]['username'].'[/b] in quanto non � pi� in alleanza / alleato con l\'organizzatore del coordinato';
			}
			return utf8_encode($msg);
		}
		else
		{
			logAll('Troop:getErrore - Tipo non riconosciuto : '.$tipo);
			return 'Errore';
		}
	}
	function idMissToStr($idMissione)
	{
		if ($idMissione == ATTACCA)	return 'Attacco';
		elseif ($idMissione == RAIDA) return 'Razzia';
		elseif ($idMissione == ASSEDIO) return 'Assedia';
		elseif ($idMissione == CATAPULTA) return 'Demolisci';
		elseif ($idMissione == RINFORZA) return 'Rinforza';
		elseif ($idMissione == COLONIZZA) return 'Colonizza';
		elseif ($idMissione == FONDA) return 'Fonda';
		elseif ($idMissione == COORDINATO) return 'Coordinato';
		else return 'Non riconosciuto';
	}

	/*
		Se � 'strict' torna true solo se le 2 alleanze sono 'alleate'
		se invece non � richiesto 'strict', allora torna true anche in caso di pnb
	*/
	function checkAlly($idAll1,$idAll2,$strict = false)
	{
		global $db;
		$idAll1 = (int)$idAll1;
		$idAll2 = (int)$idAll2;

		// Se non esiste l'alleanza.. ovviamente nn hanno patti, ne strinct ne altro
		if (($idAll1 == 0) || ($idAll2 == 0))
			return false;
		// Se � la stessa alleanza.. ovviamente c'� 1 patto
		if ($idAll1 == $idAll2)
			return true;

		// Provo a vedere se c'� una memoria con questa combinazione
		if ($this->memAlly[$idAll1][$idAll2] == '')
		{
			// Se non c'� provo a scambiare le 2 alleanze
			$mem = $idAll2;
			$idAll2 = $idAll1;
			$idAll1 = $mem;
		}
		// Se nemmeno scambiando c'�, allora devo estrarla dal db
		if ($this->memAlly[$idAll1][$idAll2] == '')
		{
			$sql = "SELECT tipo FROM ".ALL_DIPLOMAZIA." WHERE ";
			$sql .= " ( idAlleanza1 = ".$idAll1." || idAlleanza1 = ".$idAll2." ) ";
			$sql .= " && ( idAlleanza2 = ".$idAll1." || idAlleanza2 = ".$idAll2." )";
			$patto = $db->query($sql,true);
			if ($patto['tipo'] == '')	$patto['tipo'] = 'none';

			$this->memAlly[$idAll1][$idAll2] = $patto['tipo'];
		}

		$ally = $this->memAlly[$idAll1][$idAll2];
		if ($strict)
		{
			if ($ally == 'alleanza')
				return true;
			else
				return false;
		}
		else
		{
			if (($ally == 'pnb') || ($ally == 'alleanza'))
				return true;
			else
				return false;
		}
	}
	function isNight()
	{
		$ora = date('H',$this->time);
		if (NIGHT_FROM > NIGHT_TO)
		{
			if (($ora > NIGHT_FROM) || ($ora < NIGHT_TO))
				return true;
			else
				return false;
		}
		else
		{
			if (($ora > NIGHT_FROM) && ($ora < NIGHT_TO))
				return true;
			else
				return false;
		}
	}
}
?>
