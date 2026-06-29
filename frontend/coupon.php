<?php				
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

if (!$masterLogin->isLogged())
  redirect("/");
if (!$masterLogin->user['admin'] > 0)
	redirect("/");

$ser = $db->query("SELECT * FROM ".SERVER." WHERE num = '".$_GET['num']."' ",true);
if ($ser['id'] == '')
	redirect('/');

head();
$smarty->assign('ser',$ser);

// ATTENZIONE: Annullo il link al db master..
$db = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$ser['num'], false);

if ($_GET['mode'] == '') $_GET['mode'] = 'list';

if ($_GET['mode'] == 'addGold')
{
	if (isset($_POST['Regala']))
	{
		if ($_POST['num'] > 0)
		{
			$db->query("UPDATE ".USERS." SET gold = gold + ".(int)$_POST['num']);
			redirect("/".$ser['num']."/coupon.html");
		}
	}
	$smarty->assign('addGold',true);
}
if ($_GET['mode'] == 'addCoupon')
{
	if (isset($_POST['Aggiungi']))
	{
		$coup = array();
		$coup['nome'] = $_POST['nome'];
		$coup['codice'] = $_POST['codice'];
		$coup['gold'] = $_POST['gold'];
		$lCoup = new Lista(COUPON);
		$lCoup->add($coup);
		redirect("/".$ser['num']."/coupon.html");		
	}
	$smarty->assign('code',substr(md5(rand(0,100)),0,5));
	$smarty->assign('addCoupon',true);
}
if ($_GET['mode'] == 'del')
{
	$lCoup = new Lista(COUPON);
	$lCoup->delete((int)$_GET['id']);
	redirect("/".$ser['num']."/coupon.html");	
}
if ($_GET['mode'] == 'list')
{
	$sql = "SELECT COUNT(".COUPON_USER.".id) as num, ".COUPON.".* ";
	$sql .= " FROM ".COUPON." LEFT JOIN ".COUPON_USER." ON ".COUPON.".id = ".COUPON_USER.".idCoupon ";
	$sql .= " GROUP BY ".COUPON.".id ";
	$coupons = $db->getData($sql);
	$smarty->assign('coupons',$coupons);
	$smarty->assign('list',true);
}
// Mostro la pagina di presentazione
$smarty->display("coupon.tpl");
?>
