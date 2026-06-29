<?php
ini_set("memory_limit","-1");
set_time_limit(0);

if (true)
{
	function get_memory_get_usage()
	{
		$pid = getmypid();
		exec("ps -o rss -p $pid", $output);
		return $output[1] *1024;
	}

}

// Importo tutto quel che mi serve, connessione al db etc
$isBot = true;
include('common.php');

$memcache = new Memcache;
$memcache->connect('localhost', 11211) or die ("Could not connect");


define('STOP',10);
define('RESTART',9);
define('PAUSE',5);
define('RUN',1);

$i = 0;
$numWait = 0;
$status = RUN;
$oldStatus = $status;
$updateNum = 0;

$time = 0;
$info = $memcache->get(SERVERNAME.':bot:command');
if ($info == 'stop')
	$status = STOP;
else
	$memcache->set(SERVERNAME.':bot:status','running', false, 0);

$memcache->set(SERVERNAME.':bot:status','running', false, 0);

while(($status != STOP && $status != RESTART))
{
	if ($status == PAUSE)
	{
		// Segno che poi devo cercare subito se ci sono nuove istruzioni
		$numWait = 20;
		// Aspetto 5 secondi visto che sono in pausa
		usleep(2000000);
	}
	elseif ($status == RUN)
	{
		$time = time();
		$cron->check();
		$res = $memcache->replace(SERVERNAME.':bot:lastCheck', $time, false, 0);
		if ($res == false)
			$memcache->set(SERVERNAME.':bot:lastCheck', $time, false, 0);
		$res = $memcache->replace(SERVERNAME.':bot:updateNum', (($updateNum++)%100000), false, 0);
		if ($res == false)
			$memcache->set(SERVERNAME.':bot:updateNum', (($updateNum++)%100000), false, 0);
		// wait for 0.1 seconds
		// potrei incodare nel mentre, quindi è meglio che aggiorno spesso, tanto male che vada
		// entra e trova vuoto ed esce subito..
		usleep(100000);
	}
	$numWait++;
	if ($numWait > 20)
	{
		// Ogni tanto controllo se ci sono novità..

		// Verifico che non ci sia il comando di stop
		$info = $memcache->get(SERVERNAME.':bot:command');
		if ($info == 'play')
		{
			$status = RUN;
			if ($oldStatus != $status)
			{
				$oldStatus = $status;
				$memcache->set(SERVERNAME.':bot:status','running', false, 0);
			}
		}
		elseif ($info == 'stop')
		{
			$status = STOP;
			if ($oldStatus != $status)
			{
				$oldStatus = $status;
				$memcache->set(SERVERNAME.':bot:status','stopped', false, 0);
			}
		}
		elseif ($info == 'pause')
		{
			$status = PAUSE;
			if ($oldStatus != $status)
			{
				$oldStatus = $status;
				$memcache->set(SERVERNAME.':bot:status','paused', false, 0);
			}
		}
		elseif ($info == 'restart')
		{
			$status = RESTART;
		}

		// Aggiorno lo stato del bot
		$memcache->set(SERVERNAME.':bot:lastUpdate', time(), false, 0);
		// Segno quanta memoria sto utilizzando
		$memcache->set(SERVERNAME.':bot:memoryUsage',get_memory_get_usage(),false,0);
		$numWait = 0;
		if (get_memory_get_usage() > 15000000)
		{
			// Forzo il restart, sto consumando troppo
			$status = RESTART;
			$memcache->set(SERVERNAME.':bot:memoryUsageAtRestart',get_memory_get_usage(), false, 0);
			// $memcache->set(SERVERNAME.':bot:status','restart', false, 0);
		}
	}

/*
	if ($status == RESTART)
	{
		// Chiudo la connessione al db, altrimenti rimarrebbe aperta
		$db->close();
	  $pid = pcntl_fork();

    if (!$pid)
		{
      sleep(1);
      // Sono il figlio!
			$status = RUN;

			// La ricreo, altrimenti essendo 1 processo diverso non avrei la connessione
			$db = new Db(DB_HOST,DB_USER,DB_PASS,DB_NAME, false);


			$numFiglio = $memcache->get(SERVERNAME.':bot:numChild');
			$memcache->set(SERVERNAME.':bot:numChild',($numFiglio+1), false, 0);
    }
	}
*/
}

if ($status == RESTART)
{
	$db->close();
	$numFiglio = $memcache->get(SERVERNAME.':bot:numChild');
	$memcache->set(SERVERNAME.':bot:numChild',($numFiglio+1), false, 0);

	exec('php '.FOLDER.'cron.php &> '.FOLDER.'debug.html &',$out);
}
//	pclose(popen('php '.FOLDER.'cron.php &> '.FOLDER.'debug.html &', 'r'));


// pcntl_exec('php '.FOLDER.'cron.php &> '.FOLDER.'debug.html &');
?>
