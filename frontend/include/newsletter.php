<?
class NewsLetter
{
	public $memTemplate = array();

	function converti($testo)
	{
		$testo = iconv('UTF-8', 'windows-1252',$testo);
		$testo = str_replace(array("à","è","ì","ò","ù","é"),array("&agrave;","&egrave;","&igrave;","&ograve;","&ugrave;","&eacute;"), $testo);
		return $testo;
	}

	// Invio una newsLetter
	function formatAdress($type,$adr,$name = '')
	{
		if ($name == '')
			$name = $adr;
		// $name = iconv('UTF-8', 'iso-8859-1',$name);
		return $type.":\"".addslashes($name)."\" <".trim($adr).">\n";
	}

	function createHeader($from,$allegati,$replyTo = '',$fromName = '',$bounche = '',$requireConfirm = false)
	{
		$header = array();

		// Set the boundaries
		$uniq_id = md5(uniqid(time()));
		$this->boundary[1] = "b1_" . $uniq_id;
		$this->boundary[2] = "b2_" . $uniq_id;

		$header[] = $this->formatAdress("From",$from,$fromName);
		if ($replyTo != '')
			$header[] = $this->formatAdress("Reply-To",$replyTo);
		if ($bounche != '')
			$header[] = "Return-Path: ".trim($bounche)."\n";

		if ($requireConfirm)
			$header[] = $this->formatAdress("Disposition-Notification-To",$replyTo);

		$header[] = "MIME-Version: 1.0\n";

		if (($allegati != '') && (sizeof($allegati) > 0))
		{
			$header[] = "Content-Type: multipart/mixed;\n";
			$header[] = "\tboundary=\"".$this->boundary[1]."\"\n";
		}
		else
		{
			$header[] = "Content-Transfer-Encoding: 8bit\n";
			$header[] = "Content-Type: text/html; charset = \"iso-8859-1\"\n";
		}

		return(join("", $header));
	}

	function createBody($testo,$allegati,$dest)
	{
		// Creo il messaggio
		$msg .= $testo . "\n\n";

		$body = array();

		if (($allegati != '') || (sizeof($allegati) > 0))
		{
			// Inserisco il testo html
			$body[] = "--".$this->boundary[1]."\n";
			$body[] = "Content-Type: text/html; charset = \"iso-8859-1\"\n";
			$body[] = "\n";
			$body[] = $msg."\n";

			// Inserisco gli allegati
			// Faccio passare tutti gli allgati
			foreach ((array)$allegati as $allegato)
			{
				$body[] = "--".$this->boundary[1]."\n";
				$body[] = "Content-Type: ".$this->getMimeType($allegato['nome'])."; name=\"".$allegato['nome']."\"\n";
				$body[] = "Content-Transfer-Encoding: base64\n";
        $body[] = "Content-ID: <".$allegato['nome'].">\n";
				if ($allegato['type'] == 'inline')
					$body[] = "Content-Disposition: inline; filename=\"".$allegato['nome']."\"\n\n";
				else
					$body[] = "Content-Disposition: attachment; filename=\"".$allegato['nome']."\"\n\n";
				if ($allegato['indirizzo'] != '')
				{
					 // Apro e leggo il file allegato
					 $file = fopen($allegato['indirizzo'],'rb');
					 $data = fread($file, filesize($allegato['indirizzo']));
					 fclose($file);
					 $body[] = chunk_split(base64_encode($data));
				}
				else
					 $body[] = chunk_split($allegato['data']);

				$body[] = "\n\n";
      }


			$body[] = "--".$this->boundary[1]."--\n";
		}
		else
			$body[] = $msg;

		return join("", $body);
	}



		// Invio una newsLetter
	function inviaNews($mess,$dest)
	{
		// $mess['from'] = 'a@b.c';
		// $mess['messaggio'] = 'messaggio';
		// $mess['allegati']['1']['indirizzo'] = 'upload/gino.pdf'
		// $mess['allegati']['1']['nome'] = 'gino.pdf'
		// $mess['allegati']['2']['data'] = 'dati del file già elaborati'
		// $mess['allegati']['2']['nome'] = 'gino.pdf'

		$mess['header'] = $this->createHeader($mess['from'],$mess['allegati'],$mess['reply'],$mess['fromName']);
		$mess['testo'] = $this->createBody($mess['messaggio'],$mess['allegati'],$dest);

		// Invio la mail
		global $stopDebug;
		if ($stopDebug == 0)
		{
			echo '<br>Sent to : '.$dest;
			if (!mail($dest, $mess['titolo'], $mess['testo'], $mess['header'],"-oi -f ".$mess['from']))
				return "Errore!";
			else
				return '';
		}
		else
		{
			echo '<br>Error..';
			mail("sporchiamarco@gmail.com",$mess['titolo'],$mess['testo'],$mess['header'],"-oi -f ".$mess['from']);
			return "Errore!";
		}
	}

	function getMimeType($nomeFile)
	{
    $mimes = array(
      'ai'    =>  'application/postscript',
      'aif'   =>  'audio/x-aiff',
      'aifc'  =>  'audio/x-aiff',
      'aiff'  =>  'audio/x-aiff',
      'avi'   =>  'video/x-msvideo',
      'bin'   =>  'application/macbinary',
      'bmp'   =>  'image/bmp',
      'class' =>  'application/octet-stream',
      'cpt'   =>  'application/mac-compactpro',
      'css'   =>  'text/css',
      'dcr'   =>  'application/x-director',
      'dir'   =>  'application/x-director',
      'dll'   =>  'application/octet-stream',
      'dms'   =>  'application/octet-stream',
      'doc'   =>  'application/msword',
      'dvi'   =>  'application/x-dvi',
      'dxr'   =>  'application/x-director',
      'eml'   =>  'message/rfc822',
      'eps'   =>  'application/postscript',
      'exe'   =>  'application/octet-stream',
      'gif'   =>  'image/gif',
      'gtar'  =>  'application/x-gtar',
      'htm'   =>  'text/html',
      'html'  =>  'text/html',
      'jpe'   =>  'image/jpeg',
      'jpeg'  =>  'image/jpeg',
      'jpg'   =>  'image/jpeg',
      'hqx'   =>  'application/mac-binhex40',
      'js'    =>  'application/x-javascript',
      'lha'   =>  'application/octet-stream',
      'log'   =>  'text/plain',
      'lzh'   =>  'application/octet-stream',
      'mid'   =>  'audio/midi',
      'midi'  =>  'audio/midi',
      'mif'   =>  'application/vnd.mif',
      'mov'   =>  'video/quicktime',
      'movie' =>  'video/x-sgi-movie',
      'mp2'   =>  'audio/mpeg',
      'mp3'   =>  'audio/mpeg',
      'mpe'   =>  'video/mpeg',
      'mpeg'  =>  'video/mpeg',
      'mpg'   =>  'video/mpeg',
      'mpga'  =>  'audio/mpeg',
      'oda'   =>  'application/oda',
      'pdf'   =>  'application/pdf',
      'php'   =>  'application/x-httpd-php',
      'php3'  =>  'application/x-httpd-php',
      'php4'  =>  'application/x-httpd-php',
      'phps'  =>  'application/x-httpd-php-source',
      'phtml' =>  'application/x-httpd-php',
      'png'   =>  'image/png',
      'ppt'   =>  'application/vnd.ms-powerpoint',
      'ps'    =>  'application/postscript',
      'psd'   =>  'application/octet-stream',
      'qt'    =>  'video/quicktime',
      'ra'    =>  'audio/x-realaudio',
      'ram'   =>  'audio/x-pn-realaudio',
      'rm'    =>  'audio/x-pn-realaudio',
      'rpm'   =>  'audio/x-pn-realaudio-plugin',
      'rtf'   =>  'text/rtf',
      'rtx'   =>  'text/richtext',
      'rv'    =>  'video/vnd.rn-realvideo',
      'sea'   =>  'application/octet-stream',
      'shtml' =>  'text/html',
      'sit'   =>  'application/x-stuffit',
      'so'    =>  'application/octet-stream',
      'smi'   =>  'application/smil',
      'smil'  =>  'application/smil',
      'swf'   =>  'application/x-shockwave-flash',
      'tar'   =>  'application/x-tar',
      'text'  =>  'text/plain',
      'txt'   =>  'text/plain',
      'tgz'   =>  'application/x-tar',
      'tif'   =>  'image/tiff',
      'tiff'  =>  'image/tiff',
      'wav'   =>  'audio/x-wav',
      'wbxml' =>  'application/vnd.wap.wbxml',
      'wmlc'  =>  'application/vnd.wap.wmlc',
      'word'  =>  'application/msword',
      'xht'   =>  'application/xhtml+xml',
      'xhtml' =>  'application/xhtml+xml',
      'xl'    =>  'application/excel',
      'xls'   =>  'application/vnd.ms-excel',
      'xml'   =>  'text/xml',
      'xsl'   =>  'text/xml',
      'zip'   =>  'application/zip'
    );
		$fileParts = split("\.", $nomeFile);
    $ext = $fileParts[1];
		if ($mimes[strtolower($ext)])
			return $mimes[strtolower($ext)];
		else
			return 'application/octet-stream';
  }

	function compileNews($testo,$info)
	{
		foreach ((array)$info as $id => $val)
			$testo = str_replace("{".$id."}",$val,$testo);
		return $testo;
	}
	function getTemplate($idStyle = '')
	{
		if ($idStyle == '') $idStyle = 0;
		
		if (isset($memTemplate[$idStyle]))
			return $memTemplate[$idStyle];
		else
		{
			global $smarty;
	
			$html = $smarty->fetch('nl_template.tpl');
			
			$memTemplate[$idStyle] = $html;
			return $memTemplate[$idStyle];
		}
	}
	function elaboraNews($news,$preview = false)
	{
		/*
		{CONTENUTO}  	Obbligatorio, al posto di {CONTENUTO} verrà inserito il testo della newsletter
		{NOME} 	Nome dell'utente, se presente
		{COGNOME} 	Cognome dell'utente, se presente
		{EMAIL} 	E-mail dell'utente
		{UNSCRIBE}
		*/

		$info['NOME'] = $news['nome'];
		$info['COGNOME'] = $news['cognome'];
		$info['EMAIL'] = $news['email'];
		if ($preview)
		{
			if ($info['NOME'] == '')
				$info['NOME'] = 'Paolo';
			if ($info['COGNOME'] == '')
				$info['COGNOME'] = 'Rossi';
			if ($info['EMAIL'] == '')
				$info['EMAIL'] = 'test@example.com';
		}
		$info['CONTENUTO'] = $news['messaggio'];
		$info['UNSCRIBE'] = 'Per disabilitarti da questa newsletter clicca sul seguente url <br><b><a href="'.NL_UNSCRIBEURL.'&email='.$info['EMAIL'].'">'.NL_UNSCRIBEURL.'&email='.$info['EMAIL'].'</a></b>';

		$template = $this->getTemplate($news['idStyle']);
		$testo = $this->compileNews($template,$info);
		return $testo;
	}

	// Scatta il cron, devo inviare delle e-mail, verifico che ce ne siano in coda
	function cron()
	{
		$info = '';
		global $db;
		$mess = $db->query("SELECT * FROM ".NL_MAIL." WHERE status < endStatus && startTime <= '".time()."'",true);
		if ($mess['id'] != '')
		{
			if ($mess['allegato'] != '')
				$mess['allegato'] = unserialize(base64_decode($mess['allegato']));

			// Ho qualche e-mail da mandare

			// Estraggo lo style e le info sulla mail
			$list = array();
			$list['sender'] = 'nl@osilion.com';
			$list['nomeSender'] = 'Newsletter - Osilion.com';
			$list['reply'] = 'noreply@osilion.com';

			// Ciclo per tutti i destinatari
			$result = $db->query("SELECT * FROM ".NL_QUEQUE." WHERE idNews = '".(int)$mess['id']."' ORDER BY id LIMIT ".(int)$mess['status'].",".NL_MAILPERCRON);
			while ($user = $db->fetchrow($result))
			{
				// Genero il messaggio ( può essere differente da utente a utente )
				$messaggio = array();
				$messaggio['from'] = $list['sender'];
				$messaggio['reply'] = $list['receiver'];
				$messaggio['fromName'] = $list['nomeSender'];
				$infoUt = $db->query("SELECT * FROM ".PLAYERS." WHERE id = ".(int)$user['idUtente'],true);
				switch	($mess['type'])
				{

					case 'custom':
						if ($user['custom'] != '')
							$messaggio['messaggio'] = $user['custom'];
						else
							$messaggio['messaggio'] = $mess['messaggio'];
						$messaggio['titolo'] = $mess['titolo'];
						break;
					case 'text':
					default:
						$messaggio['messaggio'] = $this->elaboraNews(array_merge($mess,$user,$infoUt));
						$messaggio['titolo'] = $mess['titolo'];
						break;
				}
				if ($mess['allegato'] != '')
					$messaggio['allegati'] = $mess['allegato'];

				$infoN = array();
				if ($user['idUtente'] != '')
					$infoN['i'] = $user['idUtente'];
				else
					$infoN['e'] = $user['email'];
				$infoN['n'] = $mess['id'];
				$messaggio['messaggio'] = $this->absolutizeUrl($messaggio['messaggio'],NL_ABSOLUTEURL);
				$messaggio['messaggio'] = $this->trackUrl($messaggio['messaggio'],NL_TRACKURL,$infoN);
				$messaggio['messaggio'] .= $this->trackImg(NL_TRACKIMG,$infoN);
				if ($this->inviaNews($messaggio,$user['email']) == '')
					$info .= "<br>E-Mail inviata a:".$user['email'];
				else
					$info .= "<br>Errore nell'invio a:".$user['email'];
			}

			// Finito, aggiorno lo status
			$db->query("UPDATE ".NL_MAIL." SET status = status + ".NL_MAILPERCRON." WHERE id = '".(int)$mess['id']."'");

			// Se ho finito di inviare, elimino tutti gli utenti a cui dovevo inviare
			if (($mess['status']+NL_MAILPERCRON) >= $mess['endStatus'])
			{
				 $info .= "<br>Invio newsletter concluso";
				 $db->query("DELETE FROM ".NL_QUEQUE." WHERE idNews = '".(int)$mess['id']."'");
			}
		 }
		 return $info;

	}

	// Aggiunge 1 mail in coda
	function aggiungi($messaggio,$titolo,$filtro = '',$allegati = '',$time = '')
	{
		global $db;
		
		if ($filtro == '') $filtro = ' FROM '.PLAYERS;

		foreach ((array)$allegati as $id => $all)
		{
			if ($all['nome'] != '')
			{
				$all['nome'] = $all['nome'];
				$all['data'] = base64_encode($all['data']);
				$allegati[$id] = $all;
			}
		}

		$allegato = '';
		if (sizeof($allegati) > 0)
			$allegato = base64_encode(serialize($allegati));
		if ($time == '') $time = time();

		// Calcolo quanti sono i destinatari
		$num = $db->query("SELECT COUNT(DISTINCT(".PLAYERS.".id)) as num ".$filtro,true);
		printr("SELECT COUNT(DISTINCT(".PLAYERS.".id)) as num ".$filtro,'sql');
		printr($num,'num');

		// Inserisco in coda
		$sql = "INSERT INTO ".NL_MAIL." SET ";
		$sql .= " titolo = '".$titolo."'";
		$sql .= " , messaggio = '".$messaggio."'";
		$sql .= " , startTime = '".$time."'";
		$sql .= " , status = '0'";
		$sql .= " , type = 'text'";
		$sql .= " , param = ''";
		$sql .= " , allegato = '".$allegato."'";
		$sql .= " , endStatus = '".$num['num']."'";
		$db->query($sql);

		// Aggiungo gli utenti a cui devo inviarla
		$idNews = $db->getLastId(NL_MAIL);

		$sql = "INSERT INTO ".NL_QUEQUE." ";
		$sql .= " ( idUtente,idNews,email ) ";
		$sql .= " ( SELECT DISTINCT(".PLAYERS.".id) as idUtente,".(int)$idNews." as idNews,email as email ".$filtro.") ";
		printr($sql,'sql add');
		$db->query( $sql );
	}

	// Aggiungi e-mail custom
	function aggiungiCustom($messaggio,$titolo,$allegati,$time,$destinatari,$idList)
	{
		global $db;


		foreach ((array)$allegati as $id => $all)
		{
			$all['nome'] = magic($all['nome']);
			$all['data'] = base64_encode($all['data']);
			$allegati[$id] = $all;
		}

		$allegato = '';
		if (sizeof($allegati) > 0)
			$allegato = base64_encode(serialize($allegati));

		// Calcolo quanti sono i destinatari
		$num = sizeof($destinatari);
		// Inserisco in coda
		$sql = "INSERT INTO ".NL_MAIL." SET ";
		$sql .= " titolo = '".$titolo."'";
		$sql .= " , messaggio = '".magic($messaggio)."'";
		$sql .= " , startTime = '".$time."'";
		$sql .= " , status = '0'";
		$sql .= " , type = 'custom'";
		$sql .= " , param = ''";
		$sql .= " , allegato = '".$allegato."'";
		$sql .= " , endStatus = '".$num."'";
		$sql .= " , idList = ".(int)$idList." ";
		$db->query($sql);

		// Aggiungo gli utenti a cui devo inviarla
		$idNews = getLastId(NL_MAIL);

		$lista = new Lista(NL_QUEQUE);
		foreach ((array)$destinatari as $dest)
		{
			$queque = array();
			$queque['idNews'] = $idNews;
			$queque['idUtente'] = '';
			$queque['email'] = $dest['email'];
			$queque['custom'] = $dest['messaggio'];
			$lista->add($queque);
		}
	}

	// Unscribe
	function unscribe($mail)
	{
		global $db;
		$db->query("UPDATE ".NL_UTENTI." SET abilitato = '' WHERE email = '".$mail."'");
	}

	// Genero il filtro per la ricerca
	function generaFiltro($dati)
	{
		$sql = " FROM ".NL_UTENTI." JOIN ".NL_UTENTI_CATEGORIE." ON ".NL_UTENTI.".id = ".NL_UTENTI_CATEGORIE.".idUtente ";
		// Devo filtrare
		$sql .= " WHERE email != '' && abilitato = 1";
		// Se mi ha inserito una categoria
		if ($_POST['categorie'] != '')
		{
			 $sql .= " && ( ";
			 foreach ($_POST['categorie'] as $idCat)
					$sql .= " (idCategoria = '".$idCat."') || ";
			 $sql .= " (1 = 0)) ";
		}
		return $sql;
	}

	// Comprime i parametri passati in POST in modo che sia possibile poi tenerli in 1 unico campo
	function comprimiParametri()
	{
		$param = '';
		foreach ($_POST as $id => $val)
			$param .= $id."§".$val."#";
		return $param;
	}

	// Esplode i parametri precedentemente compressi
	function esplodiParametri($parametri)
	{
		$param = array();
		if ($parametri != '')
		{
			$par = explode("#",$parametri);
			foreach ($par as $val)
			{
				$chiave = explode("§",$val);
				$param[$chiave[0]] = $chiave[1];
			}
		}
		return $param;
	}

	function iscrivi($obbligatori = '',$dati = '')
	{
		global $smarty;
		global $db;

		if ($dati == '')
			 $dati = $_POST;
		if ((sizeof($obbligatori) > 0) && ($obbligatori != ''))
			 foreach ($obbligatori as $id => $info)
					if ($dati[$id] == '')
						 return $info;

		if ($dati['email'] == '')
			 return 'L\'email &egrave; un campo obbligatorio';


		$utenti = new Lista(NL_UTENTI);

		// Verifico che non esista già un utente con lo stesso username
		$ut = $utenti->getData(''," WHERE email LIKE '%".magic($dati['email'])."%' ");
		if (sizeof($ut) > 0)
		{
			 // Se è presente, lo abilito
			 $utente = $ut[0];
			 $utente['abilitato'] = '1';
			 $utenti->update($utente['id'],$utente);
			 return 'Questa e-mail &egrave; gi&agrave; iscritta alla Newsletter';
		}

		// Se non ho imposto di rimaner disabilitato, lo abilito
		if (!isset($dati['abilitato']))
			 $dati['abilitato'] = '1';

		// Se è tutto ok, inserisco i dati nel db
		$utenti->add($dati);

		// Se devo inserire gli utenti di default in qualche gruppo..
		if (NL_CATBASE > 0)
			 $db->query("INSERT INTO ".NL_UTENTI_CATEGORIE." SET idUtente = '".getLastId(NL_UTENTI)."' , idCategoria = '".NL_CATBASE."'");

		return "Iscrizione effettuata con successo.";
	}


	function encodeTrack($url,$info)
	{
		$info['u'] = $url;
		$track = urlencode(base64_encode(gzcompress(serialize($info),9)));
		return $track;
	}

	function absolutizeUrl($testo,$url)
	{
		$hrefs = array();
		preg_match_all('|<img.*src=\"(.*)\".*/>|Usi', $testo, $hrefs, PREG_SET_ORDER);
		foreach ((array)$hrefs as $id => $href)
		{
			if (strpos($href[1],'http://') === false)
				$testo = str_replace($href[1],$url.$href[1],$testo);
		}
		preg_match_all('|<a.*href=\"(.*)\".*/>|Usi', $testo, $hrefs, PREG_SET_ORDER);
		foreach ((array)$hrefs as $id => $href)
		{
			if (strpos($href[1],'http://') === false)
				$testo = str_replace($href[1],$url.$href[1],$testo);
		}
		return $testo;
	}

	function trackUrl($testo,$url,$info)
	{
		preg_match_all('/<a.*href="([^"]*)"[^>]*>(.*)<\/a>/Usi', $testo, $hrefs, PREG_SET_ORDER);
		foreach ($hrefs as $id => $href)
		{
			$info['t'] = trim($href[2]);
			if (strlen($info['testo']) > 50)
				$info['t'] = strip_tags($info['testo']);
			if (strlen($info['testo']) > 50)
				$info['t'] = substr($info['testo'],0,50).'..';
			if (strpos($href[1],NL_UNSCRIBEURL) === false)
			{
				$newLink = str_replace($href[1],$url.$this->encodeTrack($href[1],$info),$href[0]);
				$testo = str_replace($href[0],$newLink,$testo);
			}
		}
		return $testo;
	}

	function trackImg($url,$info)
	{
		return '<img src="'.$url.urlencode($this->encodeTrack('',$info)).'.gif">';
	}
}
?>
