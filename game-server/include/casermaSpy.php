<?
class CasermaSpy
{
	public $time = 0;

	function cron($id,$time = 0)
	{
		global $spyManager;
		global $db;

		// E' finita la coda di una caserma
		// Estraggo i dati delle truppe che dovevano nascere
		$truppa = $db->query("SELECT * FROM ".SPY_CASERMA." WHERE id='".(int)$id."'",true);

		$spy = array();
		$spy['num'] = $truppa['quantita'];
		// Aggiungo le truppe appena prodotte
		$spyManager->addTroopByIdVillage($truppa['idVillaggio'],$spy);

		// Elimino il record
		$db->query("DELETE FROM ".SPY_CASERMA." WHERE id = ".(int)$id);
	}

	function getMaxDimCoda(&$research)
	{
		$maxDim = ceil(($research[16]['livello'])/10);
		return (int)$maxDim;
	}

	function getBuildingTime(&$research)
	{
		return 1800/SERVER_SPEED;
	}

	function calcolaRisorse($quantita)
	{
		$costo['gibli'] = 100*$quantita;
		$costo['legno'] = 100*$quantita;
		$costo['ferro'] = 100*$quantita;
		$costo['pietra'] = 100*$quantita;
		$costo['argilla'] = 100*$quantita;

		return $costo;
	}

	function getMassimoAddestrabile(&$research)
	{
		return 20;
	}

	// Verifica i requisiti per fare le spie
	function checkRequisiti(&$buildings,&$research)
	{
		global $researchManager;

		$info = '';
		$livello = 2;
		// Verifico se ho almeno 2 livelli di spionaggio
		if ($research[16]['livello'] < $livello)
		{
			$info .= $researchManager->dati[16]['nome'];
			$info .= " al ".$livello;
		}

		return $info;
	}

	function addCaserma($idVill,$quantita,$time = 0)
	{
		global $db;
		global $cron;
		global $buildManager;
		global $resourcesManager;
		global $loginManager;
		global $researchManager;

		// Aggiorno il tempo
		if ($time == 0)
			$this->time = time();
		else
			$this->time = $time;

		// Controllo quanti ce ne sono già in coda
		$coda = $db->query("SELECT COUNT(id) as num FROM ".SPY_CASERMA." WHERE idVillaggio = '".(int)$idVill."'",true);

		// Mi faccio dare le strutture nel villaggio
		$build = $buildManager->getBuildings($idVill);
		// Mi faccio dare le ricerche del villaggoi/player
		$research = $researchManager->getResearch($idVill);

		// Verifico se ho i requisiti
		$req = '';
		$req = $this->checkRequisiti($build,$research);
		if ($req != '')
			return "Richiede ".$req;

		// Controllo quanto è il numero massimo
		$numMax = $this->getMaxDimCoda($research);

		// Verifico che il numero inserito abbia un senso
		if ($quantita <= 0)
			return "Seleziona il numero di spie da addestrare";

		// Verifico che nn ho superato il limite massimo di addestratori
		if ($coda['num'] >= $numMax)
			return utf8_encode('Tutti i tuoi '.$numMax.' addestratori sono già impegnati.');

		// Verifico se ho superato il numero massimo di truppe addestrabili per questo tipo
		$quantitaMax = $this->getMassimoAddestrabile($research);
		if ($quantita > $quantitaMax)
			$quantita = $quantitaMax;

		// Verifico di avere le risorse necessarie
		$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$idVill,true);
		$risorse = $this->calcolaRisorse($quantita);
		// Se necessito di gibli scopro quanti ne ho
		if ($risorse['gibli'] > 0)
		{
			$user = $loginManager->getUserdata($vill['idUser']);
			$vill['gibli'] = $user['gibli'];
		}

		$info = $resourcesManager->checkResources($risorse,$vill);
		if ($info != '')
			return $info;

		// Verifico i requisiti
		$info = $this->checkRequisiti($build,$research);
		if ($info != '')
			return $info;

		// Verifico di avere abbastanza popolani
		if (($vill['popolazione']-MIN_POPOLAZIONE) <= $quantita)
			return utf8_encode('Hai troppo pochi abitanti per addestrare '.$quantita.' spie, il minimo di abitanti è di '.MIN_POPOLAZIONE);

		// Tolgo le risorse / popolazione
		$risorse['popolazione'] = $quantita;
		$resourcesManager->addResources($idVill,$risorse,"-",'esercito');

		// Calcolo quando finirà la coda
		$end = $this->time+$this->getBuildingTime($research);

		// Inserisco nel db
		$sql = "INSERT INTO ".SPY_CASERMA;
		$sql .= " SET id = '' ";
		$sql .= " ,idVillaggio = '".(int)$idVill."' ";
		$sql .= " ,quantita = '".(int)$quantita."' ";
		$sql .= " ,end = '".$end."'";
		$db->query($sql);
		// Aggiungo al cron
		$cron->add($end,CRON_FINESPY,$db->lastInsId());
	}
}
?>
