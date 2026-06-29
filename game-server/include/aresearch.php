<?
class AResearch
{
	/* Calcola tempo necessario per qualche *strano* motivo nn funziona, è da levare ovunque */

	public $time = 0;
	public $dati;
	public $ric;

	// Costruttore, inizializza tutte le variabili per le strutture
	function AResearch()
	{
		include("server/listaAllRicerche.php");
	}

	// Gestore degli eventi sulle strutture
	function cron($id,$time)
	{
		// E' finita una qualche ricerca
		$this->setTime($time,true);
		$this->updateResearch($id);
	}
	
	function setTime($time = 0,$force = false)
	{
		if (($this->time == 0) || $force)
		{
			if ($time == 0)	$time = time();
			$this->time = $time;
		}
		else if (($time > 0) && ($time != time()))
		{
			$this->time = $time;
		}
	}

	// Aggiorna lo stato di una ricerca, se è finita si occupa di completarla e alzarla di livello
	function updateResearch($idAlly,$time = 0)
	{
		global $db;
		global $resourcesManager;
		global $loginManager;
		// Ottengo le info sull'alleanza
		$ally = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$idAlly,true);

		if ($this->time == 0) logga("AResearch, time vale 0? .. ");
		$this->setTime($time);
			
		if ($ally['ric_id'] != 0)
		{
			$idRicerca = $ally['ric_id'];

			if ($ally['ric_end'] <= $this->time)
			{
				// Se ho finito, imposto che la ricerca è finita
				$db->query("UPDATE ".ALLEANZE." SET ric_id = 0, ric_end = 0 WHERE id=".(int)$idAlly);
				$db->query("UPDATE ".ALL_RICERCHE." SET status = 100, livello = livello+1 WHERE idRicerca =".(int)$idRicerca." && idAlleanza = ".(int)$idAlly);

				$this->destroyRic($idAlly);

				if ((((int)$idAlly) == 0) || (((int)$idRicerca) == 0))
					logga("Research: idAlly o idRicerca = 0, idAlly : ".$idAlly." , idRicerca : ".$idRicerca);

				// Vorrai mai che questa ricerca fosse 1 pre-requisito per 1 altra?
				$this->checkCoda($idAlly);
			}
			else
				logga("AResearch: Son stato richiamato ma la ricerca ancora non era finita, alleanza:".$idAlly.", tempo:".$ally['ric_end'].", time:".$this->time);
		}
		else
			logga("AResearch: Son stato richiamato ma non c erano ricerche in corso, alleanza:".$idAlly);
	}

	// Potenzia di un livello una data struttura, se è livello 0 si preoccupa di crearla
	function upgradeRicerca($idAlly,$idRicerca,$time = 0)
	{
		global $db;
		global $cron;

		$this->setTime($time);

		// Ottengo la situazione della cassa alleanza
		$ally = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$idAlly,true);

		// Verifico se c'è già in coda un livello di qualcosa
		// Se c'è già in coda qualcosa torno che la struttura non si può fare
		if ($ally['ric_id'] != '0')
		{
			logga('ARicerche, '.$ally['ric_id'].' una ricerca era gia in sviluppo! , time : '.$this->time.' volevo fare '.$idRicerca.' su '.$idAlly);
			return utf8_encode("Un altra ricerca è già in via di sviluppo");
		}

		// Se non c'è niente in coda..

		// Verifico se la ricerca è già presente
		$ricerca = $db->query("SELECT * FROM ".ALL_RICERCHE." WHERE idRicerca = ".(int)$idRicerca." && idAlleanza = ".(int)$ally['id'],true);

		$livello = 1;
		if ($ricerca['livello'] != '')
			$livello = $ricerca['livello']+1;

		// Verifico che non stia cercando di superare il livello massimo
		if (($this->dati[$idRicerca]['livMax'] != '') && ($livello > $this->dati[$idRicerca]['livMax']))
		{
			logga('ARicerche,Livello massimo raggiunto O_o');
			return "Hai raggiunto il livello massimo per questa ricerca";
		}

		$research = $this->getResearch($ally['id']);
		// Verifico che ho le risorse per farlo
		$risorse = $this->calcolaRisorse($idRicerca,$research,$livello);
		if (
				($ally['legno'] >= $risorse['legno'])
			&& ($ally['ferro'] >= $risorse['ferro'])
			&& ($ally['pietra'] >= $risorse['pietra'])
			&& ($ally['argilla'] >= $risorse['argilla'])
			&& ($ally['gibli'] >= $risorse['gibli'])
			)
		{
			// Se ho le risorse..
			// Verifico i requisiti
			$info = $this->checkRequisiti($idRicerca,$research);
			if ($info != '')
			{
				logga('ARicerche, mancano i requisiti :'.$info.' , idRicerca : '.$idRicerca);
				return $info;
			}

			// Se è tutto ok.. provvedo a far la ricerca

			// Calcolo quanto tempo ci metto
			$ricTime = $this->calcolaTempo($idRicerca,$research,$livello);
			$endTime = $ricTime+$this->time;

			// Tolgo le risorse
			$this->addResources($idAlly,$risorse,"-",'ricerche');


			// Guardo nel db se ho già 1 ricerca di questo tipo o devo crearla nuova
			// Se devo crearla nuova inserirsco almeno le coordinate e lo stato in % dell'avanzamento
			if ($ricerca['id'] == '')
			{
				// Non ho la ricerca
				// La inserisco
				$sql = "INSERT INTO ".ALL_RICERCHE." SET ";
				$sql .= " idRicerca='".(int)$idRicerca."'";
				$sql .= " ,idAlleanza ='".(int)$ally['id']."'";
				$sql .= " ,livello = '0'";
				$sql .= " ,status='1'";
				$db->query($sql);
				$ricerca['id'] = $db->lastInsId();
			}


			// Modifico il record dell'utente per aggiungere che stà svolgendo questa ricerca e inserendo quando finisce
			$sql = "UPDATE ".ALLEANZE." SET ";
			$sql .= " ric_end = '".(int)$endTime."'";
			$sql .= " ,ric_id = '".(int)$idRicerca."'";
			$sql .= " ,ric_time = '".(int)$ricTime."'";
			$sql .= " WHERE id = ".(int)$ally['id'];
			$db->query($sql);

			// Aggiungo al cron
			$cron->add($endTime,CRON_ALL_RICERCHE,$ally['id']);

			if (($endTime < 0) || ($endTime == 0) || (((int)$endTime) == 0))
				logga("AResearch, anomalia in end time! endTime: ".$endTime);

			return "Ricerca in elaborazione";
		}
		else
		{
			$info = "Risorse non sufficienti, necessiti di :";
			$info .= "\n[Legno] ".$risorse['legno'];
			$info .= "\n[Ferro] ".$risorse['ferro'];
			$info .= "\n[Pietra] ".$risorse['pietra'];
			$info .= "\n[Argilla] ".$risorse['argilla'];
			$info .= "\n[Gibli] ".$risorse['gibli'];
			logga("AResearch, ".$info);
			return $info;
		}
	}

	// Calcola quante risorse servono per fare una data struttura ad un dato livello
	function calcolaRisorse($idRicerca,&$research,$livello)
	{

		$fatt = pow($this->dati[$idRicerca]['fattCosto'],$livello)*$livello;
		$fatt *= (1-0.02*$research[2]['livello']);

		$costo['gibli'] = floor($this->dati[$idRicerca]['costo']['gibli']*$fatt);
		$costo['legno'] = floor($this->dati[$idRicerca]['costo']['legno']*$fatt);
		$costo['ferro'] = floor($this->dati[$idRicerca]['costo']['ferro']*$fatt);
		$costo['pietra'] = floor($this->dati[$idRicerca]['costo']['pietra']*$fatt);
		$costo['argilla'] = floor($this->dati[$idRicerca]['costo']['argilla']*$fatt);

		return $costo;
	}

	// Calcolo quanto ci metto a fare una data ricerca di un dato livello
	function calcolaTempo($idRicerca,&$research,$livello)
	{
		$tempo = $this->dati[$idRicerca]['tempo']*pow($this->dati[$idRicerca]['fattTempo'],$livello);
		$tempo *= (1-0.02*$research[2]['livello']);
		$tempo /= SERVER_SPEED;
		$tempo = intval($tempo);
		if ($tempo <= 0) $tempo = 1;
		return $tempo;
	}

	function checkRequisiti($idRicerca,&$research)
	{
		foreach ((array)$this->dati[$idRicerca]['requisito']['ricerca'] as $id => $livello)
		{
			if (($id != '') && ($research[$id]['livello'] < $livello))
			{
				if ($info != '') $info .= '<br>';
				$info .= '<a href="aresearch.php?tab_r='.$this->dati[$id]['tipo'].'">'.$this->dati[$id]['nome'].'</a>';
				$info .= " al ".$livello;
			}
		}
		return $info;
	}

	function checkCoda($idAlly,$time = 0)
	{
		global $db;
		global $resourcesManager;
		global $cron;
		global $loginManager;
		global $buildManager;

		$this->setTime($time);

		// Elimino tutti i cron in coda per questo villaggio
		$db->query("DELETE FROM ".CRON." WHERE tipologia = '".CRON_ALL_CODARICERCHE."' && id_link = ".(int)$idAlly);

		// A questo punto mi faccio tornare la coda completa per questo utente
		$coda = $db->getData("SELECT * FROM ".ALL_CODARICERCHE." WHERE idAlleanza = ".(int)$idAlly." ORDER BY id");

		// Mi faccio dare le ricerche ( le strutture non posso, perchè sono differenti da villo a villo )
		$research = $this->getResearch($idAlly);

		$idRecord = 0;
		$idRicerca = 0;

		// Estraggo i dati dell'alleanza
		// Non uso la cache, potrebbe aver cambiato le impostazioni nel mentre
		$ally = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$idAlly,true);

		// Se la coda prevede di cercare l'edificio che costa meno..
		if (!$ally['imp_coda'])
		{
			foreach ($coda as $id => $ric)
			{
				// Verifico che la struttura non sia arrivata al limite di livello
				if ($this->checkLivelloMassimo($ric['idRicerca'],$research[$ric['idRicerca']]['livello']+1))
				{
					$requisiti = $this->checkRequisiti($ric['idRicerca'],$research);
					if ($requisiti == '')
					{
						// Verifico se ho le risorse
						$risorse = $this->calcolaRisorse($ric['idRicerca'],$research,$research[$ric['idRicerca']]['livello']+1);
						if ($this->checkRisorse($risorse,$ally))
						{
							$idRecord = $ric['id'];
							$idRicerca = $ric['idRicerca'];
							break;
						}
					}
				}
				else
				{
					// Se sono arrivato al livello massimo.. deaccodo
					$db->query("DELETE FROM ".ALL_CODARICERCHE." WHERE idAlleanza = ".(int)$idAlly." && id = ".(int)$ric['id']);
				}
			}
		}
		else
		{
			// Se devo seguire le cose che mi chiede..
			foreach ($coda as $id => $ric)
			{
				if ($this->checkLivelloMassimo($ric['idRicerca'],$research[$ric['idRicerca']]['livello']+1))
				{
					$requisiti = $this->checkRequisiti($ric['idRicerca'],$research);
					if ($requisiti == '')
					{
						// Verifico se ho le risorse
						$risorse = $this->calcolaRisorse($ric['idRicerca'],$research,$research[$ric['idRicerca']]['livello']+1);
						if ($this->checkRisorse($risorse,$ally))
						{
							$idRecord = $ric['id'];
							$idRicerca = $ric['idRicerca'];
						}
					}
					break;
				}
				else
				{
					// Se sono arrivato al livello massimo.. deaccodo
					$db->query("DELETE FROM ".ALL_CODARICERCHE." WHERE idAlleanza = ".(int)$idAlly." && id = ".(int)$ric['id']);
					// Segnalo che non và bene come struttura
					$requisiti = 'Livello massimo raggiunto';
				}
			}
		}

		// Verifico che ci sia almeno 1 ricerca in coda..
		if ($idRecord == 0)
			return false;


		// Verifico se qualche struttura può partire subito
		if ($ally['ric_end'] == 0)
		{
			// Se è così, la incodo subito
			$result = $this->upgradeRicerca($idAlly,$idRicerca,$this->time);
			// Elimino il record dalla coda
			$db->query("DELETE FROM ".ALL_CODARICERCHE." WHERE id = ".(int)$idRecord);
			// Aggiorno la coda
			$this->checkCoda($idAlly,$this->time);
		}
		else
		{
			// Altrimenti inserisco nel cron l'evento per fare in modo che appena ha finito questa ricerca incodi
			$cron->add($ally['ric_end']+1,CRON_ALL_CODARICERCHE,$idAlly);
		}
	}

	function getResearch($idAlly)
	{
		global $db;
		if (!$this->ric[$idAlly])
		{
			$research = array();
			foreach ($this->dati as $id => $ric)
				if ($id != '')
				{
					$research[$id] = $ric;
					$research[$id]['livello'] = '0';
				}

			if ($idAlly > 0)
			{
				// Cerco le ricerche
				$result = $db->getData("SELECT * FROM ".ALL_RICERCHE." WHERE idAlleanza = ".(int)$idAlly);
				foreach ((array)$result as $ric)
					$research[$ric['idRicerca']]['livello'] = $ric['livello'];
	
				// Calcolo i vari tempi/costi
				foreach ($research as $id => $ric)
				{
					$research[$id]['buildTime'] = $this->calcolaTempo($id,$research,$ric['livello']+1);
					$research[$id]['tempo'] = $research[$id]['buildTime'];
					$research[$id]['costo'] = $this->calcolaRisorse($id,$research,$ric['livello']+1);
				}			
			}
			$this->ric[$idAlly] = $research;
			noCache();
		}
		else
			cache();

		return $this->ric[$idAlly];
	}


	function addResources($idAlly,$risorse,$segno = '+',$punti = '')
	{
		global $db;
		$sql = "UPDATE ".ALLEANZE." SET ";
		$sql .= " gibli = gibli ".$segno." ".(int)$risorse['gibli']." , ";
		$sql .= " ferro = ferro ".$segno." ".(int)$risorse['ferro']." , ";
		$sql .= " legno = legno ".$segno." ".(int)$risorse['legno']." , ";
		$sql .= " argilla = argilla ".$segno." ".(int)$risorse['argilla']." , ";
		$sql .= " pietra = pietra ".$segno." ".(int)$risorse['pietra']."  ";
		$sql .= " WHERE id = ".(int)$idAlly;
		$db->query($sql);
	}
	function checkRisorse($risorse,$presenti)
	{
		if (
				($presenti['gibli'] < $risorse['gibli'])
				|| ($presenti['ferro'] < $risorse['ferro'])
				|| ($presenti['legno'] < $risorse['legno'])
				|| ($presenti['argilla'] < $risorse['argilla'])
				|| ($presenti['pietra'] < $risorse['pietra'])
			)
			return false;
		return true;
	}


	// Verifica se ho superato il livello massimo
	function checkLivelloMassimo($idRicerca,$livello)
	{
		if (($this->dati[$idRicerca]['livMax'] == '') || ($this->dati[$idRicerca]['livMax'] >= $livello))
			return true;
		else
			return false;
	}

	function accoda($idAlly,$idRicerca,$time = 0)
	{
		global $db;
		global $loginManager;
		global $cron;

		$this->setTime($time);

		// Verifico quante strutture ho già in coda
		$num = $db->query("SELECT COUNT(id) as num FROM ".ALL_CODARICERCHE." WHERE idAlleanza = ".(int)$idAlly,true);
		if (!DEBUG_CODA)
		{
			$limCoda = LIMITE_CODA_RICERCHE_ALLY;
			if ($num['num'] >= $limCoda)
				return utf8_encode("Hai già ".$limCoda." ricerche in coda");
		}

		$db->query("INSERT INTO ".ALL_CODARICERCHE." SET idAlleanza = '".(int)$idAlly."', idRicerca = '".(int)$idRicerca."' ");

		// Non faccio io il check coda, altrimenti rischio casini con i cron quando il gioco va rapido
		// $this->checkCoda($user['id'],$time);

		// Lascio che sia il bot ad occuparsene
		$cron->add($this->time,CRON_ALL_CODARICERCHE,$idAlly);
	}
	function deaccoda($idAlly,$id)
	{
		global $db;
		global $loginManager;
		global $cron;

		$db->query("DELETE FROM ".ALL_CODARICERCHE." WHERE idAlleanza = ".(int)$idAlly." && id = ".(int)$id);

		// Non faccio io il check coda, altrimenti rischio casini con i cron quando il gioco va rapido
		// $this->checkCoda($idUser);

		// Lascio che sia il bot ad occuparsene
		$cron->add(time(),CRON_CODARICERCHE,$idAlly);
	}

	function checkResources($idRicerca,$livello,$ally)
	{
		$research = $this->getResearch($ally['id']);
		$costo = $this->calcolaRisorse($idRicerca,$research,$livello);
		// Verifico se l'ally ha abbastanza dindi per questa ricerca
		if (
				($ally['legno'] >= $risorse['legno'])
			&& ($ally['ferro'] >= $risorse['ferro'])
			&& ($ally['pietra'] >= $risorse['pietra'])
			&& ($ally['argilla'] >= $risorse['argilla'])
			&& ($ally['gibli'] >= $risorse['gibli'])
			)
		{
			return true;
		}
		else
		{
			return false;
		}
	}

	function calcolaTempoNecessario($idRicerca,$livello,&$ally,$oldCosto = '')
	{
		$aresearch = $this->getResearch($ally['id']);
		$costo = $this->calcolaRisorse($idRicerca,$aresearch,$livello);
		
		if ($oldCosto != '')
		{
			$ally['legno'] -= $oldCosto['legno'];
			$ally['ferro'] -= $oldCosto['ferro'];
			$ally['argilla'] -= $oldCosto['argilla'];
			$ally['pietra'] -= $oldCosto['pietra'];
			$ally['gibli'] -= $oldCosto['gibli'];
		}

		$tempo = array();

		if ($costo['legno'] > $ally['legno']) $tempo['legno'] = 10000000;
		else $tempo['legno'] = 0;

		if ($costo['ferro'] > $ally['ferro']) $tempo['ferro'] = 10000000;
		else $tempo['ferro'] = 0;

		if ($costo['argilla'] > $ally['argilla']) $tempo['argilla'] = 10000000;
		else $tempo['argilla'] = 0;

		if ($costo['pietra'] > $ally['pietra']) $tempo['pietra'] = 10000000;
		else $tempo['pietra'] = 0;

		if ($costo['gibli'] > $ally['gibli']) $tempo['gibli'] = 10000000;
		else $tempo['gibli'] = 0;

		return $tempo;
	}

	function calcolaMax(&$tempo)
	{
		$max = $tempo['legno'];
		if ($tempo['ferro'] > $max)
			$max = $tempo['ferro'];
		if ($tempo['argilla'] > $max)
			$max = $tempo['argilla'];
		if ($tempo['pietra'] > $max)
			$max = $tempo['pietra'];
		if ($tempo['gibli'] > $max)
			$max = $tempo['gibli'];
		return $max;
	}

	function destroyRic($idAlly)
	{
		foreach ((array)$this->ric[$idAlly] as $id1 => $ric)
		{
			foreach ((array) $ric as $id2 => $val)
				unset($this->ric[$idAlly][$id1][$id2]);
			unset($this->ric[$idAlly][$id1]);
		}
		unset($this->ric[$idAlly]);
	}

	function clear()
	{
		$this->ric = array();
	}
}

?>
