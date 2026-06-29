<?
class Buildings
{
	public $time = 0;
	public $dati;
	public $stru;

	// Costruttore, inizializza tutte le variabili per le strutture
	function Buildings()
	{
		include("server/listaStrutture.php");
	}

	// Gestore degli eventi sulle strutture
	function cron($id,$time,$action = '')
	{
		// E' finita una qualche struttura
		// Su un qualche villaggio
		// Aggiorno quindi le strutture su quel villaggio
		$this->setTime($time,true);
		if ($action == CRON_STRUTTURE)
			$this->updateCostruzioni($id);
		elseif ($action == CRON_CODASTRUTTURE)
			$this->checkCoda($id);
		else
		{
			logga('Buildings: Cron, action sconosciuta: '.$action.' - '.$id.' - '.$time);
		}
	}
	
	function setTime($time = 0,$force = false)
	{
		if (($this->time == 0) || $force)
		{
			if ($time == 0)
				$time = time();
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
		global $researchManager;
		global $all_researchManager;
		global $loginManager;
		global $casermaManager;
		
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
					$research = $researchManager->getResearch($idVill);
					$user = $loginManager->getUserdataByVill($idVill);
					$aresearch = $all_researchManager->getResearch($user['idAlleanza']);

					// In tal caso devo aggiornare la memoria
					$this->stru[$idVill][$idStruttura]['livello'] += 1;
					$this->stru[$idVill][$idStruttura]['buildTime'] = $this->calcolaTempo($idStruttura,$research,$aresearch,$this->stru[$idVill][$idStruttura]['livello']+1);
					$this->stru[$idVill][$idStruttura]['tempo'] = $this->stru[$idVill][$idStruttura]['buildTime'];
					$this->stru[$idVill][$idStruttura]['costo'] = $this->calcolaRisorse($idStruttura,$research,$aresearch,$this->stru[$idVill][$idStruttura]['livello']+1);
				}

				// Aggiorno la produzione del villaggio
				// Dato che potrei anche aver prodotto 1 campo che fà produzione
				// O voler aggiornar la produzione xè aumenta la popolazione o chissà cos'altro
				$resourcesManager->updateProduction($idVill,$this->time);

				// A questo punto devo anche tener conto che potrei aver delle ricerche in coda
				// Che avevano questo edificio come pre-requisito!
				$researchManager->checkCoda($vill['idUser'],$this->time);

				// Aggiorno la coda
				$this->checkCoda($vill['id'],$this->time);

				// Aggiorno i punti per questo villaggio
				$this->updateDimVill($idVill);
				
				// Aggiorno la coda addestratori, visto che potrei aver concluso 1 caserma
				$casermaManager->checkCoda($idVill,$this->time);

				return true;
			}
			else
				logga("Buildings: Una struttura era in coda, son stato richiamato ma nn era finita finiva alle ".$vill['stru_end']);
		}
		else
			logga("Buildings: Son stato richiamato che non c era niente in coda..");
	}

	// Potenzia di un livello una data struttura, se è livello 0 si preoccupa di crearla
	function upgradeCostruzione($idVill,$idStruttura,$time = 0)
	{
		global $db;
		global $cron;
		global $resourcesManager;
		global $researchManager;
		global $all_researchManager;
		global $loginManager;

		if ($this->time == 0) logga("Buildings: Vengo richiamato senza tempo?! Struttura:".$idStruttura.", villo:".$idVill);
		$this->setTime($time);

		// Ottengo la situazione del villaggio
		$vill = $loginManager->getVillInfoByID($idVill,true);
		$user = $loginManager->getUserdataByVill($idVill);
		$vill['gibli'] = $user['gibli'];

		// Verifico se c'è già in coda un livello di qualcosa
		// Se c'è già in coda qualcosa torno che la struttura non si può fare
		if ($vill['stru_id'] != '0')
			return utf8_encode('Un altra struttura è già in costruzione');

		// Se non c'è niente in coda..

		// Verifico se è già presente 1 edificio
		$struttura = $db->query("SELECT * FROM ".EDIFICI." WHERE idStruttura = ".(int)$idStruttura." && idVillaggio = ".(int)$idVill,true);

		$livello = 1;
		if ($struttura['livello'] != '')
			$livello = $struttura['livello']+1;

		// Verifico che non stia cercando di superare il livello massimo
		if (!$this->checkLivelloMassimo($idStruttura,$livello,$vill['tipo']))
			return 'Hai raggiunto il livello massimo per questa struttura';

		// Mi faccio tornare le ricerche
		$research = $researchManager->getResearch($idVill);
		$aresearch = $all_researchManager->getResearch($user['idAlleanza']);
		// Verifico che ho le risorse per farlo
		$risorse = $this->calcolaRisorse($idStruttura,$research,$aresearch,$livello);
		$info = $resourcesManager->checkResources($risorse,$vill);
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
		
		$buildTime = $this->calcolaTempo($idStruttura,$research,$aresearch,$livello);
		$endTime = $buildTime+$this->time;
		// Tolgo le risorse
		$resourcesManager->addResources($idVill,$risorse,"-",false);

		$sql = "UPDATE ".VILLAGE." SET ";
		// Segno che sto facendo questa struttura
		$sql .= " stru_id = ".(int)$idStruttura." ";
		// Segno che l'ultimo aggiornamento è ora
		$sql .= " ,stru_lastUpdate = '".$this->time."' ";
		// Segno quanto ci metto ( con la ricerca magia arcana il tempo cala e può capitarmi un -5% o simile altrimenti )
		$sql .= " ,stru_time = '".(int)$buildTime."' ";
		// Segno a che ora deve finire
		$sql .= " ,stru_end = '".$endTime."' ";
		$sql .= " WHERE id = ".(int)$idVill." ";
		$db->query($sql);
		
		if ($buildTime == 0)
		{
			logga('Buildings:UpgradeStruttura:BuildTime = 0 | idStru = '.$idStruttura.' | time: '.$this->time.' | livello: '.$livello);
			logga($research);
			logga($aresearch);
			logga($sql);
		}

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
		$cron->add($endTime,CRON_STRUTTURE,$idVill);

		return "";
	}

	// Calcola quante risorse servono per fare una data struttura ad un dato livello
	function calcolaRisorse($idStruttura,&$research,&$aresearch,$livello)
	{
		$fatt = pow($this->dati[$idStruttura]['fattCosto'],$livello);
		$fatt *= (1-(0.02*$research[3]['livello']+0.005*$aresearch[3]['livello']));

		$costo['gibli'] = floor($this->dati[$idStruttura]['costo']['gibli']*$fatt);
		$costo['legno'] = floor($this->dati[$idStruttura]['costo']['legno']*$fatt);
		$costo['ferro'] = floor($this->dati[$idStruttura]['costo']['ferro']*$fatt);
		$costo['pietra'] = floor($this->dati[$idStruttura]['costo']['pietra']*$fatt);
		$costo['argilla'] = floor($this->dati[$idStruttura]['costo']['argilla']*$fatt);

		return $costo;
	}

	// Calcolo quanto ci metto a fare una data struttura di un dato livello
	function calcolaTempo($idStruttura,&$research,&$aresearch,$livello)
	{
		$tempo = $this->dati[$idStruttura]['tempo']*pow($this->dati[$idStruttura]['fattTempo'],$livello);
		// Le mura non ottengono bonus
		if ($idStruttura != 9) $tempo *= (1-(0.02*$research[3]['livello']+0.005*$aresearch[3]['livello']));
		$tempo /= SERVER_SPEED;
		$tempo = intval($tempo);
		if ($tempo <= 0)	$tempo = 1;
		return $tempo;
	}

	// Verifica se ho superato il livello massimo
	function checkLivelloMassimo($idStruttura,$livello,$tipoVillaggio)
	{
		if ($tipoVillaggio == VILL_FONDATO)
		{
			// Se è fondato devo considerare il livello massi normale
			if (($this->dati[$idStruttura]['livMax'] == '') || ($this->dati[$idStruttura]['livMax'] >= $livello))
				return true;
			else
				return false;
		}
		else
		{
			// Se è fondato devo considerare il livello massi normale
			if (($this->dati[$idStruttura]['livMaxColonia'] == '') || ($this->dati[$idStruttura]['livMaxColonia'] >= $livello))
				return true;
			else
				return false;
		}
	}

	// Danneggia una struttura facendogli perdere un numero dato di vite, ritorna il nuovo stato della struttura
	function danneggia($idVill,$idStruttura,$vite,$time = 0,$ally = false)
	{
		global $db;
		global $all_buildManager;

		$this->setTime($time);

		// Ottengo la struttura in questione
		$stru = $db->query("SELECT * FROM ".EDIFICI." WHERE idStruttura = ".(int)$idStruttura." && idVillaggio = ".(int)$idVill,true);

		// Verifico se stavo riparando, in questo caso lo status potrebbe essere diverso
		if ($stru['repair'] > 0)
			$this->checkRepairStatus($stru);

		// Calcolo le vite che ha l'edificio
		$totVita = 0;
		$totVita = $this->calcolaVite($idStruttura,$stru['livello'],$stru['status'],$ally);
		$totVita -= $vite;

		$stat = $this->calcolaLivello($idStruttura,$totVita,$ally);
		$stat['oldLivello'] = $stru['livello'];
		$stat['oldStatus'] = $stru['status'];

		if ($stat['livello'] > 0)
		{
			if ($status['repair'] > 0)
			{
				if ($stat['oldLivello'] != $stru['livello'])
				{
					// Ho abbattuto un livello, annullo la riparazione
					$sql = "UPDATE ".EDIFICI." SET ";
					$sql .= " status = '".$stat['status']."' ";
					$sql .= " , livello = '".$stat['livello']."' ";
					$sql .= " , repair = 0 ";
					$sql .= " WHERE idStruttura = ".(int)$idStruttura." && idVillaggio = ".(int)$idVill." ";
					$db->query($sql);
				}
				else
				{
					// Non ho abbattuto un livello.. devo però ricalcolare il repair time
					$endRepair = $this->time+(100-$stat['status'])*REPAIR_TIME;

					$sql = "UPDATE ".EDIFICI." SET ";
					$sql .= " status = '".$stat['status']."' ";
					$sql .= " , livello = '".$stat['livello']."' ";
					$sql .= " , repair = ".$endRepair." ";
					$sql .= " WHERE idStruttura = ".(int)$idStruttura." && idVillaggio = ".(int)$idVill." ";
					$db->query($sql);
				}
			}
			else
			{
				// Aggiorno la vita dell'edificio se esiste ancora
				$sql = "UPDATE ".EDIFICI." SET ";
				$sql .= " status = '".$stat['status']."' ";
				$sql .= " , livello = '".$stat['livello']."' ";
				$sql .= " WHERE idStruttura = ".(int)$idStruttura." && idVillaggio = ".(int)$idVill." ";
				$db->query($sql);
			}

			// Invalido la cache
			if ($ally) $all_buildManager->deleteStr($idVill);
			else $this->deleteStr($idVill);
		}
		else
		{
			// Elimino l'edificio
			$db->query("DELETE FROM ".EDIFICI." WHERE idStruttura = ".(int)$idStruttura." && idVillaggio = ".(int)$idVill);

			// Invalido la cache
			if ($ally) $all_buildManager->deleteStr($idVill);
			else $this->deleteStr($idVill);
			$stat['livello'] = 0;
		}

		// Se qualche livello è cambiato, aggiorno la dimensione
		if (($stat['livello'] != $stat['oldLivello']) && (!$ally))
			$this->updateDimVill($idVill);

		if (($ally) && ($idStruttura == 4))
		{
			$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$idVill,true);
			$all_buildManager->updateProdPolvere($vill['idAlleanza']);
		}

		return $stat;
	}

	// Dato il livello e lo status, ottengo le vite a quel livello
	function calcolaVite($idStruttura,$livello,$status,$ally = false)
	{
		$vite = $this->calcolaViteLev($idStruttura,$livello-1,$ally);
		$viteNext = $this->calcolaViteLev($idStruttura,$livello,$ally);

		$viteLev = $vite + ($viteNext-$vite)*($status/100);
		
		if ($status >= 99) $viteLev--;
		
		return $viteLev;
	}

	// Date le vite e la struttura, ritorno a che livello e che status ha
	function calcolaLivello($idStruttura,$vite,$ally = false)
	{
		$ret = array();

		if ($vite < 0)
		{
			$ret['livello'] = -1;
			$ret['status'] = 0;
			return $ret;
		}

		for ($i = 0;$i < 100;$i++)
		{
			// Vite del livello
			$viteLev = $this->calcolaViteLev($idStruttura,$i,$ally);
			if ($vitelev == $vite)
			{
				// Se ho trovato le vite uguali, vuol dire che è proprio questo livello al 100%
				$ret['livello'] = $i;
				$ret['status'] = 100;
				return $ret;
			}
			if ($viteLev > $vite)
			{
				// Se sono + vite di quelle che mi aspetto, ma prima ne avevo troppo poche
				// Vuol dire che è il livello giusto, solo che è stato danneggiateo

				// Quindi il livello è il livello attuale con lo status minore di 100
				$ret['livello'] = $i;
				// Calcolo quante vite ha questo livello ( per differenza rispetto al precedente )
				$viteLivPrec = $this->calcolaViteLev($idStruttura,$i-1,$ally);
				$viteTotLivello = $viteLev-$viteLivPrec;
				// Date le vite totali di questo livello, faccio la differenza per sapere quante ne ho ora
				$viteAttLivello = $vite-$viteLivPrec;
				// Faccio la percentuale
				$ret['status'] = ceil(($viteAttLivello/$viteTotLivello) * 100);
				return $ret;
			}
		}
		// Se in 100 livelli nn ho trovato le vite giuste.. qui gatta ci cova
		// Elimino l'edificio e loggo
		logga("Buildings: Vite impossibili da trovare, vite:".$vite.", struttura: ".$idStruttura);
		$ret['livello'] = -1;
		$ret['status'] = 0;
		return $ret;
	}

	// Calcola le vite che una struttura ha ad un dato livello
	function calcolaViteLev($idStruttura,$livello,$ally = false)
	{
		global $all_buildManager;
		if ($ally)
			return $all_buildManager->dati[$idStruttura]['vite']*(pow($all_buildManager->dati[$idStruttura]['molt_vite'],$livello));
		else
			return $this->dati[$idStruttura]['vite']*(pow($this->dati[$idStruttura]['molt_vite'],$livello));
	}

	// Calcola il costo di riparazione di una struttura dato livello, id struttura e stato attuale
	function calcolaCostoRiparazione($idStruttura,$livello,$status,&$research,&$aresearch)
	{
		$perc = (100-$status)/100;
		$costo = $this->calcolaRisorse($idStruttura,$research,$aresearch,$livello);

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
		global $researchManager;
		global $all_researchManager;
		global $loginManager;

		// Ottengo le info sul villaggio ( mi servono x vedere se ha risorse )
		$vill = $loginManager->getVillInfoByID($idVill,true);
		$user = $loginManager->getUserdataByVill($idVill);
		$vill['gibli'] = $user['gibli'];
		// Ottengo le ricerche ( mi servono x il costo di riparazione )
		$research = $researchManager->getResearch($idVill);
		$aresearch = $all_researchManager->getResearch($user['idAlleanza']);

		// Ottengo la struttura in questione
		$stru = $db->query("SELECT * FROM ".EDIFICI." WHERE idStruttura = ".(int)$idStruttura." && idVillaggio = ".(int)$idVill."",true);
		// Calcolo quanto costa ripararlo
		$costo = $this->calcolaCostoRiparazione($idStruttura,$stru['livello'],$stru['status'],$research,$aresearch);

		// Verifico se ha risorse
		$info = $resourcesManager->checkResources($costo,$vill);
		if ($info != '')
			return $info;

		// Tolgo le risorse
		$resourcesManager->addResources($idVill,$costo,"-",false);

		// Calcolo quanto tempo ci metterà a ripararsi
		$endRepair = time()+(100-$stru['status'])*REPAIR_TIME;

		// Inizio a riparare
		$sql = "UPDATE ".EDIFICI." SET repair = ".$endRepair." ";
		$sql .= " WHERE idStruttura = ".(int)$idStruttura." && ";
		$sql .= " idVillaggio = ".(int)$idVill." ";
		$db->query($sql);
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
	// Verifica se ho i requisiti per una data struttura
	function checkRequisiti($idStruttura,&$buildings)
	{
		$info = '';
		if ($this->dati[$idStruttura]['requisito']['costruzione'] != '')
		{
			foreach ($this->dati[$idStruttura]['requisito']['costruzione'] as $id => $livello)
				if (($id != '') && ($buildings[$id]['livello'] < $livello))
				{
					if ($info != '')
						$info .= '<br>';
					$info .= '<a href="village.php?tab='.$this->dati[$id]['tipo'].'">'.$this->dati[$id]['nome'].'</a>';
					$info .= " liv. ".$livello;
				}
			return $info;
		}
		return '';
	}

	// Ottengo tutte le strutture di un villaggio
	function getBuildings($idVill,$time = 0)
	{
		global $db;
		global $researchManager;
		global $all_researchManager;
		global $loginManager;

		$this->setTime($time);
		if (!$this->stru[$idVill])
		{

			$build = array();


			// Ottengo le informazioni sul villaggio
			// mi serve per sapere che tipo di villagigo è, se colonia o simile per limitare il livello
			// al tipo di villaggio, tendenzialmente non serve mai, però in caso di conquista viene comodo
			// così posso mantenere gli edifici a livello alto e far figurare che son bassi
			// In caso di riconquista tornano quindi al livello originale
			$vill = $loginManager->getVillInfoByID($idVill);

			// Ottengo le ricerche
			$research = $researchManager->getResearch($idVill);
			$user = $loginManager->getUserdataByVill($idVill);
			$aresearch = $all_researchManager->getResearch($user['idAlleanza']);

			// Copio le strutture dai dati
			foreach ($this->dati as $id => $stru)
				if ($id != '')
				{
					$build[$id] = $stru;
					$build[$id]['livello'] = '0';
				}

			// Cerco le strutture che ho nel villaggio
			$result = $db->getData("SELECT * FROM ".EDIFICI." WHERE idVillaggio = ".(int)$idVill." ");
			foreach ((array)$result as $stru)
			{
				// Verifico il livello massimo dell'edificio
				if (($vill['tipo'] == VILL_COLONIZZATO) || ($vill['tipo'] == VILL_CONQUISTATO))
				{
					if (($stru['livello'] > $this->dati[$stru['idStruttura']]['livMaxColonia']) && ( $this->dati[$stru['idStruttura']]['livMaxColonia'] != ''))
					{
						$build[$stru['idStruttura']]['realLevel'] = $stru['livello'];
						$stru['livello'] = $this->dati[$stru['idStruttura']]['livMaxColonia'];
					}
				}
				else
				{
					if (($stru['livello'] > $this->dati[$stru['idStruttura']]['livMax']) && ($this->dati[$stru['idStruttura']]['livMax'] != ''))
					{
						$build[$stru['idStruttura']]['realLevel'] = $stru['livello'];
						$stru['livello'] = $this->dati[$stru['idStruttura']]['livMax'];
					}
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
				$build[$id]['buildTime'] = $this->calcolaTempo($id,$research,$aresearch,$stru['livello']+1);
				$build[$id]['tempo'] = $build[$id]['buildTime'];
				$build[$id]['costo'] = $this->calcolaRisorse($id,$research,$aresearch,$stru['livello']+1);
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
		$num = $db->query("SELECT COUNT(id) as num FROM ".CODASTRUTTURE." WHERE idVillaggio = ".(int)$idVill."",true);
		if (!DEBUG_CODA)
		{
			$limCoda = LIMITE_CODA_STRUTTURE;
			$user = $loginManager->user;
			$limCoda += PLUS_CODA_NUM*$user['plus_coda'];

			if ($num['num'] >= $limCoda)
				return utf8_encode('Hai già '.$limCoda.' strutture in coda, vai alla  sezione plus per aumentare la coda delle strutture');
		}

		
		$sql = " INSERT INTO ".CODASTRUTTURE." SET idVillaggio = ".(int)$idVill.", idStruttura = ".(int)$idStruttura."";
		$db->query($sql);
		// Non faccio io il check coda, altrimenti rischio casini con i cron quando il gioco va rapido
		// $this->checkCoda($idVill,$time);

		
		// Verifico se c'è già una struttura in corso
		// in questo caso non c'è necessità di aggiungere un cron
		
		// Lascio che sia il bot ad occuparsene
		$cron->add(time(),CRON_CODASTRUTTURE,$idVill);
	}

	function deaccoda($idVill,$id)
	{
		global $db;
		global $cron;

		$db->query("DELETE FROM ".CODASTRUTTURE." WHERE idVillaggio = ".(int)$idVill." && id = ".(int)$id."");
		// Non faccio io il check coda, altrimenti rischio casini con i cron quando il gioco va rapido
		// $this->checkCoda($idVill);

		// Lascio che sia il bot ad occuparsene
		$cron->add(time(),CRON_CODASTRUTTURE,$idVill);
	}
	
	function changePlayer($idVill)
	{
		global $db;
		// In questo caso devo eliminare le strutture in atto
		$sql = "UPDATE ".VILLAGE." SET ";
		$sql .= "  stru_end = 0 ";
		$sql .= " ,stru_id = 0 ";
		$sql .= " WHERE id = ".(int)$idVill;
		$db->query($sql);
		// Il cron che avrebbe ( in caso ) dovuto farla completare
		$db->query("DELETE FROM ".CRON." WHERE tipologia = ".(int)CRON_CODASTRUTTURE." && id_link = ".(int)$idVill."");
		// Le strutture in coda
		$db->query("DELETE FROM ".CODASTRUTTURE." WHERE idVillaggio = ".(int)$idVill);
		// La cache delle strutture del villaggio
		$this->deleteStr($idVill);
	}

	function checkCoda($idVill,$time = 0)
	{
		global $db;
		global $resourcesManager;
		global $cron;
		global $loginManager;

		$this->setTime($time);
				
		// Elimino tutti i cron in coda per questo villaggio
		$db->query("DELETE FROM ".CRON." WHERE tipologia = ".(int)CRON_CODASTRUTTURE." && id_link = ".(int)$idVill."");

		
		// A questo punto mi faccio tornare la coda completa per questo villaggio
		$coda = $db->getData("SELECT * FROM ".CODASTRUTTURE." WHERE idVillaggio = ".(int)$idVill." ORDER BY id");
		// Aggiorno le risorse del villaggio
		$resourcesManager->updateResource($idVill,$this->time);
		// Mi faccio dare i dati del villaggio
		$build = $this->getBuildings($idVill);
		$vill = $loginManager->getVillInfoByID($idVill,true);
		
		// Cerco la struttura che ha le risorse per essere fatta prima delle altre
		// Se ce ne sono 2 a parimerito verrà inserita quella che ci mette meno

		$min = INFINITE;
		$idMin = 0;
		$idRecord = 0;

		// Estraggo i dati dell'utente per vedere di che tipo è la coda
		// $user = $loginManager->getUserdataByVill($idVill);
		// Non uso la cache, potrebbe aver cambiato le impostazioni nel mentre
		$user = $db->query("SELECT * FROM ".USERS." WHERE id = ".(int)$vill['idUser'],true);
		
		// Se la coda prevede di cercare l'edificio che costa meno..
		if (!$user['imp_coda'])
		{
		
			foreach ($coda as $id => $stru)
			{
				// Verifico che la struttura non sia arrivata al limite di livello
				if ($this->checkLivelloMassimo($stru['idStruttura'],$build[$stru['idStruttura']]['livello']+1 ,$vill['tipo']))
				{
		
					$tempo = $this->calcolaTempoNecessario($stru['idStruttura'],$build[$stru['idStruttura']]['livello']+1,$vill);
					$minTemp = $this->calcolaMax($tempo);
					$requisiti = $this->checkRequisiti($stru['idStruttura'],$build);
					if ((($minTemp < $min) || ($idRecord == 0)) && ($requisiti == ''))
					{
						$min = $minTemp;
						$idMin = $stru['idStruttura'];
						$idRecord = $stru['id'];
					}
				}
				else
				{
					// Se sono arrivato al livello massimo.. deaccodo
					$db->query("DELETE FROM ".CODASTRUTTURE." WHERE idVillaggio = ".(int)$idVill." && id = ".(int)$stru['id']."");
				}
			}
		}
		else
		{
			// Se devo seguire le cose che mi chiede..
			foreach ($coda as $id => $stru)
			{
				$tempo = $this->calcolaTempoNecessario($stru['idStruttura'],$build[$stru['idStruttura']]['livello']+1,$vill);

				$min = $this->calcolaMax($tempo);
				$idMin = $stru['idStruttura'];
				// Se posso costruirlo.. ho finito di cercare
				$requisiti = $this->checkRequisiti($idMin,$build);

				// Verifico che la struttura non sia arrivata al limite di livello
				if (!$this->checkLivelloMassimo($stru['idStruttura'],$build[$stru['idStruttura']]['livello']+1 ,$vill['tipo']))
				{
					// Se sono arrivato al livello massimo.. deaccodo
					$db->query("DELETE FROM ".CODASTRUTTURE." WHERE idVillaggio = ".(int)$idVill." && id = ".(int)$stru['id']."");
					// Segnalo che non và bene come struttura
					$requisiti = 'Livello massimo raggiunto';
				}
				if ($requisiti == '')
				{
					$idRecord = $stru['id'];
					break;
				}
				else
				{
					// Se non ho i requisiti mi fermo, così impari a selezionare questa opzione del cazzo
					$idRecord = 0;
					break;
				}
			}

		}
		
		if ($min < 0) $min = 0;
		
		// Verifico che ci sia almeno 1 struttura in coda..
		if (($idRecord == 0) || ($min == INFINITE))
			return false;

		if ($_GET['debug'] == '1')
			printr($idRecord.' - '.$min,'idRecord - min');
			
		// Verifico se qualche struttura può partire subito
		if (($min == 0) && ($vill['stru_end'] == 0))
		{
			// Se è così, la incodo subito
			$info = $this->upgradeCostruzione($idVill,$idMin,$this->time);
			if ($info != '')
			{
				logAll('Buildings::CheckCoda - UpgradeCostruzione : '.$info);
			}
			// Elimino il record dalla coda
			$db->query("DELETE FROM ".CODASTRUTTURE." WHERE id = ".(int)$idRecord."");
		}
		else
		{
			$cTime = $this->time+floor($min)+1;
			// Se le risorse le ho prima che finisca la struttura, nn devo mettermi in coda anche il cron
			// Appena finisce la struttura lo rilancia lui
			if ($cTime > $vill['stru_end'])
			{
				if (($vill['stru_end'] < $this->time) && ($vill['stru_end'] > 0))
				{
					// nn può essere.. dovrebbe già essere terminata
					// segnalo la cosa
					$lInfo = 'Vill:'.print_r($vill,true);
					$lInfo .= "\n\n\n\n".'Time:'.$this->time;
					logga($lInfo,'Building::CheckCoda::Anomalia Struttura non ultimata');
						// sistemo il problema richiamando nuovamente l'upgrade ricerca
					$this->updateCostruzioni($vill['id'],$this->time);
					// L'update costruzioni si occuperà da solo di richiamare il check coda, quindi probabilmente son già stato richiamato
					// Non devo di certo fare altro, torno
					return;
				}
				// Altrimenti inserisco nel cron l'evento per fare in modo che appena ho le stutture incodi
				$cron->add($cTime,CRON_CODASTRUTTURE,$idVill);
			}
		}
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

	function calcolaTempoNecessario($idStruttura,$livello,$vill,$oldCosto = '')
	{
		global $resourcesManager;
		global $researchManager;
		global $loginManager;
		global $all_researchManager;

		$user = $loginManager->getUserdata($vill['idUser']);
		$research = $researchManager->getResearch($vill['id']);
		$aresearch = $all_researchManager->getResearch($user['idAlleanza']);
		$costo = $this->calcolaRisorse($idStruttura,$research,$aresearch,$livello);
		if ($oldCosto != '')
		{
			$vill['legno'] -= $oldCosto['legno'];
			$vill['ferro'] -= $oldCosto['ferro'];
			$vill['argilla'] -= $oldCosto['argilla'];
			$vill['pietra'] -= $oldCosto['pietra'];
		}
		return $resourcesManager->calcolaTempoNecessario($costo,$vill);
	}

	function ottimizza($idStruttura,$livello,&$vill)
	{
		global $resourcesManager;
		global $researchManager;
		global $loginManager;
		global $all_researchManager;

		$user = $loginManager->getUserdata($vill['idUser']);
		$research = $researchManager->getResearch($vill['id']);
		$aresearch = $all_researchManager->getResearch($user['idAlleanza']);
		$costo = $this->calcolaRisorse($idStruttura,$research,$aresearch,$livello);
		return $resourcesManager->ottimizza($costo,$vill);
	}

	function proporziona($idStruttura,$livello,&$vill)
	{
		global $resourcesManager;
		global $researchManager;
		global $loginManager;
		global $all_researchManager;
		
		$user = $loginManager->getUserdata($vill['idUser']);
		$research = $researchManager->getResearch($vill['id']);
		$aresearch = $all_researchManager->getResearch($user['idAlleanza']);
		$costo = $this->calcolaRisorse($idStruttura,$research,$aresearch,$livello);
		return $resourcesManager->proporziona($costo,$vill);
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

	function updateDimVill($idVill)
	{
		global $db;
		global $resourcesManager;

		$builds = $this->getBuildings($idVill);
		$dim = 0;
		foreach ($builds as $build)
		{
			// k*(x^(y+1)-x)/(x-1)
			$fatt = (pow($build['fattCosto'],$build['livello']+1)-$build['fattCosto'])/($build['fattCosto']-1);
			$costo = $this->dati[$build['id']]['costo'];
			$dim += ($costo['legno']*$fatt+$costo['ferro']*$fatt+$costo['argilla']*$fatt+$costo['pietra']*$fatt)/DIVISORE_PUNTI;
		}
		$db->query("UPDATE ".VILLAGE." SET dimensione = ".(int)$dim." WHERE id = ".(int)$idVill);

		$resourcesManager->updatePoints($idVill);
	}
	// Annullo la struttura attualmente in coda
	function annullaStruttura($idVill,$idUser)
	{
		global $db;
		$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$idVill." && idUser = ".(int)$idUser,true);
		if ($vill['stru_id'] > 0)
		{
			// Ok, parliamone, c'è 1 struttura in coda, l'utente è giusto.. tutto ok, si annulli
			$db->query("UPDATE ".VILLAGE." SET stru_end = 0, stru_id = 0 WHERE id = ".(int)$idVill);
			// Elinino il cron
			$db->query("DELETE FROM ".CRON." WHERE tipologia = ".(int)CRON_STRUTTURE." && id_link = ".(int)$idVill);
			// Vedo se c'era altro in coda..
			$this->checkCoda($idVill);
		}
		else
		{
			echo 'non collima..';
			echo $idVill.' - '.$idUser;
			printr($vill,'vill');
		}
	}

	function clear()
	{
		$this->stru = array();
	}
}
?>
