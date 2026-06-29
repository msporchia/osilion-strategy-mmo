<?php
$db_log = array();
class Db
{

	var $db;
	var $query_result;
	var $num_queries = 0;
	var $in_transaction = 0;
	var $cacheQuery = '';
	var $tables = array(); // Struttura delle varie tabelle, estratta a necessità

	// Constructor
	function Db($sqlserver, $sqluser, $sqlpassword, $database, $persistency = true)
	{
		$this->persistency = $persistency;
		$this->user = $sqluser;
		$this->password = $sqlpassword;
		$this->server = $sqlserver;
		$this->dbname = $database;

		if ($this->persistency) $this->server = 'p:'.$this->server;
		$this->db = @new mysqli($this->server, $this->user, $this->password, $this->dbname);
    $this->db->set_charset("utf8");
		
		if (!$this->db->connect_error)
		{
			if( $database != "" )
			{
				$this->dbname = $database;
				if(!$this->db->select_db($this->dbname))
				{
					printr($this);
					echo 'no select?';
					$this->db->close();
				}
			}
			return true;
		}
		else
		{
			echo 'no connect?';
			return false;
		}
	}

	// Other base methods
	function close()
	{
		if ($this->db) return $this->db->close();
		else return false;
	}
	// Base query method
	function query($query = "", $fetch = false, $transaction = FALSE)
	{
		global $debug;
		$this->log_query($query);

		// Remove any pre-existing queries
		unset($this->query_result);

		if( $query != "" )
		{
			$this->num_queries++;
			$this->cacheQuery .= '
			'.$query;

			$this->query_result = $this->db->query($query);
		}
		if( $this->query_result )
		{
			if($fetch)
				return $this->query_result->fetch_assoc();
			else
				return $this->query_result;
		}
		else
		{
			$debug->add($query."\n<b>Mysql Error:</b>".$this->db->error);
			return false;
		}
	}
	
	function log_query($sql)
	{
		global $db_log;
		$db_log[] = $sql;
	}

	// Aggiunge ad un array passato come parametro un array per ogni riga
	function fillArray($query,&$array)
	{
		$result = $this->query($query);
		if ($result)
		{
			$array = array();
			while ($row = $result->fetch_assoc())
					$array[] = $row;
			//$array = $result->fetch_all();
		}
		else
			$array = array();
	}
	// Ritorna un array contenente tutte le righe del db che corrispondono alla query passata
	function getData($query)
	{
		$result = $this->query($query);
		if ($result)
		{
			$ret = array();
			while ($row = $result->fetch_assoc())
					$ret[] = $row;
			return $ret;
			//return $result->fetch_all(MYSQLI_ASSOC);
		}
		return array();
	}

	// Other query methods
	function numrows()
	{
		return $this->db->affected_rows;
	}

	function lastInsId()
	{
		$res = $this->query("SELECT LAST_INSERT_ID() as id",true);
		return $res['id'];
	}

	function error()
	{
		$result['message'] = $this->db->error;
		$result['code'] = $this->db->errno;
		return $result;
	}
	function getLastId($table,$id_name = 'id')
	{
		$res = $this->query("SELECT ".$id_name." as id FROM `".$table."` ORDER BY ".$id_name." DESC",true);
		return $res['id'];
	}
	function getNextId($table)
	{
		$next = $this->query("SELECT Auto_increment as id FROM information_schema.tables WHERE table_name='".$table."'",true);
		return $next['id'];
	}
	
	function getDetail($table,$id)
	{
		return $this->query("SELECT * FROM `".$table."` WHERE id = ".(int)$id,true);
	}
	
	function getDataType($table,$field)
	{
		$stru = $this->getDbStruct($table);
		if ($stru == array()) return '';
		else return $stru[$field];
	}
	
	function getDbStruct($table)
	{
		if ($this->tables[$table] != '')	return $this->tables[$table];

		// Remove any pre-existing queries
		unset($this->query_result);
		$this->query_result = $this->db->query('SHOW COLUMNS FROM `'.$table.'`');
		if( $this->query_result )
		{
			//$cVal = $this->query_result->fetch_all(MYSQLI_ASSOC);
			$cVal = array();
			while ($row = $this->query_result->fetch_assoc())
					$cVal[] = $row;
			$tab = array();
			foreach ((array)$cVal as $val)
				$tab[$val['Field']] = $val['Type'];
			$this->tables[$table] = $tab;
		}
		else
			$this->tables[$table] = array();

		return $this->tables[$table];
	}
	
	function prefixWildSelect($table,$prefix = '')
	{
		// Se nn mi passa il prefisso, uso il nome della tabella
		if ($prefix == '') $prefix = $table;
		
		// Estraggo la struttura del db
		$stru = $this->getDbStruct($table);
		// Se ho un errore torno vuoto.. avrà un errore sulla query, ma la prossima volta impara
		// e mi da la tabella giusta
		if ($stru == array())
			return '';
		else
		{
			$field = array();
			foreach ((array)$stru as $campo => $type)
			{
				$field[] = $table.'.'.$campo.' as '.$prefix.'_'.$campo;
			}
			return implode(",",$field);
		}
	}

	function getRandomId($table,$nomeId = 'id')
	{
		global $db;
		// Cerco 1 categoria a caso
		$sql = 'SELECT r1.'.$nomeId;
		$sql .= ' FROM '.$table.' AS r1 JOIN ';
		$sql .= ' (SELECT (RAND() * (SELECT MAX('.$nomeId.') FROM '.$table.')) AS '.$nomeId.') AS r2 ';
		$sql .= ' WHERE r1.'.$nomeId.' >= r2.'.$nomeId.' ORDER BY r1.'.$nomeId.' ASC	 LIMIT 1';
		$dat = $this->query($sql,true);
		return $dat[$nomeId];
	}

}
?>
