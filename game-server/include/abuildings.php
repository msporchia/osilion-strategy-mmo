<?
class ABuildings
{
	public $time = 0;
	public $dati;
	public $stru;

	// Costruttore, inizializza tutte le variabili per le strutture
	function ABuildings()
	{
		include("server/listaAllStrutture.php");
	}

	// Gestore degli eventi sulle strutture
	function cron($id,$time)
	{
		// E' finita una qualche struttura
		// Su un qualche villaggio
		// Aggiorno quindi le strutture su quel villaggio
		$this->setTime($time,true);
		$this->updateCostruzioni($id);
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

	// Aggiorna lo stato di una struttura, se è finita si occupa di completarla e alzarla di livello
	function updateCostruzioni($idVill,$time = 0)
	{
		global $db;
		global $resourcesManager;
		global $all_researchManager;

		$this->setTime($time);
		
		// Verifico se ci sono edifici in costruzione
		$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$idVill,true);
		if ($vill['stru_end'] != '0')
		{
			$idStruttura = $vill['stru_id'];

			// Verifico se è tempo di far finire la struttura
			if ($vill['stru_end'] <= $this->time)
			{
				// Faccio finire la struttura
				$sql = "UPDATE ".EDIFICI." SET livello = livello+1, status = 100 ";
				$sql .= " WHERE idStruttura = ".(int)$idStruttura." && ";
				$sql .= " idVillaggio = ".(int)$idVill." ";
				$db->query($sql);

				// Segno che non c'è nessun'altra struttura in coda
				$sql = "UPDATE ".VILLAGE." SET ";
				$sql .= "  stru_end = 0 ";
				$sql .= " ,stru_id = 0 ";
				$sql .= " WHERE id = ".(int)$idVill;
				$db->query($sql);

				// Vedo se c'è il villaggio in memoria
				if ($this->stru[$idVill] != '')
				{
					$aresearch = $all_researchManager->getResearch($vill['idAlleanza']);

					// In tal caso devo aggiornare la memoria
					$this->stru[$idVill][$idStruttura]['livello'] += 1;
					$this->stru[$idVill][$idStruttura]['buildTime'] = $this->calcolaTempo($idStruttura,$aresearch,$this->stru[$idVill][$idStruttura]['livello']+1);
					$this->stru[$idVill][$idStruttura]['tempo'] = $this->stru[$idVill][$idStruttura]['buildTime'];
					$this->stru[$idVill][$idStruttura]['costo'] = $this->calcolaRisorse($idStruttura,$aresearch,$this->stru[$idVill][$idStruttura]['livello']+1);
				}

				// A questo punto devo anche tener conto che potrei aver delle ricerche in coda
				// Che avevano questo edificio come pre-requisito!
				$all_researchManager->checkCoda($vill['idAlleanza']);
				// Verifico se c'è qualcosa in coda dopo questo edificio
				$this->checkCoda($vill['id']);

				// Aggiorno la produzione di punti polvere da sparo
				$this->updateProdPolvere($vill['idAlleanza']);

				return true;
			}
			else
				logga("ABuildings: Una struttura era in coda, son stato richiamato ma nn era finita finiva alle ".$vill['stru_end']);
		}
		else
			logga("ABuildings: Son stato richiamato che non c era niente in coda..");
	}

	// Potenzia di un livello una data struttura, se è livello 0 si preoccupa di crearla
	function upgradeCostruzione($idVill,$idStruttura,$time = 0)
	{
		global $db;
		global $cron;
		global $resourcesManager;
		global $all_researchManager;
		global $loginManager;

		if ($this->time == 0) logga("ABuildings: Vengo richiamato senza tempo?! Struttura:".$idStruttura.", villo:".$idVill);
		$this->setTime($time);

		// Ottengo la situazione del villaggio
		$vill = $loginManager->getVillInfoByID($idVill,true);

		// Verifico se c'è già in coda un livello di qualcosa
		// Se c'è già in coda qualcosa torno che la struttura non si può fare
		if ($vill['stru_id'] != '0')
			return utf8_encode("Un altra struttura è già in costruzione");

		// Se non c'è niente in coda..

		// Verifico se è già presente 1 edificio
		$struttura = $db->query("SELECT * FROM ".EDIFICI." WHERE idStruttura = ".(int)$idStruttura." && idVillaggio = ".(int)$idVill,true);

		$livello = 1;
		if ($struttura['livello'] != '')
			$livello = $struttura['livello']+1;

		// Verifico che non stia cercando di superare il livello massimo
		if (!$this->checkLivelloMassimo($idStruttura,$livello))
			return "Hai raggiunto il livello massimo per questa struttura";

		// Mi faccio tornare le ricerche
		$aresearch = $all_researchManager->getResearch($vill['idAlleanza']);
		// Verifico che ho le risorse per farlo
		$risorse = $this->calcolaRisorse($idStruttura,$aresearch,$livello);
		$info = $this->checkResources($risorse,$vill['idAlleanza']);
		// Se non ho risorse.. segnalo
		if ($info != '')
			return $info;

		// Se ho le risorse..
		// Verifico i requisiti
		$build = $this->getBuildings($idVill);
		$info = $this->checkRequisiti($idStruttura,$build);
		if ($info != '')
			return $info;

		// Se è tutto ok.. provvedo a far la struttura

		// Calcolo quanto tempo ci metto
		$buildTime = $this->calcolaTempo($idStruttura,$aresearch,$livello);
		$endTime = $buildTime+$this->time;
		// Tolgo le risorse
		$this->subResources($risorse,$vill['idAlleanza']);

		$sql = "UPDATE ".VILLAGE." SET ";
		// Segno che sto facendo questa struttura
		$sql .= " stru_id = ".(int)$idStruttura." ";
		// Segno che l'ultimo aggiornamento è ora
		$sql .= " ,stru_lastUpdate = '".$this->time."' ";
		// Segno quanto ci metto ( con la ricerca magia arcana il tempo cala e può capitarmi un -5% o simile altrimenti )
		$sql .= " ,stru_time = '".(int)$buildTime."' ";
		// Segno a che ora deve finire
		$sql .= " ,stru_end = '".$endTime."' ";
		$sql .= " WHERE id = ".(int)$idVill;
		$db->query($sql);

		// Guardo nel db se ho già 1 struttura di questo tipo o devo crearla nuova
		// Se devo crearla nuova inserirsco almeno le coordinate e lo stato in % dell'avanzamento
		if ($struttura['id'] == '')
		{
			// Non ho la struttura
			// La inserisco
			$sql = "INSERT INTO ".EDIFICI." SET ";
			$sql .= " idStruttura='".(int)$idStruttura."'";
			$sql .= " , idVillaggio='".(int)$idVill."'";
			$sql .= " , livello = '0'";
			$sql .= " , status='0'";
			$db->query($sql);
		}

		// Aggiungo al cron
		$cron->add($endTime,CRON_ALL_STRUTTURE,$idVill);
		return "Struttura in produzione";
	}

	function checkResources($risorse,$idAlleanza)
	{
		global $db;

		// Estraggo le risorse di questa alleanza
		$all = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$idAlleanza,true);
		if (
				($all['legno'] >= $risorse['legno'])
			&& ($all['ferro'] >= $risorse['ferro'])
			&& ($all['pietra'] >= $risorse['pietra'])
			&& ($all['argilla'] >= $risorse['argilla'])
			&& ($all['gibli'] >= $risorse['gibli'])
			)
		{
			// Se ho tutto, confermo che ho le risorse
			return '';
		}
		else
		{
			$info = "Risorse non sufficienti, necessiti di ";
			if ($all['argilla'] < $risorse['argilla'])
				$info .= " <img src='image/misc/argilla.gif'>".($risorse['argilla']-$all['argilla']);
			if ($all['pietra'] < $risorse['pietra'])
				$info .= " <img src='image/misc/pietra.gif'>".($risorse['pietra']-$all['pietra']);
			if ($all['ferro'] < $risorse['ferro'])
				$info .= " <img src='image/misc/ferro.gif'>".($risorse['ferro']-$all['ferro']);
			if ($all['legno'] < $risorse['legno'])
				$info .= " <img src='image/misc/legno.gif'>".($risorse['legno']-$all['legno']);
			if ($all['gibli'] < $risorse['gibli'])
				$info .= " <img src='image/misc/gibli.gif'>".($risorse['gibli']-$all['gibli']);

			return $info;
		}

	}

	function subResources($risorse,$idAlleanza)
	{
		global $db;

		// Aggiorno il db con le nuove informazioni
		$sql = "UPDATE ".ALLEANZE." SET ";
		// Scalo le risorse necessarie
		$sql .= " legno = legno - ".floatval($risorse['legno']);
		$sql .= " , ferro = ferro - ".floatval($risorse['ferro']);
		$sql .= " , pietra = pietra - ".floatval($risorse['pietra']);
		$sql .= " , argilla = argilla - ".floatval($risorse['argilla']);
		$sql .= " , gibli = gibli - ".floatval($risorse['gibli']);
		$sql .= " WHERE id = ".(int)$idAlleanza;
		$db->query($sql);
	}

	// Calcola quante risorse servono per fare una data struttura ad un dato livello
	function calcolaRisorse($idStruttura,&$aresearch,$livello)
	{
		$fatt = pow($this->dati[$idStruttura]['fattCosto'],$livello)*$livello;
		$fatt *= (1-0.02*$aresearch[3]['livello']);

		$costo['gibli'] = floor($this->dati[$idStruttura]['costo']['gibli']*$fatt);
		$costo['legno'] = floor($this->dati[$idStruttura]['costo']['legno']*$fatt);
		$costo['ferro'] = floor($this->dati[$idStruttura]['costo']['ferro']*$fatt);
		$costo['pietra'] = floor($this->dati[$idStruttura]['costo']['pietra']*$fatt);
		$costo['argilla'] = floor($this->dati[$idStruttura]['costo']['argilla']*$fatt);

		return $costo;
	}

	// Calcolo quanto ci metto a fare una data struttura di un dato livello
	function calcolaTempo($idStruttura,&$aresearch,$livello)
	{
		$tempo = $this->dati[$idStruttura]['tempo']*pow($this->dati[$idStruttura]['fattTempo'],$livello);
		// Le mura non ottengono bonus
		if ($idStruttura != 1) $tempo *= (1-0.02*$aresearch[3]['livello']);
		$tempo /= SERVER_SPEED;
		$tempo = intval($tempo);
		if ($tempo <= 0) $tempo = 1;
		return $tempo;
	}

	// Verifica se ho superato il livello massimo
	function checkLivelloMassimo($idStruttura,$livello)
	{
		if (($this->dati[$idStruttura]['livMax'] == '') || ($this->dati[$idStruttura]['livMax'] >= $livello))
			return true;
		else
			return false;
	}

	// Verifica se ho i requisiti per una data struttura
	function checkRequisiti($idStruttura,&$buildings)
	{
		$info = '';
		if ($this->dati[$idStruttura]['requisito']['costruzione'] != '')
		{
			foreach ($this->dati[$idStruttura]['requisito']['costruzione'] as $id => $livello)
				if (($id != '') && ($buildings[$id]['livello'] < $livello))
				{
					if ($info != '') $info .= "<br>";
					$info .= '<a href="avillage.php?tab='.$this->dati[$id]['tipo'].'">'.$this->dati[$id]['nome'].'</a>';
					$info .= " liv. ".$livello;
				}
			return $info;
		}
		return '';
	}

	// Verifica a che punto è della riparazione
	function checkRepairStatus(&$stru,$time = 0)
	{
		global $db;

		if ($stru['repair'] == 0)
			return;

		$this->setTime($time);


		if ($this->time > $stru['repair'])
		{
			// Se ha finito di riparare, setto che ha concluso
			$stru['status'] = 100;
			$stru['repair'] = 0;
			$db->query("UPDATE ".EDIFICI." SET repair = 0, status = 100 WHERE id = ".(int)$stru['id']);
		}
		else
		{
			// Calcolo quanti minuti mancano
			$stru['status'] = (int)(100+($this->time-$stru['repair'])/REPAIR_TIME);
			$stru['repair_time'] = $stru['repair']-$this->time;
		}
	}


	// Ottengo tutte le strutture di un villaggio
	function getBuildings($idVill,$time = 0)
	{
		global $db;
		global $all_researchManager;
		global $loginManager;

		$this->setTime($time);
		
		if (!$this->stru[$idVill])
		{

			$build = array();

			// Ottengo le informazioni sul villaggio
			$vill = $loginManager->getVillInfoByID($idVill);

			// Ottengo le ricerche
			$aresearch = $all_researchManager->getResearch($vill['idAlleanza']);

			// Copio le strutture dai dati
			foreach ($this->dati as $id => $stru)
				if ($id != '')
				{
					$build[$id] = $stru;
					$build[$id]['livello'] = '0';
				}

			// Cerco le strutture che ho nel villaggio
			$result = $db->getData("SELECT * FROM ".EDIFICI." WHERE idVillaggio = ".(int)$idVill);
			foreach ((array)$result as $stru)
			{
				// Verifico il livello massimo dell'edificio
				if (($stru['livello'] > $this->dati[$stru['idStruttura']]['livMax']) && ($this->dati[$stru['idStruttura']]['livMax'] != ''))
				{
					$build[$stru['idStruttura']]['realLevel'] = $stru['livello'];
					$stru['livello'] = $this->dati[$stru['idStruttura']]['livMax'];
				}

				$build[$stru['idStruttura']]['livello'] = $stru['livello'];
				if ($stru['repair'] > 0)
				{
					$this->checkRepairStatus($stru);
					$build[$stru['idStruttura']]['repair'] = $stru['repair'];
				}
				$build[$stru['idStruttura']]['status'] = $stru['status'];
			}

			// Calcolo i vari tempi/costi
			foreach ($build as $id => $stru)
			{
				$build[$id]['buildTime'] = $this->calcolaTempo($id,$aresearch,$stru['livello']+1);
				$build[$id]['tempo'] = $build[$id]['buildTime'];
				$build[$id]['costo'] = $this->calcolaRisorse($id,$aresearch,$stru['livello']+1);
			}

			$this->stru[$idVill] = $build;
			noCache();
		}
		else
			cache();

		return $this->stru[$idVill];
	}
	function accoda($idVill,$idStruttura,$time = 0)
	{
		global $db;
		global $cron;
		global $loginManager;
		
		$this->setTime($time);

		// Verifico quante strutture ho già in coda
		$num = $db->query("SELECT COUNT(id) as num FROM ".ALL_CODASTRUTTURE." WHERE idVillaggio = ".(int)$idVill,true);
		if (!DEBUG_CODA)
		{
			$limCoda = LIMITE_CODA_STRUTTURE_ALLY;

			if ($num['num'] >= $limCoda)
				return utf8_encode("Hai già ".$limCoda." strutture in coda");
		}

		$db->query("INSERT INTO ".ALL_CODASTRUTTURE." SET idVillaggio = ".(int)$idVill.", idStruttura = ".(int)$idStruttura);

		// Non faccio io il check coda, altrimenti rischio casini con i cron quando il gioco va rapido
		// $this->checkCoda($idVill,$time);

		// Lascio che sia il bot ad occuparsene
		$cron->add($this->time-1,CRON_ALL_CODASTRUTTURE,$idVill);
	}

	function deaccoda($idVill,$id)
	{
		global $db;
		global $cron;

		$db->query("DELETE FROM ".ALL_CODASTRUTTURE." WHERE idVillaggio = ".(int)$idVill." && id = ".(int)$id);
		// Non faccio io il check coda, altrimenti rischio casini con i cron quando il gioco va rapido
		// $this->checkCoda($idVill);

		// Lascio che sia il bot ad occuparsene
		$cron->add(time(),CRON_ALL_CODASTRUTTURE,$idVill);
	}

	function checkCoda($idVill,$time = 0)
	{
		global $db;
		global $cron;
		global $loginManager;
		global $all_researchManager;

		$this->setTime($time);

		// Elimino tutti i cron in coda per questo villaggio
		$db->query("DELETE FROM ".CRON." WHERE tipologia = ".(int)CRON_ALL_CODASTRUTTURE." && id_link = ".(int)$idVill);

		$vill = $loginManager->getVillInfoByID($idVill,true);

		// A questo punto mi faccio tornare la coda completa per questo villaggio
		$coda = $db->getData("SELECT * FROM ".ALL_CODASTRUTTURE." WHERE idVillaggio = ".(int)$idVill." ORDER BY id");
		// Mi faccio dare i dati del villaggio
		$build = $this->getBuildings($idVill);


		// Cerco la struttura che ha le risorse per essere fatta prima delle altre
		// Se ce ne sono 2 a parimerito verrà inserita quella che ci mette meno

		$idStru = 0;
		$idRecord = 0;

		// Estraggo i dati dell'utente per vedere di che tipo è la coda
		// $user = $loginManager->getUserdataByVill($idVill);
		// Non uso la cache, potrebbe aver cambiato le impostazioni nel mentre
		$ally = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$vill['idAlleanza'],true);
		$aresearch = $all_researchManager->getResearch($ally['id']);

		if (!$ally['imp_coda'])
		{
			// Se la coda prevede di cercare l'edificio che costa meno..
			foreach ($coda as $id => $stru)
			{
				// Verifico che la struttura non sia arrivata al limite di livello
				if ($this->checkLivelloMassimo($stru['idStruttura'],$build[$stru['idStruttura']]['livello']+1))
				{
					$requisiti = $this->checkRequisiti($stru['idStruttura'],$build);
					if ($requisiti == '')
					{
						$ris = $this->calcolaRisorse($stru['idStruttura'],$aresearch,$build[$stru['idStruttura']]['livello']+1);
						if ($this->checkResources($ris,$ally['id']) == '')
						{
							$idStru = $stru['idStruttura'];
							$idRecord = $stru['id'];
							break;
						}
					}
				}
				else
				{
					// Se sono arrivato al livello massimo.. deaccodo
					$db->query("DELETE FROM ".ALL_CODASTRUTTURE." WHERE idVillaggio = ".(int)$idVill." && id = ".(int)$stru['id']);
				}
			}
		}
		else
		{
			// Se devo seguire le cose che mi chiede..
			foreach ($coda as $id => $stru)
			{
				// Se posso costruirlo.. ho finito di cercare
				$requisiti = $this->checkRequisiti($stru['idStruttura'],$build);

				// Verifico che la struttura non sia arrivata al limite di livello
				if (!$this->checkLivelloMassimo($stru['idStruttura'],$stru['idStruttura']['livello']+1));
				{
					// Se sono arrivato al livello massimo.. deaccodo
					$db->query("DELETE FROM ".ALL_CODASTRUTTURE." WHERE idVillaggio = ".(int)$idVill." && id = ".(int)$stru['id']);
					// Segnalo che non và bene come struttura
					$requisiti = 'Livello massimo raggiunto';
				}
				if ($requisiti == '')
				{
					$ris = $this->calcolaRisorse($stru['idStruttura'],$aresearch,$build[$stru['idStruttura']]['livello']+1);
					if ($this->checkResources($ris,$ally['id']) == '')
					{
						$idRecord = $stru['id'];
						$idStru = $stru['idStruttura'];
						break;
					}
					else
					{
						$idRecord = 0;
						break;
					}
				}
				else
				{
					// Se non ho i requisiti mi fermo, così impari a selezionare questa opzione del cazzo
					$idRecord = 0;
					break;
				}
			}

		}

		// Verifico che ci sia almeno 1 struttura in coda..
		if ($idRecord == 0)
			return false;

		// Verifico se qualche struttura può partire subito
		if ($vill['stru_end'] == 0)
		{
			// Se è così, la incodo subito
			$this->upgradeCostruzione($idVill,$idStru,$this->time);
			// Elimino il record dalla coda
			$db->query("DELETE FROM ".ALL_CODASTRUTTURE." WHERE id = ".$idRecord);
			// Non aggiorno la coda, lo fa automaticamente quando finisce la struttura
			// $this->checkCoda($idVill,$this->time);
		}
		else
		{
			// Altrimenti inserisco nel cron l'evento per fare in modo che appena ho le risorse incodi
			$cron->add($vill['stru_end'],CRON_ALL_CODASTRUTTURE,$idVill);
		}
	}

	function deleteStr($idVill)
	{
		foreach ((array)$this->stru[$idVill] as $id1 => $stru)
		{
			foreach ((array) $stru as $id2 => $val)
				unset($this->stru[$idVill][$id1][$id2]);
			unset($this->stru[$idVill][$id1]);
		}
		unset($this->stru[$idVill]);
	}

	// Annullo la struttura attualmente in coda
	function annullaStruttura($idVill,$idAlleanza)
	{
		global $db;
		$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$idVill." && idAlleanza = ".(int)$idAlleanza,true);
		if ($vill['stru_id'] > 0)
		{
			// Ok, parliamone, c'è 1 struttura in coda, l'utente è giusto.. tutto ok, si annulli
			$db->query("UPDATE ".VILLAGE." SET stru_end = 0, stru_id = 0 WHERE id = ".(int)$idVill);
			// Elinino il cron
			$db->query("DELETE FROM ".CRON." WHERE tipologia = ".(int)CRON_ALL_STRUTTURE." && id_link = ".(int)$idVill);
			// Vedo se c'era altro in coda..
			$this->checkCoda($idVill);
		}
		else
		{
			echo 'non collima..';
			echo $idVill.' - '.$idAlleanza;
			printr($vill,'vill');
		}
	}

	function calcolaTempoNecessario($idStruttura,$livello,$ally,$oldCosto = '')
	{
		global $all_researchManager;

		$aresearch = $all_researchManager->getResearch($ally['id']);
		$costo = $this->calcolaRisorse($idStruttura,$aresearch,$livello);
		if ($oldCosto != '')
		{
			$ally['legno'] -= $oldCosto['legno'];
			$ally['ferro'] -= $oldCosto['ferro'];
			$ally['argilla'] -= $oldCosto['argilla'];
			$ally['pietra'] -= $oldCosto['pietra'];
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
		return $max;
	}

	function updatePuntiPolvere($idAlleanza)
	{
		global $db;
		if ($this->time == 0) $this->time = time();

		$ally = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$idAlleanza,true);
		if ($ally['polvere_lastUpdate'] == 0) $ally['polvere_lastUpdate'] = $this->time;
		$diff = $this->time - $ally['polvere_lastUpdate'];
		$polvere = $ally['polvere'] + ($ally['prod_polvere']*$diff)/3600;
		if ($polvere > MAX_POLVERE) $polvere = MAX_POLVERE;
		$db->query("UPDATE ".ALLEANZE." SET polvere = ".(float)$polvere." , polvere_lastUpdate = ".$this->time." WHERE id = ".(int)$idAlleanza);
		return $polvere;
	}
	function updateProdPolvere($idAlleanza)
	{
		global $db;
		if ($this->time == 0) $this->time = time();

		// Prima di cambiare produzione, devo aggiornare con la vecchia produzione
		// Se aggiornassi con la nuova produzione e non avessi aggiornato per 1 giorno, avrei più punti di quelli
		// che merito realmente
		$attuale = $this->updatePuntiPolvere($idAlleanza);

		// Estraggo tutti i centri di ricerca di questa alleanza
		$sqlIn = "SELECT id FROM ".VILLAGE." WHERE idAlleanza = ".(int)$idAlleanza;
		$sql = "SELECT livello FROM ".EDIFICI." WHERE idStruttura = 4 AND idVillaggio IN (".$sqlIn.")";
		$stru = $db->getData($sql);

		$punti = 0;
		foreach ((array)$stru as $str)
		{
			if ($str['livello'] > 0)
				$punti += $this->dati[4]['produzione']['polvere'] * $str['livello'] * (1+0.02*$str['livello']) * SERVER_SPEED;
		}

		// Setto l'orario di fine del server
		$end = 0;
		if ($punti > 0)
		{
			$tempo = ((MAX_POLVERE-$attuale)*3600)/$punti;
			$end = $this->time+$tempo;
		}
		$db->query("UPDATE ".ALLEANZE." SET prod_polvere = ".(float)$punti.",end_polvere = ".$end." WHERE id = ".(int)$idAlleanza);
		
		// Setto che deve ricalcolare l'orario di fine del server ( così il codice che fa il calcolo l'ho solo in cron e non da 1000 parti )
		global $memcache;
		$memcache->set(SERVERNAME.':bot:server_end','',false, 0);
	}
	
	// Calcola il costo di riparazione di una struttura dato livello, id struttura e stato attuale
	function calcolaCostoRiparazione($idStruttura,$livello,$status,&$aresearch)
	{
		$perc = (100-$status)/100;
		$costo = $this->calcolaRisorse($idStruttura,$aresearch,$livello);

		$costo['gibli'] *= $perc;
		$costo['legno'] *= $perc;
		$costo['ferro'] *= $perc;
		$costo['argilla'] *= $perc;
		$costo['pietra'] *= $perc;

		$prezzo = array();
		$prezzo['gibli'] = $costo['gibli'];
		$prezzo['gibli'] += $costo['legno'];
		$prezzo['gibli'] += $costo['ferro'];
		$prezzo['gibli'] += $costo['argilla'];
		$prezzo['gibli'] += $costo['pietra'];

		return $prezzo;
	}
	
	// Ripara una struttura portandola di nuovo al 100%
	function ripara($idVill,$idStruttura)
	{
		global $db;
		global $resourcesManager;
		global $all_researchManager;
		global $loginManager;
		
		// Ottengo le info sul villaggio ( mi servono x vedere se ha risorse )
		$vill = $loginManager->getVillInfoByID($idVill,true);
		// Ottengo le ricerche ( mi servono x il costo di riparazione )
		$aresearch = $all_researchManager->getResearch($vill['idAlleanza']);

		// Ottengo la struttura in questione
		$stru = $db->query("SELECT * FROM ".EDIFICI." WHERE idStruttura = ".(int)$idStruttura." && idVillaggio = ".(int)$idVill."",true);
		// Calcolo quanto costa ripararlo
		$costo = $this->calcolaCostoRiparazione($idStruttura,$stru['livello'],$stru['status'],$aresearch);
		
		// Verifico se ha risorse
		$info = $this->checkResources($costo,$vill['idAlleanza']);
		if ($info != '')
			return $info;
		
		// Tolgo le risorse
		$this->subResources($costo,$vill['idAlleanza']);

		// Calcolo quanto tempo ci metterà a ripararsi
		$endRepair = time()+(100-$stru['status'])*REPAIR_TIME;

		// Inizio a riparare
		$sql = "UPDATE ".EDIFICI." SET repair = ".$endRepair." ";
		$sql .= " WHERE idStruttura = ".(int)$idStruttura." && ";
		$sql .= " idVillaggio = ".(int)$idVill." ";
		$db->query($sql);
		
		return '';
	}

	function clear()
	{
		$this->stru = array();
	}
}
?>
