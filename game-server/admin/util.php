<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

if ($_GET['act'] == 'sql')
{
    if ($_POST['sql'] != '')
    {
        $dato = $db->query(stripslashes($_POST['sql']),true);
        printr($dato);    
    }
    echo '<form action="util.php?act=sql" method="post">';
    echo '<textarea name="sql">'.stripslashes($_POST['sql']).'</textarea>';
    echo '<br><input type="submit" name="Esegui">';
    echo '</form>';
}
if ($_GET['act'] == 'mura')
{
  // Verifico tutti i villi / colonie senza mura e sistemo
  if ($_GET['num'] == '') $_GET['num'] = 0;
  $sql = "SELECT * FROM ".VILLAGE." WHERE idAlleanza = 0 LIMIT ".$_GET['num'].",50 ";
  $vills = $db->getData($sql);
  foreach ((array)$vills as $vill)
  {
    // Verifico se ha le mura
    $mura = $db->query("SELECT * FROM ".EDIFICI." WHERE idVillaggio = ".(int)$vill['id']." && idStruttura = 9",true);
    if ($mura['livello'] == '')
    {
        echo '<br>'.$vill['x'].' - '.$vill['y'].' - <strong>Mura mancanti</strong>';
        $sql = "INSERT INTO ".EDIFICI." SET ";
        $sql .= " idVillaggio = ".(int)$vill['id'].", idStruttura = 9";
        $sql .= " , status = 100, livello = 1";
        $db->query($sql);
    }
    elseif ($mura['livello'] == '0')
    {
        echo '<br>'.$vill['x'].' - '.$vill['y'].' - Livello 0!';
    }
    else
    {
        echo '<br>'.$vill['x'].' - '.$vill['y'].' Mura a livello '.$mura['livello'].' gi&agrave; presenti.';
    }    
  }
  if (sizeof($vills) > 0)
  {
    echo '<br><br><a href="/admin/util.php?act=mura&num='.($_GET['num']+50).'">NEXT</a>';
    echo '<br><br><a href="/admin/util.php?auto=1&act=mura&num='.($_GET['num']+50).'">AUTO NEXT</a>';
    if ($_GET['auto'] == '1')
      redirect("/admin/util.php?auto=1&act=mura&num=".($_GET['num']+50));
  }
  else
  {
    echo 'Finish!';
  }

}

?>
