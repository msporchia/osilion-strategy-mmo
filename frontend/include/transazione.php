<?
class Transazione
{
	var $table = '';
	var $onDelete = '';

	// Se posti a 0 non scade mai
	var $expir = 0;
	var $expirOnFail = 0;

	function Transazione($table = TRANSAZIONI)
	{
		$this->table = $table;
		$this->expirOnFail = 60*60*24; // Dopo 2 giorni da un abort la transazione si cancella da sola
		$this->expir = 60*22; // 22 min dopo di che la transazione non subisce variazioni viene annullata da sola
	}

	function serialize($data)
	{
		return base64_encode(serialize($data));
	}

	function unserialize($data)
	{
		return unserialize(base64_decode($data));
	}

	// Verifica se ci sono transazioni da eliminare, in caso ce ne siano le elimina
	function checkExpir()
	{
		$trans = new Lista($this->table);
		$exp = $trans->getData('',' WHERE expir > 0 && expir < '.time());
		if (($exp != '') && (sizeof($exp) > 0))
			foreach ($exp as $tr)
				$this->abort($tr['id']);
	}

	function getTransazione($idTransazione)
	{
		$trans = new Lista($this->table);
		$att = $trans->getDetail($idTransazione);
		$att['dati'] = $this->unserialize($att['dati']);
		return $att;
	}

	// Crea una nuova transazione ( automaticamente scade dopo EXPIR tempo )
	function nuovaTransazione($dati)
	{
		global $db;
		$trans = new Lista($this->table);
		$dati['stato'] = 'Iniziata';
		$dati['dataCreazione'] = time();

		// Imposto il tempo di scadenza
		if ($this->expir > 0)
			$dati['expir'] = time()+$this->expir;
		else
			$dati['expir'] = 0;

		$trans->add($dati);
		return $trans->getLastId();
	}

	// Conferma l'avvenuto pagamento, la transazione diviene permanente nei log
	function conferma($dati,$idTransazione = '',$test = false)
	{
		$trans = new Lista($this->table);
		if ($idTransazione == '')
			$idTransazione = $dati['idTransazione'];

		if ($test)
			return $trans->getDetail($idTransazione);

		// Verifico lo stato attuale
		$att = $trans->getDetail($idTransazione);
		if ($att['stato'] == 'Conclusa')
			return 'Error';

		$dati['stato'] = 'Conclusa';
		$dati['dataConferma'] = time();
		// Setto che deve essere mantenuta a vita
		$dati['expir'] = 0;



		$trans->update($idTransazione,$dati);
		return $trans->getDetail($idTransazione);
	}

	// Segnala che una transazione è fallita, dopo EXPIRONFAIL la transazione viene cancellata
	function error($dati,$idTransazione)
	{
		$trans = new Lista($this->table);
		$dati['stato'] = 'Abortita';
		$dati['dataConferma'] = time();
		// Setto che scade dopo un certo tempo dato che è stata annullata
		if ($this->expirOnFail > 0)
			$dati['expir'] = time()+$this->expirOnFail;
		else
			$dati['expir'] = 0;
		$trans->update($idTransazione,$dati);
	}

	// Annullo una transazione
	function abort($id)
	{
		global $db;

		// Estraggo i dati della transazione, potrebbero servire a qualcosa
		$sql = " SELECT * FROM ".$this->table." WHERE ";
		$sql .= " id = '".(int)$id."' ";
		$trans = $db->query($sql,true);

		// Elimino
		$sql = " DELETE FROM ".$this->table." WHERE ";
		$sql .= " id = '".(int)$id."' ";
		$db->query($sql);

		// Segnalo che la transazione è stata annullata, se devo eliminare altri log almeno posso farlo
		if ($this->onDelete != '')
			call_user_func($this->onDelete,$trans);
	}

	// Annullo l'ultima transazione (INIZIATA) di un utente
	function abortUser($idUtente)
	{
		// Estraggo i dati della transazione, potrebbero servire a qualcosa
		$sql = " SELECT * FROM ".$this->table." WHERE ";
		$sql .= " idUser = '".(int)$idUtente."' ";
		$sql .= " && stato = 'Iniziata' ";
		$sql .= " ORDER BY id DESC LIMIT 0,1";
		$trans = $db->query($sql,true);

		if ($trans['id'] != '')
		{
			// Segnalo che la transazione è stata annullata, se devo eliminare altri log almeno posso farlo
			if ($this->onDelete != '')
				call_user_func($this->onDelete,$trans);

			// Elimino
			$sql = " DELETE FROM ".$this->table." WHERE ";
			$sql .= " id = '".$trans['id']."' ";
			$db->query($sql);
		}
	}
}
?>
