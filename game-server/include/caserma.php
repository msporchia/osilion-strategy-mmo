<?
class Caserma
{
	public $time = 0;
	public $dati;
	public $difese;

	function Caserma()
	{
		include("server/listaTruppe.php");
		include("server/listaDifese.php");
	}

	function cron($id,$time,$action = '')
	{
		global $troopManager;
		global $db;
		
		$this->setTime($time,true);
		if ($action == CRON_CODACASERMA)
			$this->checkCoda($id);
		elseif ($action == CRON_FINETRUPPA)
			$this->addTruppe($id);
		else
		{
			logga('Caserma: Cron, action sconosciuta: '.$action.' - '.$id.' - '.$time);
		}

	}
	
	function addTruppe($id)
	{
		global $db;
		global $troopManager;
		
		// E' finita la coda di una caserma
		// Estraggo i dati delle truppe che dovevano nascere
		$truppa = $db->query("SELECT * FROM ".CASERMA." WHERE id='".(int)$id."'",true);
		if ($truppa['id'] == '')
		{
			logga("Caserma: Sto aggiungendo ma nn c'e' un ciuffolo su questo record.. ".print_r($truppa,true)." , id: ".$id);
			return;
		}
		
		$trup['troop'][$truppa['idTruppa']] = $truppa['quantita'];
		// Aggiungo le truppe appena prodotte
		$troopManager->addTroop($truppa['idVillaggio'],$trup);

		// Elimino il record
		$db->query("DELETE FROM ".CASERMA." WHERE id = ".(int)$id);
		
		// Se si è liberato 1 spazio, vedo se devo fare qualcosa
		$this->checkCoda($truppa['idVillaggio'],$time);		
	}

	function getMaxDimCoda(&$build)
	{
		// Caserma/5
		if ($build[12]['livello'] == 0)
			return 0;
		return (int)(1+$build[12]['livello']/5);
	}

	function getBuildingTime($idTruppa,&$research)
	{
		return $this->dati[$idTruppa]['tempo']/SERVER_SPEED;
	}

	function calcolaRisorse($idTruppa,&$vill,$quantita)
	{
		$costo['gibli'] = $this->dati[$idTruppa]['costo']['gibli']*$quantita;
		$costo['legno'] = $this->dati[$idTruppa]['costo']['legno']*$quantita;
		$costo['ferro'] = $this->dati[$idTruppa]['costo']['ferro']*$quantita;
		$costo['pietra'] = $this->dati[$idTruppa]['costo']['pietra']*$quantita;
		$costo['argilla'] = $this->dati[$idTruppa]['costo']['argilla']*$quantita;

		return $costo;
	}

	function getMassimoAddestrabile($idTruppa,&$research,&$aresearch)
	{
		$max = $this->dati[$idTruppa]['addestrabili'];
		$max += $this->dati[$idTruppa]['addestrabili']*0.2*$research[2]['livello'];
		$max += $this->dati[$idTruppa]['addestrabili']*0.05*$aresearch[9]['livello'];

		if ($max < 1)
			$max = 1;

		if (DEBUG_ADDESTRA)
			$max = 10000;
		return (int)$max;
	}

	function addCaserma($idVill,&$truppe,$time = 0)
	{
		global $db;
		global $cron;
		global $resourcesManager;
		global $buildManager;
		global $loginManager;
		global $researchManager;
		global $all_researchManager;

		// Aggiorno il tempo
		if ($time == 0)
			$this->time = time();
		else
			$this->time = $time;

		// Controllo quanti ce ne sono già in coda
		$coda = $db->query("SELECT COUNT(id) as num FROM ".CASERMA." WHERE idVillaggio = '".(int)$idVill."' && inCoda = 0",true);

		// Mi faccio dare le strutture nel villaggio
		$build = $buildManager->getBuildings($idVill);
		// Mi faccio dare le ricerche del villaggoi/player
		$research = $researchManager->getResearch($idVill);
		// Mi faccio tornare le ricerche dell'alleanza
		$vill = $loginManager->getVillInfoByID($idVill);
		$user = $loginManager->getUserdata($vill['idUser']);
		$aresearch = $all_researchManager->getResearch($user['idAlleanza']);

		$resourcesManager->updateResource($idVill,$time);


		// Controllo quanto è il numero massimo
		$numMax = $this->getMaxDimCoda($build);
		$info = '';

		foreach ($truppe as $idTruppa => $quantita)
		{
			// Se il numero inserito ha un senso
			// E non ho superato il numero massimo di dati in coda
			if (($quantita != '') && ($quantita > 0))
			{
				
				// Verifico se ho superato il numero massimo di truppe addestrabili per questo tipo
				$quantitaMax = $this->getMassimoAddestrabile($idTruppa,$research,$aresearch);
				if ($quantita > $quantitaMax)
					$quantita = $quantitaMax;

				// Verifico che nn ho superato il limite massimo di addestratori
				if ($coda['num'] >= $numMax)
				{
					$info .= $this->addCoda($idTruppa,$quantita,$idVill);
					continue;
				}
				
				// Verifico di avere le risorse necessarie
				$vill = $loginManager->getVillInfoByID($idVill,true);
				$risorse = $this->calcolaRisorse($idTruppa,$vill,$quantita);
				// Se necessito di gibli scopro quanti ne ho
				if ($risorse['gibli'] > 0)
				{
					$user = $loginManager->getUserdata($vill['idUser']);
					$vill['gibli'] = $user['gibli'];
				}

				$checkRis = $resourcesManager->checkResources($risorse,$vill);
				if ($checkRis != '')
				{
					$info .= $this->addCoda($idTruppa,$quantita,$idVill);
					continue;
				}


				// Verifico i requisiti
				$checkReq = $this->checkRequisiti($idTruppa,$build,$research);
				if ($checkReq != '')
				{
					$info .= $this->addCoda($idTruppa,$quantita,$idVill);
					continue;
				}

				// Verifico di avere abbastanza popolani
				if (($vill['popolazione']-MIN_POPOLAZIONE) <= $quantita)
				{
					$info .= $this->addCoda($idTruppa,$quantita,$idVill);
					continue;
				}

				// Tolgo le risorse / popolazione
				$risorse['popolazione'] = $quantita;
				$resourcesManager->addResources($idVill,$risorse,"-",'esercito');

				// Calcolo quando finirà la coda
				$end = $this->time+$this->getBuildingTime($idTruppa,$research);

				// Inserisco nel db
				$sql = "INSERT INTO ".CASERMA;
				$sql .= " SET id = '' ";
				$sql .= " ,idVillaggio = '".(int)$idVill."' ";
				$sql .= " ,idTruppa = '".(int)$idTruppa."' ";
				$sql .= " ,quantita = '".(int)$quantita."' ";
				$sql .= " ,end = '".$end."'";
				$db->query($sql);
				// Incremento il numero di elementi che sono attualmetne in coda
				$coda['num']++;
				// Aggiungo al cron
				$cron->add($end,CRON_FINETRUPPA,$db->lastInsId());
			}
		}
		$this->checkCoda($idVill);
		
		return $info;
	}

	function addCoda($idTruppa,$quantita,$idVill)
	{
		global $db;
		global $loginManager;
		
		// Verifico quante sono già in coda
		if (!DEBUG_CODA)
		{
			$limCoda = LIMITE_CODA_ADDESTRATORI;
			$user = $loginManager->user;
			$limCoda += PLUS_CODAA_NUM*$user['plus_codaa'];
			
			$num = $db->query("SELECT COUNT(*) as num FROM ".CASERMA." WHERE inCoda = 1 && idVillaggio = ".(int)$idVill,true);
			if ($num['num'] >= $limCoda)
				return utf8_encode('La coda di addestramento è già impegnata, vai nella sezione plus per aumentare la coda di addestramento');
		}
		

		$sql = "INSERT INTO ".CASERMA;
		$sql .= " SET id = '' ";
		$sql .= " ,idVillaggio = '".(int)$idVill."' ";
		$sql .= " ,idTruppa = '".(int)$idTruppa."' ";
		$sql .= " ,quantita = '".(int)$quantita."' ";
		$sql .= " ,end = 0 ";
		$sql .= " ,inCoda = 1";
		$db->query($sql);
	}
	
	function deaccoda($idUser,$id)
	{
		global $db;
		$sql = "DELETE FROM ".CASERMA." WHERE inCoda = 1 AND id = ".(int)$id." ";
		$sql .= " AND idVillaggio IN (SELECT id FROM ".VILLAGE." WHERE idUser = ".(int)$idUser.")";
		$db->query($sql);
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
	
	function calcolaTempoNecc($idTruppa,$quantita,$vill)
	{
		global $resourcesManager;

		// Verifico quanto tempo ci metto per ottenere le risorse
		$risorse = $this->calcolaRisorse($idTruppa,$vill,$quantita);
		$tempo = $resourcesManager->calcolaTempoNecessario($risorse,$vill);
		$maxTime = $tempo['legno'];
		

		if ($maxTime < $tempo['ferro']) $maxTime = $tempo['ferro'];
		if ($maxTime < $tempo['pietra']) $maxTime = $tempo['pietra'];
		if ($maxTime < $tempo['argilla']) $maxTime = $tempo['argilla'];
		

		// Potrebbe mancarmi la popolazione
		if (($vill['popolazione']-MIN_POPOLAZIONE) < $quantita)
		{
			// In questo caso, devo tener conto anche di questo nel calcolo del tempo
			$diffTime = 3600;
			$crescitaPop = $vill['prod_popolazione'];
			$capPop = CAP_POPOLAZIONE;
			$pMax = $vill['max_popolazione'];
			$pIniz = $vill['popolazione'];
	
			$t0 = ($pMax*$capPop-$pIniz)/$crescitaPop;
			if ($t0 < 0) $t0 = 0;
			$beta = $crescitaPop/($capPop*(1-$capPop)*$pMax);
			$p0 = $pIniz;
			if ($pIniz < $capPop*$pMax)	$p0 = $capPop*$pMax/($capPop+(1-$capPop)*exp($t0*$beta));
			$f = $diffTime*$crescitaPop+$pIniz;
			$g = $pMax*(1-($pMax-$p0)/($pMax-$p0+$p0*exp($beta*$diffTime)));
			$segno = segno($diffTime-$t0);
			$prod_pop = (1-$segno)*$f/2+(1+$segno)*$g/2 - $vill['popolazione'];
			
			// Calcolo quanta popolazione mi serve
			$need = $quantita - ($vill['popolazione']-MIN_POPOLAZIONE);
			
			// Calcolo ipoteticamente quante ore mi servirebbero se la produzione fosse costante
			$tPop = ($need / $prod_pop)*3600;
			
			// Dato che la produzione non è costante, per evitare che magari manchino 2 secondi e lui vada in loop
			// mi tengo un margine di 20 secondi, se anche ciclasse ogni 20 secondi, non sarebbe poi così terribile
			$tPop += 20/SERVER_SPEED;
			
			
			if ($maxTime < $tPop) $maxTime = ceil($tPop);
		}
		
		return ceil($maxTime);
	}
	
	function changePlayer($idVill)
	{
		global $db;
		// Devo eliminare il cron che avrebbe controllato eventuali truppe in coda
		$db->query("DELETE FROM ".CRON." WHERE tipologia = ".(int)CRON_CODACASERMA." && id_link = ".(int)$idVill."");
		// Estraggo le truppe in coda, per vedere se qualcuna è già iniziata, in quel caso devo eliminare il suo cron
		$coda = $db->getData("SELECT * FROM ".CASERMA." WHERE idVillaggio = '".(int)$idVill."' && inCoda = 1 ORDER BY id",true);
		foreach ((array)$coda as $cod)
			$db->query("DELETE FROM ".CRON." WHERE tipologia = ".(int)CRON_FINETRUPPA." && id_link = ".(int)$cod['id']);
		// Elimino le truppe in coda
		$db->query("DELETE FROM ".CASERMA." WHERE idVillaggio = ".(int)$idVill);
	}
	
	function checkCoda($idVill,$time = 0)
	{
		global $db;
		global $cron;
		global $resourcesManager;
		global $buildManager;
		global $loginManager;
		global $researchManager;
		global $all_researchManager;
		
		$this->setTime($time);
		
		
		$db->query("DELETE FROM ".CRON." WHERE tipologia = ".(int)CRON_CODACASERMA." && id_link = ".(int)$idVill."");

		// Controllo quanto è il numero massimo
		$build = $buildManager->getBuildings($idVill);
		$numMax = $this->getMaxDimCoda($build);

		// Se sono già al limite, non importa, quel che conta è che quando finisco 1 truppa tanto mi richiama
		// quindi nn serve impostare cron inutilmente
		$codaAtt = $db->query("SELECT COUNT(id) as num FROM ".CASERMA." WHERE idVillaggio = '".(int)$idVill."' && inCoda = 0",true);		
		if ($codaAtt['num'] >= $numMax)
			return;
		
		// Se non ho in coda niente è inutile andare avanti
		$coda = $db->getData("SELECT * FROM ".CASERMA." WHERE idVillaggio = '".(int)$idVill."' && inCoda = 1 ORDER BY id",true);
		if ((sizeof($coda) <= 0) || ($coda == array()))
			return;

		// Mi faccio dare le ricerche del villaggoi/player
		$research = $researchManager->getResearch($idVill);
		// Mi faccio tornare le ricerche dell'alleanza
		$vill = $loginManager->getVillInfoByID($idVill);
		$user = $loginManager->getUserdata($vill['idUser']);
		$aresearch = $all_researchManager->getResearch($user['idAlleanza']);

		$resourcesManager->updateResource($idVill,$this->time);
		$minTime = INFINITE;		
		foreach ($coda as $cas)
		{
			// Estraggo ogni volta il villaggio, perchè se incodo qualcosa le risorse cambiano
			// questo non cambia molto a livello di performance perchè i dati sono in cache
			$vill = $loginManager->getVillInfoByID($idVill);
		
			// I check sulla quantità massima devono essere rifatti qui, può capitare per esempio che la caserma venga distrutta
			// e quindi la quantità massima si riduca
			
			$idTruppa = $cas['idTruppa'];
			$quantita = $cas['quantita'];
			
			// Verifico se ho superato il numero massimo di truppe addestrabili per questo tipo
			$quantitaMax = $this->getMassimoAddestrabile($idTruppa,$research,$aresearch);
			if ($quantita > $quantitaMax)
				$quantita = $quantitaMax;

			// Verifico di avere le risorse necessarie
			$risorse = $this->calcolaRisorse($idTruppa,$vill,$quantita);
			$vill['gibli'] = $user['gibli'];

			// Verifico i requisiti
			$info = $this->checkRequisiti($idTruppa,$build,$research);
			if ($info == '')
			{
				// Se ho i requisiti, controllo le risorse
				$info = $resourcesManager->checkResources($risorse,$vill);
				if (($info == '') && (($vill['popolazione']-MIN_POPOLAZIONE) > $quantita))
				{
					// Se ho sia popolazione sia risorse, incodo
					$risorse['popolazione'] = $quantita;
					$user['gibli'] -= $risorse['ghibli'];
					$resourcesManager->addResources($idVill,$risorse,"-",'esercito');
					// Calcolo quando finirà la coda
					$end = $this->time+$this->getBuildingTime($idTruppa,$research);
	
					// Aggiorno lo stato della caserma
					$db->query("UPDATE ".CASERMA." SET end = '".$end."', inCoda = 0 WHERE id = ".$cas['id']);

					// Incremento il numero di elementi che sono attualmetne in coda
					$codaAtt['num']++;
					// Aggiungo al cron
					$cron->add($end,CRON_FINETRUPPA,$cas['id']);

					// Se ora non ci sta niente, esco
					// non inserisco cron ne altro, appena si libererà uno spazio me lo segnalerà lui
					if ($codaAtt['num'] >= $numMax)
						return;
				}
				else
				{
					// Devo calcolare quando avrò risorse
					$tempo = $this->calcolaTempoNecc($idTruppa,$quantita,$vill);
					if ($minTime > $tempo) $minTime = $tempo;
				}
			}
		}
		
		// Se entro un certo tempo qualcosa è pronto, allora aspetto quel tempo
		// Altrimenti vuol dire che nn ho requisiti / nn ho niente in coda
		if (($minTime > 0) && ($minTime < INFINITE))
			$cron->add($this->time+$minTime,CRON_CODACASERMA,$idVill);
	}
	// Verifica i requisiti per fare una data struttura
	function checkRequisiti($idTruppa,&$buildings,&$research)
	{
		global $buildManager;
		global $researchManager;

		$info = '';

		foreach ((array)$this->dati[$idTruppa]['requisito']['costruzione'] as $id => $livello)
			if (($id != '') && ($buildings[$id]['livello'] < $livello))
			{
				if ($info != '')
					$info .= '<br>';
				$info .= '<a href="village.php?tab='.$buildManager->dati[$id]['tipo'].'">'.$buildManager->dati[$id]['nome'].'</a>';
				$info .= " al ".$livello;
			}

		foreach ((array)$this->dati[$idTruppa]['requisito']['ricerca'] as $id => $livello)
		{
			if (($id != '') && ($research[$id]['livello'] < $livello))
			{
				if ($info != '')
					$info .= '<br>';
				$info .= '<a href="research.php?tab_r='.$researchManager->dati[$id]['tipo'].'">'.$researchManager->dati[$id]['nome'].'</a>';
				$info .= " al ".$livello;
			}
		}
		return $info;
	}

	// Riconverti in popolani
	function convertiEsercito($troop,$idVill)
	{
		global $db;
		global $troopManager;

		// Mi assicuro che nn cerchi di barare
		$troopManager->checkTroop($troop);
		// Calcolo quanto esercito vuole convertire
		$numPopolani = $troopManager->contaTruppe($troop);

		// Uccido l'esercito
		$troopManager->addTroop($idVill,$troop,"-");

		// Incremento i popolani
		$db->query("UPDATE ".VILLAGE." SET popolazione = popolazione + ".(int)$numPopolani." WHERE id = ".(int)$idVill);

		// Potrei aver dei popolani per alcuni addestratori in coda, verifico
		$this->checkCoda($idVill);
		
		return "\n".$numPopolani." hanno abbandonato l'esercito e sono tornati a lavorare.";
	}

}
?>
