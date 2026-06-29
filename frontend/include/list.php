<?

function magic($stringa)
{
  if (!get_magic_quotes_gpc())
		$stringa = addslashes($stringa);
  return $stringa;
}

class Lista
{
	 var $table;

   // Costruttore
   function Lista($table)
	 {
			$this->table = $table;
	 }

	 // Ritorno i dati di una singola riga
	 function getDetail($id,$nomeId = 'id')
	 {
			global $db;
			return $db->query("SElECT * FROM ".$this->table." WHERE ".$nomeId." = '".(int)$id."'",true);
	 }

	 function delete($idRecord)
	 {
			global $db;
			$db->query(" DELETE FROM ".$this->table." WHERE id = '".(int)$idRecord."'");
	 }

	 function add($dati,$campi = '',$ignore = '')
	 {
			global $db;

			if ($ignore == '')
				 $ignore = array();

			// Se non specifico niente, devo aggiungere tutti i campi che mi ha passato nei dati
			if ($campi == '')
			{
				 $campi = array();
				 foreach ($dati as $id => $dato)
						$campi[] = $id;
			}

			// Ottengo tutte le colonne dei dati
			$campiValidi = array();
      $cVal = $db->getData("SHOW COLUMNS FROM ".$this->table);
			foreach ((array)$cVal as $info)
				 $campiValidi[] = $info['Field'];

			// Aggiungo nell'add tutti i campi che ha specificato ( se non sono nella lista di ignore )
			$sqlDati = '';
			foreach ($campi as $campo)
				 if ((!in_array($campo,$ignore)) && (in_array($campo,$campiValidi)))
						if ($sqlDati == '')
							 $sqlDati .= $campo." = '".magic($dati[$campo])."'";
						else
							 $sqlDati .= ",".$campo." = '".magic($dati[$campo])."'";

			if ($sqlDati != '')
			{
				 // Preparo la query
				 $sql = " INSERT INTO ".$this->table." SET ".$sqlDati;
				 // Eseguo
				 $db->query($sql);

				 return $sql;
			}
			else
				 return "Nessun dato passato";

	 }

	 function update($idRecord,$dati,$campi = '',$ignore = '',$where = '',$nomeId = 'id',$showDebug = false)
	 {
			global $db;

			if ($ignore == '')
				 $ignore = array();

			// Se non specifico niente, devo aggiungere tutti i campi che mi ha passato nei dati
			if ($campi == '')
			{
				 $campi = array();
				 foreach ($dati as $id => $dato)
						$campi[] = $id;
			}

			// Ottengo tutte le colonne dei dati
			$campiValidi = array();
      $cVal = $db->getData("SHOW COLUMNS FROM ".$this->table);
			foreach ((array)$cVal as $info)
				 $campiValidi[] = $info['Field'];

			// Aggiungo nell'update tutti i campi che ha specificato ( se non sono nella lista di ignore )
			$sqlDati = '';
			foreach ($campi as $campo)
				 if ((!in_array($campo,$ignore)) && (in_array($campo,$campiValidi)))
						if ($sqlDati == '')
							 $sqlDati .= $campo." = '".magic($dati[$campo])."'";
						else
							 $sqlDati .= ",".$campo." = '".magic($dati[$campo])."'";

			if ($sqlDati != '')
			{
				 // Preparo la query
				 $sql = " UPDATE ".$this->table." SET ".$sqlDati." WHERE ";
				 if ($where == '')
						$sql .= $nomeId." = '".(int)$idRecord."'";
				 else
						$sql .= $where;

				 // Eseguo
				 $db->query($sql);

				 if ($showDebug)
						printr($sql,'Sql Update',true);

				 return '';
			}
			else
				 return "Nessun dato passato";
	 }

	 // Dato un SQL per la ricerca, ritorno tutti i record che rispecchiano quei parametri, formando una coppia ID=>valore
	 function getSelect($nomeCampo = 'nome',$nomeId = 'id',$sql = '',$filter = '',$seleziona = false)
	 {
			global $db;

			// Genero la query di ricerca
			if ($sql == '')
				 $sql = " SELECT ".$nomeCampo.",".$nomeId." FROM ".$this->table." ";
			// Ci allego il filtro
			$sql .= $filter;
			// Se non ho specificato 1 ordinamento, l'ordinamento è per il nome del campo
			if (strpos($sql,'ORDER') === false)
				 $sql .= " ORDER BY ".$nomeCampo;

			// Estraggo le informazioni
			$data = array();
			if ($seleziona)
				 $data['-1'] = '- Seleziona -';
			
			$result = $db->getData($sql);
			foreach ((array)$result as $info)
				 $data[$info[$nomeId]] = $info[$nomeCampo];

			// Ritorno le informazioni
			return $data;
	 }

	 // Dato un SQL per la ricerca, ritorno tutti i record che rispecchiano quei parametri
	 function getData($sql = '',$filter = '',$pagina = '',$numPerPage = 10,$index = '')
	 {
			global $db;

			// Genero la query di ricerca
			if ($sql == '')
				 $sql = " SELECT * FROM ".$this->table." ";
			// Ci allego il filtro
			$sql .= $filter;
			// Verifico se devo aprire una determinata pagina della lista
			if ($pagina != '')
			{
				 $pagina -= 1;
				 // In tal caso aggiungo il limit
				 $sql .= ' LIMIT '.($pagina*$numPerPage).','.$numPerPage;
			}

			// Estraggo le informazioni
			$data = $db->getData($sql,$index);

			// Ritorno le informazioni
			return $data;
	 }

	 function getNumRecord($sql = '',$filter = '')
	 {
			global $db;

			// Genero la query di ricerca
			if ($sql == '')
				 $sql = " SELECT * FROM ".$this->table." ";
			// Ci allego il filtro
			$sql .= $filter;

			// Estraggo le informazioni
			$db->query($sql);
			$num = $db->numrows();

			// Ritorno le informazioni
			return $num;
	 }

	 function generateLink($sql = '',$filter = '',$pagina = '',$post = '',$numPerPage = 10,$selezionata = 1)
	 {
			$out = '';

			// Conto quanti record sono
			$num = $this->getNumRecord($sql,$filter);

			// Dato il numro di record li divido per il numero di record per pagina
			$numPagine = ceil($num/$numPerPage);

			// Se ho solo 1 pagina nn ha senso inserire il link per sfogliare le pagine
			if ($numPagine <= 1)
				 return $num.' record';

			// Se ho più di un record allora inizio a mostrare le varie pagine
			$out = 'Pagina ';

			// Verifico se devo aggiungere qualche dato dopo il post
			if ($post != '')
				 $post = '&'.$post;

			// Se ho più di 5 pagine devo mostrarne solo 1 parte
			if ($numPagine > 6)
			{
				 // Ne mostro solo alcune

				 $out = '<b>Pagine:</b> ';

				 // Verifico se supero le prime 5 pagine
				 if ($selezionata > 4)
						$out .= '<a href="'.$pagina.'?pag=1'.$post.'">&lt</a>';

				 // Determino da quando inizio a vedere le pagine
				 $begin = $selezionata-3;
				 // Se son troppo poche prima della selezionata, mostro le prime 6
				 if ($begin < 1)
						$begin = 1;
				 // Se son troppo poche dopo la selezionta mostro le ultime 6
				 if (($begin+6) > $numPagine)
						$begin = $numPagine-6;

				 for ($i = $begin;$i <= ($begin+6); $i++)
				 {
						if ($i != $begin)
							 $out .= ',';
						if ($i == $selezionata)
						{
							 // Se la pagina è selezionata non mostro il link e la metto in grassetto
							 $out .= ' <b>'.$i.'</b> ';
						}
						else
							 $out .= ' <a href="'.$pagina.'?pag='.$i.$post.'">'.$i.'</a> ';
				 }

				 // Verifico se alla fine del ciclo ho ancora pagine da mostrare
				 if (($begin+6) < $numPagine)
						$out .= '<a href="'.$pagina.'?pag='.$numPagine.$post.'">&gt</a>';
			}
			else
			{
				 // Posso mostrarle tutte
				 for ($i = 1;$i <= $numPagine; $i++)
				 {
						if ($i != 1)
							 $out .= ' , ';
						if ($i == $selezionata)
						{
							 // Se la pagina è selezionata non mostro il link e la metto in grassetto
							 $out .= '<b>'.$i.'</b>';
						}
						else
							 $out .= '<a href="'.$pagina.'?pag='.$i.$post.'">'.$i.'</a>';
				 }
			}

			$out .= ' di '.$numPagine.', '.$num.' record';
			return $out;
	 }
	 function getLastId($id = 'id')
	 {
			global $db;
			return $db->getLastId($this->table,$id);
	 }

	 function getRandomId($nomeId = 'id')
	 {
		 global $db;
		 // Cerco 1 categoria a caso
		 $sql = 'SELECT r1.'.$nomeId;
		 $sql .= ' FROM '.$this->table.' AS r1 JOIN ';
		 $sql .= ' (SELECT (RAND() * (SELECT MAX('.$nomeId.') FROM '.$this->table.')) AS '.$nomeId.') AS r2 ';
		 $sql .= ' WHERE r1.'.$nomeId.' >= r2.'.$nomeId.' ORDER BY r1.'.$nomeId.' ASC	 LIMIT 1';
		 $dat = $this->query($sql,true);
		 return $dat[$nomeId];
	 }
}
?>
