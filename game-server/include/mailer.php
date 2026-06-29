<?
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

	 function invia($from,$to,$title,$message,$allegati = '')
	 {
			$mess = array();
			$mess['from'] = $from;
			$mess['messaggio'] = $message;
			$mess['titolo'] = $title;
			$mess['allegati'] = $allegati;

			if (is_array($to))
			{
				 foreach ((array)$to as $destinatario)
				 {
						$mess['to'] = $destinatario;
						$this->inviaEsteso($mess);
				 }
			}
			else
			{
				 $mess['to'] = $to;
				 $this->inviaEsteso($mess);
			}
	 }

	 function getSmarty()
	 {
			return $this->smartyInt;
	 }

	 function checkMail($mail)
	 {
			return true;
	 }

   function inviaEsteso(&$mess)
   {
      // $mess['from'] = 'a@b.c';
			// $mess['to'] = 'c@d.e';
			// $mess['titolo'] = 'titolo';
      // $mess['messaggio'] = 'messaggio';
      // $mess['allegati']['1']['indirizzo'] = 'upload/gino.pdf'
      // $mess['allegati']['1']['nome'] = 'gino.pdf'

      // Creo 2 variabili che riempirò più avanti...
      $headers = "From: " . $mess['from'];
      $msg = "";

      // Genero il "separatore"
      // Serve per dividere, appunto, le varie parti del messaggio.
      // Nel nostro caso separerà la parte testuale dall'allegato
      $semi_rand = md5(time());
      $mime_boundary = "==Multipart_Boundary_x{$semi_rand}x";

	    // Aggiungo le intestazioni necessarie per l'allegato
      $headers .= "\nMIME-Version: 1.0\n";
      $headers .= "Content-Type: multipart/mixed;\n";
      $headers .= " boundary=\"{$mime_boundary}\"";

      // Definisco il tipo di messaggio (MIME/multi-part)
      $msg .= "This is a multi-part message in MIME format.\n\n";

      // Metto il separatore
      $msg .= "--{$mime_boundary}\n";

      // Questa è la parte "testuale" del messaggio
      $msg .= "Content-Type: text/html; charset=\"utf-8\"\n"; // HTML
      $msg .= "Content-Transfer-Encoding: 7bit\n\n";

			$msg .= $mess['messaggio'] . "\n\n";

      // Faccio passare tutti gli allgati
      if (($mess['allegati'] != '') && (sizeof($mess['allegati']) != 0))
      {
      	foreach ($mess['allegati'] as $allegato)
      	{
      	  // Metto il separatore
      	  $msg .= "--{$mime_boundary}\n";

      	  // Apro e leggo il file allegato
      	  $file = fopen($allegato['indirizzo'],'rb');
      	  $data = fread($file, filesize($allegato['indirizzo']));
      	  fclose($file);

      	  // Adatto il file al formato MIME base64 usando base64_encode
      	  $data = chunk_split(base64_encode($data));


      	  // Aggiungo l'allegato al messaggio
      	  $msg .= "Content-Disposition: attachment;\n";
      	  $msg .= " filename=\"".$allegato['nome']."\"\n";
      	  $msg .= "Content-Transfer-Encoding: base64\n\n";
      	  $msg .= $data . "\n\n";
         }
      }

      // chiudo con il separatore
      $msg .= "--{$mime_boundary}--\n";

      $mess['testo'] = $msg;
      $mess['header'] = $headers;

      // Invio la mail
      if (!mail($mess['to'], $mess['titolo'], $mess['testo'], $mess['header']))
			   return "Errore!";
      else
         return '';
   }
}
?>
