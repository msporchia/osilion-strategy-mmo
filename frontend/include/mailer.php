<?
include('mailer/mailer.php');
class Mailer
{
	 public $smartyInt = '';

   // Costruttore
   function Mailer()
	 {
			global $smarty;
			// Creo uno smarty interno con cui fare le elaborazioni dei template per le mail
			$this->smartyInt = new Smarty;
			$this->smartyInt->template_dir = $smarty->template_dir;
			$this->smartyInt->compile_dir = $smarty->compile_dir;
			$this->smartyInt->config_dir = $smarty->config_dir;
			$this->smartyInt->cache_dir = $smarty->cache_dir;
			$this->smartyInt->left_delimiter = $smarty->left_delimiter;
			$this->smartyInt->right_delimiter = $smarty->right_delimiter;
	 }

	 function invia($from,$to,$title,$message,$allegati = '',$fromName = '')
	 {
			$transport = Swift_SmtpTransport::newInstance('localhost');
			//$transport = Swift_SendmailTransport::newInstance();
			$message = Swift_Message::newInstance()
				->setReturnPath('noreply@osilion.com')
				->setTo($to)
				->setFrom($from)
				->setSubject($title)
				->setBody($message, 'text/html');
			$mailer = Swift_Mailer::newInstance($transport);
			return $mailer->send($message);
	 }

	 function getSmarty()
	 {
			return $this->smartyInt;
	 }

	 function checkMail($mail)
	 {
			return true;
	 }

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

		if (($allegati != '') && (sizeof($allegati) > 0))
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
	function inviaEsteso($mess)
	{
    if ($mess['allegati'] == '')
      $mess['allegati'] = array();
		$mess['header'] = $this->createHeader($mess['from'],$mess['allegati'],$mess['reply'],$mess['fromName']);
		$mess['testo'] = $this->createBody($mess['messaggio'],$mess['allegati'],$mess['to']);

		// Invio la mail
		global $stopDebug;
		if ($stopDebug == 0)
		{
			echo "Header: '"."-f ".$mess['from'];
			echo '<br>Head:'.$mess['header'];
			echo '<br>To:'.$mess['to'];
			echo '<br>Titolo:'.$mess['titolo'];
			echo '<br>Testo:'.$mess['testo'];
			mail($mess['to'], $mess['titolo'], $mess['testo'], $mess['header']);
			mail($mess['to'], $mess['titolo'].' - with -f', $mess['testo'], $mess['header'],"-f ".$mess['from']);
			return;
			if (!mail($mess['to'], $mess['titolo'], $mess['testo'], $mess['header'],"-f ".$mess['from']))
				return "Errore!";
			else
				return '';
		}
		else
		{
			mail("sporchiamarco@gmail.com",$mess['titolo'],$mess['testo'],$mess['header'],"-f ".$mess['from']);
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
  
}
?>
