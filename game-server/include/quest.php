<?
class Quest
{
	public $time = 0;
	public $dati;

	function Quest()
	{
		include("server/listaQuest.php");
	}

	function cron($id,$time = 0)
	{

	}


	function getRicompensa($idVill,$idQuest = 0)
	{
		global $casermaManager;

		if ($idQuest == 0)
			return false;

		if ($this->dati[$idQuest] != '')
		{
			$ricompensa = array();
			$quest = $this->dati[$idQuest];

			// Ricompensa in risorse
			if ($quest['ric']['risorse'] != '')
			{
				foreach ($quest['ric']['risorse'] as $id => $liv)
					$ricompensa[] = '<img src="image/misc/'.$id.'.gif"> <b>'.$liv.'</b>';
			}

			// Ricompensa in truppe
			if ($quest['ric']['truppe'] != '')
			{
				foreach ($quest['ric']['truppe'] as $id => $liv)
					$ricompensa[] = '<b>'.$liv.'</b> '.$casermaManager->dati[$id]['nome'];
			}

			// Ricompensa in gold
			if ($quest['ric']['gold'] != '')
				$ricompensa[] = '<b>'.$quest['ric']['gold'].'</b> diamanti';

			// Ricompensa in popolazione
			if ($quest['ric']['popolazione'] != '')
				$ricompensa[] = '<b>'.$quest['ric']['popolazione'].'</b> popolani';

			// Ricompensa custom
			if ($quest['ric']['custom'] != '')
				$ricompensa[] = $quest['ric']['custom'];

			return $ricompensa;
		}
	}

	function getRequisiti($idVill,$idQuest = 0)
	{
		if ($idQuest == 0)
			return false;

		$requisiti = array();

		global $buildManager;
		global $researchManager;
		global $resourcesManager;
		global $troopManager;
		global $loginManager;
		global $casermaManager;
		global $db;

		// Verifico se ho saldato i debiti per la quest
		if ($this->dati[$idQuest] != '')
		{
			$quest = $this->dati[$idQuest];

			// Verifico i requisiti

			// Verifico se è a compilazione manuale
			if ($quest['req']['custom'] != '')
			{
				$req['testo'] = $quest['req']['custom'];
				$req['done'] = false;
				$requisiti[] = $req;
			}

			$build = $buildManager->getBuildings($idVill);
			$research = $researchManager->getResearch($idVill);
			$res = $resourcesManager->getResource($idVill);
			$troop = $troopManager->troopToArray($vill['troop_array']);

			$idUser = $loginManager->user['id'];

			// Verifico le strutture
			foreach ((array)$quest['req']['strutture'] as $id => $liv)
			{
				$req = array();
				$req['testo'] = 'Costruisci <b>'.$build[$id]['nome'].'</b> al livello '.$liv;
				if ($build[$id]['livello'] < $liv)
					$req['done'] = false;
				else
					$req['done'] = true;
				$requisiti[] = $req;
			}

			// Verifico le ricerche
			foreach ((array)$quest['req']['ricerche'] as $id => $liv)
			{
				$req = array();
				$req['testo'] = 'Ricerca <b>'.$research[$id]['nome'].'</b> al livello '.$liv;
				if ($research[$id]['livello'] < $liv)
					$req['done'] = false;
				else
					$req['done'] = true;
				$requisiti[] = $req;
			}

			// Verifico le risorse
			foreach ((array)$quest['req']['risorse'] as $id => $liv)
			{
				$req = array();
				$req['testo'] = 'Raccogli <b>'.$liv.'</b> di <b>'.$id.'</b>';
				if ($res[$id] < $liv)
					$req['done'] = false;
				else
					$req['done'] = true;
				$requisiti[] = $req;
			}

			// Verifico le truppe
			foreach ((array)$quest['req']['truppe'] as $id => $liv)
			{
				$req = array();
				$req['testo'] = 'Addestra <b>'.$liv.' '.$casermaManager->dati[$id]['nome'].'</b>';
				if ($build[$id]['livello'] < $liv)
					$req['done'] = false;
				else
					$req['done'] = true;
				$requisiti[] = $req;
			}

			return $requisiti;
		}
		else
		{
			if ($idQuest != 0)
				logga("Quest: Quest non riconosciuta : ".$idQuest);
			return '';
		}
	}
	function check($idVill,$idQuest = 0)
	{
		if ($idQuest == 0)
			return false;

		global $buildManager;
		global $researchManager;
		global $resourcesManager;
		global $troopManager;
		global $loginManager;
		global $db;
		global $vill;

		// Verifico se ho saldato i debiti per la quest
		if ($this->dati[$idQuest] != '')
		{

			$quest = $this->dati[$idQuest];

			// Verifico i requisiti
			$completo = true;

			// Verifico se è a compilazione manuale
			if ($quest['req']['custom'] != '')
			{
				if ($idQuest == 5)
				{
					// Verifico quanti gold ho
					$ut = $loginManager->getUserdata($loginManager->user['id']);
					if ($ut['gold'] < 10)
						return true;
				}
				return false;
			}

			// Verifico di non essere su 1 villaggio alleanza
			$vill = $loginManager->getVillInfoByID($idVill);
			if ($vill['idAlleanza'] > 0)
				return false;
			
			$build = $buildManager->getBuildings($idVill);
			$research = $researchManager->getResearch($idVill);
			$res = $resourcesManager->getResource($idVill);
			$troop = $troopManager->troopToArray($vill['troop_array']);

			$idUser = $loginManager->user['id'];

			// Verifico le strutture
			foreach ((array)$quest['req']['strutture'] as $id => $liv)
				if ($build[$id]['livello'] < $liv)
					$completo = false;

			// Verifico le ricerche
			foreach ((array)$quest['req']['ricerche'] as $id => $liv)
				if ($research[$id]['livello'] < $liv)
					$completo = false;

			// Verifico le risorse
			foreach ((array)$quest['req']['risorse'] as $id => $liv)
				if ($res[$id] < $liv)
					$completo = false;

			// Verifico le truppe
			foreach ((array)$quest['req']['truppe'] as $id => $liv)
				if ($troop[$id] < $liv)
					$completo = false;

			return $completo;
		}
		else
		{
			if ($idQuest != 0)
				logga("Quest: Quest non riconosciuta : ".$idQuest);
			return false;
		}
	}


	function ricompensa($idVill,$idQuest = 0,$idNext = 0)
	{
		if ($idQuest == 0)
			return false;

		global $buildManager;
		global $researchManager;
		global $resourcesManager;
		global $troopManager;
		global $loginManager;
		global $db;

		if ($this->dati[$idQuest] != '')
		{
			$quest = $this->dati[$idQuest];

			$build = $buildManager->getBuildings($idVill);
			$research = $researchManager->getResearch($idVill);
			$res = $resourcesManager->getResource($idVill);
			$troop = $troopManager->troopToArray($vill['troop_array']);

			$idUser = $loginManager->user['id'];

			// Passo alla prossima quest
			// ( Veirifico se il next che mi ha passato è corretto )
			$okNext = '';
			foreach ((array)$quest['next'] as $idN => $frase)
				if ($idNext == $idN)
				{
					$db->query("UPDATE ".USERS." SET quest = ".(int)$idNext.", questDone = 0 WHERE id = ".(int)$idUser." ");
					$okNext = $idNext;
				}

			// Se ha cercato di barare, non do ricompense
			if ($okNext == '')
				return;


			// La quest è ultimata!
			// Dono la ricompensa

			// Ricompensa in risorse
			if ($quest['ric']['risorse'] != '')
				$resourcesManager->addResources($idVill,$quest['ric']['risorse']);

			// Ricompensa in truppe
			if ($quest['ric']['truppe'] != '')
				$troopManager->addTroop($idVill,$quest['ric']['truppe']);

			// Ricompensa in gold
			if ($quest['ric']['gold'] != '')
				$db->query("UPDATE ".USERS." SET gold = gold + ".$quest['ric']['gold']." WHERE id = ".(int)$idUser);

			// Ricompensa in popolazione
			if ($quest['ric']['popolazione'] != '')
				$db->query("UPDATE ".VILLAGE." SET popolazione = popolazione + ".(int)$quest['ric']['popolazione']." WHERE id = ".(int)$idVill);

			$this->customRic($idQuest,$idUser);
		}
	}

	function customRic($idQuest,$idUser)
	{
		global $db;

		if ($idQuest == Q_INCODA)
			$db->query("UPDATE ".USERS." SET incoda = 1 WHERE id = ".(int)$idUser);
		elseif ($idQuest == Q_PROPORZIONA)
			$db->query("UPDATE ".USERS." SET proporziona = 1 WHERE id = ".(int)$idUser);
		elseif ($idQuest == Q_MENUSX)
			$db->query("UPDATE ".USERS." SET menuSx = 1 WHERE id = ".(int)$idUser);
	}

}
?>