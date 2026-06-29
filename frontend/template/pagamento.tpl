<!--{include file="header.tpl" page=1}-->	
	<!--{if ($error != '')}-->
	<div class="alert"><!--{$error}--></div>
	<!--{/if}-->
	<!--{if ($paypal)}--><br /><br />
	<form action="<!--{$paypalurl}-->" id="paypal_form" method="post">
		<!--{$hidden_field}-->
		<input type="image" src="https://www.paypalobjects.com/it_IT/IT/i/btn/btn_buynowCC_LG.gif" border="0" name="submit" alt="PayPal - Il metodo rapido, affidabile e innovativo per pagare e farsi pagare.">
		<img alt="" border="0" src="https://www.paypalobjects.com/it_IT/i/scr/pixel.gif" width="1" height="1">
		<br><br>
		Attendi qualche secondo, verrai portati sul sito di paypal, se questo non avviene, premi sull'immagine con il logo di paypal qui sopra
	</form>

	<script>
	$('paypal_form').submit();
	</script>
	<!--{/if}-->
	<!--{if ($payConfirm)}-->
		<!--{if ($newGold != '')}-->
		Grazie per aver effettuato il pagamento. <br>
		La transazione è stata completata e una ricevuta dell'acquisto è stata inviata al tuo indirizzo email da parte di PayPal.<br>
		Per visualizzare i dettagli sulla transazione effettua l'accesso al tuo conto dall'indirizzo <a href="http://www.paypal.com/it" target="_new">www.paypal.com/it</a>.
		<br>
		<br>
		Ti confermiamo l'accredito di <!--{$newGold}--> diamanti.<br>
		<br>
		<a href="http://it.osilion.com/acquista.html">Visualizza lo stato dei tuoi diamanti</a>
		<!--{elseif ($unknown)}-->
		La transazione &egrave; stata conclusa correttamente, si sono per&ograve; verificati alcuni problemi.<br>
		Segnalalo all'indirizzo info@osilion.com<br>
		Transazione numero: <!--{$trans.id}-->
		<!--{/if}-->
	<!--{/if}-->
	<!--{if ($payError)}-->
		Si &egrave; verificato un errore durante la transazione ( forse hai annullato il pagamento? )
	<!--{/if}-->
	<!--{if ($payWait)}-->
		Grazie per aver effettuato il pagamento. <br>
		La transazione è stata completata e una ricevuta dell'acquisto è stata inviata al tuo indirizzo email da parte di PayPal.<br>
		Per visualizzare i dettagli sulla transazione effettua l'accesso al tuo conto dall'indirizzo <a href="http://www.paypal.com/it">www.paypal.com/it</a>.
		<br>
		<br>
		I diamanti ti verranno accreditati il prima possibile, stiamo gestendo la transazione, appena questo avverr&agrave; riceverai un e-mail di conferma da parte nostra.
		<br>
		<br>
		<a href="http://it.osilion.com/acquista.html">Visualizza lo stato dei tuoi diamanti</a>
	<!--{/if}-->
<!--{include file="footer.tpl" page=1}-->
