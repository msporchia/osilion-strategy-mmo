<?
class PayPal
{
	public $test = false;
	public $logga = true;
	public $logTable = 'paypal_log';

	public $seller = '';
	public $seller_test = '';

  public $ipn_response;               // holds the IPN response from paypal
  public $ipn_data = array();         // array contains the POST values for IPN
  public $fields = array();           // array holds the fields to submit to paypal

	function PayPal()
	{
    $this->last_error = '';
    $this->ipn_response = '';
    $this->addField('rm','2');           // Return method = POST
    $this->addField('cmd','_xclick');
    $this->addField('lc','IT');
    $this->addField('currency_code','EUR');
    $this->addField('button_subtype','products');
    $this->addField('no_note','1');
    $this->addField('no_shipping','1');
    $this->addField('rm','1');
    $this->addField('bn','PP-BuyNowBF:btn_buynowCC_LG.gif:NonHosted');
	}

	function getPayPalUrl()
	{
		if ($this->test)
			return 'https://www.sandbox.paypal.com/cgi-bin/webscr';
		else
			return 'https://www.paypal.com/it/cgi-bin/webscr';
	}

	function addField($field, $value)
	{
		// adds a key=>value pair to the fields array, which is what will be
		// sent to paypal as POST variables.  If the value is already in the
		// array, it will be overwritten.

		$this->fields[$field] = $value;
  }
  
  
  function setReturnUrl($page = 'pagamento.php',$base = '')
  {
    if ($base == '')
    {
      $serverName = $_SERVER['SERVER_NAME'];
      $serverPort = $_SERVER['SERVER_PORT'];
      $base = dirname('http://'.$serverName.':'.$serverPort.$_SERVER['REQUEST_URI']).'/';
    }
    $this->addField('return',$base.$page.'?mode=conferma');
    $this->addField('cancel_return',$base.$page.'?mode=annulla');
    $this->addField('notify_url',$base.$page.'?mode=ipn');
  }
  
  function setItem($name,$amount,$num = 1)
  {
    $this->addField('item_name',$name);
    $this->addField('item_number',$num);
    $this->addField('amount',$amount);
  }

	function getHiddenData()
	{
		$ret = '';

		if ($this->fields['business'] == '')
			if ($this->test)
				$ret .= "<input type=\"hidden\" name=\"business\" value=\"".$this->seller_test."\">\n";
			else
				$ret .= "<input type=\"hidden\" name=\"business\" value=\"".$this->seller."\">\n";

		foreach ($this->fields as $name => $value)
			 $ret .= "<input type=\"hidden\" name=\"$name\" value=\"$value\"/>\n";
		return $ret;
	}

	function loggaAzione($dati)
	{
		$log = new Lista($this->logTable);
		$rep = array();
    $rep['dati'] = json_encode($dati);
    $rep['time'] = time();
		$log->add($rep);
	}

	function validateIpn($ok,$error)
	{

		// parse the paypal URL
		$url_parsed=parse_url($this->getPayPalUrl());

		// generate the post string from the _POST vars aswell as load the
		// _POST vars into an arry so we can play with them from the calling
		// script.
		$post_string = '';
		foreach ($_POST as $field=>$value)
		{
			 $this->ipn_data["$field"] = $value;
			 $post_string .= $field.'='.urlencode(stripslashes($value)).'&';
		}
		$post_string.="cmd=_notify-validate"; // append ipn command

		// open the connection to paypal
		$fp = fsockopen($url_parsed[host],"80",$err_num,$err_str,30);
		if(!$fp)
		{
			$reply = array();
			$reply['info'] = 'Non posso aprire la sock';
			$this->loggaAzione($reply);
		}
		else
		{
			 // Post the data back to paypal
			 fputs($fp, "POST $url_parsed[path] HTTP/1.1\r\n");
			 fputs($fp, "Host: $url_parsed[host]\r\n");
			 fputs($fp, "Content-type: application/x-www-form-urlencoded\r\n");
			 fputs($fp, "Content-length: ".strlen($post_string)."\r\n");
			 fputs($fp, "Connection: close\r\n\r\n");
			 fputs($fp, $post_string . "\r\n\r\n");

			 // loop through the response from the server and append to variable
			 while(!feof($fp))
					$this->ipn_response .= fgets($fp, 1024);
			 fclose($fp); // close connection
		}
		$this->loggaAzione($this->ipn_data);

		if (eregi("VERIFIED",$this->ipn_response) || $this->test)
		{
			call_user_func($ok,$this->ipn_data);
		}
		else
		{
			call_user_func($error,$this->ipn_data,$this->ipn_response);
			// call_user_func($nonValido,$this->ipn_response );
		}

  }
}
?>
