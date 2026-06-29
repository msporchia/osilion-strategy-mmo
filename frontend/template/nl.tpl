<!--{include file="header.tpl"}-->

<!--{if ($unscribe)}-->
<form action="/nl.php?mode=unscribe" method="post">
<table>
	<tr>
		<th>Completa la procedura per disabilitarti da questa newsletter</th>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td>
			Qui di seguito ci sono le categorie a cui sei iscritto, puoi eliminarti da una sola o da tutte quante<br>
			Per farlo spunta la voce da cui vuoi eliminarti<br>
		</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
	<!--{if ($noselected)}-->
	<tr>
		<td>
			<strong>ATTENZIONE:</strong> hai premuto il tasto per disabilitarti ma non hai selezionato nessuna voce dalla quale vuoi essere eliminato, in questo modo non ti sei eliminato dalla newsletter!
		</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
	<!--{/if}-->
	<tr>
		<td>
			<!--{html_lcheckboxes name="nl_utenti_cat" options=$nl_utenti_cat_value selected=$nl_utenti_cat_selected cols="3"}-->
		</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td>
			Il tuo indirozzo e-mail &egrave;: <strong><!--{$info.email}--></strong><br><br>
			Se tu fossi iscritto con altri indirizzi e-mail potresti ricevere altre comunicazioni da questo sito per quelle e-mail,<br>
			in quel caso, puoi disabilitarti, sempre tramite il link in fondo alla comunicazione, anche con quelle e-mail<br>
			<br>
			Potrebbero esserci delle comunicazioni gi&agrave; inviate, in quel caso non &egrave; in nostro potere interromperne il flusso, da domani non dovresti pi&ugrave; ricevere comunicazioni
			per le categorie da cui ti sei eliminato.
		</td>
	</tr>
	<tr>
		<td align="center">
			<input type="hidden" name="email" value="<!--{$info.email}-->">
			<input type="submit" name="Conferma" value="Conferma">
		</td>
	</tr>
</table>
</form>
<!--{/if}-->
<!--{if ($confirmUnscribe)}-->
<table>
	<tr>
		<th>Conferma disabilitazione</th>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td>
			Ti sei disabilitato con successo dai seguenti gruppi di invio:<br>
			<br>
			<!--{foreach item=dis from=$disabil}-->
				<br><strong>#</strong> <i><!--{$dis.nome}--></i>
			<!--{/foreach}-->
		</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td>
			Il tuo indirozzo e-mail &egrave;: <strong><!--{$info.email}--></strong><br><br>
			Se tu fossi iscritto con altri indirizzi e-mail potresti ricevere altre comunicazioni da questo sito per quelle e-mail,<br>
			in quel caso, puoi disabilitarti, sempre tramite il link in fondo alla comunicazione, anche con quelle e-mail<br>
			<br>
			Potrebbero esserci delle comunicazioni gi&agrave; inviate, in quel caso non &egrave; in nostro potere interromperne il flusso, da domani non dovresti pi&ugrave; ricevere comunicazioni
			per le categorie da cui ti sei eliminato.
		</td>
	</tr>
</table>
<!--{/if}-->
<!--{if ($noUser)}-->
<table>
	<tr>
		<th>Nessun utente trovato</th>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td>
			Non abbiamo trovato nessun utente con la tua e-mail nel nostro database,<br>
			<br>
			Le possibili cause sono:<br>
			<strong>#</strong> <i>Verifica di aver copiato correttamente il link per disabilitarti</i><br>
			<strong>#</strong> <i>Sei gi&agrave; stato eliminato dal nostro database, non dovresti pi&ugrave; ricevere nostre newsletter</i><br>
			<br>
			<br>
			Se nonostante questo ricevi altre comunicazioni da parte nostra contattaci fornendoci la tua e-mail<br>
			Per risolvere il problema.<br>
			<br>
			La tua e-mail risulta: <strong><!--{$info.email}--></strong>
		</td>
	</tr>
</table>
<!--{/if}-->

<!--{include file="footer.tpl"}-->
