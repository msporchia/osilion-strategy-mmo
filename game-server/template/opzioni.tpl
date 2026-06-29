<!--{include file="header.tpl"}-->

<!--{if ($info != '')}-->
<span class="alert" style="display:block;"><!--{$info}--></span>
<br><br>
<!--{/if}-->

<center>
<table class="table">
	<!--{if ($opzioni.validato == 0)}-->
	<tr>
		<th colspan="2" class="title" style="font-size:20px;">Non hai ancora convalidato la tua e-mail!</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td>
			Convalida ora la tua e-mail, finche non convaliderai la tua e-mail non potrai inviare alcun messaggio agli altri utenti!<br>
			Inoltre in caso di smarrimento della password non riuscirai a riottenerla e il tuo account andr&agrave; perduto.<br>
			<br>
			Se non hai ancora ricevuto l'e-mail rimandala ora tramite il seguente link <a href="<!--{$smarty.const.LOGIN_PAGE}-->settings.html?mode=rimanda">RIMANDA IL CODICE</a><br>
			<br>
			Appena ricevi l'e-mail premi sul link, se per qualche motivo il link non funziona copia qui sotto il codice che ti &egrave; arrivato
			<form action="<!--{$smarty.const.LOGIN_PAGE}-->settings.html?mode=validate" method="post">
				<input type="text" name="code">
				<input type="submit" name="Convalida" value="Convalida">
			</form>
			<br><br>
			Se non ti arriva l'e-mail verifica nella cartella spam,<br>
			Se hai sbagliato a digitare l'indirizzo e-mail modificalo nelle <a href="<!--{$smarty.const.LOGIN_PAGE}-->settings.html" target="_new">Impostazioni Account</a>.<br>
		</td>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<!--{/if}-->
	<form name="Salva" action="opzioni.php" method="post">
	<!--{if ($opzioni.cambioPosizione == 0)}-->
	<tr>
		<th colspan="2" class="title">Cambia la posizione del tuo villaggio</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td>
			<b>Osilin ti permette di scegliere la posizione sulla mappa che pi&ugrave; preferisci, cos&igrave; da poter giocare assieme ai tuoi amici aiutandovi reciprocamente in difesa ed in attacco.</b>
			<br>
			<br>
			<br>Le coordinate che sceglierai sono puramente indicative, il gioco vi riposizioner&agrave; a delle coordinate vicine a quelle scelta.
			<br><b>Puoi cambiare la posizione del tuo villaggio soltanto una volta, quindi pondera bene la tua scelta e contatta i tuoi amici per decidere assieme dove spostarvi.</b>
			<br>
			<br>
			<br>Consiglio (1): contatta i tuoi amici che gi&agrave; partecipano al gioco e decidete assieme la posizione sulla mappa dove spostarvi in modo da sfruttare la vicinanza per aiutarvi a vicenda.
			<br>Consiglio (2): contatta i tuoi amici che ancora non conoscono Osilion e fagli conoscere il gioco, potranno spostarsi vicino al tuo villaggio e diventare validi alleati.
			<br>
			<br>
			<br>
			<br>L'opzione &egrave; disponibile finche non raggiungi i <!--{$smarty.const.PUNTI_PER_SPOSTARSI}--> punti in classifica generale, dopo di che non avrai pi&ugrave; la possibilit&agrave; di spostarti (attualmente hai <!--{$opzioni.punti|prettyNumber}--> punti).
			<br>
			<br>Il valore della X deve essere compreso tra <b><!--{$limiti.inf}--></b> e <b><!--{$limiti.sup}--></b>
			<br>Il valore della Y deve essere compreso tra <b><!--{$limiti.inf}--></b> e <b><!--{$limiti.sup}--></b>
			<br><br>
		</td>
	</tr>
	<tr>
		<td style="text-align:center;">
			<b>X<input type="text" name="newX" size="2"> | <input type="text" name="newY" size="2"> Y<br><br></b>
		</td>
	</tr>
	<tr>
		<td style="text-align:center;"><input type="submit" name="muovi" value="Muovi"></td>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<!--{/if}-->
	<tr>
		<th colspan="2" class="title" style="font-size:20px;">Impostazioni</th>
	</tr>
	<tr>
		<th>Coda Strutture</th>
	</tr>
	<tr>
		<td>
			<input type="radio" name="imp_coda" value="0" <!--{if (!$opzioni.imp_coda)}--> checked="checked" <!--{/if}-->> Fai la prima struttura per cui hai risorse presente nella coda<br>
			<input type="radio" name="imp_coda" value="1" <!--{if ($opzioni.imp_coda)}--> checked="checked" <!--{/if}-->> Segui esattamente le mie istruzioni
			<br><br>
		</td>
	</tr>
	<!--{if (!$opzioni.menuSx)}-->
	<tr>
		<th>Menu Sinistra</th>
	</tr>
	<tr>
		<td>
			<input type="radio" name="menuSx" value="0" <!--{if (!$opzioni.menuSx)}--> checked="checked" <!--{/if}-->> Mostra solo le voci basilari ( settaggio di apprendimento )<br>
			<input type="radio" name="menuSx" value="1" <!--{if ($opzioni.menuSx)}--> checked="checked" <!--{/if}-->> Mostra il menu completo
			<br><br>
		</td>
	</tr>
	<!--{else}-->
	<input type="hidden" name="menuSx" value="1">
	<!--{/if}-->
	<!--{if (!$opzioni.incoda)}-->
	<tr>
		<th>Costruisci senza requisiti</th>
	</tr>
	<tr>
		<td>
			<input type="radio" name="incoda" value="0" <!--{if (!$opzioni.incoda)}--> checked="checked" <!--{/if}-->> Non mostrare il tasto "Costruisci" se non vi sono i requisiti ( settaggio di apprendimento )<br>
			<input type="radio" name="incoda" value="1" <!--{if ($opzioni.incoda)}--> checked="checked" <!--{/if}-->> Permetti di incodare anche senza requisiti ( la struttura attender&agrave; i requisiti ugualmente per costruirsi )
			<br><br>
		</td>
	</tr>
	<!--{else}-->
	<input type="hidden" name="incoda" value="1">
	<!--{/if}-->
	<!--{if ($opzioni.incoda)}-->
	<tr>
		<th>Addestra senza requisiti</th>
	</tr>
	<tr>
		<td>
			<input type="radio" name="incoda_add" value="0" <!--{if (!$opzioni.incoda_add)}--> checked="checked" <!--{/if}-->> Non mostrare il campo per addestrare se non vi sono i requisiti<br>
			<input type="radio" name="incoda_add" value="1" <!--{if ($opzioni.incoda_add)}--> checked="checked" <!--{/if}-->> Permetti di incodare gli addestratori anche senza requisiti ( la truppa attender&agrave; i requisiti ugualmente per addestrarsi )
			<br><br>
		</td>
	</tr>
	<!--{/if}-->
	<tr>
		<th>Opzioni Proporziona/Ottimizza</th>
	</tr>
	<tr>
		<td>
			<input type="radio" name="proporziona" value="0" <!--{if (!$opzioni.proporziona)}--> checked="checked" <!--{/if}-->> Non mostrare i pulsanti "Proporzione" e "Ottimizza"<br>
			<input type="radio" name="proporziona" value="1" <!--{if ($opzioni.proporziona)}--> checked="checked" <!--{/if}-->> Attiva le funzionalit&agrave; avanzate
			<br><br>
		</td>
	</tr>
	<tr>
		<th>Opzioni Bypass Blocco Attacchi</th>
	</tr>
	<tr>
		<td>
			<input type="radio" name="bypassAttacchi" value="0" <!--{if (!$opzioni.bypassAttacchi)}--> checked="checked" <!--{/if}-->> Se non posso attaccare il bersaglio, non far partire le truppe<br>
			<input type="radio" name="bypassAttacchi" value="1" <!--{if ($opzioni.bypassAttacchi)}--> checked="checked" <!--{/if}-->> Anche se al momento non posso attaccare il bersaglio, fai partire ugualmente le truppe, in caso all'arrivo sia ancora impossibile, fai tornare le truppe
			<br><br>
		</td>
	</tr>
	<tr>
		<td style="text-align:center;"><input type="submit" name="Salva" value="Salva"></td>
	</tr>
	</form>
	<form action="opzioni.php?mode=delete" method="post">
	<tr>
		<td>&nbsp;</th>
	</tr>
	<tr>
		<th class="title" style="font-size:20px;">Eliminazione Account</th>
	</tr>
	<tr>
		<td>
			<b>ATTENZIONE:</b> una volta inserita la password e premuto su elimina l'account verr&agrave; eliminato dopo 4 giorni<br>
			non c'&egrave; modo di recuperare NESSUNO dei tuoi dati se lascerai scadere questo timeout.<br>
			<br>
			Durante questo tempo avrai la possibilit&agrave; di annullare la cancellazione dell'account<br>
			<br>
			Sei ASSOLUTAMENTE SICURO di voler eliminare l'account?<br><br>
		</td>
	</tr>
	<tr>
		<td>Inserisci la password per confermare</td>
	</tr>
	<tr>
		<td><input type="password" name="delpassword"></td>
	</tr>
	<tr>
		<td><input type="submit" name="elimina" value="Elimina"></td>
	</tr>
	</form>
</table>
</center>
<!--{include file="footer.tpl"}-->
