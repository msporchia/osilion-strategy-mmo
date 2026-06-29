<?php				
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');
$numPerCron = 10;
$mails = $db->getData("SELECT * FROM nl_cron_mail ORDER BY id LIMIT 0,".$numPerCron);

include('include/mailer.php');
$mailer = new Mailer();

$sender = array('noreply@osilion.com' => 'Osilion - NoReply');
foreach ($mails as $mail)
{
	// Estraggo l'e-mail dato il player
	$play = $db->query("SELECT * FROM ".PLAYERS." WHERE id = ".(int)$mail['idPlayer'],true);
	if ($play['nl_server'] > 0)
	{
		echo '<br>invio a '.$play['email'].' - '.$mail['titolo'];
		$mailer->invia($sender,$play['email'],$mail['titolo'],$mail['testo']);
	}
	$db->query("DELETE FROM nl_cron_mail WHERE id = ".(int)$mail['id']);
}
?>
