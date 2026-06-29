<?
class Research
{
  public $time = 0;
  public $dati;
  public $ric;

  // Costruttore, inizializza tutte le variabili per le strutture
  function Research()
  {
    include("server/listaRicerche.php");
  }

  // Gestore degli eventi sulle strutture
  function cron($id,$time,$action = '')
  {
    // E' finita una qualche struttura
    // Su un qualche villaggio
    $this->setTime($time,true);
    if ($action == CRON_RICERCHE)
      $this->updateResearch($id);
    elseif ($action == CRON_CODARICERCHE)
      $this->checkCoda($id);
    else
    {
      logga('Research: Cron, action sconosciuta: '.$action.' - '.$id.' - '.$time);
    }
  }
  
  function setTime($time = 0,$force = false)
  {
    if (($this->time == 0) || $force)
    {
      if ($time == 0) $time = time();
      $this->time = $time;
    }
    else if (($time > 0) && ($time != time()))
    {
      $this->time = $time;
    }
  }


  // Aggiorna lo stato di una ricerca, se � finita si occupa di completarla e alzarla di livello
  function updateResearch($idUser,$time = 0)
  {
    global $db;
    global $resourcesManager;
    global $loginManager;
    global $casermaManager;

    if ($idUser == 0)
    {
      logga('research::updateResearch, idUser = 0!');
      global $db_log;
      logga($db_log);
      return;
    }
    
    if ($this->time == 0) logga("Research, time vale 0? .. ");
    $this->setTime($time);
    
    // Ottengo le info sul player
    // NON tramite la cache!!!!!!
    // Altrimenti non so quale � la ricerca che sto sviluppando!
    //$user = $loginManager->getUserdata($idUser);
    $user = $db->query("SELECT * FROM ".USERS." WHERE id = ".(int)$idUser,true);

    if ($user['ric_id'] != 0)
    {
      $idRicerca = $user['ric_id'];

      if ($user['ric_end'] <= $this->time)
      {
        // Se ho finito, imposto che la ricerca � finita
        $db->query("UPDATE ".USERS." SET ric_id = 0, ric_lastUpdate = 0, ric_end = 0 WHERE id= ".(int)$idUser);
        // Devo aggiornare la cache
        $loginManager->invalidate($idUser);
        
        $db->query("UPDATE ".RICERCHE." SET status = 100, livello = livello+1 WHERE idRicerca = ".(int)$idRicerca." && idUser = ".(int)$idUser);
        // Aggiorno la produzione del villaggio
        // Potrei aver fatto una ricerca che modifica la produzione di qualcosa

        $this->destroyRic($idUser);
        $loginManager->invalidate($idUser);

        // Ottengo tutti i villaggi del player
        $vill = $db->getData("SELECT id FROM ".VILLAGE." WHERE idUser = ".(int)$idUser);
        foreach ($vill as $villaggio)
          $resourcesManager->updateProduction($villaggio['id'],$this->time,false);

        if ((((int)$idUser) == 0) || (((int)$idRicerca) == 0))
        {
          logAll("Research: idUser o idRicerca = 0, idUser : ".$idUser." , idRicerca : ".$idRicerca);
          return;
        }
        // Vorrai mai che questa ricerca fosse 1 pre-requisito per 1 altra?
        $this->checkCoda($idUser);
        
        // Aggiorno la coda addestratori, visto che potrei aver concluso 1 caserma
        foreach ($vill as $villaggio)
          $casermaManager->checkCoda($villaggio['id'],$this->time);
      }
      else
        logga("Research: Son stato richiamato ma la ricerca ancora non era finita, utente:".$idUser.", tempo:".$user['ric_end'].", time:".$this->time);
    }
    else
      logga("Research: Son stato richiamato ma non c erano ricerche in corso, utente:".$idUser);
  }

  // Potenzia di un livello una data struttura, se � livello 0 si preoccupa di crearla
  function upgradeRicerca($idVill,$idRicerca,$time = 0)
  {
    global $db;
    global $cron;
    global $resourcesManager;
    global $buildManager;
    global $loginManager;
    global $all_researchManager;
    global $messaggiManager;
    
    $this->setTime($time);

    // Ottengo la situazione del villaggio
    $sql = "SELECT ".VILLAGE.".*,".USERS.".gibli,".USERS.".ric_id,".USERS.".idAlleanza as idAlly FROM ";
    $sql .= " ".VILLAGE." JOIN ".USERS." on  ".VILLAGE.".idUser = ".USERS.".id ";
    $sql .= " WHERE ".VILLAGE.".id = ".(int)$idVill;
    $vill = $db->query($sql,true);

    // Verifico se c'è già in coda un livello di qualcosa
    // Se c'è già in coda qualcosa torno che la struttura non si pu� fare
    if ($vill['ric_id'] != '0')
    {
      logAll('Ricerche, '.$vill['ric_id'].' una ricerca era gia in sviluppo! , time : '.$this->time.' volevo fare '.$idRicerca.' su '.$idVill);
      return 'Un altra ricerca è già in via di sviluppo';
    }

    // Se non c'� niente in coda..

    // Verifico se la ricerca � gi� presente
    $ricerca = $db->query("SELECT * FROM ".RICERCHE." WHERE idRicerca = ".(int)$idRicerca." && idUser = ".(int)$vill['idUser'],true);

    $livello = 1;
    if ($ricerca['livello'] != '')
      $livello = $ricerca['livello']+1;

    // Verifico che non stia cercando di superare il livello massimo
    if (($this->dati[$idRicerca]['livMax'] != '') && ($livello > $this->dati[$idRicerca]['livMax']))
    {
      logga('Ricerche,Livello massimo raggiunto O_o');
      return "Hai raggiunto il livello massimo per questa ricerca";
    }

    $research = $this->getResearchByUser($vill['idUser']);
    $aresearch = $all_researchManager->getResearch($vill['idAlly']);

    // Verifico che ho le risorse per farlo
    $risorse = $this->calcolaRisorse($idRicerca,$research,$aresearch,$livello);
    if (
        ($vill['legno'] >= $risorse['legno'])
      && ($vill['ferro'] >= $risorse['ferro'])
      && ($vill['pietra'] >= $risorse['pietra'])
      && ($vill['argilla'] >= $risorse['argilla'])
      && ($vill['gibli'] >= $risorse['gibli'])
      )
    {
      // Se ho le risorse..
      // Verifico i requisiti
      $build = $buildManager->getBuildings($vill['id']);
      $info = $this->checkRequisiti($idRicerca,$build,$research);
      if ($info != '')
      {
        logga('Ricerche, mancano i requisiti :'.$info.' , idRicerca : '.$idRicerca);
        return $info;
      }

      // Se � tutto ok.. provvedo a far la ricerca

      // Calcolo quanto tempo ci metto
      $ricTime = $this->calcolaTempo($idRicerca,$research,$aresearch,$livello);
      $endTime = $ricTime+$this->time;

      // Calcolo quanto costerebbe con arcana a livello 0, in questo modo ottengo i punti senza considerarla
      $risPunti = $this->calcolaRisorse($idRicerca,$research,$aresearch,$livello,true);
      
      // Tolgo le risorse
      $resourcesManager->addResources($idVill,$risorse,"-",'ricerche',$risPunti);

      // Guardo nel db se ho gi� 1 ricerca di questo tipo o devo crearla nuova
      // Se devo crearla nuova inserirsco almeno le coordinate e lo stato in % dell'avanzamento
      if ($ricerca['id'] == '')
      {
        // Non ho la ricerca
        // La inserisco
        $sql = "INSERT INTO ".RICERCHE." SET ";
        $sql .= " idRicerca='".(int)$idRicerca."'";
        $sql .= " ,idVillaggio=''";
        $sql .= " ,idUser ='".(int)$vill['idUser']."'";
        $sql .= " ,livello = '0'";
        $sql .= " ,status='1'";
        $db->query($sql);
        $ricerca['id'] = $db->lastInsId();
      }


      // Modifico il record dell'utente per aggiungere che st� svolgendo questa ricerca e inserendo quando finisce
      $sql = "UPDATE ".USERS." SET ";
      $sql .= " ric_end = '".(int)$endTime."'";
      $sql .= " , ric_id = '".(int)$idRicerca."'";
      $sql .= " , ric_lastUpdate = '".(int)$this->time."'";
      $sql .= " , ric_time = '".(int)$ricTime."'";
      $sql .= " WHERE id = ".(int)$vill['idUser'];
      $db->query($sql);
      
      // Ho appena invalidato la cache, � meglio tenerne conto
      $loginManager->invalidate($vill['idUser']);
      
      // Aggiungo al cron
      $cron->add($endTime,CRON_RICERCHE,$vill['idUser']);

      if (($endTime < 0) || ($endTime == 0) || (((int)$endTime) == 0))
        logga("Research, anomalia in end time! endTime: ".$endTime);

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
      logga("Research, ".$info);
      return $messaggiManager->encode($info);
    }
  }

  // Calcola quante risorse servono per fare una data struttura ad un dato livello
  function calcolaRisorse($idRicerca,&$research,&$aresearch,$livello,$perPunti = false)
  {
    $fatt = pow($this->dati[$idRicerca]['fattCosto'],$livello);
    if (!$perPunti)
      $fatt *= (1-(0.02*$research[10]['livello']+0.005*$aresearch[2]['livello']));
    $costo['gibli'] = floor($this->dati[$idRicerca]['costo']['gibli']*$fatt);
    $costo['legno'] = floor($this->dati[$idRicerca]['costo']['legno']*$fatt);
    $costo['ferro'] = floor($this->dati[$idRicerca]['costo']['ferro']*$fatt);
    $costo['pietra'] = floor($this->dati[$idRicerca]['costo']['pietra']*$fatt);
    $costo['argilla'] = floor($this->dati[$idRicerca]['costo']['argilla']*$fatt);

    return $costo;
  }

  // Calcolo quanto ci metto a fare una data ricerca di un dato livello
  function calcolaTempo($idRicerca,&$research,&$aresearch,$livello)
  {
    $tempo = $this->dati[$idRicerca]['tempo']*pow($this->dati[$idRicerca]['fattTempo'],$livello);
    $tempo *= (1-(0.02*$research[10]['livello']+0.005*$aresearch[2]['livello']));
    $tempo /= SERVER_SPEED;
    $tempo = intval($tempo);
    if ($tempo <= 0)  $tempo = 1;
    return $tempo;
  }

  function checkRequisiti($idRicerca,&$buildings,&$research)
  {
    global $buildManager;

    $info = '';
    foreach ((array)$this->dati[$idRicerca]['requisito']['costruzione'] as $id => $livello)
    {
      if (($id != '') && ($buildings[$id]['livello'] < $livello))
      {
        if ($info != '') $info .= '<br>';
        $info .= '<a href="village.php?tab='.$buildManager->dati[$id]['tipo'].'">'.$buildManager->dati[$id]['nome'].'</a>';
        $info .= " al ".$livello;
      }
    }

    foreach ((array)$this->dati[$idRicerca]['requisito']['ricerca'] as $id => $livello)
    {
      if (($id != '') && ($research[$id]['livello'] < $livello))
      {
        if ($info != '') $info .= '<br>';
        $info .= '<a href="research.php?tab_r='.$this->dati[$id]['tipo'].'">'.$this->dati[$id]['nome'].'</a>';
        $info .= " al ".$livello;
      }
    }
    return $info;
  }
  
  function changePlayer($idVill,$oldUser)
  {
    global $db;
    // Devo eliminare le ricerche in coda
    $db->query("DELETE FROM ".CODARICERCHE." WHERE idVillaggio = ".(int)$idVill);
    // La cache delle ricerche del vecchio utente
    $this->destroyRic($oldUser);
    // Aggiorno la coda del vecchio utente
    $this->checkCoda($oldUser);
  }

  function checkCoda($idUser,$time = 0)
  {
    if ($idUser == 0)
    {
      logAll('research::checkCoda, idUser = 0!'); 
      return;
    }
    global $db;
    global $resourcesManager;
    global $cron;
    global $loginManager;
    global $buildManager;
    global $all_researchManager;

    $this->setTime($time);

    // Elimino tutti i cron in coda per questo villaggio
    $db->query("DELETE FROM ".CRON." WHERE tipologia = ".(int)CRON_CODARICERCHE." && id_link = ".(int)$idUser);

    // A questo punto mi faccio tornare la coda completa per questo utente
    $coda = $db->getData("SELECT * FROM ".CODARICERCHE." WHERE idUser = ".(int)$idUser." ORDER BY id");

    // Aggiorno le risorse di tutti i villaggi del player ( utili )
    $villiUtili = array();
    foreach ($coda as $elemCoda)
      $villiUtili[$elemCoda['idVillaggio']] = true;

    foreach ($villiUtili as $idVill => $villo)
      $resourcesManager->updateResource($idVill,$this->time,true);

    // Mi faccio dare le ricerche ( le strutture non posso, perch� sono differenti da villo a villo )
    $research = $this->getResearchByUser($idUser);

    // Cerco la ricerca che ha le risorse per essere fatta prima delle altre
    // Se ce ne sono 2 a parimerito verr� inserita quella che ci mette meno

    $min = 100000;
    $idMin = 0;
    $idRecord = 0;
    $idVillaggio = 0;

    // Estraggo i dati dell'utente per vedere di che tipo � la coda ( e per ottenere i gibli! )
    // $user = $loginManager->getUserdata($idUser);
    // Non uso la cache, potrebbe aver cambiato le impostazioni nel mentre
    $user = $db->query("SELECT * FROM ".USERS." WHERE id = ".(int)$idUser,true);
    $aresearch = $all_researchManager->getResearch($user['idAlleanza']);

    // Se la coda prevede di cercare l'edificio che costa meno..
    if (!$user['imp_coda'])
    {
      foreach ($coda as $id => $ric)
      {
        // Mi faccio dare i dati del villaggio
        $vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$ric['idVillaggio'],true);
        $build = $buildManager->getBuildings($ric['idVillaggio']);

        // Verifico che la struttura non sia arrivata al limite di livello
        if ($this->checkLivelloMassimo($ric['idRicerca'],$research[$ric['idRicerca']]['livello']+1))
        {
          $tempo = $this->calcolaTempoNecessario($ric['idRicerca'],$research[$ric['idRicerca']]['livello']+1,$vill);

          $minTemp = $this->calcolaMax($tempo);
          $requisiti = $this->checkRequisiti($ric['idRicerca'],$build,$research);

          // Verifico se ho i gibli
          $risorse = $this->calcolaRisorse($ric['idRicerca'],$research,$aresearch,$research[$ric['idRicerca']]['livello']+1);
          if ($user['gibli'] < $risorse['gibli'])
            $requisiti .= 'Gibli Mancanti';

          if ((($minTemp < $min) || ($idRecord == 0)) && ($requisiti == ''))
          {
            $min = $minTemp;
            $idMin = $ric['idRicerca'];
            $idRecord = $ric['id'];
            $idVillaggio = $ric['idVillaggio'];
          }
          else
          {
            $info = array();
            $info['requisiti'] = $requisiti;
            $info['ric'] = $ric;
            $info['research'] = $research;
            $info['risorse'] = $risorse;
            $info['user'] = $user;
          }
        }
        else
        {
          // Se sono arrivato al livello massimo.. deaccodo
          $db->query("DELETE FROM ".CODARICERCHE." WHERE idVillaggio = ".(int)$idVill." && id = ".(int)$ric['id']);
        }
      }
    }
    else
    {
      // Se devo seguire le cose che mi chiede..
      foreach ($coda as $id => $ric)
      {
        // Mi faccio dare i dati del villaggio
        $vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$ric['idVillaggio'],true);
        $build = $buildManager->getBuildings($ric['idVillaggio']);

        $tempo = $this->calcolaTempoNecessario($ric['idRicerca'],$research[$ric['idRicerca']]['livello']+1,$vill);

        $min = $this->calcolaMax($tempo);
        $idMin = $ric['idRicerca'];
        $idVillaggio = $ric['idVillaggio'];
        // Se posso costruirlo.. ho finito di cercare
        $requisiti = $this->checkRequisiti($idMin,$build,$research);

        // Verifico se ho i gibli
        $risorse = $this->calcolaRisorse($ric['idRicerca'],$research,$aresearch,$research[$ric['idRicerca']]['livello']+1);
        if ($user['gibli'] < $risorse['gibli'])
          $requisiti .= 'Gibli Mancanti';

        // Verifico che la struttura non sia arrivata al limite di livello
        if (!$this->checkLivelloMassimo($ric['idRicerca'],$research[$ric['idRicerca']]['livello']+1))
        {
          // Se sono arrivato al livello massimo.. deaccodo
          $db->query("DELETE FROM ".CODARICERCHE." WHERE idVillaggio = ".(int)$vill['id']." && id = ".(int)$ric['id']);
          // Segnalo che non v� bene come struttura
          $requisiti = 'Livello massimo raggiunto';
        }
        if ($requisiti == '')
        {
          $idRecord = $ric['id'];
          break;
        }
      }

    }

    // Verifico che ci sia almeno 1 ricerca in coda..
    if ($idRecord == 0)
      return false;

    // Verifico se qualche struttura pu� partire subito
    if (($min == 0) && ($user['ric_end'] == 0))
    {
      
      // Se � cos�, la incodo subito
      $result = $this->upgradeRicerca($idVillaggio,$idMin);
      // Elimino il record dalla coda
      $db->query("DELETE FROM ".CODARICERCHE." WHERE id = ".(int)$idRecord);
      // Non aggiorno la coda, lo far� dopo che ho fatto l'upgrade della ricerca
      // $this->checkCoda($idUser,$this->time);
    }
    else
    {
      $cTime = $this->time+floor($min);
      // Se il tempo � maggiore dell'ultima ricerca, allora inserisco in coda, altrimenti rischio solo di fare casini
      // Tanto appena finisce la ricerca si preoccupa di farmi partire il checkCron lui
      if ($cTime > $user['ric_end'])
      {
        if (($user['ric_end'] < $this->time) && ($user['ric_end'] > 0))
        {
          // nn pu� essere.. dovrebbe gi� essere terminata!
          // Segnalo la cosa
          $lInfo = 'User:'.print_r($user,true);
          $lInfo .= "\n\n\n\n".'Time:'.$this->time;

          logga($lInfo,'Research::CheckCoda::Anomalia Ricerca non ultimata');
          // sistemo il problema richiamando nuovamente l'upgrade ricerca
          $this->updateResearch($idUser,$this->time);
          // L'update research si occuper� da solo di richiamare il check coda, quindi probabilmente son gi� stato richiamato
          // Non devo di certo fare altro, torno
          return;
        }
        $cron->add($cTime,CRON_CODARICERCHE,$idUser);
      }
    }
  }

  function getResearch($idVill)
  {
    global $loginManager;
    if ($idVill == 0)
    {
      global $debug;
      $back = $debug->getDebugInfo('');
      logga($back,'research::getResearch, idVill = 0!');
      global $db_log;
      logga($db_log);
      return;
    }

    $user = $loginManager->getUserdataByVill($idVill);
    $idUser = $user['id'];
    return $this->getResearchByUser($idUser);
  }

  function getResearchByUser($idUser)
  {
    if ($idUser == 0)
    {
      logAll('research::getResearchByUser, idUser = 0!');
      return;
    }
    
    global $db;
    global $all_researchManager;
    global $loginManager;

    if (!$this->ric[$idUser])
    {
      $research = array();
      foreach ($this->dati as $id => $ric)
        if ($id != '')
        {
          $research[$id] = $ric;
          $research[$id]['livello'] = '0';
        }
        
      if ($idUser > 0)
      {
        $user = $loginManager->getUserdata($idUser);
        $aresearch = $all_researchManager->getResearch($user['idAlleanza']);
  
  
        // Cerco le ricerche
        $result = $db->getData("SELECT * FROM ".RICERCHE." WHERE idUser = ".(int)$idUser);
        foreach ((array)$result as $ric)
          $research[$ric['idRicerca']]['livello'] = $ric['livello'];
  
        // Calcolo i vari tempi/costi
        foreach ($research as $id => $ric)
        {
          $research[$id]['buildTime'] = $this->calcolaTempo($id,$research,$aresearch,$ric['livello']+1);
          $research[$id]['tempo'] = $research[$id]['buildTime'];
          $research[$id]['costo'] = $this->calcolaRisorse($id,$research,$aresearch,$ric['livello']+1);
        } 
      }

      $this->ric[$idUser] = $research;
      noCache();
    }
    else
      cache();

    return $this->ric[$idUser];
  }

  function calcolaTempoNecessario($idRicerca,$livello,&$vill)
  {
    global $resourcesManager;
    global $loginManager;
    global $all_researchManager;

    $user = $loginManager->getUserdata($vill['idUser']);
    $research = $this->getResearchByUser($user['id']);
    $aresearch = $all_researchManager->getResearch($user['idAlleanza']);
    $costo = $this->calcolaRisorse($idRicerca,$research,$aresearch,$livello);
    return $resourcesManager->calcolaTempoNecessario($costo,$vill);
  }

  function ottimizza($idRicerca,$livello,&$vill)
  {
    global $resourcesManager;
    global $loginManager;
    global $all_researchManager;

    $user = $loginManager->getUserdata($vill['idUser']);
    $research = $this->getResearchByUser($user['id']);
    $aresearch = $all_researchManager->getResearch($user['idAlleanza']);
    $costo = $this->calcolaRisorse($idRicerca,$research,$aresearch,$livello);
    return $resourcesManager->ottimizza($costo,$vill);
  }

  function proporziona($idRicerca,$livello,&$vill)
  {
    global $resourcesManager;
    global $loginManager;
    global $all_researchManager;

    $user = $loginManager->getUserdata($vill['idUser']);
    $research = $this->getResearchByUser($user['id']);
    $aresearch = $all_researchManager->getResearch($user['idAlleanza']);
    $costo = $this->calcolaRisorse($idRicerca,$research,$aresearch,$livello);
    return $resourcesManager->proporziona($costo,$vill);
  }
  // Verifica se ho superato il livello massimo
  function checkLivelloMassimo($idRicerca,$livello)
  {
    if (($this->dati[$idRicerca]['livMax'] == '') || ($this->dati[$idRicerca]['livMax'] >= $livello))
      return true;
    else
      return false;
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

  function accoda($idVill,$idRicerca,$time = 0)
  {
    global $db;
    global $loginManager;
    global $cron;

    $user = $loginManager->getUserdataByVill($idVill);

    // Verifico quante strutture ho gi� in coda
    $num = $db->query("SELECT COUNT(id) as num FROM ".CODARICERCHE." WHERE idUser = ".(int)$user['id'],true);
    if (!DEBUG_CODA)
    {
      $limCoda = LIMITE_CODA_RICERCHE;
      $user = $loginManager->user;
      $limCoda += PLUS_CODAR_NUM*$user['plus_codar'];

      if ($num['num'] >= $limCoda)
        return utf8_encode('Hai gi� '.$limCoda.' ricerche in coda, vai alla  sezione plus per aumentare la coda delle ricerche');
    }

    $sql = " INSERT INTO ".CODARICERCHE." SET idVillaggio = '".(int)$idVill."', idRicerca = '".(int)$idRicerca."' , idUser = '".(int)$user['id']."' ";
    $db->query($sql);

    // Non faccio io il check coda, altrimenti rischio casini con i cron quando il gioco va rapido
    // $this->checkCoda($user['id'],$time);
    if ($user['id'] == 0)
    {
      logga('Research: Accoda, idUser = 0 - idVill:'.$idVill);
      return;
    }
    // Lascio che sia il bot ad occuparsene
    $cron->add(time(),CRON_CODARICERCHE,$user['id']);
  }

  function deaccoda($idUser,$id)
  {
    global $db;
    global $loginManager;
    global $cron;

    $db->query("DELETE FROM ".CODARICERCHE." WHERE idUser = ".(int)$idUser." && id = ".(int)$id);

    // Non faccio io il check coda, altrimenti rischio casini con i cron quando il gioco va rapido
    // $this->checkCoda($idUser);

    if ($idUser == 0)
    {
      logga('Research: De-Accoda, idUser = 0');
      return;
    }
    // Lascio che sia il bot ad occuparsene
    $cron->add(time(),CRON_CODARICERCHE,$idUser);
  }

  function destroyRic($idUser)
  {
    foreach ((array)$this->ric[$idUser] as $id1 => $ric)
    {
      foreach ((array) $ric as $id2 => $val)
        unset($this->ric[$idUser][$id1][$id2]);
      unset($this->ric[$idUser][$id1]);
    }
    unset($this->ric[$idUser]);
  }

  function clear()
  {
    $this->ric = array();
  }
  
    // Annullo la ricerca attualmente in coda
  function annulla($idUser)
  {
    global $db;
    global $cron;
    
    $vill = $db->query("SELECT * FROM ".USERS." WHERE id = ".(int)$idUser,true);
    if ($vill['ric_id'] > 0)
    {
      // Annullo la ricerca
      $db->query("UPDATE ".USERS." SET ric_end = 0, ric_id = 0, ric_lastUpdate = 0,ric_time = 0 WHERE id = ".(int)$idUser);
      // Elinino il cron
      $db->query("DELETE FROM ".CRON." WHERE tipologia = ".(int)CRON_RICERCHE." && id_link = ".(int)$idUser);
      
      $this->checkCoda($idUser);
      // Dico al bot di occuparsi di aggiornare la coda ricerche
      //$cron->add(time(),CRON_CODARICERCHE,$idUser);
    }
  }

}

?>
