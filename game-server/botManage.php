<?php
$isBot = true; 
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

class Process
{
	public $command = false;
	public $name = false;

	public function Process($command=false,$name=false)
	{
		$this->command = $command;
		$this->name = $name;
	}

	public function start($force = false,$debug = false)
	{
		if (($this->command != false) && (($this->getStatus() != 'Running') || ($force)))
		{
			if (!$debug)
				exec($this->command." > /dev/null &",$out);
			else
				exec($this->command." &> ".$debug." &",$out);

			return "Started";
		}
		else
			return "Already Running";
	}

	public function getPid()
	{
		$ret = exec("ps -e | grep ".addslashes($this->name),$out);
		$stat = split(" ",$ret);
		return $stat[0];
	}

	public function getStatus()
	{
		$pid = $this->getPid();
		if ($pid != '')
			return 'Running';
		else
			return 'Stopped';
	}

	public function processInfo()
	{
		exec("ps -aux | grep ".addslashes($this->name),$out);
		return $out[0];
	}

	public function kill()
	{
		$pid = $this->getPid();
		if ($pid != '')
		{
			echo 'Killed';
			exec('kill '.$pid);
		}
		else
			echo 'No process';
	}
}

class BotInfo
{
	public function getStatus()
	{
		global $memcache;

		$status = array();
		$status['status'] = $memcache->get(SERVERNAME.':bot:status');
		$status['lastUpdate'] = $memcache->get(SERVERNAME.':bot:lastUpdate');
		$status['lastCheck'] = $memcache->get(SERVERNAME.':bot:lastCheck');
		$status['memoryUsage'] = $memcache->get(SERVERNAME.':bot:memoryUsage');
		return $status;
	}
	public function stop()
	{
		global $memcache;
		$memcache->set(SERVERNAME.':bot:command','stop',false,0);
	}
	public function pause()
	{
		global $memcache;
		$memcache->set(SERVERNAME.':bot:command','pause',false,0);
	}
	public function start()
	{
		global $memcache;
		$memcache->set(SERVERNAME.':bot:command','play',false,0);
	}
	public function restart()
	{
		global $memcache;
		$memcache->set(SERVERNAME.':bot:command','restart',false,0);
	}
	public function eventiInAttesa()
	{
		global $db;
		return $db->query("SELECT COUNT(*) as num FROM ".CRON." WHERE cron <= ".time(),true);
	}
	public function prossimiEventi($sec = 10)
	{
		global $db;
		return $db->query("SELECT COUNT(*) as num FROM ".CRON." WHERE cron <= ".(time()+$sec),true);
	}
	public function dettagliEventiInAttesa($sec = 10)
	{
		global $db;
		return $db->getData("SELECT * FROM ".CRON." WHERE cron <= ".(time()+$sec));
	}
}

$memcache = new Memcache;
$memcache->connect('localhost', 11211) or die ("Could not connect");

// You may use status(), start(), and stop(). notice that start() method gets called automatically one time.
$process = new Process('php '.FOLDER.'cron.php','php');
$bot = new BotInfo();

$process->processInfo();
$info = '';
if ($_GET['mode'] == 'start')
	$info = $process->start();
if ($_GET['mode'] == 'startDebug')
	$info = $process->start(false,FOLDER.'debug.html');
if ($_GET['mode'] == 'forceStart')
	$info = $process->start(true,FOLDER.'debug.html');
if ($_GET['mode'] == 'kill')
	$info =  $process->kill();
if ($_GET['mode'] == 'stop')
	$info =  $bot->stop();
if ($_GET['mode'] == 'pause')
	$info =  $bot->pause();
if ($_GET['mode'] == 'play')
	$info =  $bot->start();
if ($_GET['mode'] == 'restart')
	$info = $bot->restart();
if ($_GET['mode'] == 'reset')
	$memcache->set(SERVERNAME.':bot:numChild',0, false, 0);

$smarty->assign("pStatus",$process->getStatus());
$smarty->assign("pInfo",$process->processInfo());
$smarty->assign("info",$info);
$smarty->assign("bStatus",$bot->getStatus());
$smarty->assign("bWaiting",$bot->eventiInAttesa());
$smarty->assign("bNextWaiting",$bot->prossimiEventi());
$smarty->assign("detailWaiting",$bot->dettagliEventiInAttesa());
$smarty->display("bot.tpl");

echo '<br><br>'.$memcache->get(SERVERNAME.':bot:numChild').' child!';

?>
