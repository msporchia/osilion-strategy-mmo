<?
class Mappa
{
	private $time;

	function cron($id,$time)
	{
		global $db;
		// Devo fondare un qualche villaggio
		// Estraggo dall'elenco delle missioni
		$troop = $db->query("SELECT * FROM ".TRUPPE." WHERE id = ".(int)$id,true);

		// Aggiorno l'orario attuale
		$this->time = $troop['end'];

		// Verifico il tipo di missione
		switch ($troop['mission'])
		{
			case FONDA:
				$this->fonda($troop['d_x'],$troop['d_y'],$troop['idUser'],$troop);
				break;
			case COLONIZZA:
				$this->colonizza($troop['d_x'],$troop['d_y'],$troop['idUser'],$troop);
				break;
			default:
				logga("Mappa, Cron: Problema, missione non riconosciuta, missione:".$troop['mission']);
				break;
		}

		// Elimino il record, è già stato elaborato, se così non fosse è xè manca la funzione e devo cmq eliminare il record
		// Altrimenti continuo ad eseguirlo inutilmente
		$db->query("DELETE FROM ".TRUPPE." WHERE id = ".$id);
	}

	function checkAlly(&$coord,$alleanze,$idAlly,$idUser)
	{
		if ($idUser == $coord['idUser'])
			return 'se';
	
		if ($idAlly > 0)
		{
			if ($coord['idAlleanza'] == $idAlly)
				return 'as';
			if (($coord['idVAlly']) == $idAlly)
				return	'av';
		}
		if (sizeof($alleanze) == 0)
			return 'na';

		if ($coord['idVAlly'] > 0) $coord['idAlleanza'] = $coord['idVAlly'];
		foreach ((array)$alleanze as $ally)
			if (($coord['idAlleanza'] == $ally['idAlleanza1']) || ($coord['idAlleanza'] == $ally['idAlleanza2']))
			{
				if ($ally['tipo'] == 'guerra')
					return 'ag';
				if ($ally['tipo'] == 'alleanza')
					return 'aa';
				if ($ally['tipo'] == 'pnb')
					return 'ap';
			}

		return 'na';
	}


	function showMap($x,$y,$range = 6,$forceBound = true)
	{
		global $smarty;
		global $db;

		global $loginManager;

		// Guardo in che punto della mappa sono
		// Verifico che non superiamo i range
		if ($forceBound)
		{
			if ($x < $range)
				$x = $range;
			if ($y < $range)
				$y = $range;
			if ($x > (MAPPA_DIMX-$range))
				$x = MAPPA_DIMX-$range;
			if ($y > (MAPPA_DIMY-$range))
				$y = MAPPA_DIMY-$range;			
		}


		// Calcolo i limiti
		$startX = $x-$range;
		$endX = $x+$range;
		$startY = $y-$range;
		$endY = $y+$range;

		// Genero la mappa centrata in queste coordinate

		// Estraggo l'id dell'alleanza e delle alleanze alleate e in guerra
		$alleanze = array();
		$idAlly = $loginManager->user['idAlleanza'];
		if ($idAlly > 0)
		{
			$sql = "SELECT * FROM ".ALL_DIPLOMAZIA." ";
			$sql .= " WHERE idAlleanza1 = ".(int)$idAlly." ";
			$sql .= " || idAlleanza2 = ".(int)$idAlly." ";
			$alleanze = $db->getData($sql);
		}
		$idUser = $loginManager->user['id'];


		// Estraggo tutti i villaggi che stanno in questo range
		$sql = "SELECT x,y,".VILLAGE.".id , ".VILLAGE.".dimensione , ".VILLAGE.".tipo ,".VILLAGE.".nome , ".VILLAGE.".idAlleanza as idVAlly";
		$sql .= " , ".USERS.".username , ".USERS.".punti, ".USERS.".idAlleanza , ".USERS.".id as idUser , ".USERS.".posiz, ".USERS.".numVillaggi ";
		$sql .= " , ".ALLEANZE.".nome as alleanza ";
		$sql .= " FROM ".VILLAGE." LEFT JOIN ".USERS." on ".VILLAGE.".idUser = ".USERS.".id ";
		$sql .= " LEFT JOIN ".ALLEANZE." ON ((".USERS.".idAlleanza = ".ALLEANZE.".id) || (".ALLEANZE.".id = ".VILLAGE.".idAlleanza)) ";
		$sql .= " WHERE ";
		$sql .= "(";
			// Range X
			$sql .= " ((x > ".$startX." ) || (x < ".$endX." ))";
			// Range Y
			$sql .= " && ((y > ".$startY." ) || (y < ".$endY." ))";
		$sql .= ")";
		$map = array();

		$result = $db->getData($sql);
		foreach ((array)$result as $mappa)
		  $map[$mappa['x']][$mappa['y']] = $mappa;

		$mappa = array();
		for ($xCoord = $startX;$xCoord <= $endX;$xCoord++)
			for ($yCoord = $startY;$yCoord <= $endY; $yCoord++)
				if (sizeOf($map[$xCoord][$yCoord]) > 0)
				{
					// Se c'è 1 villaggio a queste coordinate
					$point = $map[$xCoord][$yCoord];
					$mappa[$xCoord][$yCoord]['villaggio'] = $point['nome'];
					$mappa[$xCoord][$yCoord]['username'] = $point['username'];
					$mappa[$xCoord][$yCoord]['id'] = $point['id'];
					$mappa[$xCoord][$yCoord]['idUser'] = $point['idUser'];
					$mappa[$xCoord][$yCoord]['xPos'] = $xCoord-$startX;
					$mappa[$xCoord][$yCoord]['yPos'] = $yCoord-$startY;

					if ($point['tipo'] == VILL_FONDATO)
					{
						if ($point['dimensione'] < 1000)
							$mappa[$xCoord][$yCoord]['class'] = 'vi1';
						elseif ($point['dimensione'] < 7000)
							$mappa[$xCoord][$yCoord]['class'] = 'vi2';
						elseif ($point['dimensione'] < 35000)
							$mappa[$xCoord][$yCoord]['class'] = 'vi3';
						else
							$mappa[$xCoord][$yCoord]['class'] = 'vi4';
					}
					else
					{
						if ($point['idVAlly'] > 0)
							$mappa[$xCoord][$yCoord]['class'] = 'val';
						elseif ($point['dimensione'] < 800)
							$mappa[$xCoord][$yCoord]['class'] = 'co1';
						elseif ($point['dimensione'] < 4000)
							$mappa[$xCoord][$yCoord]['class'] = 'co2';
						elseif ($point['dimensione'] < 9000)
							$mappa[$xCoord][$yCoord]['class'] = 'co3';
						else
							$mappa[$xCoord][$yCoord]['class'] = 'co4';
					}

					$mappa[$xCoord][$yCoord]['idVAlly'] = $point['idVAlly'];
					$mappa[$xCoord][$yCoord]['punti'] = prettyNumber(sprintf ( "%.0f",$point['punti']));
					$mappa[$xCoord][$yCoord]['posiz'] = $point['posiz'];
					$mappa[$xCoord][$yCoord]['numVillaggi'] = $point['numVillaggi'];
					$mappa[$xCoord][$yCoord]['alleanza'] = $point['alleanza'];
					$mappa[$xCoord][$yCoord]['class'] .= " ".$this->checkAlly($point,$alleanze,$idAlly,$idUser);
				}
				else
				{
					$mappa[$xCoord][$yCoord]['xPos'] = $xCoord-$startX;
					$mappa[$xCoord][$yCoord]['yPos'] = $yCoord-$startY;
					$mappa[$xCoord][$yCoord]['class'] = 'in'.($xCoord*$yCoord*23)%16;
				}

		// Li passo al tpl
		$smarty->assign("map",$mappa);
		$smarty->assign("x",$x);
		$smarty->assign("y",$y);
		$smarty->assign("range",$range);
		return $mappa;
	}

	function isFondable($x,$y)
	{
		$im = @imagecreatefromjpeg("image/mappa/mappa.jpg");
		$colore = @imagecolorat($im, $x, $y);
		if ($colore == '1733559')
			return "Mare";
		if ($colore == '1725278')
			return "Montagna";
		if ($colore == '13685945')
			return "Pianura";
		return $colore;
	}

	function fonda($x,$y,$idUser,&$troop)
	{
		global $db;
		global $resourcesManager;
		global $messaggiManager;
		global $troopManager;

		// Mi assicuro che nn tenti di fondare in coordinate negative
		$x = abs($x);
		$y = abs($y);

		if (($x > MAPPA_DIMX) || ($y > MAPPA_DIMY))
		{
			// In questo caso uccido le truppe, così evitano di fregarmi mandando le truppe a queste coordinate
			$messaggiManager->sendSystemMessage(utf8_encode('Il villaggio è oltre i limiti della mappa'),"Villaggio a (".$x."|".$y.") ",$idUser,$this->time);
			return;
		}

		// Verifico che nn ci sia già un villaggio in quelle coordinate
		$vill = $db->query("SELECT id FROM ".VILLAGE." WHERE x = '".(int)$x."' && y = '".(int)$y."' ",true);
		if ($vill['id'] != '')
		{
			$messaggiManager->sendSystemMessage(utf8_encode('Esiste già un villaggio/colonia a queste coordinate.'),"Villaggio a (".$x."|".$y.") ",$idUser,$this->time);

			// Rimando a casa le truppe

			// Inverto le coordinate di partenza e di arrivo
			$troopManager->invertiCoordinate($troop);
			$moveTime = $troopManager->calcolaTempi($troop);
			if (DEBUG_MOVE_TIME)
				$moveTime = 5;

			$troop['start'] = $this->time;
			$troop['end']= $this->time+$moveTime;
			$troop['mission'] = RITORNA;

			$troopManager->sendTroop($troop);

			return;
		}

		// Verifico che abbia abbastanza talenti
		$numTalenti = $resourcesManager->calcolaTalenti($idUser,VILL_FONDATO);
		$info = $resourcesManager->togliTalenti($idUser,$numTalenti);
		if ($info != '')
		{
			$messaggiManager->sendSystemMessage($info,"Villaggio a (".$x."|".$y.") ",$idUser,$this->time);


			// Rimando a casa le truppe

			// Inverto le coordinate di partenza e di arrivo
			$troopManager->invertiCoordinate($troop);
			$moveTime = $troopManager->calcolaTempi($troop);
			if (DEBUG_MOVE_TIME)
				$moveTime = 5;

			$troop['start'] = $this->time;
			$troop['end']= $this->time+$moveTime;
			$troop['mission'] = RITORNA;

			$troopManager->sendTroop($troop);
			return;
		}
		
		// Vedo quale è l'ultimo villaggio in lista come ordine, e aggiungo 1
		// così lo inserisce in fondo
		$last = $db->query("SELECT ordine FROM ".VILLAGE." WHERE idUser = ".(int)$idUser." ORDER BY ordine DESC LIMIT 0,1",true);
		$ordine = $last['ordine']+1;

		// Ok, pare che abbiamo tutte le carte in tavola.. fondiamo
		$sql = "INSERT INTO ".VILLAGE." SET ";
		$sql .= " x = '".(int)$x."' ";
		$sql .= " , y = '".(int)$y."' ";
		$sql .= " , idUser = '".(int)$idUser."' ";
		$sql .= " , idFondatore = '".(int)$idUser."' ";
		$sql .= " , nome = 'Nuovo Villaggio' ";
		$sql .= " , popolazione = '".BASE_POPOLAZIONE."'";
		$sql .= " , legno = 10000 ";
		$sql .= " , ferro = 10000 ";
		$sql .= " , pietra = 10000 ";
		$sql .= " , argilla = 10000 ";
		$sql .= " , perc_legno = 0.25 ";
		$sql .= " , perc_ferro = 0.25 ";
		$sql .= " , perc_pietra = 0.25 ";
		$sql .= " , perc_argilla = 0.25 ";
		$sql .= " , max_legno = 10000 ";
		$sql .= " , max_ferro = 10000 ";
		$sql .= " , max_pietra = 10000 ";
		$sql .= " , max_argilla = 10000 ";
		$sql .= " , max_popolazione = 600 ";
		$sql .= " , prod_popolazione = 0.001 ";
		$sql .= " , tipo = '".VILL_FONDATO."' ";
		$sql .= " , tipoFond = '".VILL_FONDATO."' ";
		$sql .= " , ris_lastUpdate = '".$this->time."' ";
		$sql .= " , ordine = ".(int)$ordine." ";
		$db->query($sql);

		$idVill = $db->lastInsId();

		// Aggiungo le mura! ( yeee! )
	  $sql = "INSERT INTO ".EDIFICI." SET ";
		$sql .= " idVillaggio = ".(int)$idVill.", idStruttura = 9";
		$sql .= " , status = 100, livello = 1";
		$db->query($sql);
		
		// Una volta creato il villaggio aggiorno la sua produzione
		// In modo da fornirgli la capienza minima e la produzione minima
		$resourcesManager->updateProduction($idVill,$this->time);
		$resourcesManager->updatePoints('',$idUser);

		// Gli mado il messaggio per infomarlo
		$messaggiManager->sendSystemMessage(utf8_encode('Lo spazio è stato fondato.'),'Nuovo villaggio a ('.$x.'|'.$y.') ',$idUser,$this->time);

		// Se stavo portando con me altre truppe, quelle finiscono in rinforzo
		$troopManager->addTroop($idVill,$troop,"+");

		// A queste devo togliere BASE_POPOLAZIONE padri fondatori ( 100 è l'id dei padri fondatori )
		$padri = array();
		$padri['troop_array'] = "100".TROOP_IDSEP.BASE_POPOLAZIONE.TROOP_DIVIDER;
		$troopManager->addTroop($idVill,$padri,"-");
		
		return '';
	}

	function colonizza($x,$y,$idUser,&$troop)
	{
		global $db;
		global $resourcesManager;
		global $messaggiManager;
		global $troopManager;

		// Mi assicuro che nn tenti di colonizzare in coordinate negative
		$x = abs($x);
		$y = abs($y);

		if (($x > MAPPA_DIMX) || ($y > MAPPA_DIMY))
		{
			// In questo caso uccido le truppe, così evitano di fregarmi mandando le truppe a queste coordinate
			$messaggiManager->sendSystemMessage(utf8_encode('La colonia è oltre i limiti della mappa'),"Villaggio a (".$x."|".$y.") ",$idUser,$this->time);
			return;
		}

		// Verifico che nn ci sia già un villaggio in quelle coordinate
		$vill = $db->query("SELECT id FROM ".VILLAGE." WHERE x = '".(int)$x."' && y = '".(int)$y."' ",true);
		if ($vill['id'] != '')
		{
			$messaggiManager->sendSystemMessage(utf8_encode('Esiste già un villaggio/colonia a queste coordinate.'),"Villaggio a (".$x."|".$y.") ",$idUser,$this->time);

			// Rimando a casa le truppe

			// Inverto le coordinate di partenza e di arrivo
			$troopManager->invertiCoordinate($troop);
			$moveTime = $troopManager->calcolaTempi($troop);
			if (DEBUG_MOVE_TIME)
				$moveTime = 5;

			$troop['start'] = $this->time;
			$troop['end']= $this->time+$moveTime;
			$troop['mission'] = RITORNA;

			$troopManager->sendTroop($troop);
			return;
		}

		// Verifico che abbia abbastanza talenti
		$numTalenti = $resourcesManager->calcolaTalenti($idUser,VILL_COLONIZZATO);
		$info = $resourcesManager->togliTalenti($idUser,$numTalenti);
		if ($info != '')
		{
			$messaggiManager->sendSystemMessage($info,"Colonia a (".$x."|".$y.") ",$idUser,$this->time);


			// Rimando a casa le truppe

			// Inverto le coordinate di partenza e di arrivo
			$troopManager->invertiCoordinate($troop);
			$moveTime = $troopManager->calcolaTempi($troop);
			if (DEBUG_MOVE_TIME)
				$moveTime = 5;

			$troop['start'] = $this->time;
			$troop['end']= $this->time+$moveTime;
			$troop['mission'] = RITORNA;

			$troopManager->sendTroop($troop);

			return;
		}
		
		// Vedo quale è l'ultimo villaggio in lista come ordine, e aggiungo 1
		// così lo inserisce in fondo
		$last = $db->query("SELECT ordine FROM ".VILLAGE." WHERE idUser = ".(int)$idUser." ORDER BY ordine DESC LIMIT 0,1",true);
		$ordine = $last['ordine']+1;

		// Ok, pare che abbiamo tutte le carte in tavola.. fondiamo
		$sql = "INSERT INTO ".VILLAGE." SET ";
		$sql .= " x = '".(int)$x."' ";
		$sql .= " , y = '".(int)$y."' ";
		$sql .= " , idUser = '".(int)$idUser."' ";
		$sql .= " , idFondatore = '".(int)$idUser."' ";
		$sql .= " , nome = 'Nuova Colonia' ";
		$sql .= " , popolazione = '".BASE_COLONIA."'";
		$sql .= " , legno = 10000 ";
		$sql .= " , ferro = 10000 ";
		$sql .= " , pietra = 10000 ";
		$sql .= " , argilla = 10000 ";
		$sql .= " , perc_legno = 0.25 ";
		$sql .= " , perc_ferro = 0.25 ";
		$sql .= " , perc_pietra = 0.25 ";
		$sql .= " , perc_argilla = 0.25 ";
		$sql .= " , max_legno = 10000 ";
		$sql .= " , max_ferro = 10000 ";
		$sql .= " , max_pietra = 10000 ";
		$sql .= " , max_argilla = 10000 ";
		$sql .= " , max_popolazione = 600 ";
		$sql .= " , prod_popolazione = 0.001 ";
		$sql .= " , tipo = '".VILL_COLONIZZATO."' ";
		$sql .= " , tipoFond = '".VILL_COLONIZZATO."' ";
		$sql .= " , ris_lastUpdate = '".$this->time."' ";
		$sql .= " , ordine = ".(int)$ordine." ";
		$db->query($sql);

		$idVill = $db->lastInsId();

		// Aggiungo le mura! ( yeee! )
	  $sql = "INSERT INTO ".EDIFICI." SET ";
		$sql .= " idVillaggio = ".(int)$idVill.", idStruttura = 9";
		$sql .= " , status = 100, livello = 1";
		$db->query($sql);
		
		// Una volta creato il villaggio aggiorno la sua produzione
		// In modo da fornirgli la capienza minima e la produzione minima
		$resourcesManager->updateProduction($idVill,$this->time);
		$resourcesManager->updatePoints('',$idUser);

		// Se stavo portando con me altre truppe, quelle finiscono in rinforzo
		$troopManager->addTroop($idVill,$troop,"+");

		// A queste devo togliere BASE_POPOLAZIONE padri fondatori ( 100 è l'id dei padri fondatori )
		$padri = array();
		$padri['troop_array'] = "100".TROOP_IDSEP.BASE_COLONIA.TROOP_DIVIDER;
		$troopManager->addTroop($idVill,$padri,"-");

		// Gli mado il messaggio per infomarlo
		$messaggiManager->sendSystemMessage(utf8_encode('Lo spazio è stato colonizzato.'),'Nuova colonia a ('.$x.'|'.$y.') ',$idUser,$this->time);
		return '';
	}
	
	function getNearVillage($idUser,$s_x,$s_y)
	{
		global $db;
		
		$minDist = INFINITE;
		$minVill = array();
		$villaggi = $db->getData("SELECT id,x,y FROM ".VILLAGE." WHERE idUser = ".(int)$idUser." ");
		foreach ((array)$villaggi as $vill)
		{
			// Calcolo la distanza
			$x = abs($s_x-$vill['x']);
			$y = abs($s_y-$vill['y']);
			$dist = pow((pow($x,2)+pow($y,2)),0.5);
			if ($minDist > $dist)
			{
				$minDist = $dist;
				$minVill = $vill;
			}
		}
		return $minVill;
	}
}
?>
