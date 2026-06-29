<?php
	 // In base alla struttura scopro cosa produce
	 list($risorsa,$quantita) = each($build[$idStru]['produzione']);
	 // Calcolo la produzione attuale della miniera
	 $attuale = (float) $quantita * $build[$idStru]['livello'] * (1+0.02*$research[11]['livello']) * SERVER_SPEED;
	 $prossimo = (float) $quantita * ($build[$idStru]['livello']+1) * (1+0.02*$research[11]['livello']) * SERVER_SPEED;

	 $smarty->assign("prod_attuale",$attuale);
	 $smarty->assign("prod_prossimo",$prossimo);
	 $smarty->assign("totale_attuale",$vill['prod_'.$risorsa]);
	 $smarty->assign("totale_prossimo",($vill['prod_'.$risorsa]+($prossimo-$attuale)));
	 $smarty->assign("risorsa",$risorsa);
	 $info = $smarty->fetch("info/produzione.tpl");
	 $smarty->assign("infoAggiuntive",$info); 
?>