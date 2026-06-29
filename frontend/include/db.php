<?php
class Db
{

	var $db_connect_id;
	var $query_result;
	var $row = array();
	var $rowset = array();
	var $num_queries = 0;
	var $in_transaction = 0;
	var $cacheQuery = '';

	// Constructor
	function Db($sqlserver, $sqluser, $sqlpassword, $database, $persistency = true)
	{
		$this->persistency = $persistency;
		$this->user = $sqluser;
		$this->password = $sqlpassword;
		$this->server = $sqlserver;
		$this->dbname = $database;


		if ($this->persistency)
			$this->db_connect_id = @mysql_pconnect($this->server, $this->user, $this->password);
		else
			$this->db_connect_id = @mysql_connect($this->server, $this->user, $this->password,true);	
		
		if( $this->db_connect_id )
		{
			if( $database != "" )
			{
				$this->dbname = $database;
				$dbselect = mysql_select_db($this->dbname);

				if( !$dbselect )
				{
					mysql_close($this->db_connect_id);
					$this->db_connect_id = $dbselect;
				}
			}

			return $this->db_connect_id;
		}
		else
			return false;
	}

	// Other base methods
	function close()
	{
		if( $this->db_connect_id )
		{
			//
			// Commit any remaining transactions
			//
			if( $this->in_transaction )
			{
				mysql_query("COMMIT", $this->db_connect_id);
			}

			return mysql_close($this->db_connect_id);
		}
		else
			return false;
	}
	// Base query method
	function query($query = "", $fetch = false, $transaction = FALSE)
	{
		global $debug;

		// Remove any pre-existing queries
		unset($this->query_result);

		if( $query != "" )
		{
			$this->num_queries++;
			$this->cacheQuery .= '
			'.$query;

			if( $transaction == BEGIN_TRANSACTION && !$this->in_transaction )
			{
				$result = mysql_query("BEGIN", $this->db_connect_id);
				if(!$result)
				{
					$debug->add($query."\n<b>Mysql Error:</b>".mysql_error());
					return false;
				}

				$this->in_transaction = TRUE;
			}

			$this->query_result = mysql_query($query, $this->db_connect_id);
		}
		else
		{
			if( $transaction == END_TRANSACTION && $this->in_transaction )
			{
				$result = mysql_query("COMMIT", $this->db_connect_id);
			}
		}

		if( $this->query_result )
		{
			unset($this->row[$this->query_result]);
			unset($this->rowset[$this->query_result]);

			if( $transaction == END_TRANSACTION && $this->in_transaction )
			{
				$this->in_transaction = FALSE;

				if ( !mysql_query("COMMIT", $this->db_connect_id) )
				{
					mysql_query("ROLLBACK", $this->db_connect_id);
					$debug->add($query."\n<b>Mysql Error:</b>".mysql_error());
					return false;
				}
			}

			if($fetch)
				return $this->fetchrow($this->query_result);
			else
				return $this->query_result;
		}
		else
		{
			if( $this->in_transaction )
			{
				mysql_query("ROLLBACK", $this->db_connect_id);
				$this->in_transaction = FALSE;
			}
			$debug->add($query."\n<b>Mysql Error:</b>".mysql_error());
			return false;
		}
	}

	// Aggiunge ad un array passato come parametro un array per ogni riga
	function fillArray($query,&$array)
	{
		$result = $this->query($query);
		while ($temp = $this->fetchrow($result))
			$array[] = $temp;
	}
	// Ritorna un array contenente tutte le righe del db che corrispondono alla query passata
	function getData($query)
	{
		$array = array();
		$result = $this->query($query);
		while ($temp = $this->fetchrow($result))
			$array[] = $temp;
		return $array;
	}

	// Other query methods
	function numrows($query_id = 0)
	{
		if( !$query_id )
			$query_id = $this->query_result;

		return ( $query_id ) ? mysql_num_rows($query_id) : false;
	}

	function affectedrows()
	{
		return ( $this->db_connect_id ) ? mysql_affected_rows($this->db_connect_id) : false;
	}

	function numfields($query_id = 0)
	{
		if( !$query_id )
			$query_id = $this->query_result;

		return ( $query_id ) ? mysql_num_fields($query_id) : false;
	}

	function fieldname($offset, $query_id = 0)
	{
		if( !$query_id )
			$query_id = $this->query_result;

		return ( $query_id ) ? mysql_field_name($query_id, $offset) : false;
	}

	function fieldtype($offset, $query_id = 0)
	{
		if( !$query_id )
			$query_id = $this->query_result;

		return ( $query_id ) ? mysql_field_type($query_id, $offset) : false;
	}

	function fetchrow($query_id = 0)
	{
		if( !$query_id )
			$query_id = $this->query_result;

		if( $query_id )
		{
			$this->row[$query_id] = mysql_fetch_array($query_id, MYSQL_ASSOC);
			return $this->row[$query_id];
		}
		else
			return false;
	}

	function fetchrowset($query_id = 0)
	{
		if( !$query_id )
			$query_id = $this->query_result;

		if( $query_id )
		{
			unset($this->rowset[$query_id]);
			unset($this->row[$query_id]);

			while($this->rowset[$query_id] = mysql_fetch_array($query_id, MYSQL_ASSOC))
				$result[] = $this->rowset[$query_id];

			return $result;
		}
		else
			return false;
	}

	function fetchfield($field, $rownum = -1, $query_id = 0)
	{
		if( !$query_id )
			$query_id = $this->query_result;

		if( $query_id )
		{
			if( $rownum > -1 )
				$result = mysql_result($query_id, $rownum, $field);
			else
			{
				if( empty($this->row[$query_id]) && empty($this->rowset[$query_id]) )
				{
					if( $this->sql_fetchrow() )
						$result = $this->row[$query_id][$field];
				}
				else
				{
					if( $this->rowset[$query_id] )
						$result = $this->rowset[$query_id][0][$field];
					else if( $this->row[$query_id] )
						$result = $this->row[$query_id][$field];
				}
			}
			return $result;
		}
		else
			return false;
	}

	function rowseek($rownum, $query_id = 0)
	{
		if( !$query_id )
			$query_id = $this->query_result;
		return ( $query_id ) ? mysql_data_seek($query_id, $rownum) : false;
	}

	function lastInsId()
	{
		$res = $this->query("SELECT LAST_INSERT_ID() as id",true);
		return $res['id'];
	}

	function freeresult($query_id = 0)
	{
		if( !$query_id )
			$query_id = $this->query_result;

		if ( $query_id )
		{
			unset($this->row[$query_id]);
			unset($this->rowset[$query_id]);

			mysql_free_result($query_id);

			return true;
		}
		else
			return false;
	}

	function error()
	{
		$result['message'] = mysql_error($this->db_connect_id);
		$result['code'] = mysql_errno($this->db_connect_id);
		return $result;
	}
	function getLastId($table,$id_name = 'id')
	{
		$res = $this->query("SELECT ".$id_name." as id FROM ".$table." ORDER BY ".$id_name." DESC",true);
		return $res['id'];
	}
}
?>
