<?php				
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

$ch = '';
function getPage($url,$post = '',$get = '')
{
	global $ch;
	if ($ch == '') $ch  = curl_init();

	$user_agent = 'Mozilla/5.0 (Windows; U;
		Windows NT 5.1; ru; rv:1.8.0.9) Gecko/20061206 Firefox/1.5.0.9';
	$header = array(
					"Accept: text/xml,application/xml,application/xhtml+xml,
					text/html;q=0.9,text/plain;q=0.8,image/png,*/*;q=0.5",
					"Accept-Language: it-it,it;q=0.7,en-us;q=0.5,en;q=0.3",
					"Accept-Charset: windows-1251,utf-8;q=0.7,*;q=0.7",
					"Keep-Alive: 300");

	if (($post != '') && (sizeof($post) > 0))
	{
		$pT = array();
		foreach ($post as $id => $val)
			$pT[] = urlencode($id).'='.urlencode($val);
		if (sizeof($pT) > 0)
			curl_setopt ($ch, CURLOPT_POSTFIELDS, implode("&",$pT));
	}

	curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt ($ch, CURLOPT_HTTPHEADER, $header);
	curl_setopt ($ch, CURLOPT_USERAGENT, $user_agent);
	curl_setopt ($ch, CURLOPT_FOLLOWLOCATION, 1);
	curl_setopt ($ch, CURLOPT_POST, 1);

	if (($get != '') && (sizeof($get) > 0))
	{
		$pT = array();
		foreach ($get as $id => $val)
			$pT[] = urlencode($id).'='.urlencode($val);
		$url .= '?'.implode("&",$pT);
	}

	curl_setopt($ch, CURLOPT_URL,$url);
	return curl_exec ($ch);
}

// Estraggo i vari server e faccio 1 check sui vari cron
$server = $db->getData("SELECT * FROM ".SERVER." ",true);
foreach ($server as $serv)
{
	$page = getPage($serv['num'].'.osilion.com/common.php?numEv=true');
	if ($page == '')
	{
		echo '<br>'.$serv['num'].' no reply';
	}
	elseif (is_numeric($page))
	{
		if ($page > 0)
			echo '<br>'.$serv['num'].' got '.$page.' events';
		else
			echo '<br>'.$serv['num'].' - no event ('.$page.')';
	}
	else
	{
		echo '<br>'.$serv['num'].' got a error: ';
		//echo '<br>'.$page;
	}
}

?>
