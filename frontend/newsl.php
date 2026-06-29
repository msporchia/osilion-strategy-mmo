<?php				
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');
if (!$masterLogin->isLogged())
  redirect("/");
if (!$masterLogin->user['admin'] > 0)
	redirect("/");
	
include('include/mailer.php');
$mailer = new Mailer();
$mSmarty = $mailer->getSmarty();
$testo = $mSmarty->fetch('nl_template.tpl');

$numMail = 10;
$email = $db->getData("SELECT * FROM nl_test WHERE sent = 0 LIMIT 0,".$numMail);
foreach ((array)$email as $eml)
{
	$mailer->invia(array('noreply@osilion.com' => 'Osilion - NoReply'),$eml['email'],'Osilion - Inizia Shadow Valley!',$testo);
	$db->query("UPDATE nl_test SET sent = 1 WHERE id = ".(int)$eml['id']);
	echo '<br>Sent to: '.$eml['email'];
}
$tot = $db->query("SELECT COUNT(*) as num FROM nl_test WHERE sent = 1",true);
echo '<br><br>Inviate: '.$tot['num'];
$tot = $db->query("SELECT COUNT(*) as num FROM nl_test WHERE sent = 0",true);
echo '<br>Da inviare: '.$tot['num'];

?>
