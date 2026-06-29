<?php
class Missione
{
  private static $status = array();
  public static function getStatus($idUser,$update = false)
  {
    global $db;
    global $loginManager;
    
    if ((self::$status[$idUser] == '') || ($update))
    {
      // Ottengo lo status attuale
      $status = $db->query('SELECT * FROM '.MISS_STATUS.' WHERE idUser = '.(int)$idUser,true);
      // Estraggo anche le info sui punti che ha
      $status['point'] = self::getUserPoint($idUser);
      $status['punti'] = $status['point']['point']+$status['point']['plus'];
      
      if ($status['unlock'] != '')
      {
        $unIds = explode(';',$status['unlock']);
        $unlock = array();
        foreach ((array)$unIds as $idL)
          $unlock[$idL] = $idL;
        $status['unlock'] = $unlock;
      }
      else
        $status['unlock'] = array();
      
      self::$status[$idUser] = $status;
    }
    return self::$status[$idUser];
  }
  
  public static function startMission($idUser,$idMissione)
  {
    global $db;
    
    // Verifico se posso far iniziare la missione, per farlo ottengo lo status attuale
    $status = self::getStatus($idUser,true);
    if (isSetID($status['idMissione']))
      return 'Una missione è già in corso, attendi che questa finisca per iniziarne un altra';
    
    // Estraggo i dettagli della missione
    $miss = $db->query('SELECT * FROM '.MISS_MISSIONE.' WHERE id = '.(int)$idMissione,true);
    // Verifico che non sia bloccata
    if (!isSetID($miss['id']))
      return 'La missione che cerchi non esiste';
    
    // Verifico che non sia una missione nascosta
    if ($miss['hidden'])
      return 'La missione che cerchi è stata disabilitata';
    
    // Se è da sbloccare mi assicuro che l'abbia sbloccata
    if ($miss['toUnlock'])
    {
      // Se è da sbloccare, verifico che sia stata sbloccata per questo account
      if ($status['unlock'] == array())
        return 'Non hai ancora sbloccato questa missione';

      if ($status['unlock'][$miss['id']] == '')
        return 'Non hai ancora sbloccato questa missione';
    }
    
    // Verifico se ho i punti per farlo e in caso li tolgo
    $ret = self::removePoint($idUser, $miss['punti']);
    if ($ret !== true)
      return $ret;
    
    // Ottengo il primo step della missione
    $step = $db->query('SELECT id FROM '.MISS_STEP.' WHERE idMissione = '.(int)$miss['id'].' ORDER BY num LIMIT 0,1',true);

    // Se è tutto ok, è ora di iniziare, verifico se lo status esiste, in caso lo creo
    if (!isSetID($status['id'])) $db->query('INSERT INTO '.MISS_STATUS.' SET idUser = '.(int)$idUser);
    
    // Aggiorno lo status attuale inserendo le nuove info
    $sql = 'UPDATE '.MISS_STATUS.' SET start = '.time().' , idMissione = '.(int)$idMissione.' ';
    $sql .= ', idStep = '.(int)$step['id'].', info = \'\' WHERE idUser = '.(int)$idUser;
    $db->query($sql);
    
    return true;
  }
  
  public static function getMission($idUser,$ids = '')
  {
    global $db;
    
    // Per sapere quali missioni può vedere questo utente mi serve avere il suo 'status'
    // per capire cosa ha sbloccato e quanti punti ha
    $status = self::getStatus($idUser);

    $missioni = array();
    if ($ids == '')
      $missioni = $db->getData('SELECT * FROM '.MISS_MISSIONE.' WHERE hidden = 0 && fromHome = 1');
    else
      $missioni = $db->getData('SELECT * FROM '.MISS_MISSIONE.' WHERE hidden = 0 && id IN ('.$ids.'))');
    
    foreach ((array)$missioni as $id => $miss)
    {
      // Di base è verde, quindi disponibile e tutto
      $miss['color'] = 'pgreen';
      // Se però non ho punti è blu
      if ($miss['punti'] > $status['punti'])  $miss['color'] = 'pblu';
      // Se è da sbloccare e non è sbloccata è rossa
      if (($miss['toUnlock']) && ($status['unlock'][$miss['id']] == '')) $miss['color'] = 'pred';
      $missioni[$id] = $miss;
    }
    return $missioni;
  }
 
  public static function getDetailMiss($idUser,$idMiss)
  {
    global $db;
    
    $status = self::getStatus($idUser);
    $miss = $db->query('SELECT * FROM '.MISS_MISSIONE.' WHERE id = '.(int)$idMiss,true);
    
    if (!isSetID($miss['id'])) return 'La missione non esiste';
    if ($miss['hidden']) return 'La missione è stata disabilitata';
    
    if ($miss['toUnlock'])
    {
      if ($status['unlock'][$miss['id']] != '')
        $miss['sbloccata'] = true;
      else
        $miss['sbloccata'] = false;
    }
    
    if ($miss['punti'] > $status['punti'])
      $miss['okPunti'] = false;
    else
      $miss['okPunti'] = true;
    return $miss;
  }
  
  
  public static function nextStep($idUser,$param)
  {
    global $db;
    
    // Verifico in che step sono
    $step = self::getStep($idUser);
    if ($step['remaning'] > 0)
      return 'Mancano ancora '.$step['remaning'].' secondi';
    
    // Se è conclusa dipende dal param ( ancora da fare )
    $next = '';
    // Se non diversamente specificato cerco lo step successivo a questo
    if ($next == '')
    {
      $nStep = $db->query('SELECT id FROM '.MISS_STEP.' WHERE idMissione = '.(int)$step['idMissione'].' && num > '.(int)$step['num'].' ORDER BY num LIMIT 0,1',true);
      $next = $nStep['id'];
    }

    // Verifico se esistono o meno nuovi step
    if ($next == '')
    {
      // Se non esistono la missione è terminata
      $db->query('UPDATE '.MISS_STATUS.' SET idMissione = 0, idStep = 0, start = 0, info = \'\' WHERE idUser = '.(int)$idUser);
      return true;
    }
    else
    {
      // In questo caso passo al prossimo step
      $db->query('UPDATE '.MISS_STATUS.' SET idStep = '.(int)$next.', start = '.time().', info = \'\' WHERE idUser = '.(int)$idUser);
      return true;
    }
  }
  
  public static function getStep($idUser)
  {
    global $db;
    // Estraggo lo step attuale, per farlo devo ottenere lo status
    $status = self::getStatus($idUser);
    // Se non ho nessuna missione è evidente che qui nn dovrei esserci..
    if (!isSetID($status['idStep']))
      return false;
    // Estraggo lo step
    $step = $db->query('SELECT * FROM '.MISS_STEP.' WHERE id = '.(int)$status['idStep'],true);
    
    // Verifico se ho finito di attendere
    $step['remaning'] = $status['start'] + $step['time'] - time();
    
    // Esplodo le info di questo step
    $step['info'] = json_decode($step['info'],true);
    
    // Ritorno lo step attuale
    return $step;
  }
  
  public static function removePoint($idUser,$point)
  {
    global $db;
    
    // Mi faccio dare i punti che ho ora
    $att = self::getUserPoint($idUser,true);
    $attPt = $att['point']+$att['plus'];
    // Se non ho i punti inutile proseguire
    if ($attPt < $point)
      return 'Ti mancano '.ceil($point-$attPt).' punti';
    
    // Dato che ho i punti posso procedere a decurtarli, per farlo però devo verificare quanti punti ho per i diamanti
    // e quanti ne ho 'veri'
    if ($att['point'] > $point)
    {
      // In questo caso mi bastano i miei, procediamo a levarli da qui
      $db->query('UPDATE '.USERS.' SET point_miss = point_miss - '.(int)$point.' WHERE id = '.(int)$idUser);
      return true;
    }
    else
    { 
      // Se non mi bastano levo tutti quelli che posso e gli altri li levo dai diamanti
      $extra = $point - $att['point'];
      $db->query('UPDATE '.USERS.' SET point_miss = 0, point_plus = point_plus - '.(int)$extra.' WHERE id = '.(int)$idUser);
      return true;        
    }
  }
  
  private static function getUserPoint($idUser,$save = false)
  {
    global $db;
    // Non posso usare loginManager, mi servono i punti 'sicuri' qui
    $ut = $db->query('SELECT point_miss,point_plus,point_lastUpd FROM '.USERS.' WHERE id = '.(int)$idUser,true);
    if ($ut['point_lastUpd'] == 0)
    {
      // Se non c'è un vecchio point_lastUpd salvo che parliamo di ora, così da ora inizia il conteggio
      $save = true;
      $ut['point_lastUpd'] = time();
    } 
    
    // Calcolo i punti finali
    $diff = time()-$ut['point_lastUpd'];
    $point = $ut['point_miss']+(($diff*MISS_POINT_PER_ORA)/3600.0);
    
    // Non posso superare 1 tot di punti
    if ($point > MISS_MAX_POINT) $point = MISS_MAX_POINT;
    
    // Se è passato troppo tempo per evitare che i numeri diventino troppo alti aggiorno
    if ($diff > 3600*24) $save = true;
    
    // Se devo salvare, aggiorno i dati
    if ($save)
      $db->query('UPDATE '.USERS.' SET point_miss = '.(int)$point.' , point_lastUpd = '.time().' WHERE id = '.(int)$idUser);
    
    $pt = array();
    $pt['point'] = (int)$point;
    $pt['plus'] = (int)$ut['point_plus'];
    return $pt;
  }
}
?>