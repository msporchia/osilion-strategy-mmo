<?
class Spy
{
	private $time;
	public $missioni;

	function Spy()
	{
		include("server/listaSpy.php");
	}

	// Metodo richiamato dalla classe CRON per gestire 1 evento
	function cron($id,$time = 0)
	{
		global $db;

		$spy = $db->query("SELECT * FROM ".SPIE." WHERE id = ".$id,true);

		// Aggiorno l'orario attuale
		$this->time = $spy['end'];
		// Guardo di che tipo è il record
		switch ($spy['mission'])
		{
			case SPIA_POSIZIONATI:
				$this->updatePosizionati($spy,$time);
				break;
			case SPIA_RITIRATI:
				$this->updateRitirati($spy,$time);
				break;
			case SPIA_MISSIONE:
				$this->updateMissione($spy,$time);
				break;
			default:
				logga("Spy, Cron: Problema, missione non riconosciuta, missione:".$spy['mission']);
				break;
		}
		// Elimino il record, è già stato elaborato, se così non fosse è xè manca la funzione e devo cmq eliminare il record
		// Altrimenti continuo ad eseguirlo inutilmente
		$db->query("DELETE FROM ".SPIE." WHERE id = ".$id);
	}

	// Aggiunta di una missione
	// Il metodo si occupa di fare tutti i controlli e tornare la pagina già elaborata per displayarla
	function add(&$spy)
	{
		// Per ora il tempo è questo.. se lo chiamo da cron dovrà variare
		// per esempio in caso di una coda di cose, 1 plus o qualcosa di simile

		$this->time = time();

		// Discriminazione tipo di invio, ogni invio ha le sue prolematiche e i suoi controlli
		// Quindi viene gestito da una funzione diversa

		switch ($spy['mission'])
		{
			case SPIA_POSIZIONATI:
				return $this->addPosizionati($spy);
				break;
			case SPIA_RITIRATI:
				return $this->addRitirati($spy);
				break;
			case SPIA_MISSIONE:
				return $this->addMissione($spy);
				break;
			default:
				return "Non Implementato (".$spy['mission'].")";
				logga("Spy, Add: Problema, missione non riconosciuta, missione:".$spy['mission']);
				break;
		}

		logga("Troop, Add: Problema, missione non riconosciuta, missione:".$spy['mission']);

	}

	// Aggiunta di una spiata ( mi posiziono )
	private function addPosizionati(&$spy)
	{
		global $resourcesManager;
		global $loginManager;

		$error = '';

		// Verifico i dati sulla destinazione / partenza
		$error .= $this->checkDestination($spy);
		// Verifico che ci siano spie in missione
		$error .= $this->checkTroop($spy);

		if ($error != '')
			return $error;

		// Calcolo quanto ci metto
		$moveTime = $this->calcolaTempi($spy);
		$spy['start'] = $this->time;
		$spy['end']= $this->time+$moveTime;
		$spy['mission'] = SPIA_POSIZIONATI;

		// Inserisco dentro smarty le variabili che mi servono
		$this->sendingReport($spy);

		// Invio la truppa
		$this->sendTroop($spy);
		// Tolgo le truppe dal villaggio di partenza
		$this->addTroop($spy['s_x'],$spy['s_y'],$spy,"-");

		return '';
	}

	// Aggiunta di un ritorno
	private function addRitirati(&$spy)
	{
		global $db;

		// Verifico che a quelle coordinate ci sia 1 spia
		$sql = "SELECT * FROM ".SPY_STATUS." WHERE";
		$sql .= " ( ";
			$sql .= " (x = ".$spy['s_x']." ) && ";
			$sql .= " (y= ".$spy['s_y']." ) && ";
			$sql .= " (idUser = ".$spy['idUser'].")";
		$sql .= " ) ";
		$info = $db->query($sql,true);
		if ($info['id'] == '')
			return 'Nessuna spia in questo villaggio';
		if ($info['status'] != '0')
			return utf8_encode('La spia è già impegnata in un\'altra missione');

		// Calcolo quanto ci metto
		$moveTime = $this->calcolaTempi($spy);
		$spy['start'] = $this->time;
		$spy['end']= $this->time+$moveTime;
		$spy['num'] = 1;
		$spy['mission'] = SPIA_RITIRATI;

		// Inserisco dentro smarty le variabili che mi servono
		$this->sendingReport($spy);

		// Invio la truppa
		$this->sendTroop($spy);

		// Elimino la spia
		$db->query("DELETE FROM ".SPY_STATUS." WHERE id = ".(int)$info['id']);

		return '';
	}

	// Aggiunta di una missione
	private function addMissione(&$spy)
	{
		global $resourcesManager;
		global $db;

		// Verifico che a quelle coordinate ci sia 1 spia
		$sql = "SELECT * FROM ".SPY_STATUS." WHERE";
		$sql .= " ( ";
			$sql .= " (x = ".$spy['d_x']." ) && ";
			$sql .= " (y= ".$spy['d_y']." ) && ";
			$sql .= " (idUser = ".$spy['idUser'].")";
		$sql .= " ) ";
		$info = $db->query($sql,true);
		if ($info['id'] == '')
			return 'Nessuna spia in questo villaggio';
		if ($info['status'] != '0')
			return utf8_encode('La spia è già impegnata in un\'altra missione');

		// Calcolo quanto ci metto
		$moveTime = $this->missioni[$spy['detMission']]['tempo']/SERVER_SPEED;
		$spy['start'] = $this->time;
		$spy['end']= $this->time+$moveTime;
		$spy['mission'] = SPIA_MISSIONE;

		// Inserisco dentro smarty le variabili che mi servono
		$this->sendingReport($spy);

		// Inserisco la missione e il cron
		$this->sendTroop($spy);

		// Setto che la spia è occupata
		$db->query("UPDATE ".SPY_STATUS." SET status = 1 WHERE id = ".(int)$info['id']);

		return '';
	}

	// Esecuzione di 1 posizioamento
	private function updatePosizionati(&$spy,$time)
	{
		global $db;
		global $researchManager;
		global $all_researchManager;
		global $loginManager;

		// Ottengo le ricerche dell'attaccante e del difensore
		$att = $loginManager->getUserdata($spy['idUser']);
		$resAtt = $researchManager->getResearchByUser($att['id']);
		$aResAtt = $all_researchManager->getResearch($att['idAlleanza']);

		$def = $loginManager->getVillInfo($spy['d_x'],$spy['d_y']);
		$resDif = array();
		$aResDif = array();
		$ally = false;
		if ($def['idUser'] > 0)
		{
			$dif = $loginManager->getUserdata($def['idUser']);
			$resDif = $researchManager->getResearchByUser($dif['id']);
			$aResDif = $all_researchManager->getResearch($dif['idAlleanza']);
		}
		else
		{
			$ally = true;
			$aResDif = $all_researchManager->getResearch($def['idAlleanza']);
		}
		
		
		// Imposto che la missione è "Infiltrati"
		$spy['detMission'] = 1;
		$miss = $this->eseguiMissione($spy,$resAtt,$resDif,$aResAtt,$aResDif,$ally);

		if ($miss['perc'] < 0)
		{
			// Se ho avuto successo
			$sql = " INSERT INTO ".SPY_STATUS." SET ";
			$sql .= "  x = '".(int)$spy['d_x']."' ";
			$sql .= " , y = '".(int)$spy['d_y']."' ";
			$sql .= " , idUser = '".(int)$spy['idUser']."' ";
			$sql .= " , perc= '".(1-$miss['prob'])."' ";
			$sql .= " , lastUpdate='".$this->time."'";
			$sql .= " , status = '0' ";
			$db->query($sql);
			$spy['info'] = utf8_encode('La tua spia è riuscita a posizionarsi con successo');
		}

		// Genero il report ( si occupa di controllare la percentuale e mandare info differenti in base alle percentuali )
		// Necessita che spy['info'] sia settato con il report o le info della spiata se la missione ha avuto successo
		$this->generateReport($spy,$miss['perc']);
	}

	// Elaborazione di un ritiro delle spie
	private function updateRitirati(&$spy,$time)
	{
		global $db;

		$this->addTroop($spy['d_x'],$spy['d_y'],$spy,"+");
	}

	// Elaborazione di una missione
	private function updateMissione(&$spy,$time)
	{
		// Se una spia è arrivata, aggiorno la situazione su quel villaggio
		global $resourcesManager;
		global $messaggiManager;
		global $casermaManager;
		global $researchManager;
		global $buildManager;
		global $db;
		global $all_researchManager;
		global $loginManager;

		// Estraggo i dati del villaggio di destinazione
		$def = $loginManager->getVillInfo($spy['d_x'],$spy['d_y'],true);
		// Aggiorno la situazione su quel villaggio
		$resourcesManager->updateResource($def['id'],$time);
		if ($def['id'] == '')
		{
			logga("Spy: Villaggio inesistente, ".print_r($spy,true));
			return;
		}

		// Ottengo le ricerche dell'attaccante e del difensore
		$att = $loginManager->getUserdata($spy['idUser']);
		$resAtt = $researchManager->getResearchByUser($att['id']);
		$aResAtt = $all_researchManager->getResearch($att['idAlleanza']);

		$resDif = array();
		$aResDif = array();
		$ally = false;
		if ($def['idUser'] > 0)
		{
			$dif = $loginManager->getUserdata($def['idUser']);
			$resDif = $researchManager->getResearchByUser($dif['id']);
			$aResDif = $all_researchManager->getResearch($dif['idAlleanza']);
		}
		else
		{
			$ally = true;
			$aResDif = $all_researchManager->getResearch($def['idAlleanza']);
		}
		
		// Ottengo le informazioni sulla spia
		$sql = " SELECT * FROM ".SPY_STATUS." WHERE ";
		$sql .= "( ";
			$sql .= " ( x = '".$spy['d_x']."')";
			$sql .= " && ( y = '".$spy['d_y']."')";
			$sql .= " && ( idUser = '".$spy['idUser']."')";
		$sql .= ")";
		$status = $db->query($sql,true);

		// Guardo quanti secondi sono passati
		$diffTime = $this->time-$status['lastUpdate'];
		$spy['perc'] = $status['perc']-($diffTime/3600)*0.05; // Tolgo il 5% ogni ora
		if ($spy['perc'] < 0)
			$spy['perc'] = 0;
		// Eseguo la missione
		$miss = $this->eseguiMissione($spy,$resAtt,$resDif,$aResAtt,$aResDif,$ally);

		if ($miss['perc'] >= 0)
		{
			// Distruggo il record, non c'è nessuna spia nel villaggio
			$db->query( "DELETE FROM ".SPY_STATUS." WHERE id = ".(int)$status['id']);
		}
		else
		{
			$info = $this->missioni[$spy['detMission']]['nome'];
			switch ($spy['detMission'])
			{
				case '10':
					$info = $this->missVediEdifici($def['id'],$time,$ally);
					break;
				case '11':
					$info = $this->missVediLivEdifici($def['id'],$time,$ally);
					break;
				case '15':
					$info = $this->missVediRicerche($def['id'],$time,$ally);
					break;
				case '16':
					$info = $this->missVediLivRicerche($def['id'],$time,$ally);
					break;
				case '20':
					$info = $this->missVediRisorse($def['id'],$time,$ally);
					break;
				case '21':
					$info = $this->missVediProduzione($def['id'],$time,$ally);
					break;
				case '30':
					$info = $this->missVediTruppeAppr($def['id'],$time,$ally);
					break;
				case '31':
					$info = $this->missVediTruppe($def['id'],$time,$ally);
					break;
				default:
					logga("Spy,Mission, Missione non riconosciuta : ".$spy['detMission']);
					break;
			}
			// Elaboro e creo le info
			$spy['info'] = $info;

			// Segno che la spia non è più impegnata
			$sql = "UPDATE ".SPY_STATUS." SET ";
			$sql .= " perc='".($spy['perc']+1-$miss['prob'])."' ";
			$sql .= " , lastUpdate='".$this->time."'";
			$sql .= " , status = 0 ";
			$sql .= " WHERE id = ".(int)$status['id'];
			$db->query($sql);
		}

		// Genero il report ( si occupa di controllare la percentuale e mandare info differenti in base alle percentuali )
		// Necessita che spy['info'] sia settato con il report o le info della spiata se la missione ha avuto successo
		$this->generateReport($spy,$miss['perc']);
	}


	// Calcolo il tempo di percorrenza date le coordinate
	private function calcolaTempi(&$coord)
	{
		$x = abs($coord['s_x']-$coord['d_x']);
		$y = abs($coord['s_y']-$coord['d_y']);
		if (DEBUG_SPY_TIME)
			return 5;
		return ((pow((pow($x,2)+pow($y,2)),0.5)*20)/SERVER_SPEED);
	}

	// Verifica che esista il il villaggio di destinazione
	// e che non sia uguale a quello di partenza
	function checkDestination(&$coord)
	{
		global $db;

		// Verifico che non sia lo stesso villaggio
		if ($coord['s_x'] == $coord['d_x'])
			if ($coord['s_y'] == $coord['d_y'])
					return "\nIl villaggio di partenza e di destinazione coincidono";

		// Verifico che esista il villaggio di destinazione
		$sql = "SELECT * FROM ".VILLAGE." WHERE";
		$sql .= " ( ";
			$sql .= " (x = '".(int)$coord['d_x']."' ) && ";
			$sql .= " (y = '".(int)$coord['d_y']."' ) ";
		$sql .= " ) ";
		$villaggio = $db->query($sql,true);
		if ($villaggio['id'] == '')
			return "\nIl villaggio di destinazione (".$coord['d_x']."|".$coord['d_y'].") non esiste.";

		// Devo vedere chi sono io
		$sql = "SELECT * FROM ".VILLAGE." WHERE";
		$sql .= " ( ";
			$sql .= " (x = '".(int)$coord['s_x']."' ) && ";
			$sql .= " (y = '".(int)$coord['s_y']."' ) ";
		$sql .= " ) ";
		$partenza = $db->query($sql,true);
		if ($partenza['idUser'] == $villaggio['idUser'])
			return "\nIl villaggio di destinazione non deve essere un tuo villaggio";

		// Verifico che non ci siano già spie in quel villaggio
		$sql = "SELECT * FROM ".SPY_STATUS." WHERE ";
		$sql .= " ( ";
			$sql .= " (x = '".(int)$coord['d_x']."' ) && ";
			$sql .= " (y = '".(int)$coord['d_y']."' ) && ";
			$sql .= " (idUser = '".$partenza['idUser']."' )";
		$sql .= " ) ";
		$spie = $db->query($sql,true);
		if ($spie['idUser'] != '')
			return utf8_encode("\nNel villaggio è già presente una tua spia.");

		// Verifico che non ci sia già qualcosa in viaggio per quel villaggio
		$sql = "SELECT * FROM ".SPIE." WHERE ";
		$sql .= " ( ";
			$sql .= " (d_x = '".(int)$coord['d_x']."' ) && ";
			$sql .= " (d_y = '".(int)$coord['d_y']."' ) && ";
			$sql .= " (idUser = '".$partenza['idUser']."' )";
		$sql .= " ) ";
		$spie = $db->query($sql,true);
		if ($spie['idUser'] != '')
			return utf8_encode("\nUna spia è già in viaggio per questo villaggio.");

		// Se è tutto apposto, confermo che non ci sono errori
		return '';
	}

	// Esecuzione di una missione
	function eseguiMissione(&$spy,$resAtt,$resDif,$aResAtt,$aResDif,$ally = false)
	{
		// F = K_M * (1.1^lvl_A) / (1.1^lvl_D)
		$rapp = 1;
		if ($ally)
		{
			$rapp = pow(1.1,($resAtt[16]['livello']+$aResAtt[11]['livello']));
			$rapp = $rapp/pow(1.1,($aResDif[12]['livello']*3.5));
		}
		else
		{
			$rapp = pow(1.1,($resAtt[16]['livello']+$aResAtt[11]['livello']));
			$rapp = $rapp/pow(1.1,($resDif[17]['livello']+$aResDif[12]['livello']));	
		}

		$perc = $this->missioni[$spy['detMission']]['prob']*$rapp;
		$perc *= 100;
		if ($perc > 100)
			$perc = 100;
		if ($perc < 0)
			$perc = 0;

		// Tiro un random
		$ran = mt_rand(0,100);
		// Aumento del valore di base
		$ran += ($spy['perc']*100);
		// Ritorno la differenza

		$miss = array();
		$miss['perc'] = $ran-$perc;
		$miss['prob'] = $perc/100;

		return $miss;
	}

	// Mostra il rapporto di invio delle spie
	function sendingReport(&$spy)
	{
		global $smarty;

		if ($spy['mission'] == SPIA_POSIZIONATI)
			$spy['missione'] = 'in posizionamento';
		if ($spy['mission'] == SPIA_RITIRATI)
			$spy['missione'] = 'Ritorno';
		if ($spy['mission'] == SPIA_MISSIONE)
			$spy['missione'] = 'Missione';

		$spy['arrivo'] = date("d-m H:i:s",$spy['end']);
		$spy['partenza'] = date("d-m H:i:s",$spy['start']);
		$spy['durata'] = $spy['end']-$spy['start'];

		$smarty->assign("send",true);
		$smarty->assign("report",$spy);
	}

	function startMission(&$spy)
	{

	}

	// Aggiungo / Tolgo spie
	function addTroop($x,$y,&$spy,$operation = "+")
	{
		global $db;

		// Aggiungo / Tolgo spie
		$sql = " UPDATE ".VILLAGE." SET ";
		$sql .= " spie = spie ".$operation." ".(int)$spy['num']." ";
		$sql .= " WHERE ";
		$sql .= " ( x = '".(int)$x."' )";
		$sql .= " && ( y = '".(int)$y."' )";
		$db->query($sql);
	}
	// Aggiungo / Tolgo spie, dato l'id del villaggio
	function addTroopByIdVillage($idVill,&$spy,$operation = "+")
	{
		global $db;

		// Aggiungo / Tolgo spie
		$sql = " UPDATE ".VILLAGE." SET ";
		$sql .= " spie = spie ".$operation." ".(int)$spy['num']." ";
		$sql .= " WHERE ";
		$sql .= " id = '".(int)$idVill."' ";
		$db->query($sql);
	}

	// Invio delle truppe in missione
	function sendTroop(&$spy)
	{
		global $cron;
		global $db;

		// Faccio partire la truppa
		$sql = "INSERT INTO ".SPIE." SET ";
		$sql .= "idUser='".$spy['idUser']."', ";
		$sql .= "mission='".$spy['mission']."', ";
		$sql .= "num='".$spy['num']."', ";
		$sql .= "start= '".$spy['start']."', ";
		$sql .= "end='".$spy['end']."', ";
		$sql .= "detMission='".$spy['detMission']."', ";
		$sql .= "s_x='".$spy['s_x']."', ";
		$sql .= "s_y='".$spy['s_y']."', ";
		$sql .= "d_x='".$spy['d_x']."', ";
		$sql .= "d_y='".$spy['d_y']."' ";
		$db->query($sql);

		// Aggiungo il cron all'arrivo
		$cron->add($spy['end'],CRON_SPIE,$db->lastInsId());
	}

	function checkTroop(&$spy)
	{
		global $db;

		// Estraggo i dati per il villaggio di partenza
		$sql = "SELECT * FROM ".VILLAGE." WHERE";
		$sql .= " ( ";
			$sql .= " (x = ".$spy['s_x']." ) && ";
			$sql .= " (y = ".$spy['s_y']." ) ";
		$sql .= " ) ";
		$villaggio = $db->query($sql,true);

		// Sempre 1 spia invio in missione
		$spy['num'] = 1;

		// Adeguo la quantità di spie alla disponibilità
		if ($villaggio['spie'] < $spy['num'])
			$spy['num'] = $villaggio['spie'];

		// Nessuna spia
		if ($spy['num'] == 0)
			return "\nNessuna spia disponibile.";

		// Tutto apposto
		return '';
	}

	function generateReport(&$spy,$perc)
	{
		global $messaggiManager;
		global $loginManager;
		global $researchManager;
		global $db;

		$sql = "SELECT ".VILLAGE.".*, ".USERS.".username ";
		$sql .= " FROM ".VILLAGE." LEFT JOIN ".USERS." ON ".VILLAGE.".idUser = ".USERS.".id ";
		$sql .= " WHERE ".VILLAGE.".x = ".(int)$spy['d_x']." && ".VILLAGE.".y = ".(int)$spy['d_y'];
		$vill = $db->query($sql,true);

		$sql = "SELECT ".VILLAGE.".*, ".USERS.".username ";
		$sql .= " FROM ".VILLAGE." LEFT JOIN ".USERS." ON ".VILLAGE.".idUser = ".USERS.".id ";
		$sql .= " WHERE ".VILLAGE.".x = ".(int)$spy['s_x']." && ".VILLAGE.".y = ".(int)$spy['s_y'];
		$attaccante = $db->query($sql,true);


		$info = '';
		switch ($spy['detMission'])
		{
			case '10':
				$info = 'Visione edifici';
				break;
			case '11':
				$info = 'Livello edifici';
				break;
			case '15':
				$info = 'Visione ricerche';
				break;
			case '16':
				$info = 'Livello ricerche';
				break;
			case '20':
				$info = 'Risorse';
				break;
			case '21':
				$info = 'Produzione';
				break;
			case '30':
				$info = 'Totale Truppe';
				break;
			case '31':
				$info = 'Truppe';
				break;
		}
		if ($spy['mission'] == SPIA_POSIZIONATI)
			$info = 'Infiltrazione';
		$missione = $info;

		$mess = array();
		if ($perc < 0)
		{
			$mess['titolo'] = '('.$spy['d_x'].'|'.$spy['d_y'].') '.$vill['nome'].', '.$missione;
			// se il valore estratto è minore della riuscita, allora solo l'attaccante riceve il report
			$mess['infoAtt'] = $spy['info'];
		}
		elseif (($perc >= 0) && ($perc <= 11))
		{
			$mess['titolo'] = '('.$spy['d_x'].'|'.$spy['d_y'].') '.$vill['nome'].', Spia scoperta';
			//se il valore estratto è maggiore della percentuale di riuscita di 0-11 punti il difensore non riceve informazioni
			// Mando solo all'attaccante
			$mess['infoAtt'] = utf8_encode('La spia è stata trovata, ma non hanno saputo nulla dell\'accaduto');
		}
		elseif (($perc >= 11) && ($perc <= 21))
		{
			$mess['titolo'] = '('.$spy['d_x'].'|'.$spy['d_y'].') '.$vill['nome'].', Spia scoperta';

			// se il valore estratto è maggiore della percentuale di riuscita di 11-21 punti
			// il difensore non conosce il nome di chi lo ha spiato
			// Mando all'attaccante
			$mess['infoAtt'] = utf8_encode('La spia è stata trovata, hanno saputo il nostro nome');

			// Mando al difensore
			$mess['infoDif'] = utf8_encode('E\' stata scoperta una spia nel nostro villaggio, il mittente è: '.$attaccante['username']);
		}
		elseif (($perc >= 21) && ($perc <= 31))
		{
			$mess['titolo'] = '('.$spy['d_x'].'|'.$spy['d_y'].') '.$vill['nome'].' Spia scoperta';

			// se il valore estratto è maggiore della percentuale di riuscita di 21-31 punti
			// il difensore conosce il nome di chi lo ha spiato

			// Mando all'attaccante
			$mess['infoAtt'] = utf8_encode('La spia è stata trovata, non hanno saputo però il nostro nome');

			// Ottengo le info sull'attaccante
			$info = $loginManager->getUserdata($spy['idUser']);
			// Mando al difensore
			$mess['infoDif'] = utf8_encode('E\' stata scoperta una spia nel nostro villaggio, non siamo riusciti a scoprire il mittente');
		}
		elseif (($perc >= 31) && ($perc <= 51))
		{
			$mess['titolo'] = '('.$spy['d_x'].'|'.$spy['d_y'].') '.$vill['nome'].', Spia scoperta';
			// se il valore estratto è maggiore della percentuale di riuscita di 31-51 punti
			// il difensore conosce le coordinate di chi lo ha spiato

			// Mando all'attaccante
			$mess['infoAtt'] = utf8_encode('La spia è stata trovata, hanno saputo il nostro nome e il villaggio da cui è partita la spia');
			// Mando al difensore
			$mess['infoDif'] = utf8_encode('E\' stata scoperta una spia nel nostro villaggio, il mittente è: '.$attaccante['username'].', dalle coordinate: '.$spy['s_x'].'|'.$spy['s_y']);
		}
		elseif ($perc >= 51)
		{
			$mess['titolo'] = '('.$spy['d_x'].'|'.$spy['d_y'].') '.$vill['nome'].', Spia scoperta';
			// se il valore estratto è maggiore della percentuale di riuscita di 51 punti
			// il difensore conosce il livello di spionaggio dell'avversario

			// Mando all'attaccante
			$mess['infoAtt'] = utf8_encode('La spia è stata trovata, hanno saputo il nostro nome e il villaggio da cui è partita la spia e il nostro livello di spionaggio');

			// Ottengo le ricerche dell'attaccante
			$research = $researchManager->getResearchByUser($spy['idUser']);
			// Mando al difensore
			$mess['infoDif'] = utf8_encode('E\' stata scoperta una spia nel nostro villaggio, il mittente è: '.$attaccante['username'].',');
			$mess['infoDif'] .= ' dalle coordinate: '.$spy['s_x'].'|'.$spy['s_y'];
			$mess['infoDif'] .= "\n".utf8_encode(' Il suo livello di spionaggio è : '.$research[16]['livello']);
		}

		// Mando il messaggio
		$mess['idAttaccante'] = $attaccante['idUser'];
		$mess['idDifensore'] = $vill['idUser'];
		$mess['xAtt'] = $attaccante['x'];
		$mess['yAtt'] = $attaccante['y'];
		$mess['xDif'] = $vill['x'];
		$mess['yDif'] = $vill['y'];
		$mess['villAtt'] = $attaccante['nome'];
		$mess['villDif'] = $vill['nome'];
		$mess['idVillDif'] = $vill['id'];
		$mess['idVillAtt'] = $attaccante['id'];

		$messaggiManager->sendSpyReport($mess,$this->time);
	}
	function missVediEdifici($idVill,$time = 0,$ally = false)
	{
		global $buildManager;
		global $all_buildManager;
		global $db;

		$info = '';
		// Ottengo tutti gli edifici del player
		$build = array();
		if ($ally)
			$build = $all_buildManager->getBuildings($idVill);
		else
			$build = $buildManager->getBuildings($idVill);
		
		$res = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$idVill,true);

		$info = "Gli edifici del villaggio ".$res['nome']." (".$res['x']."|".$res['y'].") sono: \n\n";
		foreach ($build as $stru)
			if ($stru['livello'] > 0)
				$info .= $stru['nome']."\n";
		return $info;
	}
	function missVediLivEdifici($idVill,$time = 0,$ally = false)
	{
		global $buildManager;
		global $all_buildManager;
		global $db;

		$info = '';
		// Ottengo tutti gli edifici del player
		// Ottengo tutti gli edifici del player
		$build = array();
		if ($ally)
			$build = $all_buildManager->getBuildings($idVill);
		else
			$build = $buildManager->getBuildings($idVill);
		$res = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$idVill,true);

		$info = "Gli edifici del villaggio ".$res['nome']." (".$res['x']."|".$res['y'].") sono: \n\n";

		foreach ($build as $stru)
			if ($stru['livello'] > 0)
				$info .= $stru['nome'].", livello:".$stru['livello']."\n";
		return $info;
	}
	function missVediRicerche($idVill,$time = 0,$ally = false)
	{
		global $researchManager;
		global $db;

		$info = '';
		// Ottengo tutti gli edifici del player
		$research = $researchManager->getResearch($idVill);
		$res = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$idVill,true);

		$info = "La ricerche del villaggio ".$res['nome']." (".$res['x']."|".$res['y'].") sono: \n\n";

		foreach ($research as $ric)
			if ($ric['livello'] > 0)
				$info .= $ric['nome']."\n";
		return $info;
	}
	function missVediLivRicerche($idVill,$time = 0,$ally = false)
	{
		global $researchManager;
		global $loginManager;
		global $db;

		$info = '';
		// Ottengo tutti gli edifici del player
		$research = $researchManager->getResearch($idVill);
		$res = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$idVill,true);
		
		$ut = $loginManager->getUserdata($res['idUtente']);
		$info = "Le ricerche dell'utente ".$ut['username']." ritrovate dalla spia nel villaggio ".$res['nome']." (".$res['x']."|".$res['y'].") sono: \n\n";

		foreach ($research as $ric)
			if ($ric['livello'] > 0)
				$info .= $ric['nome'].", livello:".$ric['livello']."\n";
		return $info;
	}
	function missVediRisorse($idVill,$time = 0,$ally = false)
	{
		global $db;

		$res = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$idVill,true);
		$info = "La risorse raziabili del villaggio ".$res['nome']." (".$res['x']."|".$res['y'].") sono: \n\n";
		$info .= '[Argilla]'.prettyNumber($res['mag_argilla'])."\n";
		$info .= '[Pietra]'.prettyNumber($res['mag_pietra'])."\n";
		$info .= '[Ferro]'.prettyNumber($res['mag_ferro'])."\n";
		$info .= '[Legno]'.prettyNumber($res['mag_legno'])."\n";
		return $info;
	}
	function missVediProduzione($idVill,$time = 0,$ally = false)
	{
		global $db;

		$res = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$idVill,true);
		$info = utf8_encode("La produzione del villaggio ".$res['nome']." (".$res['x']."|".$res['y'].") è \n\n");
		$info .= '[Argilla]'.prettyNumber($res['prod_argilla']*$res['perc_legno']*$res['popolazione'])."\n";
		$info .= '[Pietra]'.prettyNumber($res['prod_pietra']*$res['perc_legno']*$res['popolazione'])."\n";
		$info .= '[Ferro]'.prettyNumber($res['prod_ferro']*$res['perc_legno']*$res['popolazione'])."\n";
		$info .= '[Legno]'.prettyNumber($res['prod_legno']*$res['perc_legno']*$res['popolazione']);
		return $info;
	}
	function missVediTruppeAppr($idVill,$ally = false)
	{
		global $troopManager;
		global $db;

		$info = '';
		$res = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$idVill,true);
		$info = "Le truppe del villaggio ".$res['nome']." (".$res['x']."|".$res['y'].") sono: \n\n";

		// Calcolo le truppe in difesa
		$defence = array();
		$difese = $troopManager->troopToArray($res['troop_array']);

		// Estraggo i rinforzi
		$rinforzi = $troopManager->getRinforzi($idVill);
		foreach ((array)$rinforzi as $rinfo)
			foreach ((array)$rinfo['troop'] as $id => $troop)
				$difese[$id] += $troop;

		// Sommo le truppe per dare 1 stima
		$tot = 0;
		foreach ((array)$difese as $num)
			$tot += $num;

		$info .= $this->arrotondaTruppe($tot);

		return $info;
	}
	function missVediTruppe($idVill,$ally = false)
	{
		global $troopManager;
		global $casermaManager;
		global $db;

		$info = '';
		$res = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$idVill,true);
		$info = "Le truppe del villaggio ".$res['nome']." (".$res['x']."|".$res['y'].") sono: \n\n";

		// Calcolo le truppe in difesa
		$defence = array();
		$difese = $troopManager->troopToArray($res['troop_array']);

		// Estraggo i rinforzi
		$rinforzi = $troopManager->getRinforzi($idVill);
		foreach ((array)$rinforzi as $rinfo)
			foreach ((array)$rinfo['troop'] as $id => $troop)
				$difese[$id] += $troop;

		foreach ((array)$difese as $id => $troop)
			$info .= $casermaManager->dati[$id]['nome'].' : '.$this->arrotondaTruppe($troop)."\n";

		return $info;
	}

	function arrotondaTruppe($num)
	{
		$num = $num/100;
		if ($num < 1)
			return 'Meno di 100';
		else
			return 'Circa '.(round($num)*100);
	}
}
?>