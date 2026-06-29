<?
class Messaggi
{
	private $time;
	private static $osCode = null;

	// Aggiunge 1 report di attacco
	function sendAttReport($mess,$time = 0,$idReport = '',$lastTurn = true)
	{
		global $db;

		if ($time == 0)
			$this->time = time();
		else
			$this->time = $time;

		if ($idReport == '')
		{
			$sql = "INSERT INTO ".REPORT." SET ";
			$sql .= " testo = '".$mess['report']."' ";
			$sql .= " , legno = ".(int)$mess['legno']." ";
			$sql .= " , ferro = ".(int)$mess['ferro']." ";
			$sql .= " , argilla = ".(int)$mess['argilla']." ";
			$sql .= " , pietra = ".(int)$mess['pietra']." ";
			$sql .= " , capacity = ".(int)$mess['capacity']." ";
			$sql .= " , numAtt = ".(int)$mess['numAtt']." ";
			$sql .= " , mortiAtt = ".(int)$mess['mortiAtt']." ";
			$sql .= " , idAttaccante = ".(int)$mess['idAttaccante']." ";
			$sql .= " , idAttaccanti = '".implode(",",$mess['idAttaccanti'])."' ";
			$sql .= " , idDifensore = ".(int)$mess['idDifensore']." ";
			$sql .= " , idRinforzi = '".implode(",",$mess['idRinforzi'])."' ";
			$sql .= " , infoAtt = '".addslashes($mess['infoAtt'])."' ";
			$sql .= " , infoDif = '".addslashes($mess['infoDif'])."' ";
			$sql .= " , infoAll = '".addslashes($mess['infoAll'])."' ";
			$sql .= " , idVillDif = ".(int)$mess['idVillDif']." ";
			$sql .= " , idVillAtt = ".(int)$mess['idVillAtt']." ";
			$sql .= " , villAtt = '".addslashes($mess['villAtt'])."' ";
			$sql .= " , villDif = '".addslashes($mess['villDif'])."' ";
			$sql .= " , xAtt = ".(int)$mess['xAtt']." ";
			$sql .= " , yAtt = ".(int)$mess['yAtt']." ";
			$sql .= " , xDif = ".(int)$mess['xDif']." ";
			$sql .= " , yDif = ".(int)$mess['yDif']." ";
			$sql .= " , tipo = '".$mess['tipo']."' ";
			$sql .= " , titolo = '".addslashes($mess['titolo'])."' ";
			$sql .= " , time = '".$this->time."' ";
			if ($lastTurn)
				$sql .= " , end = 1 ";
			else
				$sql .= " , end = 0 ";

			$db->query($sql);
			$idReport = $db->lastInsId();
		}
		else
		{
			$sql = "UPDATE ".REPORT." SET ";
			$sql .= " testo = '".$mess['report']."' ";
			$sql .= " , legno = ".(int)$mess['legno']." ";
			$sql .= " , ferro = ".(int)$mess['ferro']." ";
			$sql .= " , argilla = ".(int)$mess['argilla']." ";
			$sql .= " , pietra = ".(int)$mess['pietra']." ";
			$sql .= " , capacity = ".(int)$mess['capacity']." ";
			$sql .= " , numAtt = ".(int)$mess['numAtt']." ";
			$sql .= " , mortiAtt = ".(int)$mess['mortiAtt']." ";
			$sql .= " , idAttaccante = ".(int)$mess['idAttaccante']." ";
			$sql .= " , idAttaccanti = '".implode(",",$mess['idAttaccanti'])."' ";
			$sql .= " , idDifensore = ".(int)$mess['idDifensore']." ";
			$sql .= " , idRinforzi = '".implode(",",$mess['idRinforzi'])."' ";
			$sql .= " , infoAtt = '".addslashes($mess['infoAtt'])."' ";
			$sql .= " , infoDif = '".addslashes($mess['infoDif'])."' ";
			$sql .= " , infoAll = '".addslashes($mess['infoAll'])."' ";
			$sql .= " , idVillDif = ".(int)$mess['idVillDif']." ";
			$sql .= " , idVillAtt = ".(int)$mess['idVillAtt']." ";
			$sql .= " , villAtt = '".addslashes($mess['villAtt'])."' ";
			$sql .= " , villDif = '".addslashes($mess['villDif'])."' ";
			$sql .= " , xAtt = ".(int)$mess['xAtt']." ";
			$sql .= " , yAtt = ".(int)$mess['yAtt']." ";
			$sql .= " , xDif = ".(int)$mess['xDif']." ";
			$sql .= " , yDif = ".(int)$mess['yDif']." ";
			$sql .= " , tipo = '".$mess['tipo']."' ";
			$sql .= " , titolo = '".addslashes($mess['titolo'])."' ";
			$sql .= " , time = '".$this->time."' ";
			if ($lastTurn)
				$sql .= " , end = 1 ";
			else
				$sql .= " , end = 0 ";
			$sql .= " WHERE id = ".(int)$idReport;
			$db->query($sql);
		}

		// Aggiungo il messaggio all'attaccante e al difensore
		$this->assignReport($idReport,$mess['idAttaccante'],$this->time);
		$this->assignReport($idReport,$mess['idDifensore'],$this->time);

		// Se ci sono rinforzi,lo mando anche a loro
		foreach ((array)$mess['idRinforzi'] as $idRinforzo)
			$this->assignReport($idReport,$idRinforzo,$this->time);
		foreach ((array)$mess['idAttaccanti'] as $idAttaccante)
			$this->assignReport($idReport,$idAttaccante,$this->time);

		return $idReport;
	}

	// Aggiunge 1 report di spionaggio
	function sendSpyReport($mess,$time = 0)
	{
		global $db;

		if ($time == 0)
			$this->time = time();
		else
			$this->time = $time;

		$sql = "INSERT INTO ".REPORT." SET ";
		$sql .= " testo = '' ";
		$sql .= " , idAttaccante = ".(int)$mess['idAttaccante']." ";
		$sql .= " , idDifensore = ".(int)$mess['idDifensore']." ";
		$sql .= " , infoAtt = '".addslashes($mess['infoAtt'])."' ";
		$sql .= " , infoDif = '".addslashes($mess['infoDif'])."' ";
		$sql .= " , idVillDif = ".(int)$mess['idVillDif']." ";
		$sql .= " , idVillAtt = ".(int)$mess['idVillAtt']." ";
		$sql .= " , villAtt = '".addslashes($mess['villAtt'])."' ";
		$sql .= " , villDif = '".addslashes($mess['villDif'])."' ";
		$sql .= " , xAtt = ".(int)$mess['xAtt']." ";
		$sql .= " , yAtt = ".(int)$mess['yAtt']." ";
		$sql .= " , xDif = ".(int)$mess['xDif']." ";
		$sql .= " , yDif = ".(int)$mess['yDif']." ";
		$sql .= " , tipo = '".MESS_REP_SPY."' ";
		$sql .= " , titolo = '".$mess['titolo']."' ";
		$sql .= " , time = '".$this->time."' ";

		$db->query($sql);
		$idReport = $db->lastInsId();

		// Aggiungo il messaggio all'attaccante e al difensore
		$this->assignReport($idReport,$mess['idAttaccante'],$this->time);
		if ($mess['infoDif'] != '')
			$this->assignReport($idReport,$mess['idDifensore'],$this->time);
	}

	// Aggiunge 1 messaggio
	function sendMessage($mess)
	{
		global $db;

		$time = time();
		$info = array();

		// Controllo che esista un receiver
		if ($mess['idReceiver'] == '')
		{
			$info['testo'] = "Nessun player trovato con questo nickname";
			return $info;
		}
		// Controllo che mittente e ricevente non siano gli stessi
		if ($mess['idSender'] == $mess['idReceiver'])
		{
			$info['testo'] = "Non puoi inviare un messaggio a te stesso.";
			return $info;
		}

		$reader = array();
		$reader[] = $mess['idSender'];
		$reader[] = $mess['idReceiver'];

		// Aggiungo 1 topic privato
		$sql = "INSERT INTO ".TOPIC." SET ";
		$sql .= " titolo = '".$mess['titolo']."' ";
		$sql .= " , lastMess = '".$time."' ";
		$sql .= " , idLastUser = ".(int)$mess['idReceiver']." ";
		$sql .= " , idCreatore = ".(int)$mess['idSender']." ";
		$sql .= " , idForum = 0 ";
		$sql .= " , canRead = '".implode(",",$reader)."' ";
		$sql .= " , numReply = 1 ";
		$db->query($sql);
		$idTopic = $db->lastInsId();

		// Aggiungo il messaggio
		$sql = "INSERT INTO ".MESSAGGI." SET ";
		$sql .= " idSender = '".$mess['idSender']."' ";
		$sql .= " , idTopic = '".$idTopic."' ";
		$sql .= " , time = '".$time."' ";
		$sql .= " , testo = '".$mess['mess']."' ";
		$db->query($sql);

		$topic = array();
		$topic['lastMess'] = $time;
		$topic['idLastUser'] = $mess['idReceiver'];
		$topic['idForum'] =  0;
		$topic['canRead'] = implode(",",$reader);
		$topic['id'] = $idTopic;
		$topic['caller'] = 'sendMessage';
		$this->notifyTopic($topic,$mess['idSender']);

		$info['testo'] = 'Messaggio Inviato';
		$info['idTopic'] = $idTopic;
		return $info;
	}

	// Aggiunge 1 messaggio
	function sendCircolare($mess)
	{
		global $db;

		$time = time();
		$info = array();

		// Verifico se il forum esiste e appartiene alla sua ally
		$sql = "SELECT ".FORUM.".id ";
		$sql .= " FROM ".FORUM." JOIN ".ALLEANZE." ON ".FORUM.".idAlleanza = ".ALLEANZE.".id ";
		$sql .= " JOIN ".USERS." ON ".ALLEANZE.".id = ".USERS.".idAlleanza ";
		$sql .= " WHERE ".FORUM.".id = ".(int)$mess['idForum']." && ".USERS.".id = ".(int)$mess['idSender'];
		$forum = $db->query($sql,true);
		if (($forum['id'] == '') || ($forum['id'] == 0))
		{
			$info['testo'] = utf8_encode('Il forum a cui stai inviando non � quello della tua alleanza o non esiste ');
			return $info;
		}

		// Aggiungo 1 topic privato
		$sql = "INSERT INTO ".TOPIC." SET ";
		$sql .= " titolo = '".$mess['titolo']."' ";
		$sql .= " , lastMess = '".$time."' ";
		$sql .= " , idLastUser = ".(int)$mess['idSender']." ";
		$sql .= " , idForum = ".(int)$mess['idForum']." ";
		$sql .= " , canRead = '' ";
		$sql .= " , numReply = 1 ";
		$db->query($sql);
		$idTopic = $db->lastInsId();

		// Aggiungo il messaggio
		$sql = "INSERT INTO ".MESSAGGI." SET ";
		$sql .= " idSender = '".$mess['idSender']."' ";
		$sql .= " , idTopic = '".$idTopic."' ";
		$sql .= " , time = '".$time."' ";
		$sql .= " , testo = '".$mess['mess']."' ";
		$db->query($sql);


		$topic = array();
		$topic['lastMess'] = $time;
		$topic['idLastUser'] = $mess['idSender'];
		$topic['idForum'] = $mess['idForum'];
		$topic['canRead'] = '';
		$topic['id'] = $idTopic;
		$topic['caller'] = 'sendCircolare';
		$this->notifyTopic($topic,$mess['idSender']);

		$info['testo'] = 'Messaggio Inviato';
		$info['idTopic'] = $idTopic;
		return $info;
	}

	function replyMessage($mess)
	{
		global $db;

		// Ottengo il topic
		$sql = "SELECT ".TOPIC.".* ";
		$sql .= " FROM ".TOPIC." JOIN ".NOTIFY." ON ".NOTIFY.".idTopic = ".TOPIC.".id ";
		$sql .= " WHERE ".TOPIC.".id = ".(int)$mess['idTopic']." && ".NOTIFY.".idUser = ".(int)$mess['idSender'];
		$topic = $db->query($sql,true);
		if (($topic['id'] == '') || ($topic['id'] == 0))
		{
			logga("Tentativo di reply a topic non esistente ".print_r($mess,true));
			return 'Reply a topic non resistente';
		}

		// Aggiungo 1 reply
		$replyTime = time();

		$sql = "INSERT INTO ".MESSAGGI." SET ";
		$sql .= " idSender = '".(int)$mess['idSender']."' ";
		$sql .= " , idTopic = '".$topic['id']."' ";
		$sql .= " , time = '".$replyTime."' ";
		$sql .= " , testo = '".$mess['mess']."' ";
		$db->query($sql);

		// Segnalo che c'� un nuovo reply
		$topic['lastMess'] = $replyTime;
		if ($topic['idForum'] > 0)
			$db->query("UPDATE ".TOPIC." SET lastMess = ".$replyTime.", numReply = numReply+1, idLastUser = ".(int)$mess['idSender']." WHERE id = ".(int)$topic['id']);
		else
			$db->query("UPDATE ".TOPIC." SET lastMess = ".$replyTime.", numReply = numReply+1 WHERE id = ".(int)$topic['id']);
		$topic['caller'] = 'reply';
		$this->notifyTopic($topic,$mess['idSender']);
	}

	function assignReport($idReport,$idUser,$time)
	{
		global $db;

		// Verifico se per caso lo ha gi� assegnato
		$notif = $db->query("SELECT * FROM ".NOTIFY." WHERE idReport = ".(int)$idReport." && idTopic = 0 && idUser = ".(int)$idUser." ",true);
		if ($notif['idReport'] == '')
		{
			$sql = "INSERT INTO ".NOTIFY." SET ";
			$sql .= " idReport = ".(int)$idReport." ";
			$sql .= " , idTopic = 0 ";
			$sql .= " , idUser = ".(int)$idUser;
			$sql .= " , lastRead = ".(int)($time-1)." ";
			$db->query($sql);

		}
		else
		{
			$sql = "UPDATE ".NOTIFY." SET lastRead = ".(int)($time-1)." ";
			$sql .= " WHERE idReport = ".(int)$idReport." && idTopic = 0 && idUser = ".(int)$idUser." ";
			$db->query($sql);
		}
		$this->updateCounter($idUser);
	}

	function assignTopic($idTopic,$idUser,$lastRead)
	{
		global $db;

		// Verifico se per caso lo ha gi� assegnato
		$notif = $db->query("SELECT * FROM ".NOTIFY." WHERE idTopic = ".(int)$idTopic." && idReport = 0 && idUser = ".(int)$idUser." ",true);
		if ($notif['lastRead'] == '')
		{
			$sql = "INSERT INTO ".NOTIFY." SET ";
			$sql .= " idTopic = ".(int)$idTopic." ";
			$sql .= " , idReport = 0 ";
			$sql .= " , idUser = ".(int)$idUser;
			$sql .= " , lastRead = ".(int)($lastRead-1)." ";
			$db->query($sql);
		}
		$this->updateCounter($idUser);
	}
	function notifyTopic($topic,$idSender = 0)
	{
		global $db;

		// Estraggo chi pu� leggere
		if (($topic['canRead'] != '') && ($topic['canRead'] != 'server'))
		{
			// E' un pm
			$reader = explode(",",$topic['canRead']);
			foreach ((array)$reader as $idUser)
				$this->assignTopic($topic['id'],$idUser,$topic['lastMess']);
		}
		elseif (($topic['idForum'] != '') && ($topic['idForum'] != 0))
		{
			// E' il topic di un forum
			// Estraggo chi pu� leggere in quel determianto forum
			$forum = $db->query("SELECT * FROM ".FORUM." WHERE id = ".(int)$topic['idForum'],true);
			if ($forum['idAlleanza'] == '')
				logga("Forum senza ally? ".print_r($forum,true));
			$users = $db->getData("SELECT id FROM ".USERS." WHERE idAlleanza = ".(int)$forum['idAlleanza']);
			foreach ((array)$users as $user)
				$this->assignTopic($topic['id'],$user['id'],$topic['lastMess']);
		}
		elseif ($topic['canRead'] == 'server')
		{
			ini_set("memory_limit","-1");
			set_time_limit(0);

			$users = $db->getData("SELECT id FROM ".USERS." ");
			foreach ((array)$users as $user)
			{
				$sql = "INSERT INTO ".NOTIFY." SET ";
				$sql .= " idTopic = ".(int)$topic['id']." ";
				$sql .= " , idReport = 0 ";
				$sql .= " , idUser = ".(int)$user['id']." ";
				$sql .= " , lastRead = ".(int)($topic['lastMess']-1)." ";
				$db->query($sql);
				$this->updateCounter($user['id']);
			}
		}
		else
			logga("Nessun forum, nessun lettore.. ma che topic e? ".print_r($topic,true));


		if ($idSender != 0)
			$this->setReadTopic($topic['id'],$idSender);
	}

	function sendSystemMessage($testo,$titolo,$idUser,$time = 0)
	{
		global $db;

		if ($time == 0)
			$this->time = time();
		else
			$this->time = $time;

		global $db;

		// Aggiungo 1 topic privato
		$sql = "INSERT INTO ".TOPIC." SET ";
		$sql .= " titolo = '".$titolo."' ";
		$sql .= " , lastMess = '".$this->time."' ";
		$sql .= " , canRead = '".$idUser."' ";
		$sql .= " , numReply = 1 ";
		$db->query($sql);
		$idTopic = $db->lastInsId();

		// Aggiungo il messaggio
		$sql = "INSERT INTO ".MESSAGGI." SET ";
		$sql .= " idSender = 0 ";
		$sql .= " , idTopic = '".$idTopic."' ";
		$sql .= " , time = '".$this->time."' ";
		$sql .= " , testo = '".addslashes($testo)."' ";
		$db->query($sql);

		$topic = array();
		$topic['lastMess'] = $this->time;
		$topic['idForum'] =  0;
		$topic['canRead'] = $idUser;
		$topic['id'] = $idTopic;
		$topic['caller'] = 'systemMessage';
		$this->notifyTopic($topic);
	}

	function sendServerMessage($testo,$titolo)
	{
		global $db;

		$this->time = time();

		// Aggiungo 1 topic privato
		$sql = "INSERT INTO ".TOPIC." SET ";
		$sql .= " titolo = '".$titolo."' ";
		$sql .= " , lastMess = '".$this->time."' ";
		$sql .= " , canRead = 'server' ";
		$sql .= " , numReply = 1 ";
		$db->query($sql);
		$idTopic = $db->lastInsId();

		// Aggiungo il messaggio
		$sql = "INSERT INTO ".MESSAGGI." SET ";
		$sql .= " idSender = 0 ";
		$sql .= " , idTopic = '".$idTopic."' ";
		$sql .= " , time = '".$this->time."' ";
		$sql .= " , testo = '".$testo."' ";
		$db->query($sql);

		$topic = array();
		$topic['lastMess'] = $this->time;
		$topic['idForum'] =  0;
		$topic['canRead'] = 'server';
		$topic['id'] = $idTopic;
		$topic['caller'] = 'serverMessage';
		$this->notifyTopic($topic);
	}

	// Imposta come letto 1 messaggio
	function setReadTopic($idTopic,$idUser)
	{
		global $db;
		$topic = $db->query("SELECT lastMess FROM ".TOPIC." WHERE id = ".(int)$idTopic,true);
		$db->query("UPDATE ".NOTIFY." SET lastRead = ".(int)$topic['lastMess']." WHERE idTopic = ".(int)$idTopic." && idUser = ".(int)$idUser);
		$this->updateCounter($idUser);
	}
	function setReadReport($idReport,$idUser)
	{
		global $db;
		$report = $db->query("SELECT time FROM ".REPORT." WHERE id = ".(int)$idReport,true);
		$db->query("UPDATE ".NOTIFY." SET lastRead = ".(int)$report['time']." WHERE idReport = ".(int)$idReport." && idUser = ".(int)$idUser);
		$this->updateCounter($idUser);
	}

	function setUndreadTopic($idTopic,$idUser)
	{
		global $db;
		$topic = $db->query("SELECT lastMess FROM ".TOPIC." WHERE id = ".(int)$idTopic,true);
		$db->query("UPDATE ".NOTIFY." SET lastRead = ".(int)($topic['lastMess']-1)." WHERE idTopic = ".(int)$idTopic." && idUser = ".(int)$idUser);
	}
	function setUndreadReport($idReport,$idUser)
	{
		global $db;
		$report = $db->query("SELECT time FROM ".REPORT." WHERE id = ".(int)$idReport,true);
		$db->query("UPDATE ".NOTIFY." SET lastRead = ".(int)($report['time']-1)." WHERE idReport = ".(int)$idReport." && idUser = ".(int)$idUser);
	}

	function deleteReport($idReport,$idUser)
	{
		global $db;

		$idReport = (int)$idReport;
		if ($idReport == 0)
			return;

		$db->query("DELETE FROM ".NOTIFY." WHERE idReport = ".(int)$idReport." && idUser = ".(int)$idUser);

		$this->updateCounter($idUser);
	}

	function getMessages($idUser,$pag = 1,$forum = 0)
	{
		global $db;

		$pag--;

		$sql = "SELECT ".TOPIC.".* , ".USERS.".id as idUser , ".USERS.".username as mittente, ".NOTIFY.".lastRead ";
		if ($forum == 0)
			$sql .= " , u2.username as creatore ";
		$sql .= " , ".TOPIC.".lastMess ";
		$sql .= " FROM ".TOPIC." JOIN ".NOTIFY." ON ".NOTIFY.".idTopic = ".TOPIC.".id ";
		$sql .= " LEFT JOIN ".USERS." ON ".TOPIC.".idLastUser = ".USERS.".id ";
		if ($forum == 0)
			$sql .= " LEFT JOIN ".USERS." as u2 ON ".TOPIC.".idCreatore = u2.id ";
		$sql .= " WHERE ".NOTIFY.".idUser = ".(int)$idUser;
		$sql .= " && ".TOPIC.".idForum = ".$forum;
		$sql .= " && ".NOTIFY.".idReport = 0 ";
		$sql .= " ORDER BY ".NOTIFY.".lastRead DESC ";
		$sql .= " LIMIT ".($pag*5).",20000 ";
		$topic = $db->getData($sql);
		foreach ($topic as $id => $mess)
		{
			// Estraggo l'ultimo mittente di per questo topic
			if ($mess['idUser'] == 0)
				$topic[$id]['mittente'] = '<i>Osilion</i>';
			if (($mess['idUser'] == $idUser) && ($mess['idForum'] == 0))
				$topic[$id]['mittente'] = $mess['creatore'];
			if (trim($mess['titolo']) == '')
				$topic[$id]['titolo'] = 'Senza Titolo';
			if ($mess['lastRead'] < $mess['lastMess'])
				$topic[$id]['new'] = true;
			$topic[$id]['testo'] = $this->encode($mess['testo']);
		}
		return $topic;
	}

	function getReports($idUser,$pag = 1,$tipo = 'R')
	{
		global $db;

		$pag--;

		$sql = " SELECT ".REPORT.".tipo , ".REPORT.".titolo , ".REPORT.".id, ".REPORT.".time as lastMess , ".REPORT.".id , ".NOTIFY.".lastRead ";
		$sql .= " FROM ".NOTIFY." JOIN ".REPORT." ON ".NOTIFY.".idReport = ".REPORT.".id ";
		$sql .= " WHERE ".NOTIFY.".idTopic = 0 && ".NOTIFY.".idUser = ".(int)$idUser;
		if ($tipo == 'R')
			$sql .= " && ".REPORT.".tipo != '".MESS_REP_SPY."'";
		else
			$sql .= " && ".REPORT.".tipo = '".MESS_REP_SPY."'";
		$sql .= " ORDER BY ".REPORT.".time DESC ";
		$sql .= " LIMIT ".($pag*5).",20000 ";
		$topic = $db->getData($sql);
		foreach ($topic as $id => $mess)
		{
			// Estraggo l'ultimo mittente di per questo topic
			if ($mess['tipo'] == MESS_REP_RAZ)
				$topic[$id]['mittente'] = 'Razzia';
			elseif ($mess['tipo'] == MESS_REP_SPY)
				$topic[$id]['mittente'] = 'Spionaggio';
			elseif ($mess['tipo'] == MESS_REP_ATT)
				$topic[$id]['mittente'] = 'Attacco';
			elseif ($mess['tipo'] == MESS_REP_DIS)
				$topic[$id]['mittente'] = 'Distruzione';
			elseif ($mess['tipo'] == MESS_REP_ASS)
				$topic[$id]['mittente'] = 'Assedio';
			else
				$topic[$id]['mittente'] = 'Sconosciuto';

 			if ($mess['lastRead'] < $mess['lastMess'])
				$topic[$id]['new'] = true;
		}
		return $topic;
	}

	function getMessage($idUser,$idTopic,$setRead = true,$utf8 = false)
	{
		global $db;

		$allRead = true;

		$sql = "SELECT ".MESSAGGI.".* , ".USERS.".username as mittente , ".NOTIFY.".lastRead , ".TOPIC.".idForum ";
		$sql .= " FROM ".MESSAGGI." LEFT JOIN ".USERS." ON ".MESSAGGI.".idSender = ".USERS.".id ";
		$sql .= " JOIN ".TOPIC." ON ".MESSAGGI.".idTopic = ".TOPIC.".id ";
		$sql .= " JOIN ".NOTIFY." ON ".NOTIFY.".idTopic = ".TOPIC.".id ";
		$sql .= " WHERE ".NOTIFY.".idUser = ".(int)$idUser." && ".NOTIFY.".idTopic = ".(int)$idTopic;
		$sql .= " ORDER BY ".MESSAGGI.".time DESC ";
		$messaggi = $db->getData($sql);

		foreach ($messaggi as $id => $mess)
		{
			if ($mess['idSender'] == 0)
				$messaggi[$id]['mittente'] = '<i>Osilion</i>';
			if ($mess['time'] > $mess['lastRead'])
			{
				$messaggi[$id]['new'] = true;
				$allRead = false;
			}
			$messaggi[$id]['testo'] = $this->encode($mess['testo'],$utf8);
		}

		if ((!$allRead) && ($setRead))
			$this->setReadTopic($idTopic,$idUser);

		return $messaggi;
	}
	function getReport($idUser,$idReport,$setRead = false,$stamp = false,$utf8 = false)
	{
		global $db;
		global $loginManager;

		$read = true;

		$sql = "SELECT ".REPORT.".* ";
		$sql .= " , attUser.username as attaccante, attUser.idAlleanza as allyAttaccante ";
		$sql .= " , difUser.username as difensore, difUser.idAlleanza as allyDifensore ";
		$sql .= " , villDif.idAlleanza as allyVillDifensore ";
		$sql .= " FROM ".REPORT." LEFT JOIN ".USERS." as attUser ON attUser.id = ".REPORT.".idAttaccante ";
		$sql .= " LEFT JOIN ".USERS." as difUser ON difUser.id = ".REPORT.".idDifensore ";
		$sql .= " LEFT JOIN ".VILLAGE." as villDif ON villDif.id = ".REPORT.".idVillDif ";
		$sql .= " WHERE ".REPORT.".id = ".(int)$idReport;

		$mess = $db->query($sql,true);

		if ($mess['id'] == '')
			return array();

		if ($mess['time'] > $mess['lastRead'])
			$read = false;

		// Verifico se ho i permessi per leggere questo report
		$canRead = false;
		$attaccante = false;
		$mess['ritira'] = false;

		if ($mess['idAttaccante'] == $idUser)
		{
			$canRead = true;
			$attaccante = true;
			$mess['ritira'] = true;
		}
		if ($mess['idDifensore'] == $idUser)
			$canRead = true;

		if (!$canRead)
		{
			// Non posso ancora leggere, vediamo se sono un rinforzo
			$idRinforzi = explode(",",$mess['idRinforzi']);
			foreach ((array)$idRinforzi as $idRinf)
				if ($idRinf == $idUser)
					$canRead = true;

			// Non posso ancora leggere, vediamo se sono un attaccante
			$idAttaccanti = explode(",",$mess['idAttaccanti']);
			foreach ((array)$idAttaccanti as $idAtt)
				if ($idAtt == $idUser)
				{
					$attaccante = true;
					$canRead = true;
				}

		}
		if (!$canRead)
		{
			// Azz.. ne attaccante, ne difensore, ne rinforzo.. che sia un alleato?
			$user = $loginManager->getUserdata($idUser);
			if ($user['idAlleanza'] == $mess['allyAttaccante'])
			{
				$attaccante = true;
				$canRead = true;
			}
			if ($user['idAlleanza'] == $mess['allyDifensore'])
				$canRead = true;
			if (($user['idAlleanza'] == 	$mess['allyVillDifensore']) && ($user['idAlleanza'] > 0))
				$canRead = true;
		}
		if (!$canRead)
		{
			// Sar� mica 1 admin sborone?
			$user = $loginManager->getUserdata($idUser);
			if ($user['admin'] == 1)
			{
				$attaccante = true;
				$canRead = true;
			}
		}
		if (!$canRead)
			return '';

		if ((!$read) && ($setRead))
			$this->setReadReport($idReport,$idUser);

		if ($attaccante)
			$mess['info'] = $mess['infoAtt'];
		else
			$mess['info'] = $mess['infoDif'];

		if ($mess['tipo'] == MESS_REP_SPY)
			return $this->encode($mess['info'],$utf8);

		return $this->elaboraSimplyReport($mess,'',$stamp,$attaccante,$utf8);
	}



	function comprimiReport($difese,$attacco,$difFisse,$oldDif,$oldAtt,$oldDifFisse,$info = '')
	{
		$report = "";

		// Attacco
		foreach ((array)$attacco as $att)
			$report .= $this->comprimiTroop($att['troop']).REPORT_RINFO_DIVIDER;
		$report .= REPORT_DIVIDER;
		// Difese
		foreach ((array)$difese as $dif)
			$report .= $this->comprimiTroop($dif['troop']).REPORT_RINFO_DIVIDER;
		$report .= REPORT_DIVIDER;
		// Difese Fisse
		$report .= $this->comprimiDifese($difFisse).REPORT_DIVIDER;
		// Info Turno
		$report .= mysql_escape_string($info);

		// Inserisco i dati prima dello scontro
		$report .= REPORT_OLD_DIVIDER;

		// Attacco
		foreach ((array)$oldAtt as $att)
			$report .= $this->comprimiTroop($att['troop']).REPORT_RINFO_DIVIDER;
		$report .= REPORT_DIVIDER;
		// Difese
		foreach ((array)$oldDif as $dif)
			$report .= $this->comprimiTroop($dif['troop']).REPORT_RINFO_DIVIDER;
		$report .= REPORT_DIVIDER;
		// Difese Fisse
		$report .= $this->comprimiDifese($oldDifFisse).REPORT_DIVIDER;

		return $report;
	}

	function addReportInfo($report,$info)
	{
		// Spezzo il report
		$turni = explode(REPORT_TURN,$report);
		$last =	array_pop($turni);
		$prePost = explode(REPORT_OLD_DIVIDER,$last);
		$schiera = explode(REPORT_DIVIDER,$prePost[0]);

		// Modifico le info
		$schiera[3] .= mysql_escape_string($info);

		// Ricompongo tutto al contrario
		$prePost[0] = implode(REPORT_DIVIDER,$schiera);
		$turni[] = implode(REPORT_OLD_DIVIDER,$prePost);
		return implode(REPORT_TURN,$turni);
	}

	private function comprimiDifese($difese)
	{
		$report = '';
		foreach ((array)$difese as $id => $difesa)
			if ($difesa['livello'] > 0)
				$report .= $id.TROOP_IDSEP.$difesa['livello'].TROOP_IDSEP.$difesa['status'].TROOP_DIVIDER;
		return $report;
	}
	private function comprimiTroop($troop)
	{
		$report = '';
		if (($troop != '') && (sizeof($troop) > 0))
			foreach ($troop as $id => $quantita)
				if (($id != '') && ($quantita > 0))
				{
					// Arrotondo
					$morti = ($quantita*10)%10;
					$quantita = floor($quantita);
					if ($morti >= 8)
						$quantita += 1;

					$report .= $id.TROOP_IDSEP.$quantita.TROOP_DIVIDER;
				}
		return $report;
	}
	function elaboraSimplyReport($mess,$datiSimulatore = '',$stamp = false,$attaccante = false,$utf8 = false)
	{
		global $smarty;
		global $casermaManager;
		
		$rSmarty = new Smarty();
		$rSmarty->template_dir = $smarty->template_dir;
		$rSmarty->compile_dir = $smarty->compile_dir;
		$rSmarty->config_dir = $smarty->config_dir;
		$rSmarty->cache_dir = $smarty->cache_dir;
		$rSmarty->template_dir = $smarty->template_dir;
		$rSmarty->left_delimiter = $smarty->left_delimiter;
		$rSmarty->right_delimiter = $smarty->right_delimiter;

		$turni = explode(REPORT_TURN,$mess['testo']);

		$info = '';
		$json = array();

		$count = 0;
		// Ciclo per tutti i turni
		foreach ($turni as $turno)
		{
			// Divido i dati prima dello scontro, con quelli dopo lo scontro
			$tempi = array();
			$tempi = explode(REPORT_OLD_DIVIDER,$turno);

			// Elaboro il risultato del report
			// **

			// Divido attaccante,difensore,rinforzi,informazioni
			$schieramento = array();
			$schieramento = explode(REPORT_DIVIDER,$tempi[0]);

			if ($schieramento[0] != '')
			{
				$attaccanti = array();
				$att = explode(REPORT_RINFO_DIVIDER,$schieramento[0]);
				foreach ((array)$att as $attacco)
					if ($attacco != '') $attaccanti[] = $this->esplodiTroop($attacco,false);
				$json[$count]['eAtt'] = $attaccanti;
			}

			if ($schieramento[1] != '')
			{
				$difensori = array();
				$att = explode(REPORT_RINFO_DIVIDER,$schieramento[1]);
				foreach ((array)$att as $difesa)
					if ($difesa != '')	$difensori[] = $this->esplodiTroop($difesa,false);
				$json[$count]['eDif'] = $difensori;
			}

			$json[$count]['eFis']['troop'] = $this->esplodiDifese($schieramento[2],false);
			$json[$count]['info'] = $this->encode($schieramento[3],$utf8);
		

			// Elaboro le truppe precedenti
			// **
			// Divido attaccante,difensore,rinforzi
			$schieramento = array();
			$schieramento = explode(REPORT_DIVIDER,$tempi[1]);

			if ($schieramento[0] != '')
			{
				$attaccanti = array();
				$att = explode(REPORT_RINFO_DIVIDER,$schieramento[0]);
				foreach ((array)$att as $attacco)
					if ($attacco != '')	$attaccanti[] = $this->esplodiTroop($attacco,false);

				$json[$count]['iAtt'] = $attaccanti;
			}

			if ($schieramento[1] != '')
			{
				$difensori = array();
				$att = explode(REPORT_RINFO_DIVIDER,$schieramento[1]);
				foreach ((array)$att as $difesa)
					if ($difesa != '') $difensori[] = $this->esplodiTroop($difesa,false);

				$json[$count]['iDif'] = $difensori;
			}

			$json[$count]['iFis']['troop'] = $this->esplodiDifese($schieramento[2],false);

			$count++;
		}

		$totRazzia = ($mess['argilla']+$mess['ferro']+$mess['pietra']+$mess['legno']);
		if ($totRazzia > 0)
		{
			$mess['info'] .= "[razia]Sono state rubate [Argilla]".prettyNumber($mess['argilla'])." [Pietra]".prettyNumber($mess['pietra'])." ";
			$mess['info'] .= " [Ferro]".prettyNumber($mess['ferro'])." [Legno]".prettyNumber($mess['legno']);
			$mess['info'] .= " \n Su un massimo di: ".prettyNumber($mess['capacity'])." ( [b]".(round(($totRazzia/$mess['capacity']),2)*100)."%[/b] del raziabile )[/razia]";
		}

		// Elaboro il report
		$report = array();
		$report['att'] = array();
		$report['att']['in'] = array();
		$report['att']['mor'] = array();
		$report['dif'] = array();
		$report['dif']['in'] = array();
		$report['dif']['mor'] = array();
		$report['fis']['in'] = array();
		$report['fis']['mor'] = array();
		$report['info'] = $this->encode($mess['infoAll'],$utf8).$this->encode($mess['info'],$utf8);

		$json[$count-1]['info'] .= $report['info'];

		
		$idTruppe = array(1,2,3,4,5,6,7,8,9,10,11,12,15,16,17);
		$jsonEl = array();
		
		foreach ((array)$json as $num => $turno)
		{
			$jsonEl[$num]['iAtt'] = $this->unify($turno['iAtt']);
			$jsonEl[$num]['eAtt'] = $this->unify($turno['eAtt']);			
			$jsonEl[$num]['iDif'] = $this->unify($turno['iDif']);
			$jsonEl[$num]['eDif'] = $this->unify($turno['eDif']);
		}
		
		foreach ((array)$jsonEl as $num => $turno)
		{
			$oldTurno = $jsonEl[$num-1];
			foreach ($idTruppe as $idTr)
			{
				$report['att']['mor'][$idTr] += $turno['iAtt'][$idTr]-$turno['eAtt'][$idTr];
				$report['dif']['mor'][$idTr] += $turno['iDif'][$idTr]-$turno['eDif'][$idTr];
				if ($num <= 0)
				{
					$report['att']['in'][$idTr] = $turno['iAtt'][$idTr];
					$report['dif']['in'][$idTr] = $turno['iDif'][$idTr];
				}
				else
				{
					// Calcolo i rinforzi
					$rinfoAtt = $turno['iAtt'][$idTr]-$oldTurno['eAtt'][$idTr];
					$rinfoDif = $turno['iDif'][$idTr]-$oldTurno['eDif'][$idTr];

					if (abs($rinfoAtt) <= 1)
					{
						$report['att']['mor'][$idTr] -= $rinfoAtt;
						$rinfoAtt = 0;
					}
					if (abs($rinfoDif) <= 1)
					{
						$rinfoDif = 0;
						$report['dif']['mor'][$idTr] -= $rinfoDif;
					}

					if ($rinfoAtt > 0)
						$report['att']['rin'][$idTr] += $rinfoAtt;
					if ($rinfoDif > 0)
						$report['dif']['rin'][$idTr] += $rinfoDif;
				}
			}
		}
	
		$num = sizeof($json)-1;
		$report['fis']['in'][8] = $json[0]['iFis']['troop'][8];
		$report['fis']['mor'][8] = $this->calcolaDiffTorri($json[0]['iFis']['troop'][8],$json[$num]['eFis']['troop'][8]);
		$report['fis']['rin'][8] = $this->calcolaDiffTorri($json[0]['iFis']['troop'][8],$json[$num]['eFis']['troop'][8],true);
			
		$this->fix0($report['att']['in']);
		$this->fix0($report['att']['mor']);
		$this->fix0($report['att']['rin'],true);
		$this->fix0($report['dif']['in']);
		$this->fix0($report['dif']['mor']);
		$this->fix0($report['dif']['rin'],true);

		if ($_GET['debug'] == '1')
		{
			printr($report,'report');
			printr($json,'json');
			exit;
		}
		// Se sono l'attaccante, pu� capitare che non debba vedere le difese se sto solo facendo fake
		$tooBig = false;
		if ($attaccante)
		{
			// Verifico quante truppe ha il difensore e quante l'attaccante
			$totDifese = 0;
			foreach ((array)$report['dif']['in'] as $num)
				$totDifese += $num;
			foreach ((array)$report['dif']['rin'] as $num)
				$totDifese += $num;

			$totAtt = 0;
			foreach ((array)$report['att']['in'] as $num)
				$totAtt += $num;
			foreach ((array)$report['att']['rin'] as $num)
				$totAtt += $num;

			if (($totDifese > 0) && ($totAtt < $totDifese) && ($totAtt/$totDifese < 0.1))
			{
				$report['dif']['in'] = array();
				$report['dif']['mor'] = array();
				$report['dif']['rin'] = array();
				$report['fis']['in'] = array();
				$report['fis']['mor'] = array();
				$report['fis']['rin'] = array();
				$tooBig = true;
				$report['info'] .= $this->encode(utf8_encode('[info]Le voci parlano di un esercito difensivo molto pi� grande di quello attaccante, ma per quanto riguarda la quantit� esatta sono confuse e discordanti[/info]'));
			}
		}
		
		// Elaboro tutti i dati del report
		$mess['att'] = $this->elaboraPlayer($mess['idAttaccante'],$mess['idVillAtt']);
		$mess['dif'] = $this->elaboraPlayer($mess['idDifensore'],$mess['idVillDif']);


		if ($stamp)
		{
			$info = array();
			$info['mess'] = $mess;
			$info['rep'] = $report;
			return $info;
		}
		else
		{
			$info = array();
			$rSmarty->assign("mess",$mess);
			$rSmarty->assign("rep",$report);
			if ($datiSimulatore != '')
				$rSmarty->assign("sim",$datiSimulatore);
			$html = $rSmarty->fetch("rep.tpl");
			if (!$tooBig) $info['json'] = $json;
			else	$info['json'] = '';
			$info['html'] = $html;
			return $info;
		}
	}

	private function fix0(&$troop,$setPlus = false)
	{
		foreach ((array)$troop as $id => $val)
			if ($val == 0)
				$troop[$id] = '';
			elseif (($setPlus) && ($val > 0))
				$troop[$id] = '+'.$val;
	}
	
	function elaboraPlayer($idUser,$idVill)
	{
		global $db;
		global $loginManager;
		
		$dati = array();
		$dati['ut'] = $loginManager->getUserdata($idUser);
		$dati['vill'] = $loginManager->getVillInfoByID($idVill);
		if ($dati['ut']['idAlleanza'] > 0)
		{
			$all = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$dati['ut']['idAlleanza'],true);
			$dati['all'] = $all;	
		}
		else
		{
			$dati['all'] = array();
			$dati['all']['nome'] = 'Nessuna';
			$dati['all']['id'] = 0;
		}
		return $dati;
	}
	
	private function unify($info)
	{
		$res = array();
		foreach ((array)$info as $player)
			foreach ((array)$player['troop'] as $idTr => $num)
				$res[$idTr] += $num['num'];
		return $res;
	}

	private function esplodiTroop($schieramento,$dettagliato = true)
	{
		global $casermaManager;

		if ($schieramento != '')
		{
			$troop = array();
			$numTruppe = 0;
			$truppa = array();
			$truppa = explode(TROOP_DIVIDER, $schieramento);
			foreach($truppa as $truppe)
			{
				$dettagli = explode(TROOP_IDSEP,$truppe);
				if ($dettagli[0] != '')
				{
					if ($dettagliato)
						$troop['troop'][$dettagli[0]] = $casermaManager->dati[$dettagli[0]];
					$troop['troop'][$dettagli[0]]['num'] = $dettagli[1];
					$numTruppe++;
				}
			}
			if ($dettagliato)
				$troop['num'] = $numTruppe;
			return $troop;
		}
		else
			return array();

	}
	private function esplodiDifese($schieramento,$dettagliato = true)
	{
		if ($schieramento != '')
		{
			$troop = array();
			$numTruppe = 0;
			$truppa = array();
			$truppa = explode(TROOP_DIVIDER, $schieramento);
			foreach($truppa as $truppe)
			{
				$dettagli = explode(TROOP_IDSEP,$truppe);
				if ($dettagli[0] != '')
				{
					$troop[$dettagli[0]]['num'] = $dettagli[1];
					$troop[$dettagli[0]]['status'] = $dettagli[2];
				}
			}
			return $troop;
		}
		else
			return array();
	}
	private function calcolaDiffTorri($in,$fin,$rinfo = false)
	{
		// Livello 10, 100% -> 10,100
		// Livello 10, 20% -> 9,2
		// Livello 9, 80% -> 8,8
		// Livello 10, 20% -> Livello 9,80% = 9,2 - 8,8 -> 0.4
		$inN = $in['num'] - (100-$in['status'])/100;
		$finN = $fin['num'] - (100-$fin['status'])/100;
		if ($inN < 0) $inN = 0;
		if ($finN < 0) $finN = 0;

		$out = 0;
		if ($rinfo)
			$out = $finN-$inN;
		else
			$out = $inN-$finN;

		if ($out > 0)
		{
			$stat = array();
			$stat['num'] = (int)$out;
			$stat['status'] = ($stat['num']-$out)*100;
			return $stat;
		}
		else	return '';
	}
  
  public function encode($text)
  {
    return Mess::encode($text);
  }
  
	
}

class Round
{
  private $trappole = array();
  private $cata = array();
  private $torri = array();
  private $impRaid = null;
  private $att = array();
  private $dif = array();
  private $mura = array();
    
  public function trap_morti($idAtt,$idTroop,$morti)
  {
    if (sizeof($morti) > 0)
      $this->trappole['morti'][$idAtt][$idTroop] = $morti;
  }
  
  public function trap_danno($fromLiv,$fromPerc,$toLiv,$toPerc)
  {
    $this->trappole['danno']['from'] = $this->status($fromLiv,$fromPerc);
    $this->trappole['danno']['to'] = $this->status($toLiv,$toPerc);
  }
  
  public function cata_colpi_begin($numColpi)
  {
    $this->cata['colpi']['from'] = $numColpi;
  }

  public function cata_colpi_end($numColpi)
  {
    $this->cata['colpi']['to'] = $numColpi;
  }
    
  public function cata_danni($danni)
  {
    $this->cata['danni'] = $danni;
  }
  
  public function cata_no_shoot()
  {
    $this->cata['noShoot'] = true;
  }
  
  public function imp_raid($val)
  {
    $this->impRaid = $val;
  }
  
  public function torri_pre($liv,$perc)
  {
    $this->torri['danno']['from'] = $this->status($liv,$perc);  
  }
  
  public function torri_post($liv,$perc)
  {
    $this->torri['danno']['to'] = $this->status($liv,$perc);
  }

  public function mura_pre($liv,$perc)
  {
    $this->mura['from'] = $this->status($liv,$perc);    
  }
    
  public function mura_post($liv,$perc)
  {
    $this->mura['to'] = $this->status($liv,$perc);  
  }
  
  public function torri_shot($idAtt,$idTroop,$morti)
  {
    if ($this->torri[$idAtt][$idTroop] = '')
      $this->torri[$idAtt][$idTroop] = $morti;
    else
      $this->torri[$idAtt][$idTroop] += $morti;
  }
  
  public function att_torri($idAtt,$idTroop,$danno,$fromLiv,$fromPerc,$toLiv,$toPerc)
  {
    $this->att[$idAtt][$idTroop]['torri']['danno'] = $danno; 
    $this->att[$idAtt][$idTroop]['torri']['from'] = $this->status($fromLiv, $fromPerc);
    $this->att[$idAtt][$idTroop]['torri']['to'] = $this->status($toLiv, $toPerc);
  }
  
  public function att_pre($idUser,$troop)
  {
    foreach ((array)$troop as $idTroop => $num)
      $this->att[$idUser][$idTroop]['pre'] = $num;
  }
  
  public function att_post($idUser,$troop)
  {
    foreach ((array)$troop as $idTroop => $num)
      $this->att[$idUser][$idTroop]['post'] = $num;
  }
  
  public function att_kill($idAtt,$idTroopAtt,$idDif,$idTroopDif,$kill)
  {
    $this->att[$idAtt][$idTroopAtt]['kill'][$idDif][$idTroopDif] = $kill;
  }
  
  public function att_guaritori($idAtt,$idTroop,$num)
  {
    $this->att[$idAtt][$idTroop]['guaritori'] = $num;
  }
  
  public function dif_pre($idUser,$troop)
  {
    foreach ((array)$troop as $idTroop => $num)
      $this->dif[$idUser][$idTroop]['pre'] = $num;
  }

  public function dif_post($idUser,$troop)
  {
    foreach ((array)$troop as $idTroop => $num)
      $this->dif[$idUser][$idTroop]['post'] = $num;
  }
  
  public function dif_kill($idDif,$idTroopDif,$idAtt,$idTroopAtt,$kill)
  {
    $this->dif[$idDif][$idTroopDif]['kill'][$idAtt][$idTroopAtt] = $kill;
  }
  
  public function dif_guaritori($idDif,$idTroop,$num)
  {
    $this->att[$idDif][$idTroop]['guaritori'] = $num;
  }
  
  public function compile()
  {
    $ret = array();
    $ret['trappole'] =  $this->trappole;
    $ret['cata'] = $this->cata;
    $ret['torri'] = $this->torri;
    $ret['impRaid'] = $this->impRaid;
    $ret['att'] = $this->att;
    $ret['dif'] = $this->dif;
    $ret['mura'] = $this->mura;
    return $ret;
  }
  
  public function decompile($info)
  {
    $this->trappole = $info['trappole'];
    $this->cata = $Info['cata'];
    $this->torri = $info['torri'];
    $this->impRaid = $info['impRaid'];
    $this->att = $info['att'];
    $this->dif = $info['dif'];
    $this->Mura = $info['mura'];
  }
  
  private function status($liv,$perc)
  {
    $liv = (int)$liv;
    if ($liv < 0) $liv = 0;
    $perc = (int)$perc;
    if ($perc < 0) $perc = 0;
    $stat = array();
    $stat['liv'] = $liv;
    $stat['perc'] = $perc;
    return $stat;    
  }
  
  public function getIdAtt($idPres)
  {
    foreach ((array)$this->att as $idUser => $val)
      $idPres[$idUser] = $idUser;
    return $idPres;
  }
  
  public function getIdDif($idPres)
  {
    foreach ((array)$this->dif as $idUser => $val)
      $idPres[$idUser] = $idUser;
    return $idPres;
  }
}

class ShowReport
{
  private $idAlleanza = null;
  private $time = null;
  private $idAtt = array();
  private $idDif = array();
  private $idMaker = null;
  private $target = array();
  private $round = array();
  private $encoded = null;
  private $mission = null;
  private $ended = true;
  private $info = null;
  function __construct($rep) 
  {
     // Estraggo le info dal report
     $this->target['x'] = $rep['d_x'];
     $this->target['y'] = $rep['d_y'];
     $this->idAtt = explode('|',$rep['idAtt']);
     $this->idDif = explode('|',$rep['idDif']);
     $this->time = $rep['time'];
     $this->idAlleanza = $rep['idAlleanza'];
     $expl = json_decode($rep['testo'],true);
     $this->info = $expl['info'];
     $this->round = $expl['round'];
     $this->idMaker = $rep['idMaker'];
     if (!$expl['last']) $this->ended = false;
  }
  
  public function getInfo()
  {
    global $loginManager;
    global $db;
    // Estrapolo le info basilari
    $info = array();
    
    // Ottengo le info sul villaggio attaccato
    $vill = $loginManager->getVillInfo($this->target['x'], $this->target['y']);
    $info['vill'] = $vill;
    
    // Ottengo le info base sugli attaccanti
    $info['att'] = $this->sum_getInfo('att');
    $info['dif'] = $this->sum_getInfo('dif');
    $info['att']['player'] = $this->play_getInfo($this->idAtt,$this->idMaker);
    $info['dif']['player'] = $this->play_getInfo($this->idDif,$vill['idUser']);

    // Ottengo l'ally dell'attaccante e quella del difensore
    $att = $loginManager->getUserdata($this->idMaker);
    $info['att']['ally'] = $this->getAlly($att);
    
    $dif = $loginManager->getUserdata($vill['idUser']);
    $info['dif']['ally'] = $this->getAlly($dif);
    
    // Segno che missione era
    $info['missione'] = $this->mission;
    
    // Segno se è finito o meno il round
    $info['end'] = $this->ended;

    return $info;
  }

  public function getDetail()
  {
    global $loginManager;
    
    $info = array();
    
    // Estraggo le info sul villaggio attaccato
    $vill = $loginManager->getVillInfo($this->target['x'], $this->target['y']);

    // Passo tutti i round così come sono
    $info['round'] = $this->round;
    // Estraggo gli utenti dagli id, in questo modo il js può mostrare
    // le info di tutti gli utenti
    $info['patt'] = $this->play_getInfo($this->idAtt,$this->idMaker);
    $info['pdif'] = $this->play_getInfo($this->idDif,$vill['idUser']);
    
    // Segno che missione era
    $info['missione'] = $this->mission;
    
    // Segno se è finito o meno il round
    $info['end'] = $this->ended;
    
    return $info;
  }
  
  private function getAlly($user)
  {
    global $db;
    if (!isSetID($user['idAlleanza']))
      return 'No Ally';

    $ally = $db->query('SELECT nome FROM '.ALLEANZE.' WHERE id = '.(int)$user['idAlleanza'],true);
    return $ally['nome'];
  }

  private function play_getInfo($play,$maker)
  {
    global $loginManager;
    
    $ret = array();
    foreach ((array)$play as $idUser)
    {
      $user = $loginManager->getUserdata($idUser);
      $play = array();
      $play['username'] = $user['username'];
      $play['avatar'] = $user['avatar'];
      $play['avatar_v'] = $user['avatar_v'];
      if (isSetID($maker) && $maker == $idUser)
        $play['maker'] = true;
      $ret[$idUser] = $play;
    }
    return $ret;
  }
  private function sum_getInfo($type = 'att')
  {
    $ret = array();
    $ret['vivi'] = 0;
    $ret['morti'] = 0;
    $ret['rinfo'] = 0;
    $ret['out'] = 0;
    
    $old = array();
    foreach ((array)$this->round as $round)
    {
      foreach ($round[$type] as $idUser => $att)
      {
        $sum = $this->sum_truppe($att);
        $ret['morti'] += $sum['morti'];
        if ($old[$idUser] == '')
          $ret['vivi'] += $sum['vivi'];
        else
        {
          // Verifico se ci sono stati rinforzi
          $rin = $sum['vivi']-$old[$idUser];
          if ($rin > 0)
            $ret['rinfo'] += $rin;
          else
            $ret['out'] -= $rin;
        }
        $old[$idUser] = $sum['post'];
      }
    }
    return $ret;
  }
  
  private function dif_getInfo()
  {
    global $loginManager;
    $ret = array();
    foreach ((array)$this->idDif as $idUser)
    {
      $user = $loginManager->getUserdata($idUser);
      $ret[$idUser] = array();
      $ret[$idUser]['username'] = $user['username'];
      $ret[$idUser]['maxTruppe'] = 0;
      $ret[$idUser]['morti'] = 0;
    }
      
    foreach ((array)$this->round as $round)
    {
      foreach ($round['dif'] as $idUser => $dif)
      {
        $max = $this->sum_preTruppe($dif);
        if ($max > $ret[$idUser]['maxTruppe'])
          $ret[$idUser]['maxTruppe'] = $max;
        $ret[$idUser]['morti'] = $this->sum_morti($dif);
      }
    }
    return $ret;
  }

  private function sum_preTruppe($troop)
  {
    $count = 0;
    foreach ($troop as $tro)
      $count += $tro['pre'];
    return $count;
  }
  
  private function sum_truppe($troop)
  {
    $ret = array();
    $ret['vivi'] = $ret['morti'] = $ret['post'] = 0;
    foreach ($troop as $tro)
    {
      $ret['vivi'] += $tro['pre'];
      $ret['morti'] += $tro['pre']-$tro['post'];
      $ret['post'] += $tro['post'];
    }
    return $ret; 
  }
}
class Report
{
  public static $round = null;
  /** @var Round */
  public static $att = null;
  private static $target = array();
  private static $time = null;
  private static $idOld = null;
  private static $mission = null;
  private static $idMaker = null;
  private static $info = array();
  
  public static function begin($idOld = '')
  {
    // Azzero tutte le variabili
    self::$idMaker = self::$time = self::$mission = null;
    self::$target = self::$round = self::$info = array();
    if ($idOld != '')
    {
      global $db;
      // Devo recuperare il vecchio report e compilare i vecchi round
      $old = $db->query('SELECT testo FROM '.MESS_REPORT.' WHERE id = '.(int)$idOld,true);
      $expl = json_decode($old['testo'],true);
      self::$info = $expl['info'];
      foreach ((array)$expl['round'] as $round)
      {
        $old = new Round();
        $old->decompile($round);
        self::$round[] = $old;
      }
      self::$idOld = (int)$idOld;
    }
    self::$att = new Round();
  }
  
  public static function send($last = true)
  {
    global $db;
    // Aggiungo il round che ho creato alla lista dei round attuali
    self::$round[] = self::$att;
    
    // Estraggo i dati da ogni round
    $rep = $idAtt = $idDif = array();
    $rep['last'] = $last;
    $rep['mission'] = self::$mission;
    $rep['info'] = self::$info;
    foreach ((array)self::$round as $round)
    {
      $rep['round'][] = $round->compile();
      // Lo richiedo per tutti i round perchè qualcuno sia in attacco che in difesa
      // potrebbe essersi aggiunto nel mentre
      $idAtt = $round->getIdAtt($idAtt);
      $idDif = $round->getIdDif($idDif);
    }
    
    // Sfrutto json_encode per codificarli
    $str = json_encode($rep);
    
    // Ora che ho i dettagli, creo il report, mi segno a parte solo 1 paio di info esternamente
    if (self::$idOld == null)
    {
      // Se devo crearlo da 0 prima di tutto devo scoprire quale è l'alleanza coinvolta
      // mi serve per mostrarlo nei report alleanza
      $maker = $db->query('SELECT idAlleanza FROM '.USERS.' WHERE id = '.self::$idMaker,true);
      
      // Se non ho un report precedente, lo devo creare da 0
      $sql = 'INSERT INTO '.MESS_REPORT;
      $sql .= ' SET idAlleanza = '.(int)$maker['idAlleanza'];
      $sql .= ' , time = '.self::$time;
      $sql .= ' , testo = "'.addslashes($str).'"';
      $sql .= ' , idAtt = "'.implode('|', $idAtt).'"';
      $sql .= ' , idDif = "'.implode('|', $idDif).'"';
      $sql .= ' , idMaker = '.self::$idMaker;
      $sql .= ' , d_x = '.(int)self::$target['x'];
      $sql .= ' , d_y = '.(int)self::$target['y'];
      $db->query($sql);
      self::$idOld = $db->getLastId(MESS_REPORT);
    }
    else
    {
      // Se ne ho già uno precedente devo aggiornarlo
      $sql = 'UPDATE '.MESS_REPORT;
      $sql .= ' SET time = '.self::$time;
      $sql .= ' , testo = "'.addslashes($str).'"';
      $sql .= ' , idAtt = "'.implode('|', $idAtt).'"';
      $sql .= ' , idDif = "'.implode('|', $idDif).'"';
      $db->query($sql);
    }
    
    // Adesso che ho creato/aggiornato il report, devo notificare che il report è stato creato/modificato
    // a tutti i partecipanti
    foreach ((array)$idAtt as $idUser)
      Mess::notify(MESS_TYPE_REPORT, self::$idOld, $idUser, 0);
    foreach ((array)$idDif as $idUser)
      Mess::notify(MESS_TYPE_REPORT, self::$idOld, $idUser, 0);
    
    // Ritorno l'id del report
    return self::$idOld;
  }
  
  public static function target($x,$y)
  {
    self::$target['x'] = $x;
    self::$target['y'] = $y;  
  }
  
  public static function maker($idUser)
  {
    self::$idMaker = (int)$idUser;
  }
  
  public static function info($type,$extra)
  {
    $info = array();
    $info['type'] = $type;
    $info['extra'] = $extra;
    self::$info[] = $info;  
  }
  
  public static function time($time = '')
  {
    if ($time == '') $time = time();
    self::$time = (int)$time;
  }

  public static function trap_morti($idAtt,$idTroop,$morti)
  {
    self::$att->trap_morti($idAtt,$idTroop,$morti);
  }
  
  public static function trap_danno($fromLiv,$fromPerc,$toLiv,$toPerc)
  {
    self::$att->trap_danno($fromLiv, $fromPerc, $toLiv, $toPerc);
  }
  
  public static function cata_colpi_begin($numColpi)
  {
    self::$att->cata_colpi_begin($numColpi);
  }
  
  public static function cata_colpi_end($numColpi)
  {
    self::$att->cata_colpi_end($numColpi);
  }

  public static function cata_danni($danni)
  {
    self::$att->cata_danni($danni);
  }
 
  public static function cata_no_shoot()
  {
    self::$att->cata_no_shoot();
  }
   
  public static function imp_raid($val)
  {
    self::$att->imp_raid($val);
  }
  
  public static function imp_mission($val)
  {
    self::$mission = $troop['mission'];
  }

  public static function mura_pre($liv,$perc)
  {
    self::$att->mura_pre($liv, $perc);
  }
    
  public static function mura_post($liv,$perc)
  {
    self::$att->mura_post($liv, $perc);
  }
  
  public static function torri_pre($liv,$perc)
  {
    self::$att->torri_pre($liv,$perc);
  }

  public static function torri_post($liv,$perc)
  {
    self::$att->torri_post($liv,$perc);
  }
    
  public static function torri_shot($idAtt, $idTroop, $morti)
  {
    self::$att->torri_shot($idAtt, $idTroop, $morti);
  }
  
  public static function att_pre($idUser,$troop)
  {
    self::$att->att_pre($idUser,$troop);
  }

  public static function att_post($idUser,$troop)
  {
    self::$att->att_post($idUser,$troop);
  }
    
  public static function att_kill($idAtt,$idTroopAtt,$idDif,$idTroopDif,$kill)
  {
    self::$att->att_kill($idAtt, $idTroopAtt, $idDif, $idTroopDif, $kill);
  }  
  
  public static function att_guaritori($idAtt,$idTroop,$num)
  {
    self::$att->att_guaritori($idAtt,$idTroop,$num);
  }
 
  public static function att_torri($idAtt,$idTroop,$danno,$fromLiv,$fromPerc,$toLiv,$toPerc)
  {
    self::$att->att_torri($idAtt,$idTroop,$danno,$fromLiv,$fromPerc,$toLiv,$toPerc);
  } 
   
  public static function dif_pre($idUser,$troop)
  {
    self::$att->dif_pre($idUser,$troop);
  }

  public static function dif_post($idUser,$troop)
  {
    self::$att->dif_post($idUser,$troop);
  }
  
  public static function dif_kill($idDif,$idTroopDif,$idAtt,$idTroopAtt,$kill)
  {
    self::$att->dif_kill($idDif, $idTroopDif, $idAtt, $idTroopAtt, $kill);
  } 
  
  public static function dif_guaritori($idDif,$idTroop,$num)
  {
    self::$att->dif_guaritori($idDif, $idTroop, $num);
  }

}
class Mess
{
  private static $osCode = null;
  private static $for_cache = array();
  
  /**
   * Dato in input un testo con oscode lo traduce in html
   * @return String
   * @param $text il testo da codificare in html
   */
  public static function encode($text)
  {
    $text = str_replace("[Legno]", "[img]/image/misc/legno.gif[/img]", $text);
    $text = str_replace("[Argilla]", "[img]/image/misc/argilla.gif[/img]", $text);
    $text = str_replace("[Ferro]", "[img]/image/misc/ferro.gif[/img]", $text);
    $text = str_replace("[Pietra]", "[img]/image/misc/pietra.gif[/img]", $text);
    $text = str_replace("[Ghibli]", "[img]/image/misc/gibli.gif[/img]", $text);
    
    if (self::$osCode == null)
      self::$osCode = new OsCode();
    $text = self::$osCode->Parse($text);
    
    return $text;
  }
  
  /**
   * Invia una notifica ad un determinato tipo di player
   * può notificare che non ci sono nuovi messaggi o che ce ne sono
   * Aggiorna automaticamente anche il counter dei messaggi
   * 
   * @param $type il tipo, deve essere del tipo MESS_TYPE_*
   * @param $link l'id del link ( es, idTopic, idMess etc, in base al tipo di notifica )
   * @param $idF l'id del forum, in caso non sia necessario settare a 0
   * @param $new se settare il messaggio come 'nuovo', di base è true
   */
  public static function notify($type,$link,$idUser,$idF,$new = true)
  {
    global $db;
    $isNew = false;
    // Verifico se esiste già una notifica di questo tipo
    $old = $db->query('SELECT * FROM '.MESS_NOTIFY.' WHERE idUser = '.(int)$idUser.' && idLink = '.(int)$link.' && idType = '.$type,true);
    // Se non esiste già una notifica, la creo
    if (!isSetID($old['idUser']))
    {
      // Se non esiste lo devo creare
      $sql = 'INSERT INTO '.MESS_NOTIFY.' SET idUser = '.(int)$idUser;
      $sql .= ' , idLink = '.(int)$link;
      $sql .= ' , idType = '.$type;
      $sql .= ' , idForum = '.$idF;
      if ($new)
      {
        $sql .= ' , new = 1 ';
        $sql .= ' , lastRead = '.(time()-1);  
      }
      else
        $sql .= ' , lastRead = '.time();  
        
      
      $db->query($sql);
    }
    elseif (!$new)
    {
      // Se non è new, vuol dire che probabilmente ho appena aggiunto un nuovo messaggio
      // devo per forza di cose aggiornare lastRead per dirgli da che punto settarli come da leggere
      // ovviamente setto anche new a 0, così posso contare i messaggi nuovi per aggiornare il counter
      $sql = 'UPDATE '.MESS_NOTIFY.' SET new = 0, lastRead = '.time().' WHERE idLink = '.(int)$old['idLink'];
      $sql .= ' && idUser = '.(int)$old['idUser'].' && idType = '.(int)$old['idType'];
      $db->query($sql);
    }
    elseif ($new && !$old['new'])
    {
      // Se devo settarlo come nuovo e non era nuovo, devo settarlo come nuovo, ma non aggiornare la data
      $sql = 'UPDATE '.MESS_NOTIFY.' SET new = 1 WHERE idLink = '.(int)$old['idLink'].' && idUser = '.(int)$old['idUser'];
      $sql .= ' && idType = '.(int)$old['idType'];
      $db->query($sql);
    }
      

    if ($type == MESS_TYPE_PRIVATE)
      $db->query('UPDATE '.USERS.' SET mess_private = mess_private+1 WHERE id = '.(int)$idUser);
  }

  /**
   * Estrae il box di sinistra nella pagina messaggi
   * come parametri ha la modalità attuale e l'id del forum, opzionali entrambi
   * @param $mode la modalità da selezionare
   * @param $idF l'id del forum da selezionare ( in caso non sia un forum lasciare vuoto )
   * @return Array un array con i parametri da passare al tpl già finiti
   */
  public static function box_left($mode = '',$idF = '')
  {
    global $db;
    global $loginManager;
    
    
    // Genero i blocchi da mostrare a sinistra
    $boxSx = array();
    
    // Ottengo le statistiche sulle sue notifiche
    $notify = $db->getData("SELECT COUNT(*) as num,SUM(new) as new, idType,idForum FROM ".MESS_NOTIFY." WHERE idUser = ".(int)$loginManager->user['id']." GROUP BY idType,idForum");
    $count = array();
    foreach ((array)$notify as $notif)
    {
      if ($notif['idType'] == MESS_TYPE_FORUM)
        $count[$notif['idType']][$notif['idForum']] = $notif;
      else
        $count[$notif['idType']] = $notif;
    }

    // Privati
    $box = array();
    $box['nome'] = 'Privati';
    $box['new'] = (int)$count[MESS_TYPE_PRIVATE]['new'];
    $box['num'] = (int)$count[MESS_TYPE_PRIVATE]['num'];
    $box['mode'] = 'privati';
    $box['title'] = 'Messaggi Privati';
    if ($mode == 'privati') $box['selected'] = true;
    $boxSx[] = $box;
    
    // Oltre ai privati ho i report
    $box = array();
    $box['nome'] = 'Attacchi';
    $box['new'] = (int)$count[MESS_TYPE_REPORT]['new'];
    $box['num'] = (int)$count[MESS_TYPE_REPORT]['num'];
    $box['mode'] = 'report';
    $box['title'] = 'Report Attacchi';
    if ($mode == 'report') $box['selected'] = true;
    $boxSx[] = $box;
    
    $box = array();
    $box['nome'] = 'Spionaggio';
    $box['new'] = (int)$count[MESS_TYPE_SPY]['new'];
    $box['num'] = (int)$count[MESS_TYPE_SPY]['num'];
    $box['mode'] = 'spy';
    $box['title'] = 'Report SPionaggio';
    if ($mode == 'spy') $box['selected'] = true;
    $boxSx[] = $box;
    
    // Estraggo tutti i forum dell'alleanza
    $idAlly = $loginManager->user['idAlleanza'];
    $idUser = $loginManager->user['id'];
    if (isSetID($idAlly))
    {
      $forum = $db->getData("SELECT * FROM ".FORUM_NAME." WHERE idAlleanza = ".(int)$idAlly." ORDER BY ordine,nome");
      foreach ($forum as $for)
      {
        if (self::canReadForum($idUser,$for['id']))
        {
          
          $box = array();
          $box['nome'] = $for['nome'];
          $box['new'] = (int)$count[MESS_TYPE_FORUM][$for['id']]['new'];
          // Nei vari forum potrei non avere le notifiche, è quindi importante che io conti i topic di quel forum più che il numero di notifiche
          $num = $db->query('SELECT COUNT(id) as num FROM '.FORUM_TOPIC.' WHERE idForum = '.$for['id'],true);
          $box['num'] = (int)$num['num'];
          $box['mode'] = 'forum&idF='.$for['id'];
          $box['title'] = 'Forum '.$for['nome'];
          if (($mode == 'forum') && ($idF == $for['id'])) $box['selected'] = true;
          $boxSx[] = $box;  
        }
      }
    }
    
    $box = array();
    $box['nome'] = 'Osilion';
    $box['new'] = (int)$count[MESS_TYPE_SYS]['new'];
    $box['num'] = (int)$count[MESS_TYPE_SYS]['num'];
    $box['mode'] = 'sys';
    $box['title'] = 'Osilion';
    if ($mode == 'sys') $box['selected'] = true;
    $boxSx[] = $box;
    
    $box = array();
    $box['nome'] = 'Annotazioni';
    $box['new'] = -1;
    $box['mode'] = 'note';
    $box['title'] = 'Annotazioni';
    if ($mode == 'note') $box['selected'] = true;
    $boxSx[] = $box;

    return $boxSx;
  }

  /**
   * Estrae il box di mezzo nella pagina messaggi
   * come parametri ha la modalità attuale e l'id del forum, e l'id del messaggio
   * se non fosse un forum lasciare forum vuoto
   * @param $mode la modalità da selezionare
   * @param $idF l'id del forum da selezionare ( in caso non sia un forum lasciare vuoto )
   * @param $id l'id del messaggio da selezionare
   * @return Array un array con i parametri da passare al tpl già finiti
   */
  public static function box_mid($mode = '',$idF = '',$id = '')
  {
    global $db;
    global $loginManager;
    
    $idUser = (int)$loginManager->user['id'];
    $boxMid = array();
    
    if ($mode == 'privati')
    {
      // Aggiungo un box per scrivere nuovi messaggi
      $box['titolo'] = 'Invia un nuovo messaggio';
      $box['mode'] = $mode.'&id=new';
      $box['num'] = -1;
      if ($id == 'new') $box['selected'] = true;
      $boxMid[] = $box;
      
      // Estraggo tutti i messaggi privati per questo utente
      $sql = 'SELECT '.PRIVATE_TOPIC.'.*,'.MESS_NOTIFY.'.lastRead, '.MESS_NOTIFY.'.new ';
      $sql .= ' FROM '.MESS_NOTIFY.' JOIN '.PRIVATE_TOPIC." ON (".MESS_NOTIFY.".idType = ".MESS_TYPE_PRIVATE." && ".PRIVATE_TOPIC.".id = ".MESS_NOTIFY.".idLink)";
      $sql .= " WHERE ".MESS_NOTIFY.".idUser = ".$idUser." ORDER BY ".PRIVATE_TOPIC.".lastMess DESC";
      $mess = $db->getData($sql);
      
      foreach ($mess as $msg)
      {
        $box = array();
        $idSender = $msg['idUser1'];
        if ($idSender == $idUser) $idSender = $msg['idUser2'];
        
        $box['sender'] = $loginManager->getUserdata($idSender);
        $box['lastUser'] = $loginManager->getUserdata($msg['idLastUser']);
        $box['titolo'] = $msg['titolo'];
        $box['lastMess'] = $msg['lastMess'];
        $box['new'] = $msg['new'];
        $box['num'] = $msg['numReply'];
        $box['mode'] = $mode.'&id='.$msg['id'];
        $box['canDelete'] = true;
        $box['type'] = MESS_TYPE_PRIVATE;
        if ($id == $msg['id']) $box['selected'] = true;
        $boxMid[] = $box;
      }
    }
    elseif ($mode == 'forum')
    {
      // Devo verificare se posso leggere in questo forum
      if (!self::canReadForum($idUser,$idF))
        return $boxMid;
      
      // Aggiungo un box per scrivere nuovi messaggi
      if (self::canWriteForum($idUser, $idF))
      {
        $box['titolo'] = 'Invia un nuovo messaggio';
        $box['mode'] = $mode.'&idF='.$idF.'&id=new';
        $box['num'] = -1;
        if ($id == 'new') $box['selected'] = true;
        $boxMid[] = $box;        
      }

      $sql = 'SELECT '.FORUM_TOPIC.'.*,'.MESS_NOTIFY.'.lastRead, '.MESS_NOTIFY.'.new ';
      $sql .= ' FROM '.FORUM_TOPIC.' LEFT JOIN '.MESS_NOTIFY." ";
      $sql .= " ON (".MESS_NOTIFY.".idType = ".MESS_TYPE_FORUM." && ".FORUM_TOPIC.".id = ".MESS_NOTIFY.".idLink && ".MESS_NOTIFY.".idUser = ".$idUser.")";
      $sql .= " WHERE ".FORUM_TOPIC.".idForum = ".(int)$idF.' ORDER BY '.FORUM_TOPIC.'.lastMess DESC';
      $mess = $db->getData($sql);

      foreach ($mess as $msg)
      {
        $box = array();

        $box['sender'] = $loginManager->getUserdata($msg['idCreatore']); 
        $box['lastUser'] = $loginManager->getUserdata($msg['idLastUser']);
        $box['titolo'] = $msg['titolo'];
        $box['lastMess'] = $msg['lastMess'];
        $box['new'] = $msg['new'];
        $box['num'] = $msg['numReply'];
        $box['canDelete'] = self::canEditForum($idUser, $idF);
        $box['mode'] = $mode.'&idF='.$idF.'&id='.$msg['id'];
        $box['type'] = MESS_TYPE_FORUM;
        if ($id == $msg['id']) $box['selected'] = true;
        $boxMid[] = $box;
      }
    }
    elseif ($mode == 'note')
    {
      // Estraggo tutte le note di questo player
      $box['titolo'] = 'Aggiungi Annotazione';
      $box['mode'] = $mode.'&id=new';
      $box['num'] = -1;
      if ($id == 'new') $box['selected'] = true;
      $boxMid[] = $box;   
      
      $mess = $db->getData('SELECT id,titolo FROM '.MESS_NOTE.' WHERE idUser = '.(int)$idUser);
      foreach ($mess as $msg)
      {
        $box = array();
        $box['note'] = true;
        $box['titolo'] = $msg['titolo'];
        $box['num'] = -1;
        $box['canDelete'] = true;
        $box['mode'] = $mode.'&id='.$msg['id'];
        if ($id == $msg['id']) $box['selected'] = true;
        $boxMid[] = $box;
      }      
    }
    elseif ($mode == 'sys')
    {
      // Estraggo tutte le note di questo player
      if ($loginManager->isAdmin())
      {
        $box = array();
        $box['titolo'] = 'Invia al Server';
        $box['mode'] = $mode.'&id=server';
        $box['num'] = -1;
        if ($id == 'server') $box['selected'] = true;
        $boxMid[] = $box;   
        
        // Estraggo tutte le note di questo player
        $box = array();
        $box['titolo'] = 'Invia ad un Player';
        $box['mode'] = $mode.'&id=player';
        $box['num'] = -1;
        if ($id == 'player') $box['selected'] = true;
        $boxMid[] = $box;     
      }

      // Estraggo i messaggi basandomi sulle notifiche
      $sql = 'SELECT '.MESS_SYS.'.*,'.MESS_NOTIFY.'.lastRead, '.MESS_NOTIFY.'.new ';
      $sql .= ' FROM '.MESS_SYS.' JOIN '.MESS_NOTIFY." ";
      $sql .= " ON (".MESS_NOTIFY.".idType = ".MESS_TYPE_SYS." && ".MESS_SYS.".id = ".MESS_NOTIFY.".idLink && ".MESS_NOTIFY.".idUser = ".$idUser.")";
      $sql .= ' ORDER BY '.MESS_SYS.'.time DESC'; 
      $mess = $db->getData($sql);
      
      foreach ($mess as $msg)
      {
        $box = array();
        $box['titolo'] = $msg['titolo'];
        $box['lastMess'] = $msg['time'];
        $box['new'] = $msg['new'];
        $box['canDelete'] = true;
        $box['mode'] = $mode.'&id='.$msg['id'];
        $box['type'] = MESS_TYPE_SYS;
        if ($id == $msg['id']) $box['selected'] = true;
        $boxMid[] = $box;
      }     
    }
    elseif ($mode == 'report')
    {
      // Estraggo i messaggi basandomi sulle notifiche
      $sql = 'SELECT '.MESS_REPORT.'.*,'.MESS_NOTIFY.'.lastRead, '.MESS_NOTIFY.'.new ';
      $sql .= ' FROM '.MESS_REPORT.' JOIN '.MESS_NOTIFY." ";
      $sql .= " ON (".MESS_NOTIFY.".idType = ".MESS_TYPE_REPORT." && ".MESS_REPORT.".id = ".MESS_NOTIFY.".idLink && ".MESS_NOTIFY.".idUser = ".$idUser.")";
      $sql .= ' ORDER BY '.MESS_REPORT.'.time DESC'; 
      $mess = $db->getData($sql);
      
      foreach ($mess as $msg)
      {
        $box = array();
        // Creo un nuovo showReport
        $show = new ShowReport($msg);
        
        $box['info'] = $show->getInfo($msg);
        $box['lastMess'] = $msg['time'];
        $box['new'] = $msg['new'];
        $box['canDelete'] = true;
        $box['mode'] = $mode.'&id='.$msg['id'];
        $box['type'] = MESS_TYPE_REPORT;
        if ($id == $msg['id']) $box['selected'] = true;
        $boxMid[] = $box;
      }       
    }
    return $boxMid;
  }

  /**
   * Estrae il box di destra nella pagina messaggi
   * come parametri ha la modalità attuale e l'id del forum, e l'id del messaggio
   * se non fosse un forum lasciare forum vuoto
   * @param $mode la modalità da selezionare
   * @param $idF l'id del forum da selezionare ( in caso non sia un forum lasciare vuoto )
   * @param $id l'id del messaggio da selezionare ( che può anche essere new/server/player o altro )
   * @return Array un array con i parametri da passare al tpl già finiti
   */
  public static function box_right($mode,$idF,$id)
  {
    global $db;
    global $loginManager;
    
    $box = array();
    $box['mode'] = $mode;
    if ($idF != '') $box['mode'] .= '&idF='.$idF;
      
    if ($id == 'new')
    {
      $box['type'] = 'new';
      return $box;
    }
    elseif ($id == 'server')
    {
      if (!$loginManager->isAdmin())
       return $box;
      $box['type'] = 'server';
      return $box;
    }
    elseif ($id == 'player')
    {
      if (!$loginManager->isAdmin())
       return $box;
      $box['type'] = 'player';
      return $box;
    }
    elseif ($mode == 'note')
    {
      if (isSetID($id))
      {
        $box['type'] = 'edit';
        $box['msg'] = $db->query('SELECT * FROM '.MESS_NOTE.' WHERE idUser = '.(int)$loginManager->user['id'].' && id= '.(int)$id,true);
      }
      return $box;
    }
    elseif ($mode == 'report')
    {
      if (isSetID($id))
      {
        $box['type'] = 'report';
        
        // Non faccio controlli su notifiche o altro, qui è opportuno verificare i permessi singolarmente
        // potrei essere dell'ally quindi anche senza notifica avere il permesso di leggerlo o altro
        $msg = $db->query('SELECT * FROM '.MESS_REPORT.' WHERE id = '.(int)$id,true);
        // Creo un nuovo showReport
        $show = new ShowReport($msg);
        $box['report'] = $show->getDetail($msg);
      }
      return $box;      
    }
    elseif (isSetID($id))
    {
      $idUser = (int)$loginManager->user['id'];
      
      $type = MESS_TYPE_PRIVATE;
      if ($mode == 'forum') $type = MESS_TYPE_FORUM;
      elseif ($mode == 'sys') $type = MESS_TYPE_SYS;
      
      $msgs = self::getLastMsg($idUser,$type,(int)$id);
      if ($msgs === false)
      {
        $box['type'] = 'missing';
        return $box;
      }

      $box['type'] = 'msg';
      $box['msgs'] = $msgs['msgs'];
      $box['first'] = $msgs['first'];
      $box['more'] = $msgs['more'];
      $box['id'] = $id;
      $box['canWrite'] = $msgs['canWrite'];
      $box['canEdit'] = $msgs['canEdit'];
      return $box;
    }
  }

  /**
   * Metodo di utilità interna
   * Restituisce un forum dato l'id con i parametri dei permessi già esplosi
   * @param $idForum l'id del forum
   * @return Array una riga del forum con i permessi nel campo 'permessi' già esplosi
   */
  private static function getForum($idForum)
  {
    if (self::$for_cache[$idForum] == '')
    {
      global $db;
      $forum = $db->query('SELECT id,permessi,idAlleanza FROM '.FORUM_NAME.' WHERE id = '.(int)$idForum,true);
      if (!isSetID($forum['id'])) return false;
      $perm = json_decode($forum['permessi'],true);
      if (($perm['read'] == '') || (sizeof($perm['read']) == 0))
        $perm['read'] = array();
      if (($perm['write'] == '') || (sizeof($perm['write']) == 0))
        $perm['write'] = $perm['read'];
      if ($perm['edit'] == '') $perm['edit'] = array();
      
      $forum['permessi'] = $perm;
      self::$for_cache[$idForum] = $forum;
    }
    return self::$for_cache[$idForum];
  }

  /**
   * Restituisce se un dato utente può leggere un determinato forum
   * @param $idUser l'id dell'utente
   * @param $idForum l'id del forum
   * @return bool se true può leggere se false no
   */
  public static function canReadForum($idUser,$idForum)
  {
    global $loginManager;
    // Estraggo i dati per l'utente e per il forum
    $user = $loginManager->getUserdata($idUser);
    $forum = self::getForum($idForum);
    
    // Se non sono dell'ally giusta, ovviamente non posso leggere
    if ($user['idAlleanza'] != $forum['idAlleanza'])
      return false;
    // Se non sono impostati permessi custom posso proseguire senza problmi
    if ($forum['permessi']['read'] == array())
      return true;
    // Se ho impostato i permessi custom verifico se il suo ruolo ha il permesso di lettura
    return $forum['permessi']['read'][$user['idRuolo']];
  }
  
  /**
   * Restituisce se un dato utente può scrivere in un determinato forum
   * da notare che la capacità di scrivere non impone la capacità di leggere, quindi vanno verificate entrambe in caso
   * @param $idUser l'id dell'utente
   * @param $idForum l'id del forum
   * @return bool se true può scrivere se false no
   */
  public static function canWriteForum($idUser,$idForum)
  {
    global $loginManager;
    // Estraggo i dati per l'utente e per il forum
    $user = $loginManager->getUserdata($idUser);
    $forum = self::getForum($idForum);
    
    // Se non sono dell'ally giusta, ovviamente non posso leggere
    if ($user['idAlleanza'] != $forum['idAlleanza'])
      return false;
    // Se non sono impostati permessi custom posso proseguire senza problmi
    if ($forum['permessi']['write'] == array())
      return true;
    // Se ho impostato i permessi custom verifico se il suo ruolo ha il permesso di lettura
    return $forum['permessi']['write'][$user['idRuolo']];
  }
  
  /**
   * Restituisce se un dato utente può moderare in un determinato forum
   * da notare che la capacità di moderare non impone la capacità di leggere o di scrivere, quindi vanno verificate in caso
   * @param $idUser l'id dell'utente
   * @param $idForum l'id del forum
   * @return bool se true può moderare/editare post se false no
   */
  public static function canEditForum($idUser,$idForum)
  {
    global $loginManager;
    // Estraggo i dati per l'utente e per il forum
    $user = $loginManager->getUserdata($idUser);
    $forum = self::getForum($idForum);
    
    // Se non sono dell'ally giusta, ovviamente non posso leggere
    if ($user['idAlleanza'] != $forum['idAlleanza'])
      return false;
    // Se non sono impostati permessi custom nessuno ha i permessi di moderazione
    if ($forum['permessi']['edit'] == array())
      return false;
    // Se ho impostato i permessi custom verifico se il suo ruolo ha il permesso di lettura
    return $forum['permessi']['edit'][$user['idRuolo']];
  }

  /**
   * Invia un messaggio, ogni tipo di messaggio differisce come parametri richiesti
   * i type non sono MESS_TYPE_* ma sono:
   * - privati
   * -- campi richiesti in data: username,titolo,testo
   * -- il messaggio viene considerato come inviato dall'utente corrente
   * -- id può essere l'id di un topic o 'new' se si vuole creare un nuovo topic
   * - forum
   * -- campi richiesti in data: titolo,testo
   * -- l'id può essere new o l'id del topic
   * - note
   * -- campi richiesti in data: titolo,testo
   * -- lid può essere l'id di un messaggio, in questo caso fa l'edit, o new per crearne un altro
   * - sys
   * -- questo è un messaggio proveniente dal sistema ( deve essere admin l'utente corrente! )
   * -- se l'id è server i campi richiesti sono titolo,testo
   * -- se l'id è player i campi richiesti sono username,titolo,testo
   * @param $type deve essere privati|forum|note|sys
   * @param $data i dati come richiesto dal tipo, devono avere già l'addslashes
   * @param $idF l'id del forum ( solo per type: forum )
   * @param $id l'id a cui aggiungere / altrimenti new , leggere specifiche per type
   * @return bool se true può scrivere se false no
   */
  public static function send($type,$data,$idF,$id)
  {
    if ($type == 'privati')
      return self::sendPrivate($data, $id);
    elseif ($type == 'forum')
      return self::sendForum($data,$idF,$id);
    elseif ($type == 'note')
      return self::sendNote($data,$id);
    elseif ($type == 'sys')
      return self::sendServer($data,$id);
  }
  
  private static function sendPrivate($data,$id)
  {
    global $db;
    global $loginManager;
    
    $time = time();
    $idUser = (int)$loginManager->user['id'];
    
    $ret = array();
    if ($id == 'new')
    {
      // Cerco prima di tutto il destinatario
      $dest = $db->query("SELECT id FROM ".USERS." WHERE username LIKE '".$data['username']."' LIMIT 0,1",true);
      if (!isSetID($dest['id']))
      {
        $ret['info'] = 'L\'utente '.$data['username'].' non esiste';
        return $ret;
      }
      if ($dest['id'] == $idUser)
      {
        $ret['info'] = 'Non puoi inviare un messaggio a te stesso';
        return $ret;
      }

      // Creo il topic
      $msg = array();
      $sql = 'INSERT INTO '.PRIVATE_TOPIC.' SET ';
      $sql .= ' titolo = "'.$data['titolo'].'"';
      $sql .= ' , lastMess = '.$time;
      $sql .= ' , idLastUser = '.$idUser;
      $sql .= ' , idUser1 = '.$idUser;
      $sql .= ' , idUser2 = '.$dest['id'];
      $sql .= ' , numReply = 1';
      $db->query($sql);
      $idTopic = $db->lastInsId(PRIVATE_TOPIC);

      // Aggiungo il messaggio
      $sql = 'INSERT INTO '.PRIVATE_MESS.' SET ';
      $sql .= ' idSender = '.$idUser;
      $sql .= ' , idTopic = '.$idTopic;
      $sql .= ' , time = '.$time;
      $sql .= ' , testo = "'.$data['testo'].'"';
      $db->query($sql);

      // Creo le varie notifiche
      self::notify(MESS_TYPE_PRIVATE,$idTopic,$idUser,0,false);
      self::notify(MESS_TYPE_PRIVATE,$idTopic,$dest['id'],0);

      // Informo l'ajax che deve aprire questo nuovo post
      $ret['mode'] = 'private&id='.$idTopic;
      $ret['id'] = $idTopic;
      return $ret;
    }
    else
    {
      // Estraggo le info sul topic
      $topic = $db->query('SELECT * FROM '.PRIVATE_TOPIC.' WHERE id = '.(int)$id,true);
      // Se è 1 messaggio privato e io non sono uno dei due partecipanti è evidente che non devo poter scrivere
      if (($topic['idUser1'] != $idUser) && ($topic['idUser2'] != $idUser))
      {
        $ret['info'] = 'Non puoi scrivere in un messaggio che non è tuo';
        return $ret;
      }
      
      $idTopic = $topic['id'];
      
      // Aggiungo il messaggio
      $sql = 'INSERT INTO '.PRIVATE_MESS.' SET ';
      $sql .= ' idSender = '.$idUser;
      $sql .= ' , idTopic = '.$idTopic;
      $sql .= ' , time = '.$time;
      $sql .= ' , testo = "'.$_POST['testo'].'"';
      $db->query($sql);
      
      // Devo però aggiornare il numero di post per questo topic
      // Potrei aggiornare facendo numReply+1 e basta, ma potrei avere eliminato, potrebbe esserci stato qualche errore
      // rompersi le palle poi per capire dove è il problema quando un nuovo conteggio risolve tutto non vale la pena
      $sql = 'SELECT COUNT(*) as num FROM '.PRIVATE_MESS.' WHERE idTopic = '.$idTopic;
      $count = $db->query($sql,true);
      $sql = 'UPDATE '.PRIVATE_TOPIC.' SET numReply = '.(int)$count['num'].' , idLastUser = '.(int)$idUser;
      $sql .= ' WHERE id = '.$idTopic;
      $db->query($sql);
      
      $dest = $topic['idUser1'];
      if ($dest == $idUser) $dest = $topic['idUser2'];
      
      // Creo le varie notifiche
      self::notify(MESS_TYPE_PRIVATE,$idTopic,$idUser,0,false);
      self::notify(MESS_TYPE_PRIVATE,$idTopic,$dest,0);
      
      // Estraggo l'ultimo messaggio e lo elaboro, in modo che possa essere aggiunto via ajax alla pagina
      
      $msg = array();
      $msg['sender'] = $loginManager->user;
      $msg['testo'] = self::encode(stripslashes($_POST['testo']));
      $msg['time'] = $time;
      $ret['msg'] = $msg;
      
      return $ret;
    }
  }

  private static function sendForum($data,$idF,$id)
  {
    global $db;
    global $loginManager;
    
    $time = time();
    $ret = array();
    $idUser = (int)$loginManager->user['id'];
    
    if (!self::canReadForum($idUser, $idF))
    {
      $ret['info'] = 'Non puoi scrivere in questo forum';
      return $ret;
    }
    if (!self::canWriteForum($idUser, $idF))
    {
      $ret['info'] = 'Non puoi scrivere in questo forum';
      return $ret;
    }

    $ret = array();
    if ($id == 'new')
    {
      // Creo il topic
      $msg = array();
      $sql = 'INSERT INTO '.FORUM_TOPIC.' SET ';
      $sql .= ' titolo = "'.$data['titolo'].'"';
      $sql .= ' , lastMess = '.$time;
      $sql .= ' , idLastUser = '.$idUser;
      $sql .= ' , idCreatore = '.$idUser;
      $sql .= ' , idForum = '.$idF;
      $sql .= ' , numReply = 1';
      $db->query($sql);
      $idTopic = $db->lastInsId(FORUM_TOPIC);

      // Aggiungo il messaggio
      $sql = 'INSERT INTO '.FORUM_MESS.' SET ';
      $sql .= ' idSender = '.$idUser;
      $sql .= ' , idTopic = '.$idTopic;
      $sql .= ' , time = '.$time;
      $sql .= ' , testo = "'.$data['testo'].'"';
      $db->query($sql);

      // Creo le varie notifiche
      self::notify(MESS_TYPE_FORUM,$idTopic,$idUser,$idF,false);
      // Per tutti i player dell'ally..
      $idAlly = $loginManager->user['idAlleanza'];
      $users = $db->getData('SELECT id FROM '.USERS.' WHERE idAlleanza = '.(int)$idAlly);
      foreach ((array)$users as $ut)
        if ($ut['id'] != $idUser)
          self::notify(MESS_TYPE_FORUM,$idTopic,$ut['id'],$idF);

      // Informo l'ajax che deve aprire questo nuovo post
      $ret['mode'] = 'forum&idF='.$idF.'&id='.$idTopic;
      $ret['id'] = $idTopic;
      return $ret;
    }
    else
    {
      // Estraggo le info sul topic
      $topic = $db->query('SELECT * FROM '.FORUM_TOPIC.' WHERE id = '.(int)$id,true);
      $idTopic = $topic['id'];
      if (!isSetID($idTopic))
        return 'Non puoi scrivere in questo topic';
      // Verifico se ho già 1 notifica, se così non è non ho i permessi
      $notify = $db->query('SELECT * FROM '.MESS_NOTIFY.' WHERE idType = '.MESS_TYPE_FORUM.' && idUser = '.$idUser.' && idLink = '.$idTopic,true);
      if (!isSetID($notify['idUser']))
        return 'Non puoi scrivere in questo topic';
      
      // Aggiungo il messaggio
      $sql = 'INSERT INTO '.FORUM_MESS.' SET ';
      $sql .= ' idSender = '.$idUser;
      $sql .= ' , idTopic = '.$idTopic;
      $sql .= ' , time = '.$time;
      $sql .= ' , testo = "'.$_POST['testo'].'"';
      $db->query($sql);
      
      // Devo però aggiornare il numero di post per questo topic
      // Potrei aggiornare facendo numReply+1 e basta, ma potrei avere eliminato, potrebbe esserci stato qualche errore
      // rompersi le palle poi per capire dove è il problema quando un nuovo conteggio risolve tutto non vale la pena
      $sql = 'SELECT COUNT(*) as num FROM '.FORUM_MESS.' WHERE idTopic = '.$idTopic;
      $count = $db->query($sql,true);
      $sql = 'UPDATE '.FORUM_TOPIC.' SET numReply = '.(int)$count['num'].' , idLastUser = '.(int)$idUser;
      $sql .= ' WHERE id = '.$idTopic;
      $db->query($sql);
      
      // Creo le varie notifiche
      self::notify(MESS_TYPE_FORUM,$idTopic,$idUser,$idF,false);
      // Per tutti i player dell'ally..
      $idAlly = $loginManager->user['idAlleanza'];
      $users = $db->getData('SELECT id FROM '.USERS.' WHERE idAlleanza = '.(int)$idAlly);
      foreach ((array)$users as $ut)
        if ($ut['id'] != $idUser)
          self::notify(MESS_TYPE_FORUM,$idTopic,$ut['id'],$idF);
      
      // Estraggo l'ultimo messaggio e lo elaboro, in modo che possa essere aggiunto via ajax alla pagina
      
      $msg = array();
      $msg['sender'] = $loginManager->user;
      $msg['testo'] = self::encode(stripslashes($_POST['testo']));
      $msg['time'] = $time;
      $ret['msg'] = $msg;
 
      return $ret;
    }
  }
  
  private static function sendNote($data,$id)
  {
    global $db;
    global $loginManager;
    
    $time = time();
    $idUser = (int)$loginManager->user['id'];
    
    $ret = array();
    if ($id == 'new')
    {
      // Creo la nota
      $sql = 'INSERT INTO '.MESS_NOTE.' SET ';
      $sql .= ' titolo = "'.$data['titolo'].'"';
      $sql .= ' , idUser = '.$idUser;
      $sql .= ' , testo = "'.$data['testo'].'"';
      $db->query($sql);
      $idMess = $db->lastInsId(MESS_NOTE);

      // Informo l'ajax che deve aprire questo nuovo post
      $ret['mode'] = 'note&id='.$idMess;
      $ret['id'] = $idMess;
      $ret['info'] = 'Nota Aggiunta';
      
      return $ret;
    }
    else
    {
      // Aggiorno la nota
      $sql = 'UPDATE '.MESS_NOTE.' SET ';
      $sql .= ' titolo = "'.$data['titolo'].'"';
      $sql .= ' , testo = "'.$data['testo'].'"';
      $sql .= ' WHERE idUser = '.$idUser.' && id = '.(int)$id;
      $db->query($sql);
      
      $msg = array();
      $ret['mode'] = 'note&id='.$id;
      $ret['info'] = 'Nota Salvata';
      $ret['id'] = $id;
      return $ret;
    }
  }
  
  private static function sendServer($data,$id)
  {
    global $loginManager;
    global $db;
    
    if (!$loginManager->isAdmin())
      return false;
    
    if ($id == 'server')
    {
      // Se devo inviare a tutto il server è abb semplice, devo prima creare il messaggio
      $sql = 'INSERT INTO '.MESS_SYS.' SET ';
      $sql .= ' titolo = "'.$data['titolo'].'"';
      $sql .= ' , idUser = 0';
      $sql .= ' , testo = "'.$data['testo'].'"';
      $sql .= ' , time = '.time();
      $db->query($sql);
      $idMess = $db->lastInsId(MESS_NOTE);
      
      // Invio una notifica a tutti
      $sql = 'INSERT INTO '.MESS_NOTIFY.' (idUser,idLink,idType,lastRead,new,idForum) ';
      $sql .= ' SELECT id,'.$idMess.' as idLink,'.MESS_TYPE_SYS.' as idType , '.time().' as lastRead, 1 as new , 0 as idForum';
      $sql .= ' FROM '.USERS.' ';
      $db->query($sql);

      $msg = array();
      $ret['mode'] = 'sys&id='.$idMess;
      $ret['info'] = 'Messaggio inviato a tutto il server';
      $ret['id'] = $idMess;
      return $ret;
    }
    elseif ($id == 'player')
    {
       // Se devo inviare ad un singolo player prima mi assicuro che il nome sia corretto
       // Cerco prima di tutto il destinatario
      $dest = $db->query("SELECT id FROM ".USERS." WHERE username LIKE '".$data['username']."' LIMIT 0,1",true);
      if (!isSetID($dest['id']))
      {
        $ret['info'] = 'L\'utente '.$data['username'].' non esiste';
        return $ret;
      }
            
      // Inserisco un messaggio per lui, setto idUser così che quando lo elimino so che posso eliminare anche il messaggio in se
      // e non solo la notifica
      $sql = 'INSERT INTO '.MESS_SYS.' SET ';
      $sql .= ' titolo = "'.$data['titolo'].'"';
      $sql .= ' , idUser = '.$dest['id'];
      $sql .= ' , testo = "'.$data['testo'].'"';
      $sql .= ' , time = '.time();
      $db->query($sql);
      $idMess = $db->lastInsId(MESS_NOTE);
      
      self::notify(MESS_TYPE_SYS, $idMess, $dest['id'], 0);
      
      $msg = array();
      $ret['mode'] = 'sys&id=player';
      $ret['info'] = 'Messaggio inviato a '.$data['username'];
      $ret['id'] = 'player';
      return $ret;
    }
  }
  
  private static function getLastMsg($idUser,$idType,$idLink)
  {
    global $db;
    global $loginManager;
    
    // Estraggo tutti i messaggi di questo topic
    // Ma non è così facile, devo tener conto che potrebbero essere centinaia, quindi devo fare un sistema che mostra
    // solo gli ultimi tot, o quantomeno quelli che non sono stati letti + alcuni precedenti
    // Per prima cosa quindi devo capire a che punto sono con la lettura, e questo lo scopo dal notify
    $unread = $read = array();
    $notify = $db->query('SELECT * FROM '.MESS_NOTIFY.' WHERE idUser = '.$idUser.' && idLink = '.$idLink.' && idType = '.$idType,true);
    $canEdit = false;
    $canWrite = true;
    
    if ($idType == MESS_TYPE_PRIVATE)
    {
      if (!isSetID($notify['idUser']))
        return false;
          
      // Quindi per ora estraggo tutti i messaggi non letti
      $unread = $db->getData("SELECT * FROM ".PRIVATE_MESS." WHERE idTopic = ".(int)$idLink." && time > ".$notify['lastRead'].' ORDER BY id');
      // Per estrarre gli ultimi 'tot' ho dovuto ordinarli al contrario, quindi mi tocca ri-ordinarli via php
      $read = $db->getData("SELECT * FROM ".PRIVATE_MESS." WHERE idTopic = ".(int)$idLink." && time <= ".$notify['lastRead'].' ORDER BY id DESC LIMIT 0,10');
      // Mi serve sapere quanti post ci sono per capire se devo mostrare 'mostra altri'
      $topic = $db->query('SELECT numReply FROM '.PRIVATE_TOPIC.' WHERE id = '.(int)$idLink,true);
    }
    elseif ($idType == MESS_TYPE_FORUM)
    {
      // Mi serve sapere quanti post ci sono per capire se devo mostrare 'mostra altri'
      // inoltre mi aiuta a capire di che forum parliamo
      $topic = $db->query('SELECT numReply,idForum FROM '.FORUM_TOPIC.' WHERE id = '.(int)$idLink,true);
      
      // Se la notifica non esiste o non ha un forum selezionato..
      if (!isSetID($notify['idForum']))
        return false;
      
      // Devo verificare se può leggere questo forum
      if (!self::canReadForum($idUser, $topic['idForum']))
        return false;
      
      // Verifico se posso editare questi post
      if (self::canEditForum($idUser, $topic['idForum']))
        $canEdit = true;
      
      // Verifico se posso scrivere su questo forum
      if (!self::canWriteForum($idUser, $topic['idForum']))
        $canWrite = false;
        
      // Contrariamente ai messaggi privati i forum non hanno bisogno di diramare notifiche
      // se però manca la notifica non so fino a che punto sono arrivato a leggere ( ovviamente questo significa che non ho mai letto nulla )
      $notify = $db->query('SELECT * FROM '.MESS_NOTIFY.' WHERE idUser = '.$idUser.' && idLink = '.$idLink.' && idType = '.$idType,true);
      if (!isSetID($notify['idUser']))
      {
        // Se manca è quindi opportuno crearlo
        $db->query('INSERT INTO '.MESS_NOTIFY.' SET idUser = '.$idUser.' , idLink = '.$idLink.' , idType = '.$idType);
        $notify = array();
        $notify['lastRead'] = 0;
      }  
      
      // Quindi per ora estraggo tutti i messaggi non letti
      $unread = $db->getData("SELECT * FROM ".FORUM_MESS." WHERE idTopic = ".(int)$idLink." && time > ".$notify['lastRead'].' ORDER BY id');
      // Per estrarre gli ultimi 'tot' ho dovuto ordinarli al contrario, quindi mi tocca ri-ordinarli via php
      $read = $db->getData("SELECT * FROM ".FORUM_MESS." WHERE idTopic = ".(int)$idLink." && time <= ".$notify['lastRead'].' ORDER BY id DESC LIMIT 0,10');
    }
    elseif ($idType == MESS_TYPE_SYS)
    {
      $notify = $db->query('SELECT * FROM '.MESS_NOTIFY.' WHERE idUser = '.$idUser.' && idLink = '.$idLink.' && idType = '.$idType,true);
      
      $canWrite = false;
      
      // Se la notifica non esiste..
      if (!isSetID($notify['idUser']))
        return false;
      
      // Posso estrarre il messaggio
      $read = $unread = array();
      $msg = $db->query('SELECT * FROM '.MESS_SYS.' WHERE id = '.(int)$notify['idLink'].' LIMIT 0,1',true);
      if ($notify['new']) $unread = array($msg);
      else $read = array($msg);
    }
    
    uasort ($read , function ($a,$b)
    {
      if ($a['time'] == $b['time'])
        return 0;
      return ($a['time'] < $b['time']) ? -1 : 1;
    } );
    
    $last = '';
    $first = '';
    
    $ret = array();
    foreach ((array)$read as $msg)
    {
      if ($first == '') $first = $msg['id'];
      // Estraggo i dettagli sul mittente
      $msg['sender'] = $loginManager->getUserdata($msg['idSender']);
      $msg['testo'] = self::encode($msg['testo']);
      $ret[] = $msg;
    }
    foreach ((array)$unread as $msg)
    {
      if ($first == '') $first = $msg['id'];
      // Estraggo i dettagli sul mittente
      $msg['sender'] = $loginManager->getUserdata($msg['idSender']);
      $msg['testo'] = self::encode($msg['testo']);
      $msg['unread'] = true;
      $last = $msg['time'];
      $ret[] = $msg;
    }
    
    // Se c'erano messaggi 'non letti', allora devo segnarli come letti
    
    // Dato che ho estratto i messaggi, lo setto come 'letto'
    if ($last != '')
      self::setRead($idUser,$idType,$idLink,$last);
    

    $info = array();
    $info['first'] = $first;
    $info['msgs'] = $ret; 
    $info['more'] = ($topic['numReply'] > sizeof($ret));
    $info['canWrite'] = $canWrite;
    $info['canEdit'] = $canEdit;
    $info['edit'] = false;
    return $info;
  }

  /**
   * Restituisce gli altri messaggi per 'mostr altri messaggi'
   * @param $mode privati|forum
   * @param $id l'id del topic
   * @param $first l'id del primo messaggio mostrato al player, così so da che parte iniziare
   * @return Array un array con i dati da displayare
   */
  public static function more($mode,$id,$first)
  {
    global $loginManager;
    $idUser = $loginManager->user['id'];
    if ($mode == 'privati')
      return self::getMoreMsg($idUser, MESS_TYPE_PRIVATE, $id,$first);
    if ($mode == 'forum')
      return self::getMoreMsg($idUser, MESS_TYPE_FORUM, $id,$first);
  }
  
  private static function getMoreMsg($idUser,$idType,$idLink,$first)
  {
    global $db;
    global $loginManager;
    

    // Verifico se può leggere questo topic, se non ho una notifica.. non va bene
    $notify = $db->query('SELECT * FROM '.MESS_NOTIFY.' WHERE idUser = '.$idUser.' && idLink = '.$idLink.' && idType = '.$idType,true);
    if (!isSetID($notify['idUser']))
      return false;
    

    // Li devo estrarre in ordine inverso per assicurarmi che estraggo gli ultimi tot, ma poi devo riordinarli
    // per mostrarli correttamente
    $numRec = 10;
    // Ne estraggo uno di più, così da sapere se devo inserire il tasto 'mostrane altri'
    $msgs = array();
    if ($idType == MESS_TYPE_PRIVATE)
      $msgs = $db->getData("SELECT * FROM ".PRIVATE_MESS." WHERE idTopic = ".(int)$idLink." && id < ".$first.' ORDER BY id DESC LIMIT 0,'.($numRec+1));
    elseif ($idType == MESS_TYPE_FORUM)
    {
      // Mi devo assicurare che possa leggere questo forum
      $topic = $db->query('SELECT * FROM '.FORUM_TOPIC.' WHERE id = '.(int)$idLink);
      if (!self::canReadForum($idUser, $topic['idForum']))
        return false;
      
      $msgs = $db->getData("SELECT * FROM ".FORUM_MESS." WHERE idTopic = ".(int)$idLink." && id < ".$first.' ORDER BY id DESC LIMIT 0,'.($numRec+1));
    }

    $more = false;
    // Se ne ho più di numRec, vuol dire che ce ne sono altri, ma non devo mostrarre quel record aggiuntivo
    // che ho estratto, l'ho fatto solo per evitare di dover fare un altra query che estraesse il count etc
    if (sizeof($msgs) > $numRec)
    {
      $more = true;
      array_pop($msgs);
    }

    // Li riordino per data in modo da mostrarli correttamente
    uasort ($msgs , function ($a,$b)
    {
      if ($a['time'] == $b['time'])
        return 0;
      return ($a['time'] < $b['time']) ? -1 : 1;
    } );
    
    $first = '';
    foreach ((array)$msgs as $id => $msg)
    {
      if ($first == '') $first = $msg['id'];
      // Estraggo i dettagli sul mittente
      $msg['sender'] = $loginManager->getUserdata($msg['idSender']);
      $msg['testo'] = self::encode($msg['testo']);
      $msgs[$id] = $msg;
    }
    
    $info = array();
    $info['first'] = $first;
    $info['more'] = $more;
    $info['msgs'] = $msgs;
    return $info;    
  }

  /**
   * Elimina un determinato topic
   * @param $type privati|forum|note|sys
   * @param $id l'id del topic/messaggio in dipendenza da type
   * @return Array contenente 'done' se fatto o 'info' se ci sono stati problemi
   */
  public static function deleteTopic($type,$id)
  {
    global $db;
    global $loginManager;
    
    $idUser = (int)$loginManager->user['id'];
    $ret = array();
    $ret['done'] = 0;
    if ($type == 'privati')
    {
      // Se è un topic privato posso eliminare la mia notifica senza problemi, non servono nemmeno controlli
      $db->query('DELETE FROM '.MESS_NOTIFY.' WHERE idLink = '.(int)$id.' && idUser = '.$idUser.' && idType = '.MESS_TYPE_PRIVATE);
      $ret['done'] = 1;
      self::updateCounter(MESS_TYPE_PRIVATE,$idUser);
    }
    elseif ($type == 'forum')
    {
      // In questo caso elimino realmente il topic e le notifiche per tutti, ma solo se posso effettivamente farlo
      // Per farlo mi serve sapere in che forum sono, estraggo quindi il topic
      $topic = $db->query('SELECT idForum FROM '.MESS_NOTIFY.' WHERE id = '.(int)$id,true);
      
      if (!self::canEditForum($idUser, $topic['idForum']))
      {
        $ret['info'] = 'Non hai i permessi per modificare questo topic';   
        return $ret;
      }
      
      // Elimino le notifiche di tutti
      $db->query('DELETE FROM '.MESS_NOTIFY.' WHERE idLink = '.(int)$id.' && idType = '.MESS_TYPE_FORUM);
      // Elimino il topic
      $db->query('DELETE FROM '.FORUM_TOPIC.' WHERE id = '.(int)$id);
      // Elimino tutti i messaggi del topic
      $db->query('DELETE FROM '.FORUM_MESS.' WHERE idTopic = '.(int)$id);
      $ret['done'] = 1;
        
      // Aggiorno il counter di tutti i player dell'alleanza
      //self::updateCounter(MESS_TYPE_FORUM,$topic['idForum'],'all');
    }
    elseif ($type == 'note')
    {
      $db->query('DELETE FROM '.MESS_NOTE.' WHERE id = '.(int)$id.' && idUser = '.$idUser);
      $ret['done'] = 1;
    }
    elseif ($type == 'sys')
    {
      // Per eliminare un messaggio di sistema è più complicato, potrei dover eliminare solo la notifica
      // o potrei anche eliminare il messaggio in se, una volta letto non serve più perchè è stato inviato solo a lui
      $not = $db->query('SELECT * FROM '.MESS_NOTIFY.' WHERE idType = '.MESS_TYPE_SYS.' && idLink = '.(int)$id.' && idUser = '.$idUser,true);
      if (!isSetID($not['idUser']))
        return $ret;
      
      // Estraggo il messaggio
      $mess = $db->query('SELECT * FROM '.MESS_SYS.' WHERE id = '.(int)$not['idLink'],true);
      if (!isSetID($mess['id']))
        return $ret;

      // Verifico se posso eliminarlo o meno
      if (($mess['idUser'] == $idUser) && ($mess['idUser'] > 0))
      {
        // Anche il messaggio
        $db->query('DELETE FROM '.MESS_SYS.' WHERE id = '.$mess['id']);
      }
      // Elimino la notifica ( questo in ogni caso )
      $db->query('DELETE FROM '.MESS_NOTIFY.' WHERE idLink = '.(int)$id.' && idUser = '.$idUser.' && idType = '.MESS_TYPE_SYS);
      $ret['done'] = 1;
    }
    
    return $ret;
  }
  
  /**
   * Segna un determinato topic/messaggio come già letto e aggiorna i relativi counter
   * @TODO ancora da finire/fare
   * 
   * @param $idUser l'id dell'utente
   * @param $idType MESS_TYPE_*
   * @param $idLink l'id del topic/messaggio in dipendenza dal type
   * @param $time l'orario dell'ultimo post letto, generalmente va lasciato vuoto
   */
  public static function setRead($idUser,$idType,$idLink,$time = '')
  {
    global $db;
    
    if ($time == '')
      $time = time();

    $db->query('UPDATE '.MESS_NOTIFY.' SET lastRead = '.$time.', new = 0 WHERE idUser = '.(int)$idUser.' && idLink = '.(int)$idLink.' && idType = '.(int)$idType);
    if ($idType == MESS_TYPE_PRIVATE)
      self::updateCounter($idType, $idUser);
  }

  /**
   * Aggiorna il counter del player relativamente al tipo passato come parametro
   * @param $idType MESS_TYPE_*
   * @TODO ancora da realizzare
   */
  private static function updateCounter($idType,$par1,$par2 = '')
  {
    if ($idType == MESS_TYPE_PRIVATE)
    {
      $idUser = $par1;
    }
    elseif ($idType == MESS_TYPE_FORUM)
    {
      $idForum = $par1;
      $idUser = $par2;
    }
  }
}
?>