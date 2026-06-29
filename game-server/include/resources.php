<?
class Resources
{
	public $time = 0;
	
	function setTime($time = 0,$force = false)
	{
		if (($this->time == 0) || $force)
		{
			if ($time == 0)	$time = time();
			$this->time = $time;
		}
	}

	// Aggiorna lo stato delle risorse sfruttando la produzione già impostata sul db
	// La porta fino al tempo dato come secondo parametro ( se 0 la porta fino ad ora )
	function updateResource($idVill,$time = 0,$update = true)
	{
		global $db;
		
		$update = true;

		// Aggiorno il tempo
		$this->setTime($time,true);

		$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$idVill,true);

		if ($vill['id'] == '')
			return false;
		if ($vill['idAlleanza'] > 0)
			return false;


		// Calcolo quanto tempo è passato dall'ultimo aggiornamento
		$diffTime = ($this->time - $vill['ris_lastUpdate']);
		if ($diffTime <= 0)
			return true;

		$crescitaPop = $vill['prod_popolazione'];
		$capPop = CAP_POPOLAZIONE;
		$pMax = $vill['max_popolazione'];
		$pIniz = $vill['popolazione'];

		try
		{
			//t0=MAX((Pmax*k-Piniz)/Var;0)
			$t0 = 0;
			if ($crescitaPop != 0)
			{
				$t0 = ($pMax*$capPop-$pIniz)/$crescitaPop;
				if ($t0 < 0)
					$t0 = 0;
			}

			// beta=Var/(k*(1-k)*Pmax)
			$beta = $crescitaPop/($capPop*(1-$capPop)*$pMax);

			// P0=SE(Piniz<k*Pmax;k*Pmax/(k+(1-k)*EXP(t0*beta));Piniz)
			$p0 = $pIniz;
			if ($pIniz < $capPop*$pMax)
				$p0 = $capPop*$pMax/($capPop+(1-$capPop)*exp($t0*$beta));

			// f=T*Var+Piniz
			$f = $diffTime*$crescitaPop+$pIniz;

			// g=Pmax*(1-(Pmax-P0)/(Pmax-P0+P0*EXP(beta*T)))
			$g = $pMax*(1-($pMax-$p0)/($pMax-$p0+$p0*exp($beta*$diffTime)));

			// segno=SEGNO(T-t0)
			$segno = segno($diffTime-$t0);

			// Pop=(1-segno)*f/2+(1+segno)*g/2
			$vill['popolazione'] = (1-$segno)*$f/2+(1+$segno)*$g/2;

			//	min=(T+t0)/2 + segno/2*(t0-T)
			$min = ($diffTime+$t0)/2+$segno/2*($t0-$diffTime);

			// int_f=Var*min^2/2+Piniz*min
			$int_f = $crescitaPop*pow($min,2)/2+$pIniz*$min;
			// int_g=Pmax/beta*LN((Pmax-P0+P0*EXP(beta*T))/(Pmax-P0+P0*EXP(beta*min)))
			$int_g = $pMax/$beta*log(($pMax-$p0+$p0*exp($beta*$diffTime))/($pMax-$p0+$p0*exp($beta*$min)));

			// Ris=(int_f+int_g)*Coef+Riniz
			$intermedio = ($int_f+$int_g);

			$this->calcoloAttuale($vill['legno'],$vill['mag_legno'],$vill['prod_legno'],$vill['max_legno'],$vill['max_mag_legno'],$vill['perc_legno'],$intermedio);
			$this->calcoloAttuale($vill['ferro'],$vill['mag_ferro'],$vill['prod_ferro'],$vill['max_ferro'],$vill['max_mag_ferro'],$vill['perc_ferro'],$intermedio);
			$this->calcoloAttuale($vill['pietra'],$vill['mag_pietra'],$vill['prod_pietra'],$vill['max_pietra'],$vill['max_mag_pietra'],$vill['perc_pietra'],$intermedio);
			$this->calcoloAttuale($vill['argilla'],$vill['mag_argilla'],$vill['prod_argilla'],$vill['max_argilla'],$vill['max_mag_argilla'],$vill['perc_argilla'],$intermedio);

			// I gibli non vengono aggiornati in quanto possono essere
			// Comprati/Venduti solo al mercato e non hanno quindi una produzione propria
		}
		catch (Exception $e)
		{
			$testo = "EXCEPTION".  $e->getMessage();
			$testo .= "\n".print_r($vill,true);
			logga($testo);
		}

		if ($update)
		{
			// Aggiorno la tabella con i nuovi valori
			$sql = "UPDATE ".VILLAGE." SET ";
			// Scalo le risorse necessaries
			$sql .= " legno = '".$vill['legno']."'";
			$sql .= " , ferro = '".$vill['ferro']."'";
			$sql .= " , pietra = '".$vill['pietra']."'";
			$sql .= " , argilla = '".$vill['argilla']."'";
			$sql .= " , mag_legno = '".$vill['mag_legno']."'";
			$sql .= " , mag_ferro = '".$vill['mag_ferro']."'";
			$sql .= " , mag_pietra = '".$vill['mag_pietra']."'";
			$sql .= " , mag_argilla = '".$vill['mag_argilla']."'";
			$sql .= " , popolazione = '".$vill['popolazione']."'";
			// Aggiorno l'ultimo update e lo imposto come 'ora'
			$sql .= " , ris_lastUpdate = '".$this->time."' ";
			$sql .= " WHERE id = ".(int)$idVill;
			// Aggiorno
			$db->query($sql);
		}

		return true;
	}


	// Aggiorno la produzione del villaggio, per fare questo NON tengo conto
	// Delle percentuali inserite, di quelle tengo conto quando aggiorno le risorse
	// Calcolo quindi la produzione teorica ( che sarà poi da adeguare ), calcolo anche la produzione di popolazione
	function updateProduction($idVill,$time = 0,$checkRicerche = true)
	{
		global $buildManager;
		global $researchManager;
		global $loginManager;
		global $db;

		$this->setTime($time,true);

		// Aggiorno le risorse del villaggio PRIMA di modificare la produzione
		$this->updateResource($idVill,$this->time);
		
		// Ottengo i dati del villaggio
		$vill = $loginManager->getVillInfoByID($idVill);
		// Ottengo le info sull'utente
		$user = $loginManager->getUserdataByVill($idVill);

		// Ottengo i livelli delle strutture del villaggio
		// E le ricerche
		$build = $buildManager->getBuildings($idVill);
		$research = $researchManager->getResearch($idVill);

		// Calcolo le varie produzioni
		$vill['prod_ferro'] = (float) $build[1]['produzione']['ferro'] * $build[1]['livello'] * (1+0.02*$research[11]['livello']) * SERVER_SPEED;
		$vill['prod_pietra'] = (float) $build[2]['produzione']['pietra'] * $build[2]['livello'] * (1+0.02*$research[12]['livello']) * SERVER_SPEED;
		$vill['prod_argilla'] = (float) $build[3]['produzione']['argilla'] * $build[3]['livello'] * (1+0.02*$research[13]['livello']) * SERVER_SPEED;
		$vill['prod_legno'] = (float) $build[4]['produzione']['legno'] * $build[4]['livello'] * (1+0.02*$research[14]['livello']) * SERVER_SPEED;

		$vill['prod_ferro'] += (float) $build[18]['produzione']['ferro'] * $build[18]['livello'] * (1+0.02*$research[11]['livello']) * SERVER_SPEED;
		$vill['prod_pietra'] += (float) $build[20]['produzione']['pietra'] * $build[20]['livello'] * (1+0.02*$research[12]['livello']) * SERVER_SPEED;
		$vill['prod_argilla'] += (float) $build[30]['produzione']['argilla'] * $build[30]['livello'] * (1+0.02*$research[13]['livello']) * SERVER_SPEED;
		$vill['prod_legno'] += (float) $build[40]['produzione']['legno'] * $build[40]['livello'] * (1+0.02*$research[14]['livello']) * SERVER_SPEED;

		$vill['prod_ferro'] += (float) $build[19]['produzione']['ferro'] * $build[19]['livello'] * (1+0.02*$research[11]['livello']) * SERVER_SPEED;
		$vill['prod_pietra'] += (float) $build[21]['produzione']['pietra'] * $build[21]['livello'] * (1+0.02*$research[12]['livello']) * SERVER_SPEED;
		$vill['prod_argilla'] += (float) $build[31]['produzione']['argilla'] * $build[31]['livello'] * (1+0.02*$research[13]['livello']) * SERVER_SPEED;
		$vill['prod_legno'] += (float) $build[41]['produzione']['legno'] * $build[41]['livello'] * (1+0.02*$research[14]['livello']) * SERVER_SPEED;

		$vill['prod_ferro'] += 0.0025 * SERVER_SPEED;
		$vill['prod_pietra'] += 0.0025 * SERVER_SPEED;
		$vill['prod_argilla'] += 0.0025 * SERVER_SPEED;
		$vill['prod_legno'] += 0.0025 * SERVER_SPEED;

		// (1+le+0.5)*(1+0,05^lr)
		// $vill['prod_popolazione'] = (1+$build[5]['livello']*0.1+$build[11]['livello']*0.1)*(1+0.05*$research[4]['livello'])/3600*SERVER_SPEED;
		// $vill['prod_popolazione'] = ((1-pow(10,(-$build[5]['livello']*$coeff)))/(1-pow(10,-30*$coeff)))*3*(1+0.05*$research[4]['livello'])/3600*SERVER_SPEED;
		// =(1-10^(-livFattoria*coeff))/(1-10^(-maxLivFattoria*coeff))*maxCrescita
		$coeff = COEFF_PROD_FATTORIA;
		$coeff_cast = COEFF_PROD_CASTELLO;
		if ($build[5]['livello'] != '0')
			$vill['prod_popolazione'] = (1+(((1-pow(10,(-$build[5]['livello']*$coeff)))/(1-pow(10,-30*$coeff)))*3)+($coeff_cast*$build[11]['livello']))*(1+0.025*$research[4]['livello'])/3600*SERVER_SPEED*COEFF_PROD_GLOB;
		else
			$vill['prod_popolazione'] = 1/3600;

		if ($user['plus_pop'])
		{
			// Attivo il plus sulla produzione di popolazione
			$vill['prod_popolazione'] *= 1.2;
		}

		// Calcolo le varie capienze massime
		$vill['max_legno'] = (int)($build[15]['capienza']['legno'] * pow(1.3,$build[15]['livello']) + CAPIENZA_MIN_LEGNO);
		$vill['max_pietra'] = (int)($build[15]['capienza']['pietra'] * pow(1.3,$build[15]['livello']) + CAPIENZA_MIN_PIETRA);
		$vill['max_ferro'] = (int)($build[15]['capienza']['ferro'] * pow(1.3,$build[15]['livello']) + CAPIENZA_MIN_FERRO);
		$vill['max_argilla'] = (int)($build[15]['capienza']['argilla'] * pow(1.3,$build[15]['livello']) + CAPIENZA_MIN_ARGILLA);

		$vill['max_popolazione'] = (int)($build[5]['capienza']['popolazione'] * pow(1.1,$build[5]['livello']) + CAPIENZA_MIN_POPOLAZIONE);

		// Calcolo le capienze dei magazzini nei campi
		$vill['max_mag_legno'] = (int)($vill['prod_legno']*$vill['max_popolazione']*PERC_MAG_LEGNO);
		$vill['max_mag_ferro'] = (int)($vill['prod_ferro']*$vill['max_popolazione']*PERC_MAG_FERRO);
		$vill['max_mag_argilla'] = (int)($vill['prod_argilla']*$vill['max_popolazione']*PERC_MAG_ARGILLA);
		$vill['max_mag_pietra'] = (int)($vill['prod_pietra']*$vill['max_popolazione']*PERC_MAG_PIETRA);

    // Lo faccio dopo, altrimenti usare il plus aumenterebbe anche i magazzini esterni, il che è assurdo
    // poichè creerebbe uno svantaggio più che un vantaggio
    if ($user['plus_ris'])
    {
      // Attivo il plus sulla produzione delle risorse
      $vill['prod_ferro'] *= PLUS_RISORSE_MOLT;
      $vill['prod_pietra'] *= PLUS_RISORSE_MOLT;
      $vill['prod_argilla'] *= PLUS_RISORSE_MOLT;
      $vill['prod_legno'] *= PLUS_RISORSE_MOLT;
    }
		// Aggiorno i dati sul db
		$sql = " UPDATE ".VILLAGE." SET ";
		$sql .= " max_legno = '".(int)$vill['max_legno']."' ";
		$sql .= " , max_ferro = '".(int)$vill['max_ferro']."' ";
		$sql .= " , max_pietra = '".(int)$vill['max_pietra']."' ";
		$sql .= " , max_argilla = '".(int)$vill['max_argilla']."' ";
		$sql .= " , max_mag_legno = '".(int)$vill['max_mag_legno']."' ";
		$sql .= " , max_mag_ferro = '".(int)$vill['max_mag_ferro']."' ";
		$sql .= " , max_mag_pietra = '".(int)$vill['max_mag_pietra']."' ";
		$sql .= " , max_mag_argilla = '".(int)$vill['max_mag_argilla']."' ";
		$sql .= " , max_popolazione = '".(int)$vill['max_popolazione']."' ";
		$sql .= " , prod_legno = '".(float)$vill['prod_legno']."' ";
		$sql .= " , prod_ferro = '".(float)$vill['prod_ferro']."' ";
		$sql .= " , prod_pietra = '".(float)$vill['prod_pietra']."' ";
		$sql .= " , prod_argilla = '".(float)$vill['prod_argilla']."' ";
		$sql .= " , prod_popolazione = '".(float)$vill['prod_popolazione']."' ";
		$sql .= " WHERE id = ".(int)$idVill;
		$db->query($sql);

		// Aggiorno la coda delle strutture
		$buildManager->checkCoda($idVill,$this->time,$checkRicerche);
		// Devo aggiornare anche la coda delle ricerche
		if ($checkRicerche)	$researchManager->checkCoda($user['id'],$this->time);
	}

	private function calcoloAttuale(&$risorsa,&$magazzino,$produzione,$max,$maxMagazzino,$perc,$intermedio)
	{
		// Se ho già tutto ok, inutile che calcolo
		// Viene anche buono come controllo per evitare che gli inattivi producano risorse
		if ($risorsa >= $max)
		{
			$risorsa = $max;
			return;
		}

		// Ris=(int_f+int_g)*Coef+Riniz
		$prodotto = $intermedio*$produzione/3600*$perc;

		$salvo = $prodotto*MIN_PERC_PRODUZIONE;
		$prodotto -= $salvo;

		if ($magazzino < $maxMagazzino)
			if ($prodotto > ($maxMagazzino-$magazzino))
			{
				$prodotto -= ($maxMagazzino-$magazzino);
				$magazzino = $maxMagazzino;
			}
			else
			{
				$magazzino += $prodotto;
				$prodotto = 0;
			}

		$risorsa += $salvo + $prodotto;

		if($risorsa > $max)
			$risorsa = $max;
		if ($magazzino > $maxMagazzino)
			$magazzino = $maxMagazzino;
	}

	// Aggiungo/Tolgo risorse ad un villaggio
	function addResources($idVill,&$risorse,$operation = "+",$punti = '')
	{
		global $db;
		global $loginManager;

		// Aggiorno i gibli del player
		if (($risorse['gibli'] != '') && ($risorse['gibli'] != '0'))
		{
			// Ottengo le informazioni sull'utente per capirne l'id
			$player = $db->query("SELECT idUser FROM ".VILLAGE." WHERE id = ".(int)$idVill,true);
			// Aggiorno i gibli del player
			$db->query("UPDATE ".USERS." SET gibli = gibli ".$operation." ".floatval($risorse['gibli'])." WHERE id = ".(int)$player['idUser']);
			// Invalido la cache
			$loginManager->invalidate($player['idUser']);
		}

		if ((($risorse['legno'] != '') && ($risorse['legno'] != '0')) ||
				(($risorse['ferro'] != '') && ($risorse['ferro'] != '0')) ||
				(($risorse['pietra'] != '') && ($risorse['pietra'] != '0')) ||
				(($risorse['popolazione'] != '') && ($risorse['popolazione'] != '0')) ||
				(($risorse['argilla'] != '') && ($risorse['argilla'] != '0')))
		{
			// Aggiorno il db con le nuove informazioni
			$sql = "UPDATE ".VILLAGE." SET ";
			// Scalo le risorse necessarie
			$sql .= " legno = legno ".$operation." ".floatval($risorse['legno']);
			$sql .= " , ferro = ferro ".$operation." ".floatval($risorse['ferro']);
			$sql .= " , pietra = pietra ".$operation." ".floatval($risorse['pietra']);
			$sql .= " , argilla = argilla ".$operation." ".floatval($risorse['argilla']);
			if ($risorse['popolazione'] != '')
				$sql .= " , popolazione = popolazione ".$operation." ".floatval($risorse['popolazione']);
			$sql .= " WHERE id = ".(int)$idVill;
			// Aggiorno
			$db->query($sql);
			$loginManager->invalidateByVill($idVill);
		}

		if ($punti != '')
		{
			// Calcolo i punti
			$val = 0.0;
			$val += $risorse['legno']/DIVISORE_PUNTI;
			$val += $risorse['ferro']/DIVISORE_PUNTI;
			$val += $risorse['pietra']/DIVISORE_PUNTI;
			$val += $risorse['argilla']/DIVISORE_PUNTI;
			$val += $risorse['gibli']/DIVISORE_PUNTI_GHIBLI;
			// Ottengo le informazioni sull'utente per capirne l'id
			$player = $db->query("SELECT idUser FROM ".VILLAGE." WHERE id = ".(int)$idVill,true);
			// Aggiorno i punti al player
			if ($punti == 'ricerche')
				$db->query("UPDATE ".USERS." SET p_ricerche = p_ricerche + ".$val." WHERE id = ".(int)$player['idUser']);
			elseif ($punti == 'esercito')
				$db->query("UPDATE ".USERS." SET p_esercito = p_esercito + ".$val." WHERE id = ".(int)$player['idUser']);
			else
				$db->query("UPDATE ".USERS." SET p_vari = p_vari + ".$val." WHERE id = ".(int)$player['idUser']);
			$loginManager->invalidate($player['idUser']);
			$this->updatePoints('',$player['idUser']);
		}

	}

	function updatePoints($idVill = '',$idUser = '')
	{
		global $db;
		global $loginManager;

		// Estraggo le informazioni sull'utente
		$user = array();
		if ($idVill != '')
			$user = $loginManager->getUserdataByVill($idVill);
		else
			$user = $loginManager->getUserdata($idUser);

		// Estraggo tutti i villaggi del player
		$tot = $db->query("SELECT SUM(dimensione) as tot,COUNT(*) as num FROM ".VILLAGE." WHERE idUser = ".(int)$user['id'],true);
		$punti = $tot['tot']+$user['p_ricerche']+$user['p_esercito']+$user['p_vari'];
		$db->query("UPDATE ".USERS." SET punti = ".(int)$punti.",numVillaggi=".$tot['num']." WHERE id = ".(int)$user['id']);
	}

	// Mostro a video le risorse
	function getResource($idVill)
	{
		global $db;
		global $smarty;
		global $troopManager;
		global $casermaManager;
		global $buildManager;
		global $researchManager;

		// Aggiorno le risorse del villaggio
		if (!$this->updateResource($idVill,0,false))
		{
			// Se non posso aggiornare le risorse, vuol dire che è un villaggio d'alleanza
			// Estraggo quindi le informazioni dell'alleanza relativa a questo villaggio
			$sql = "SELECT ".VILLAGE.".idAlleanza,".ALLEANZE.".* FROM ";
			$sql .= " ".VILLAGE." JOIN ".ALLEANZE." ON  ".VILLAGE.".idAlleanza = ".ALLEANZE.".id ";
			$sql .= " WHERE ".VILLAGE.".id = ".(int)$idVill;
			$vill = $db->query($sql,true);

			$res = array();
			$res['gibli'] = sprintf ( "%.0f", $vill['gibli'] );
			$res['legno'] = sprintf ( "%.0f", $vill['legno'] );
			$res['argilla'] = sprintf ( "%.0f", $vill['argilla'] );
			$res['ferro'] = sprintf ( "%.0f", $vill['ferro'] );
			$res['pietra'] = sprintf ( "%.0f", $vill['pietra'] );

			$res['max_legno'] = $res['legno'];
			$res['max_ferro'] = $res['ferro'];
			$res['max_argilla'] = $res['argilla'];
			$res['max_pietra'] = $res['pietra'];

			$res['mag_legno'] = 0;
			$res['mag_ferro'] = 0;
			$res['mag_argilla'] = 0;
			$res['mag_pietra'] = 0;

			$res['max_mag_legno'] = 0;
			$res['max_mag_ferro'] = 0;
			$res['max_mag_argilla'] = 0;
			$res['max_mag_pietra'] = 0;

			$res['t_legno'] = 0;
			$res['t_ferro'] = 0;
			$res['t_argilla'] = 0;
			$res['t_pietra'] = 0;

			$res['prod_legno'] = 0;
			$res['prod_ferro'] = 0;
			$res['prod_argilla'] = 0;
			$res['prod_pietra'] = 0;

			$res['popolazione'] = 0;
			$res['prod_popolazione'] = 0;
			$res['max_popolazione'] = 0;


			return $res;
		}

		// Ottengo le risorse del villaggio in questione
		$sql = "SELECT ".VILLAGE.".*,".USERS.".gibli,".USERS.".punti,".USERS.".questDone FROM ";
		$sql .= " ".VILLAGE." JOIN ".USERS." ON ".VILLAGE.".idUser = ".USERS.".id ";
		$sql .= " WHERE ".VILLAGE.".id = ".(int)$idVill;
		$vill = $db->query($sql,true);

		$res = array();
		$res['gibli'] = sprintf ( "%.0f", $vill['gibli'] );
		$res['legno'] = sprintf ( "%.0f", $vill['legno'] );
		$res['argilla'] = sprintf ( "%.0f", $vill['argilla'] );
		$res['ferro'] = sprintf ( "%.0f", $vill['ferro'] );
		$res['pietra'] = sprintf ( "%.0f", $vill['pietra'] );

		$res['max_legno'] = sprintf ( "%.0f", $vill['max_legno'] );
		$res['max_argilla'] = sprintf ( "%.0f", $vill['max_argilla'] );
		$res['max_ferro'] = sprintf ( "%.0f", $vill['max_ferro'] );
		$res['max_pietra'] = sprintf ( "%.0f", $vill['max_pietra'] );
		
		$res['mag_legno'] = sprintf ( "%.0f", $vill['mag_legno'] );
		$res['mag_argilla'] = sprintf ( "%.0f", $vill['mag_argilla'] );
		$res['mag_ferro'] = sprintf ( "%.0f", $vill['mag_ferro'] );
		$res['mag_pietra'] = sprintf ( "%.0f", $vill['mag_pietra'] );
		
		$res['max_mag_legno'] = sprintf ( "%.0f", $vill['max_mag_legno'] );
		$res['max_mag_argilla'] = sprintf ( "%.0f", $vill['max_mag_argilla'] );
		$res['max_mag_ferro'] = sprintf ( "%.0f", $vill['max_mag_ferro'] );
		$res['max_mag_pietra'] = sprintf ( "%.0f", $vill['max_mag_pietra'] );
		
		$res['popolazione'] = sprintf ( "%.0f", $vill['popolazione'] );
		$res['max_popolazione'] = sprintf ( "%.0f", $vill['max_popolazione'] );
		
		// Calcolo tra quanto avrò le risorse per riempire il magazzino
		$magaz['legno'] = $vill['max_legno'];
		$magaz['ferro'] = $vill['max_ferro'];
		$magaz['argilla'] = $vill['max_argilla'];
		$magaz['pietra'] = $vill['max_pietra'];

		$riemp = $this->calcolaTempoNecessario($magaz,$vill);

		$res['t_legno'] = $riemp['legno'];
		$res['t_ferro'] = $riemp['ferro'];
		$res['t_argilla'] = $riemp['argilla'];
		$res['t_pietra'] = $riemp['pietra'];

		// Calcolo le varie produzioni
		$res['prod_legno'] = $vill['prod_legno']*$vill['perc_legno']*$vill['popolazione'];
		$res['prod_ferro'] = $vill['prod_ferro']*$vill['perc_ferro']*$vill['popolazione'];
		$res['prod_argilla'] = $vill['prod_argilla']*$vill['perc_argilla']*$vill['popolazione'];
		$res['prod_pietra'] = $vill['prod_pietra']*$vill['perc_pietra']*$vill['popolazione'];

		// Calcolo la produzione in un ora
		$diffTime = 3600;

		$crescitaPop = $vill['prod_popolazione'];
		$capPop = CAP_POPOLAZIONE;
		$pMax = $vill['max_popolazione'];
		$pIniz = $vill['popolazione'];

		//t0=MAX((Pmax*k-Piniz)/Var;0)
		$t0 = ($pMax*$capPop-$pIniz)/$crescitaPop;
		if ($t0 < 0)
			$t0 = 0;

		// beta=Var/(k*(1-k)*Pmax)
		$beta = $crescitaPop/($capPop*(1-$capPop)*$pMax);

		// P0=SE(Piniz<k*Pmax;k*Pmax/(k+(1-k)*EXP(t0*beta));Piniz)
		$p0 = $pIniz;
		if ($pIniz < $capPop*$pMax)
			$p0 = $capPop*$pMax/($capPop+(1-$capPop)*exp($t0*$beta));

		// f=T*Var+Piniz
		$f = $diffTime*$crescitaPop+$pIniz;

		// g=Pmax*(1-(Pmax-P0)/(Pmax-P0+P0*EXP(beta*T)))
		$g = $pMax*(1-($pMax-$p0)/($pMax-$p0+$p0*exp($beta*$diffTime)));

		// segno=SEGNO(T-t0)
		$segno = segno($diffTime-$t0);

		// Pop=(1-segno)*f/2+(1+segno)*g/2
		$res['prod_popolazione'] = (1-$segno)*$f/2+(1+$segno)*$g/2 - $vill['popolazione'];
		return $res;
	}

	function calcolaTempoNecessario(&$costo,&$vill)
	{
		$crescitaPop = $vill['prod_popolazione'];

		$capPop = CAP_POPOLAZIONE;
		$pIniz = $vill['popolazione'];
		$pMax = $vill['max_popolazione'];

		//t0=MAX((Pmax*k-Piniz)/Var;0)
		$t0 = (($pMax*$capPop-$pIniz)*10000)/($crescitaPop*10000);

		if ($t0 < 0)
			$t0 = 0;
		// beta=Var/(k*(1-k)*Pmax)
		$beta = $crescitaPop/($capPop*(1-$capPop)*$pMax);

		// P0=SE(Piniz<k*Pmax;k*Pmax/(k+(1-k)*EXP(t0*beta));Piniz)
		$p0 = $pIniz;
		if ($pIniz < $capPop*$pMax)
			$p0 = $capPop*$pMax/($capPop+(1-$capPop)*exp($t0*$beta));

		// alpha=(Rnec-Riniz)/Coef
		// T_f=(-Piniz+RADQ(Piniz^2+2*alpha*Var))/Var
		// min=MIN(T_f;t_0)
		// Rmanc=alpha-(Var*min^2/2+Piniz*min)
		// Tempo=LN(1/P0*(P0-Pmax+(Pmax-P0+P0*EXP(beta*min))*EXP(beta*Rmanc/Pmax)))/beta

		if ($costo['legno'] > $vill['legno'])
		{
			if (($vill['perc_legno'] == 0) || ($costo['legno'] > $vill['max_legno']))
				$tempo['legno'] = INFINITE;
			else
			{
				if (($vill['prod_legno']/3600*$vill['perc_legno']) == 0)
					$tempo['legno'] = INFINITE;
				else
				{
					$alpha = ($costo['legno']-$vill['legno']+($vill['max_mag_legno']-$vill['mag_legno']))/($vill['prod_legno']/3600*$vill['perc_legno']);
					$alpha2 = ($costo['legno']-$vill['legno'])/($vill['prod_legno']/3600*$vill['perc_legno']*MIN_PERC_PRODUZIONE);
					if ($alpha2 < $alpha)
						$alpha = $alpha2;

					$tF = (-1*$pIniz+pow(pow($pIniz,2)+2*$alpha*$crescitaPop,0.5))/$crescitaPop;
					$min = $tF;
					if ($min > $t0)
						$min = $t0;
					$rManc = $alpha-($crescitaPop*pow($min,2)/2+$pIniz*$min);
					$tempo['legno'] = log(1/$p0*($p0-$pMax+($pMax-$p0+$p0*exp($beta*$min))*exp($beta*$rManc/$pMax)))/$beta;
				}
			}
		}
		else
			$tempo['legno'] = '0';

		if ($costo['ferro'] > $vill['ferro'])
		{
			if (($vill['perc_ferro'] == 0) || ($costo['ferro'] > $vill['max_ferro']))
				$tempo['ferro'] = INFINITE;
			else
			{
				if (($vill['prod_ferro']/3600*$vill['perc_ferro']) == 0)
					$tempo['ferro'] = INFINITE;
				else
				{
					$alpha = ($costo['ferro']-$vill['ferro']+($vill['max_mag_ferro']-$vill['mag_ferro']))/($vill['prod_ferro']/3600*$vill['perc_ferro']);
					$alpha2 = ($costo['ferro']-$vill['ferro'])/($vill['prod_ferro']/3600*$vill['perc_ferro']*MIN_PERC_PRODUZIONE);
					if ($alpha2 < $alpha)
						$alpha = $alpha2;

					$tF = (-1*$pIniz+pow(pow($pIniz,2)+2*$alpha*$crescitaPop,0.5))/$crescitaPop;
					$min = $tF;
					if ($min > $t0)
						$min = $t0;
					$rManc = $alpha-($crescitaPop*pow($min,2)/2+$pIniz*$min);
					$tempo['ferro'] = log(1/$p0*($p0-$pMax+($pMax-$p0+$p0*exp($beta*$min))*exp($beta*$rManc/$pMax)))/$beta;
				}
			}
		}
		else
			$tempo['ferro'] = '0';

		if ($costo['pietra'] > $vill['pietra'])
		{
			if (($vill['perc_pietra'] == 0) || ($costo['pietra'] > $vill['max_pietra']))
				$tempo['pietra'] = INFINITE;
			else
			{
				if (($vill['prod_pietra']/3600*$vill['perc_pietra']) == 0)
					$tempo['pietra'] = INFINITE;
				else
				{
					$alpha = ($costo['pietra']-$vill['pietra']+($vill['max_mag_pietra']-$vill['mag_pietra']))/($vill['prod_pietra']/3600*$vill['perc_pietra']);
					$alpha2 = ($costo['pietra']-$vill['pietra'])/($vill['prod_pietra']/3600*$vill['perc_pietra']*MIN_PERC_PRODUZIONE);
					if ($alpha2 < $alpha)
						$alpha = $alpha2;

					$tF = (-1*$pIniz+pow(pow($pIniz,2)+2*$alpha*$crescitaPop,0.5))/$crescitaPop;
					$min = $tF;
					if ($min > $t0)
						$min = $t0;
					$rManc = $alpha-($crescitaPop*pow($min,2)/2+$pIniz*$min);
					$tempo['pietra'] = log(1/$p0*($p0-$pMax+($pMax-$p0+$p0*exp($beta*$min))*exp($beta*$rManc/$pMax)))/$beta;
				}
			}
		}
		else
			$tempo['pietra'] = '0';

		if ($costo['argilla'] > $vill['argilla'])
		{
			if (($vill['perc_argilla'] == 0) || ($costo['argilla'] > $vill['max_argilla']))
				$tempo['argilla'] = INFINITE;
			else
			{
				if (($vill['prod_argilla']/3600*$vill['perc_argilla']) == 0)
					$tempo['argilla'] = INFINITE;
				else
				{
					$alpha = ($costo['argilla']-$vill['argilla']+($vill['max_mag_argilla']-$vill['mag_argilla']))/($vill['prod_argilla']/3600*$vill['perc_argilla']);
					$alpha2 = ($costo['argilla']-$vill['argilla'])/($vill['prod_argilla']/3600*$vill['perc_argilla']*MIN_PERC_PRODUZIONE);
					if ($alpha2 < $alpha)
						$alpha = $alpha2;

					$tF = (-1*$pIniz+pow(pow($pIniz,2)+2*$alpha*$crescitaPop,0.5))/$crescitaPop;
					$min = $tF;
					if ($min > $t0)
						$min = $t0;
					$rManc = $alpha-($crescitaPop*pow($min,2)/2+$pIniz*$min);
					$tempo['argilla'] = log(1/$p0*($p0-$pMax+($pMax-$p0+$p0*exp($beta*$min))*exp($beta*$rManc/$pMax)))/$beta;
				}
			}
		}
		else
			$tempo['argilla'] = '0';
		
		if ($tempo['argilla'] > INFINITE) $tempo['argilla'] = INFINITE;
		if ($tempo['pietra'] > INFINITE) $tempo['pietra'] = INFINITE;
		if ($tempo['ferro'] > INFINITE) $tempo['ferro'] = INFINITE;
		if ($tempo['legno'] > INFINITE) $tempo['legno'] = INFINITE;
		
		$tempo['argilla'] = ceil($tempo['argilla']);
		$tempo['pietra'] = ceil($tempo['pietra']);
		$tempo['ferro'] = ceil($tempo['ferro']);
		$tempo['legno'] = ceil($tempo['legno']);
		
		return $tempo;
	}

	function ottimizza(&$costo,&$vill)
	{
		global $db;

		$perc['perc_legno'] = 0;
		$mancanti['legno'] = $costo['legno']-$vill['legno'];
		if ($mancanti['legno'] > 0)
		{
			$perc['perc_legno'] = $mancanti['legno'] / ($vill['prod_legno']*MIN_PERC_PRODUZIONE);
			$mancanti['legno'] += $vill['max_mag_legno']-$vill['mag_legno'];
			if ($perc['perc_legno'] > ($mancanti['legno'] / $vill['prod_legno']))
				$perc['perc_legno'] = $mancanti['legno'] / $vill['prod_legno'];
		}

		$perc['perc_ferro'] = 0;
		$mancanti['ferro'] = $costo['ferro']-$vill['ferro'];
		if ($mancanti['ferro'] > 0)
		{
			$perc['perc_ferro'] = $mancanti['ferro'] / ($vill['prod_ferro']*MIN_PERC_PRODUZIONE);
			$mancanti['ferro'] += $vill['max_mag_ferro']-$vill['mag_ferro'];
			if ($perc['perc_ferro'] > ($mancanti['ferro'] / $vill['prod_ferro']))
				$perc['perc_ferro'] = $mancanti['ferro'] / $vill['prod_ferro'];
		}

		$perc['perc_argilla'] = 0;
		$mancanti['argilla'] = $costo['argilla']-$vill['argilla'];
		if ($mancanti['argilla'] > 0)
		{
			$perc['perc_argilla'] = $mancanti['argilla'] / ($vill['prod_argilla']*MIN_PERC_PRODUZIONE);
			$mancanti['argilla'] += $vill['max_mag_argilla']-$vill['mag_argilla'];
			if ($perc['perc_argilla'] > ($mancanti['argilla'] / $vill['prod_argilla']))
				$perc['perc_argilla'] = $mancanti['argilla'] / $vill['prod_argilla'];
		}

		$perc['perc_pietra'] = 0;
		$mancanti['pietra'] = $costo['pietra']-$vill['pietra'];
		if ($mancanti['pietra'] > 0)
		{
			$perc['perc_pietra'] = $mancanti['pietra'] / ($vill['prod_pietra']*MIN_PERC_PRODUZIONE);
			$mancanti['pietra'] += $vill['max_mag_pietra']-$vill['mag_pietra'];
			if ($perc['perc_pietra'] > ($mancanti['pietra'] / $vill['prod_pietra']))
				$perc['perc_pietra'] = $mancanti['pietra'] / $vill['prod_pietra'];
		}

		$this->cambiaProduzione($perc,$vill['id']);
	}

	function proporziona(&$costo,&$vill)
	{
		global $db;


		$perc['perc_legno'] = $costo['legno'] / $vill['prod_legno'];
		$perc['perc_ferro'] = $costo['ferro'] / $vill['prod_ferro'];
		$perc['perc_argilla'] = $costo['argilla'] / $vill['prod_argilla'];
		$perc['perc_pietra'] = $costo['pietra'] / $vill['prod_pietra'];

		$this->cambiaProduzione($perc,$vill['id']);
	}

	function cambiaProduzione($perc,$idVill)
	{
		global $db;

		$ris[0] = $perc['perc_legno'];
		$ris[1] = $perc['perc_ferro'];
		$ris[2] = $perc['perc_argilla'];
		$ris[3] = $perc['perc_pietra'];

		// Se sono minori di 0, li porto a 0
		for ($i = 0; $i < 4; $i++)
			if ($ris[$i] < 0)
				$ris[$i] = 0;

		// Calcolo il totale
		$tot = 0;
		for ($i = 0; $i < 4; $i++)
			$tot += $ris[$i];

		if ($tot == 0)
		{
			for ($i = 0; $i < 4; $i++)
				$ris[$i] = 0.25;
		}
		else
			if ($tot != 1)
			{
				// Riequilibrazione risorse a 100
				for ($i = 0; $i < 4;$i++)
					$ris[$i] = ($ris[$i]/$tot);
			}

		// Controllo che nn ce ne sia nessuna sotto il 15
		$tot = 1;
		$oldTot = 1;
		for ($i = 0; $i < 4; $i++)
			if ($ris[$i] <= PROD_PERC_MINIMA)
			{
				$oldTot -= $ris[$i];
				$tot -= PROD_PERC_MINIMA;
				$ris[$i] = PROD_PERC_MINIMA;
			}

		// Se ho dovuto spostare qualcosa, so che devo riproporzionare gli altri
		if ($tot != 1)
		{
			for ($i = 0; $i < 4; $i++)
				if ($ris[$i] != PROD_PERC_MINIMA)
					$ris[$i] = $ris[$i]*($tot/$oldTot);
		}

		// Controllo che nn ce ne sia nessuna sotto il 15
		$tot = 1;
		$oldTot = 1;
		for ($i = 0; $i < 4; $i++)
			if ($ris[$i] <= PROD_PERC_MINIMA)
			{
				$oldTot -= $ris[$i];
				$tot -= PROD_PERC_MINIMA;
				$ris[$i] = PROD_PERC_MINIMA;
			}

		// Se ho dovuto spostare qualcosa, so che devo riproporzionare gli altri
		if ($tot != 1)
		{
			for ($i = 0; $i < 4; $i++)
				if ($ris[$i] != PROD_PERC_MINIMA)
					$ris[$i] = $ris[$i]*($tot/$oldTot);
		}

		// Controllo che nn ce ne sia nessuna sotto il 15
		$tot = 1;
		$oldTot = 1;
		for ($i = 0; $i < 4; $i++)
			if ($ris[$i] <= PROD_PERC_MINIMA)
			{
				$oldTot -= $ris[$i];
				$tot -= PROD_PERC_MINIMA;
				$ris[$i] = PROD_PERC_MINIMA;
			}

		// Se ho dovuto spostare qualcosa, so che devo riproporzionare gli altri
		if ($tot != 1)
		{
			for ($i = 0; $i < 4; $i++)
				if ($ris[$i] != PROD_PERC_MINIMA)
					$ris[$i] = $ris[$i]*($tot/$oldTot);
		}

		// Controllo che nn ce ne sia nessuna sotto il 15
		$tot = 1;
		$oldTot = 1;
		for ($i = 0; $i < 4; $i++)
			if ($ris[$i] <= PROD_PERC_MINIMA)
			{
				$oldTot -= $ris[$i];
				$tot -= PROD_PERC_MINIMA;
				$ris[$i] = PROD_PERC_MINIMA;
			}

		// Se ho dovuto spostare qualcosa, so che devo riproporzionare gli altri
		if ($tot != 1)
		{
			for ($i = 0; $i < 4; $i++)
				if ($ris[$i] != PROD_PERC_MINIMA)
					$ris[$i] = $ris[$i]*($tot/$oldTot);
		}

		// ris=ris*(1-risbloc-risvarfin)/(1-risbloc-risvariniz)

		// Aggiorno le percentuali sul db
		$sql = " UPDATE ".VILLAGE." SET ";
		$sql .= " perc_legno = '".(float)$ris[0]."' ";
		$sql .= " , perc_ferro = '".(float)$ris[1]."' ";
		$sql .= " , perc_argilla = '".(float)$ris[2]."' ";
		$sql .= " , perc_pietra = '".(float)$ris[3]."' ";
		$sql .= " WHERE id = ".(int)$idVill;
		$db->query($sql);

		// Faccio ricalcolare
		$this->updateProduction($idVill);
	}

	function checkResources(&$risorse,&$vill)
	{
		if (
				($vill['legno'] >= $risorse['legno'])
			&& ($vill['ferro'] >= $risorse['ferro'])
			&& ($vill['pietra'] >= $risorse['pietra'])
			&& ($vill['argilla'] >= $risorse['argilla'])
			&& ($vill['gibli'] >= $risorse['gibli'])
			)
		{
			// Se ho tutto, confermo che ho le risorse
			return '';
		}
		else
		{
			$info = "Risorse non sufficienti, necessiti di ";
			if ($vill['argilla'] < $risorse['argilla'])
				$info .= " <img src='image/misc/argilla.gif'>".($risorse['argilla']-$vill['argilla']);
			if ($vill['pietra'] < $risorse['pietra'])
				$info .= " <img src='image/misc/pietra.gif'>".($risorse['pietra']-$vill['pietra']);
			if ($vill['ferro'] < $risorse['ferro'])
				$info .= " <img src='image/misc/ferro.gif'>".($risorse['ferro']-$vill['ferro']);
			if ($vill['legno'] < $risorse['legno'])
				$info .= " <img src='image/misc/legno.gif'>".($risorse['legno']-$vill['legno']);
			if ($vill['gibli'] < $risorse['gibli'])
				$info .= " <img src='image/misc/gibli.gif'>".($risorse['gibli']-$vill['gibli']);

			return $info;
		}
	}

	// Calcola il prezzo del talento
	function calcolaCostoTalento(&$vill)
	{
		$risorse['legno'] = TALENTI_COSTO_LEGNO;
		$risorse['ferro'] = TALENTI_COSTO_FERRO;
		$risorse['argilla'] = TALENTI_COSTO_ARGILLA;
		$risorse['pietra'] = TALENTI_COSTO_PIETRA;

		return $risorse;
	}

	function calcolaTalenti($idUser,$tipo = VILL_FONDATO)
	{
		global $db;

		$num = 1;
		$sDay = (int)((time()-SERVER_START)/86400);
		if ($tipo == VILL_FONDATO)
		{
			$info = $db->query("SELECT COUNT(id) as num FROM ".VILLAGE." WHERE idUser = '".(int)$idUser."' && tipo = '".VILL_FONDATO."'",true);
			$num = TALENTI_COS_BASE_VILLAGGIO * (pow($info['num'],TALENTI_ESP_BASE_VILLAGGIO));
			$num += pow($info['num'],TALENTI_ESP_VAR_VILLAGGIO) * TALENTI_COS_VAR_VILLAGGIO / (1 + $sDay * TALENTI_ANZ_SERV_VILLAGGIO );
		}
		if ($tipo == VILL_COLONIZZATO)
		{
			$info = $db->query("SELECT COUNT(id) as num FROM ".VILLAGE." WHERE idUser = '".(int)$idUser."' && tipo = '".VILL_COLONIZZATO."'",true);
			$num = TALENTI_COS_BASE_COLONIA * (pow($info['num'],TALENTI_ESP_BASE_COLONIA));
			$num += pow($info['num'],TALENTI_ESP_VAR_COLONIA) * TALENTI_COS_VAR_COLONIA / (1 + $sDay * TALENTI_ANZ_SERV_COLONIA );
		}
		if ($tipo == VILL_CONQUISTATO)
		{
			$info = $db->query("SELECT COUNT(id) as num FROM ".VILLAGE." WHERE idUser = '".(int)$idUser."' && tipo = '".VILL_CONQUISTATO."'",true);
			$num = TALENTI_COS_BASE_CONQUISTA * (pow($info['num'],TALENTI_ESP_BASE_CONQUISTA));
			$num += pow($info['num'],TALENTI_ESP_VAR_CONQUISTA) * TALENTI_COS_VAR_CONQUISTA / (1 + $sDay * TALENTI_ANZ_SERV_CONQUISTA );
		}
		return floor($num);
	}

	// Verifica se può fondare o meno villaggi il player
	function compraTalento(&$vill,$numTalenti = 1)
	{
		global $db;
		global $loginManager;

		$this->updateResource($vill['id']);
		$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$vill['id'],true);

		if ($numTalenti < 0)
			$numTalenti = 0;

		$risorse = $this->calcolaCostoTalento($vill);
		foreach ($risorse as $id => $ris)
			$risorse[$id] = $ris*$numTalenti;

		// Verifico se ha le risorse
		$info = $this->checkResources($risorse,$vill);
		// Se non ho le risorse, segnalo
		if ($info != '')
			return $info;

		// Se ho le risorse, posso proseguire a comprare il talento

		// Levo le risorse
		$this->addResources($vill['id'],$risorse,"-",'varie');
		// Aggiungo il talento
		$db->query(" UPDATE ".USERS." SET talenti = talenti +".(int)$numTalenti." WHERE id = ".(int)$vill['idUser']);
		// Invalido la cache
		$loginManager->invalidate($vill['idUser']);
	}

	function togliTalenti($idUser,$numTalenti)
	{
		global $loginManager;
		global $db;

		// Verifico se l'utente ha abbastanza talenti
		$user = $loginManager->getUserdata($idUser);
		if ($user['talenti'] < $numTalenti)
			return "Non hai abbastanza talenti, presenti: ".$user['talenti'].", necessari:".$numTalenti;

		// Se ho abbastanza talenti, tolgo i talenti e confermo
		$db->query(" UPDATE ".USERS." SET talenti = talenti - ".(int)$numTalenti." WHERE id = ".(int)$idUser);
		// Invalido la cache
		$loginManager->invalidate($idUser);

		return '';
	}
}
?>