<?php
class Debug
{
	function add($message)
	{
		global $stopDebug;
		// Ottengo il trace dell'errore
		$debugTrace = $this->getDebugInfo($message);

		if ($stopDebug < 3)
		{
			// Unico ciclo
			$stopDebug++;

			// Aggiungo l'errore al db
			$id = $this->addError($debugTrace);
			if (DEBUG)
				echo $debugTrace;
		}
	}

	function addError($message)
	{
		global $db;
		if ($db)
		{
			$db->query("INSERT INTO ".DEBUGTRACE." SET debug = '".addslashes($message)."'");
			return $db->getLastId(DEBUGTRACE);
		}
		return "NoDB";
	}

	function getDebugInfo($message)
	{
		$s = '';
		$MAXSTRLEN = 300;

		$s = "<pre align=left>";
		$traceArr = debug_backtrace();
		array_shift($traceArr);
		array_shift($traceArr);
		$tabs = sizeof($traceArr)-1;
		foreach($traceArr as $arr)
		{
			 $s .= "<b>";
			 for ($i=0; $i < $tabs; $i++) $s .= ' &nbsp; ';
			 $tabs -= 1;
			 if (isset($arr['class'])) $s .= $arr['class'].'.';
			 $args = array();
			 if(!empty($arr['args'])) foreach($arr['args'] as $v)
			 {
					if (is_null($v)) $args[] = 'null';
					else if (is_array($v)) $args[] = 'Array['.sizeof($v).']';
					else if (is_object($v)) $args[] = 'Object:'.get_class($v);
					else if (is_bool($v)) $args[] = $v ? 'true' : 'false';
					else
					{
						$v = (string) @$v;
						$str = htmlspecialchars(substr($v,0,$MAXSTRLEN));
						if (strlen($v) > $MAXSTRLEN) $str .= '...';
						$args[] = "\"".$str."\"";
					}
			 }
			 $s .= $arr['function'].'</b>('.implode(', ',$args).')';
			 $Line = (isset($arr['line'])? $arr['line'] : "unknown");
			 $File = (isset($arr['file'])? $arr['file'] : "unknown");
			 $s .= "<font color='gray'><i> # line ".$Line.", file: ".$File."</i></font>\n";
		}
		$s .= "<b>Info</b>:".$message.'</pre>';
		return $s;
	}
}

function error($type, $msg, $file, $line, $context)
{
	if ($type ==  E_NOTICE)
		return;
	if ($type == 2048)
		return;
	if (error_reporting() == 0) 	// Muted error ( @ )
		return;

	global $debug;
	echo $debug->add("");
}
?>
