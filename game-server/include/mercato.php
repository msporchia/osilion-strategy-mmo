<?
class Mercato
{
	function vendi($risorse,$idVill)
	{
		global $db;
		global $resourcesManager;
		global $researchManager;

		$resourcesManager->updateResource($idVill);

		// Ottengo la situazione del villaggio
		$sql = "SELECT ".VILLAGE.".*,".USERS.".gibli,".USERS.".plus_mercato FROM ";
		$sql .= " ".VILLAGE." JOIN ".USERS." on  ".VILLAGE.".idUser = ".USERS.".id ";
		$sql .= " WHERE ".VILLAGE.".id = '".(int)$idVill."'";
		$villaggio = $db->query($sql,true);

		if ($risorse['legno'] < 0) $risorse['legno'] = 0;
		if ($risorse['ferro'] < 0) $risorse['ferro'] = 0;
		if ($risorse['argilla'] < 0) $risorse['argilla'] = 0;
		if ($risorse['pietra'] < 0) $risorse['pietra'] = 0;


		// Verifico che abbia le risorse che vuole vendere
		if (
				($villaggio['legno'] >= $risorse['legno'])
			&& ($villaggio['ferro'] >= $risorse['ferro'])
			&& ($villaggio['pietra'] >= $risorse['pietra'])
			&& ($villaggio['argilla'] >= $risorse['argilla'])
			)
		{
			$research = $researchManager->getResearchByUser($villaggio['idUser']);
			$tasso = $this->getTassi();
			$tassa = 0.3-$research[15]['livello']*0.027;
			if ($villaggio['plus_mercato'] == 1)
				$tassa -= 0.027;

			$gibli = 0;
			// Calcolo quanto devo dargli in gibli
			if ($risorse['legno'] > 0)
				$gibli += $this->calcolaGhibli($tasso['legno'],$risorse['legno'],1-$tassa);
			if ($risorse['ferro'] > 0)
				$gibli += $this->calcolaGhibli($tasso['ferro'],$risorse['ferro'],1-$tassa);
			if ($risorse['pietra'] > 0)
				$gibli += $this->calcolaGhibli($tasso['pietra'],$risorse['pietra'],1-$tassa);
			if ($risorse['argilla'] > 0)
				$gibli += $this->calcolaGhibli($tasso['argilla'],$risorse['argilla'],1-$tassa);

			// Aggiorno la quantità venduta
			$sql = "UPDATE ".MERCATO." SET ";
			$sql .= " v_legno = v_legno + ".(int)$risorse['legno'];
			$sql .= " ,v_ferro = v_ferro + ".(int)$risorse['ferro'];
			$sql .= " ,v_pietra = v_pietra + ".(int)$risorse['pietra'];
			$sql .= " ,v_argilla = v_argilla + ".(int)$risorse['argilla'];
			$db->query($sql);

			// Tolgo le risorse dal villaggio
			$resourcesManager->addResources($idVill,$risorse,"-");

			// Aggiungo i gibli
			$risorse = array();
			$risorse['gibli'] = (int)$gibli;
			$resourcesManager->addResources($idVill,$risorse,"+");

			// Verifico se ora ho i gibli per qualche risorsa ( gli edifici nn necessitano dei ghibli, nn ha senso controllarli )
			$researchManager->checkCoda($villaggio['idUser']);

			return "Gibli accreditati:".prettyNumber($gibli);
		}
		else
		{
			$info = "Risorse non sufficienti, necessiti di :";

			if ($risorse['argilla'] > $villaggio['argilla'])
				$info .= "<br>Argilla:".prettyNumber($risorse['argilla']).", ne hai ".prettyNumber($villaggio['argilla']).", mancano ".(prettyNumber($villaggio['argilla'])-$risorse['argilla']);

			if ($risorse['pietra'] > $villaggio['pietra'])
				$info .= "<br>Pietra:".prettyNumber($risorse['pietra']).", ne hai ".prettyNumber($villaggio['pietra']).", mancano ".(prettyNumber($villaggio['pietra'])-$risorse['pietra']);

			if ($risorse['ferro'] > $villaggio['ferro'])
				$info .= "<br>Ferro:".prettyNumber($risorse['ferro']).", ne hai ".prettyNumber($villaggio['ferro']).", mancano ".(prettyNumber($villaggio['ferro'])-$risorse['ferro']);

			if ($risorse['legno'] > $villaggio['legno'])
				$info .= "<br>Legno:".prettyNumber($risorse['legno']).", ne hai ".prettyNumber($villaggio['legno']).", mancano ".(prettyNumber($villaggio['legno'])-$risorse['legno']);


			return $info;
		}
	}

	function compra($risorse,$idVill)
	{
		global $db;
		global $resourcesManager;
		global $buildManager;
		global $researchManager;
		global $casermaManager;

		$resourcesManager->updateResource($idVill);


		if ($risorse['legno'] < 0) $risorse['legno'] = 0;
		if ($risorse['ferro'] < 0) $risorse['ferro'] = 0;
		if ($risorse['argilla'] < 0) $risorse['argilla'] = 0;
		if ($risorse['pietra'] < 0) $risorse['pietra'] = 0;

		// Ottengo la situazione del villaggio
		$sql = "SELECT ".VILLAGE.".*,".USERS.".gibli,".USERS.".plus_mercato FROM ";
		$sql .= " ".VILLAGE." JOIN ".USERS." on  ".VILLAGE.".idUser = ".USERS.".id ";
		$sql .= " WHERE ".VILLAGE.".id = '".(int)$idVill."'";
		$villaggio = $db->query($sql,true);

		$research = $researchManager->getResearchByUser($villaggio['idUser']);
		$tasso = $this->getTassi();
		$tassa = 0.3-$research[15]['livello']*0.027;
		if ($villaggio['plus_mercato'] == 1)
			$tassa -= 0.027;

		$gibli = 0;
		// Calcolo quanti ghibli gli costa lo scambio
		if ($risorse['legno'] > 0)
			$gibli += $this->calcolaGhibli($tasso['legno'],$risorse['legno'],1+$tassa);
		if ($risorse['ferro'] > 0)
			$gibli += $this->calcolaGhibli($tasso['ferro'],$risorse['ferro'],1+$tassa);
		if ($risorse['pietra'] > 0)
			$gibli += $this->calcolaGhibli($tasso['pietra'],$risorse['pietra'],1+$tassa);
		if ($risorse['argilla'] > 0)
			$gibli += $this->calcolaGhibli($tasso['argilla'],$risorse['argilla'],1+$tassa);

		// Verifico che abbia abbastanza ghibli per pagare
		if ($villaggio['gibli'] >= $gibli)
		{
			// Aggiorno la quantità comprata
			$sql = "UPDATE ".MERCATO." SET ";
			$sql .= " a_legno = a_legno + ".(int)$risorse['legno'];
			$sql .= " ,a_ferro = a_ferro + ".(int)$risorse['ferro'];
			$sql .= " ,a_pietra = a_pietra + ".(int)$risorse['pietra'];
			$sql .= " ,a_argilla = a_argilla + ".(int)$risorse['argilla'];
			$db->query($sql);

			// Aggiungo le risorse al villaggio
			$resourcesManager->addResources($idVill,$risorse,"+");

			// Tolgo i ghibli
			$risorse = array();
			$risorse['gibli'] = (int)$gibli;
			$resourcesManager->addResources($idVill,$risorse,"-");

			// Aggiorno la lista di strutture in coda ( se compro risorse è probabile che i tempi cambino )
			$buildManager->checkCoda($idVill);
			// Potrei aver risorse per le ricerche, cmq i tempi sono sicuramente cambiati
			$researchManager->checkCoda($villaggio['idUser']);
			// Infine, potrei aver risorse per la coda addestratori
			$casermaManager->checkCoda($idVill);

			return "Gibli scalati:".prettyNumber($gibli);
		}
		else
		{
			$info = "Risorse non sufficienti, necessiti di :";
			$info .= "<br>Gibli:".$gibli;

			return $info;
		}
	}

	function calcolaGhibli($tasso,$quantita,$tassa)
	{
		return $tasso*$quantita*$tassa;
	}

	function getTassi()
	{
		global $db;

		// Ottengo il totale delle quantità vendute e acquistate
		$quant = $db->query("SELECT * FROM ".MERCATO,true);

		$tasso = array();

		$tasso['legno'] = pow(10,($quant['a_legno']-$quant['v_legno'])/($quant['a_legno']+$quant['v_legno']));
		$tasso['ferro'] = pow(10,($quant['a_ferro']-$quant['v_ferro'])/($quant['a_ferro']+$quant['v_ferro']));
		$tasso['argilla'] = pow(10,($quant['a_argilla']-$quant['v_argilla'])/($quant['a_argilla']+$quant['v_argilla']));
		$tasso['pietra'] = pow(10,($quant['a_pietra']-$quant['v_pietra'])/($quant['a_pietra']+$quant['v_pietra']));

		$totale = $tasso['legno']+$tasso['ferro']+$tasso['argilla']+$tasso['pietra'];

		$tasso['legno'] = ($tasso['legno']*4)/$totale;
		$tasso['ferro'] = ($tasso['ferro']*4)/$totale;
		$tasso['argilla'] = ($tasso['argilla']*4)/$totale;
		$tasso['pietra'] = ($tasso['pietra']*4)/$totale;

		return $tasso;
		/*
		Stigni: r=(Qa-Qv)/(Qa+Qv)
		Stigni: t1=10^r
		Stigni: Somma=t1_are+t1_leg+t1_ferro+t1_pietra
		Stigni: Tasso=t1/Somma
	 */
	}
	function calcolaTassi($idUser)
	{
		global $researchManager;
		global $loginManager;

		$research = $researchManager->getResearchByUser($idUser);
		$tasso = $this->getTassi();
		$tassa = 0.3-$research[15]['livello']*0.027;

		$user = $loginManager->getUserdata($idUser);
		if ($user['plus_mercato'] == 1)
			$tassa -= 0.027;

		$quota['v_legno'] = $this->calcolaGhibli($tasso['legno'],1000,1-$tassa);
		$quota['v_ferro'] = $this->calcolaGhibli($tasso['ferro'],1000,1-$tassa);
		$quota['v_pietra'] = $this->calcolaGhibli($tasso['pietra'],1000,1-$tassa);
		$quota['v_argilla'] = $this->calcolaGhibli($tasso['argilla'],1000,1-$tassa);

		$quota['a_legno'] = $this->calcolaGhibli($tasso['legno'],1000,1+$tassa);
		$quota['a_ferro'] = $this->calcolaGhibli($tasso['ferro'],1000,1+$tassa);
		$quota['a_pietra'] = $this->calcolaGhibli($tasso['pietra'],1000,1+$tassa);
		$quota['a_argilla'] = $this->calcolaGhibli($tasso['argilla'],1000,1+$tassa);

		return $quota;
	}
}
?>
