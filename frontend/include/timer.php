<?php
class Timer
{
	private $start;
  private $types;
  private $times;
  
  // Costruttore
  function Timer()
	{
		$this->start = array();
    $this->types = array();
    $this->times = array();
	}
  function Start($type)
  {
    $num = $this->getType($type);
    $this->start[$num] = $this->getTime();
  }
  function Stop($type,$frase = '')
  {
    $num = $this->getType($type);
    
    // Se ho già fatto, ritorno
    if ($this->times[$num] > 0)
      return $this->getTimer($type,$frase);
    
    // Calcolo il tempo e lo imposto
    $time = 0;
    if ($this->start[$num] > 0)
      $time = $this->getTime()-$this->start[$num];
    $this->times[$num] = $time;
    
    // Ritorno
    return $this->getTimer($type,$frase);
  }
  function getTimer($type,$frase = '',$round = 4)
  {
    $num = $this->getType($type);
    $time = $this->times[$num];
    if ($time == '') $time = 0;
    return $frase.' ('.round($time,$round).' sec)';
  }
  private function getType($type)
  {
    foreach ((array)$this->types as $id => $typ)
      if ($typ == $type)
        return $id;
    $this->types[] = $type;
    return (count($this->types)-1);
  }
  private function getTime()
  {
    list($usec, $sec) = explode(" ", microtime());
    return ((float)$usec + (float)$sec);
  }
}

?>
