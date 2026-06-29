<!--{include file="header.tpl"}-->

<!--{if ($info != '')}-->
<span class="alert" style="display:block;"><!--{$info}--></span>
<!--{/if}-->

<!--{if ($ambasciata)}-->
<form action="alleanze.php?mode=create" method="post">

<center>
<table class="table">
	<tr>
		<th class="title">Ambasciata</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<th class="title">Inviti da parte delle alleanze</td>
	</tr>
	<!--{if (sizeof($inviti) > 0)}-->
	<tr>
		<td colspan="2">
			<table class="lista">
				<thead>
					<tr>
						<th>Nome Alleanza</th>
						<th>Data Invito</th>
						<th></th>
					</tr>
				</thead>
				<tbody>
					<!--{foreach item=inv from=$inviti}-->
					<tr>
						<td><!--{$inv.nome}--></td>
						<td><!--{$inv.data|data}--></td>
						<td>
							<a href="alleanze.php?mode=accetta&id=<!--{$inv.id}-->">Accetta</a> |
							<a href="alleanze.php?mode=rifiuta&id=<!--{$inv.id}-->">Rifiuta</a>
						</td>
					</tr>
					<!--{/foreach}-->
				</tbody>
			</table>
		</td>
	</tr>
	<!--{else}-->
	<tr>
		<td>Nessuno ti ha invitato nella sua alleanza</td>
	</tr>
	<!--{/if}-->
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<th class="title">Crea la tua Alleanza</td>
	</tr>
	<tr>
		<td><input type="text" name="nome"> Nome</td>
	</tr>
	<tr>
		<td style="text-align:center;"><input type="submit" name="Crea" value="Crea"></td>
	</tr>
</table>
</center>
</form>

<!--{/if}-->

<!--{if ($detail)}-->
<center>
<table class="table">
	<tr>
		<th class="title" colspan="2">Alleanza: <!--{$alleanza.nome}--></th>
	</tr>
	<!--{if ($inAlly || $adminAlly)}-->
	<tr>
		<td colspan="2"><br><br></td>
	</tr>
	<tr>
		<td colspan="2" class="ico">
			<style>
			.ico a img { padding-left:10px; padding-right:10px;}
			.ico { text-align:center; }
			</style>
			<!--{if ($pot.diplomazia)}-->
			<a href="alleanze.php?mode=diplomazia" title="Gestione Diplomazia"><img src="/image/misc/ico_diplomazia.gif"></a>
			<!--{/if}-->
			<!--{if ($pot.descrizione)}-->
			<a href="alleanze.php?mode=descrizione" title="Cambia la descrizione"><img src="/image/misc/ico_descrizione.gif"></a>
			<!--{/if}-->
			<!--{if ($pot.fondatore)}-->
			<a href="alleanze.php?mode=cambiaNome" title="Cambia il nome dell'alleanza"><img src="/image/misc/ico_nome.gif"></a>
			<!--{/if}-->
			<!--{if ($pot.poteri)}-->
			<a href="alleanze.php?mode=gestisciRuoli" title="Gestione Ruoli"><img src="/image/misc/ico_ruoli.gif"></a>
			<!--{/if}-->
			<!--{if ($inAlly)}-->
			<a href="alleanze.php?mode=reportAlly" title="Report dell'alleanza"><img src="/image/misc/ico_report.gif"></a>
			<a href="cassa.php" title="Cassa dell'alleanza"><img src="/image/misc/ico_cassa.gif"></a>
			<a href="aresearch.php" title="Ricerche dell'alleanza"><img src="/image/misc/ico_ricerche.gif"></a>
			<!--{/if}-->
			<!--{if ($pot.fondatore || $pot.villaggi)}-->
			<a href="alleanze.php?mode=fonda" title="Fonda un villaggio dell'alleanza"><img src="/image/misc/ico_fonda.gif"></a>
			<!--{/if}-->
			<br>
			<!--{if ($pot.invita)}-->
			<a href="alleanze.php?mode=invita" title="Invita un nuovo player"><img src="/image/misc/ico_invita.gif"></a>
			<!--{/if}-->
			<!--{if ($pot.forum)}-->
			<a href="alleanze.php?mode=gestioneForum" title="Gestisci i forum Alleanza"><img src="/image/misc/ico_forum.gif"></a>
			<!--{/if}-->
			<!--{if ($inAlly)}-->
			<a href="alleanze.php?mode=lascia" title="Lascia l'alleanza"><img src="/image/misc/ico_lascia.gif"></a>
			<!--{/if}-->
		</td>
	</tr>
	<!--{/if}-->
	<tr>
		<td colspan="2"><br><br></td>
	</tr>
	<tr>
		<th class="title" colspan="2">Polvere da Sparo</th>
	</tr>
	<tr>
		<td colspan="2"><br></td>
	</tr>
	<tr>
		<td colspan="2">
			<table>
				<tr>
					<td>Punti Attuali</td>
					<td><strong><!--{$alleanza.polvere|prettyNumber}--></strong> / <!--{$smarty.const.MAX_POLVERE|prettyNumber}--></td>
				</tr>
				<tr>
					<td>Produzione Giornaliera</td>
					<td><strong><!--{$alleanza.prod_polvere*24|prettyNumber}--></strong></td>
				</tr>
				<tr>
					<td>Raggiungimento Vittoria</td>
					<td>
						<!--{if ($alleanza.end_polvere > 0)}-->
						<strong><!--{$alleanza.end_polvere|data}--></strong>
						<!--{else}-->
						<strong>Crea dei centri di ricerca per ottenere una produzione giornaliera di punti</strong>
						<!--{/if}-->
					</td>
				</tr>
			
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="2"><br><br></td>
	</tr>
	<tr>
		<th class="title">Descrizione</th>
		<th class="title">Diplomazia</th>
	</tr>
	<tr>
		<td colspan="2"><br></td>
	</tr>
	<tr>
		<td width="300px">
			<table class="lista">
				<thead>
					<tr>
						<th>Descrizione</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>
							<div style="height:400px; width:288px; overflow:auto;">
								<!--{$alleanza.descrizione}-->
							</div>
						</td>
					</tr>
				</tbody>
			</table>
		</td>
		<td>
			<table class="lista">
				<thead>
					<tr>
						<th>Alleanza</th>
						<th>Tipo Patto</th>
					</tr>
				</thead>
				<tbody>
					<!--{foreach item=patto from=$patti}-->
						<tr>
							<td><a href="alleanze.php?mode=detail&id=<!--{$patto.idAlleanza}-->"><!--{$patto.alleanza}--></a></td>
							<td><!--{$patto.tipo}--></td>
						</tr>
					<!--{/foreach}-->
				</tbody>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="2"><br><br></td>
	</tr>
	<tr>
		<th class="title" colspan="2">Players</th>
	</tr>
	<tr>
		<td colspan="2"><br></td>
	</tr>
	<tr>
		<td colspan="2">
			<table class="lista">
				<thead>
					<tr>
						<th>Username</th>
						<th>Punti</th>
						<th>Ruolo</th>
						<!--{if ($azioni)}-->
						<th>Azioni</th>
						<!--{/if}-->
					</tr>
				</thead>
				<tbody>
					<!--{foreach item=play from=$player}-->
					<tr>
						<td>
							<!--{if ($pallini)}--><img src="/image/misc/Onl_<!--{$play.col}-->.gif"> <!--{/if}-->
							<a href="messaggi.php?mode=send&username=<!--{$play.username}-->"><img src="/image/misc/send.gif"></a>
							<a href="profilo.php?mode=show&idUser=<!--{$play.idUser}-->"><!--{$play.username}--></a>
						  
						</td>
						<td><!--{$play.punti|prettyNumber}--></td>
						<td><!--{$play.ruolo}--></td>
						<!--{if ($azioni)}-->
						<td>
							<!--{if ($play.espulsione)}-->
								<a href="alleanze.php?mode=espelli&id=<!--{$play.idUser}-->">Espelli</a>
							<!--{/if}-->
							<!--{if ($play.espulsione && $play.cambiaRuolo)}--> | <!--{/if}-->
							<!--{if ($play.cambiaRuolo)}-->
								<a href="alleanze.php?mode=cambiaRuolo&id=<!--{$play.idUser}-->">Ruolo</a>
							<!--{/if}-->

						</td>
						<!--{/if}-->
					</tr>
					<!--{/foreach}-->
				</tbody>
			</table>
		</td>
	</tr>
</table>
</center>
<!--{/if}-->

<!--{if ($lascia)}-->
<form action="alleanze.php?mode=lascia" method="post">
<center>
<table class="table">
	<tr>
		<th class="title" colspan="2">Lascia l'alleanza</th>
	</tr>
	<tr>
		<td>
			<br><br>
			Sei sicuro di voler lasciare l'alleanza?<br>
			Se non vi sono altri player nell'alleanza questa verr&agrave; sciolta.<br>
			Se sei il fondatore il potere verr&agrave; passato ad un player con il ruolo di gestire i poteri dell'alleanza, in mancanza di tale verr&agrave; passato ad un player qualsiasi
			<br><br>
		</td>
	</tr>
	<tr>
		<td style="text-align:center;"><input type="submit" name="Lascia" value="Lascia"></td>
	</tr>
</table>
</form>
<!--{/if}-->

<!--{if ($invita)}-->
<center>
<table class="table">
	<tr>
		<th class="title" colspan="2">Inviti nell'alleanza</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td colspan="2">
			<table class="lista">
				<thead>
					<tr>
						<th>Invita un nuovo Player</th>
					</tr>
				</thead>
				<tbody>
					<!--{if ($invita)}-->
					<tr>
						<td>
							<form action="alleanze.php?mode=invita" method="post">
								<input type="radio" name="tipoDest" value="dest" checked="checked">
								<input name="username" type="text" style="width:350px;" value="" autocomplete="off" size="30" class="auto_input" auto_type="username" auto_filter="no_ally" auto_field="usernameUpdate"  />
								<div id="usernameUpdate" class="auto_field"></div>
								<input type="submit" name="Invita" value="Invita un nuovo player">
							</form>
						</td>
					</tr>
					<!--{/if}-->
				</tbody>
			</table>
		</td>
	</tr>
	<!--{if ($invita)}-->
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<th class="title" colspan="2">Player invitati ad entrare in alleanza</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td colspan="2">
			<table class="lista">
				<thead>
					<tr>
						<th>Username</th>
						<th>Data Invito</th>
						<th>Annulla</th>
					</tr>
				</thead>
				<tbody>
					<!--{foreach item=play from=$player}-->
					<tr>
						<td><!--{$play.username}--></td>
						<td><!--{$play.data|data}--></td>
						<td><a href="alleanze.php?mode=annullaInvito&id=<!--{$play.id}-->">Annulla</a></td>
					</tr>
					<!--{/foreach}-->
				</tbody>
			</table>
		</td>
	</tr>
	<!--{/if}-->
</table>
</center>
<!--{/if}-->

<!--{if ($gestisciRuoli)}-->
<form action="alleanze.php?mode=gestisciRuoli" method="post">
<center>
<table class="table">
	<tr>
		<th class="title">Gestione Ruoli</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td colspan="2">
			<table class="lista">
				<thead>
					<tr>
						<th style="width:140px;"></th>
						<th style="text-align:center; width:30px;"><img src="/image/misc/all_fondatore.gif" alt="Fondatore"></th>
						<th style="text-align:center; width:30px;"><img src="/image/misc/all_iniziale.gif" alt="Ruolo Iniziale"></th>
						<th style="text-align:center; width:30px;"><img src="/image/misc/all_forum.gif" alt="Gestione Forum"></th>
						<th style="text-align:center; width:30px;"><img src="/image/misc/all_diplomatico.gif" alt="Diplomatico"></th>
						<th style="text-align:center; width:30px;"><img src="/image/misc/all_invitare.gif" alt="Invita altri giocatori"></th>
						<th style="text-align:center; width:30px;"><img src="/image/misc/all_espellere.gif" alt="Espellere altri giocatori"></th>
						<th style="text-align:center; width:30px;"><img src="/image/misc/all_ruoli.gif" alt="Gestione dei ruoli"></th>
						<th style="text-align:center; width:30px;"><img src="/image/misc/all_descrizione.gif" alt="Cambia la descrizione"></th>
						<th style="text-align:center; width:30px;"><img src="/image/misc/all_gibli.gif" alt="Gestione della cassa"></th>
						<th style="text-align:center; width:30px;"><img src="/image/misc/all_villaggi.gif" alt="Gestione dei villaggi"></th>
						<th style="text-align:center; width:30px;"><img src="/image/misc/all_ricerche.gif" alt="Gestione delle ricerche"></th>
						<th style="text-align:center; width:30px;"><img src="/image/misc/all_pallini.gif" alt="Visione degli utenti online"></th>
						<th></th>
						<th style="text-align:center; width:30px;"><img src="image/delete.png"></th>
					</tr>
				</thead>
				<tbody>
				<!--{foreach item=ruolo from=$ruoli}-->
					<!--{if ($ruolo.fondatore)}-->
					<tr>
						<td><input type="text" name="ruolo[<!--{$ruolo.id}-->][ruolo]" value="<!--{$ruolo.ruolo}-->" size="12"></td>
						<td style="text-align:center;"><input type="checkbox" checked="checked" disabled="disabled"></td>
						<td style="text-align:center;"><input type="checkbox" disabled="disabled"></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][forum]" value=1 disabled="1"}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][diplomazia]" value=1 disabled="1"}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][invita]" value=1 disabled="1"}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][espelli]" value=1 disabled="1"}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][poteri]" value=1 disabled="1"}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][descrizione]" value=1 disabled="1"}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][gibli]" value=1 disabled="1"}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][villaggi]" value=1 disabled="1"}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][ricerche]" value=1 disabled="1"}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][pallini]" value=1 disabled="1"}--></td>
						<td></td>
						<td style="text-align:center;"><input type="checkbox" disabled="disabled"></td>
					</tr>
				  <!--{else}-->
					<tr>
						<td><input type="text" name="ruolo[<!--{$ruolo.id}-->][ruolo]" value="<!--{$ruolo.ruolo}-->" size="12"></td>
						<td style="text-align:center;"><input type="checkbox" disabled="disabled"></td>
						<td style="text-align:center;"><!--{if ($ruolo.iniziale)}--><input type="checkbox" checked="checked" disabled="disabled"><!--{else}--><input type="checkbox" disabled="disabled"<!--{/if}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][forum]" value=$ruolo.forum}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][diplomazia]" value=$ruolo.diplomazia}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][invita]" value=$ruolo.invita}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][espelli]" value=$ruolo.espelli}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][poteri]" value=$ruolo.poteri}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][descrizione]" value=$ruolo.descrizione}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][gibli]" value=$ruolo.gibli}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][villaggi]" value=$ruolo.villaggi}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][ricerche]" value=$ruolo.ricerche}--></td>
						<td style="text-align:center;"><!--{html_checkbox name="ruolo[`$ruolo.id`][pallini]" value=$ruolo.pallini}--></td>
						<td></td>
						<td style="text-align:center;">
							<!--{if ((!$ruolo.iniziale) && (!$ruolo.fondatore))}--><input type="checkbox" name="ruolo[<!--{$ruolo.id}-->][elimina]" value="1">
							<!--{else}--><input type="checkbox" disabled="disabled">
							<!--{/if}--></td>
					</tr>
					<!--{/if}-->
					<!--{/foreach}-->
					<tr>
						<td><input type="text" name="newRuolo[ruolo]" size="13"></td>
						<td style="text-align:center;"><input type="checkbox" disabled="disabled"></td>
						<td style="text-align:center;"><input type="checkbox" disabled="disabled"></td>
						<td style="text-align:center;"><input type="checkbox" name="newRuolo[forum]" value="1"></td>
						<td style="text-align:center;"><input type="checkbox" name="newRuolo[diplomazia]" value="1"></td>
						<td style="text-align:center;"><input type="checkbox" name="newRuolo[invita]" value="1"></td>
						<td style="text-align:center;"><input type="checkbox" name="newRuolo[espelli]" value="1"></td>
						<td style="text-align:center;"><input type="checkbox" name="newRuolo[poteri]" value="1"></td>
						<td style="text-align:center;"><input type="checkbox" name="newRuolo[descrizione]" value="1"></td>
						<td style="text-align:center;"><input type="checkbox" name="newRuolo[gibli]" value="1"></td>
						<td style="text-align:center;"><input type="checkbox" name="newRuolo[villaggi]" value="1"></td>
						<td style="text-align:center;"><input type="checkbox" name="newRuolo[ricerche]" value="1"></td>
						<td style="text-align:center;"><input type="checkbox" name="newRuolo[pallini]" value="1"></td>
						<td></td>
						<td></td>
					</tr>
				</tbody>
			</table>
		</td>
	</tr>
	<tr>
		<td style="text-align:center;"><input type="submit" name="modifica" value="Modifica"></td>
	</tr>
</table>
</center>
</form>
<!--{if ($fondatore)}-->
<br><br><br>
<form action="alleanze.php?mode=gestisciRuoli" method="post">
<center>
<table class="table">
	<tr>
		<th class="title">Cessione ruolo fondatore</th>
	</tr>
	<tr>
		<td style="text-align:center;">Username <input type="text" name="username"></td>
	</tr>
	<tr>
		<td style="text-align:center;"><input type="submit" name="cedi" value="cedi"></td>
	</tr>
	<tr>
		<td>
			<br>
			<b>Attenzione:</b> quando cedi il ruolo di fondatore perdi tutti i tuoi poteri e diventi un player normale, ti viene assegnato il ruolo base e non c'&egrave; alcun modo per recuperare il tuo ruolo di fondatore
			a meno che il nuovo fondatore non decida di cederti il suo nuovo ruolo!<br>
		</td>
	</tr>
</table>
</center>
<!--{/if}-->
<!--{/if}-->

<!--{if ($cambiaRuolo)}-->
<form action="alleanze.php?mode=cambiaRuolo" method="post">
<center>
<table class="table">
	<tr>
		<th class="title">Cambio Ruolo</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td>Player: <b><!--{$utente.username}--></b></td>
	</tr>
	<tr>
		<td>
			<select name="idRuolo">
				<!--{html_options options=$ruoli selected=$utente.idRuolo}-->
			</select>
		</td>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td style="text-align:center;">
			<input type="submit" name="Cambia" value="Cambia">
			<input type="hidden" name="idUser" value="<!--{$utente.id}-->">
		</td>
	</tr>
</table>
</center>
</form>
<!--{/if}-->

<!--{if ($gestisciDiplomazia)}-->
<form accept="alleanze.php?mode=gestisciDiplomazia" method="post">
<center>
<table class="table">
	<tr>
		<th class="title">Gestione Diplomazia</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<th class="title">Patti Attuali</th>
	</tr>
	<tr>
		<td colspan="2">
			<table class="lista">
				<thead>
					<tr>
						<th>Alleanza</th>
						<th>Tipo Patto</th>
						<th>Azioni</th>
					</tr>
				</thead>
				<tbody>
					<!--{foreach item=patto from=$pattiOk}-->
						<tr>
							<td><!--{$patto.alleanza}--></a></td>
							<td><!--{$patto.tipo}--></td>
							<td>
								<!--{if ($patto.elimina)}-->
								<a href="alleanze.php?mode=diplomazia&action=recidi&id=<!--{$patto.id}-->">Elimina</a>
								<!--{/if}-->
							</td>
						</tr>
					<!--{/foreach}-->
				</tbody>
			</table>
		</td>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<th class="title">Patti in attesa</th>
	</tr>
	<tr>
		<td colspan="2">
			<table class="lista">
				<thead>
					<tr>
						<th>Alleanza</th>
						<th>Tipo Patto</th>
						<th>Azioni</th>
					</tr>
				</thead>
				<tbody>
					<!--{foreach item=patto from=$richieste}-->
					<tr>
						<td><!--{$patto.alleanza}--></a></td>
						<td><!--{$patto.tipo}--></td>
						<td>
							<!--{if ($patto.accetta)}-->
							<a href="alleanze.php?mode=diplomazia&action=accetta&id=<!--{$patto.id}-->">Accetta</a>
							<!--{else}-->
							<a href="alleanze.php?mode=diplomazia&action=recidi&id=<!--{$patto.id}-->">Elimina</a>
							<!--{/if}-->
						</td>
					</tr>
					<!--{/foreach}-->
				</tbody>
			</table>
		</td>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<th>Crea un nuovo patto</th>
	</tr>
	<tr>
		<td><input type="text" name="alleanza"> Nome Alleanza</td>
	</tr>
	<tr>
		<td>
			<select name="tipo">
				<option value="alleanza">Alleanza</option>
				<option value="guerra">Guerra</option>
				<option value="pnb">Patto di non belligeranza</option>
			</select>
		</td>
	</tr>
	<tr>
		<td><input type="submit" name="invia" value="Invia"></td>
	</tr>
</table>
<!--{/if}-->

<!--{if ($report)}-->
<center>
<table class="table">
	<tr>
		<th class="title" colspan="2">Report alleanza</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td colspan="2">
			<table class="lista">
				<thead>
					<tr>
						<th>Ora</th>
						<th>Tipo</th>
						<th>Attaccante</th>
						<th>Difensore</th>
						<th>Bottino</th>
						<th>Link</th>
					</tr>
				</thead>
				<tbody>
				<!--{foreach item=rep from=$reports}-->
				<tr>
					<td><!--{$rep.time|data:1}--></td>
					<td>
						<!--{if ($rep.att)}-->
							<!--{if ($rep.tipo == 'Razzia')}-->
								<img src="/image/rep/raid.gif" title="<!--{$rep.tipo}--> effettuata">
							<!--{elseif ($rep.tipo == 'Spionaggio')}-->
								<img src="/image/rep/spia.gif" title="<!--{$rep.tipo}--> effettuato">
							<!--{elseif ($rep.tipo == 'Attacco')}-->
								<img src="/image/rep/attacco.gif" title="<!--{$rep.tipo}--> effettuato">
							<!--{elseif ($rep.tipo == 'Distruzione')}-->
								<img src="/image/rep/distruzione.gif" title="<!--{$rep.tipo}--> effettuata">
							<!--{elseif ($rep.tipo == 'Assedio')}-->
								<img src="/image/rep/assedio.gif" title="<!--{$rep.tipo}--> effettuato">
							<!--{else}-->
								<!--{$rep.tipo}-->
							<!--{/if}-->
						<!--{else}-->
							<!--{if ($rep.tipo == 'Razzia')}-->
								<img src="/image/rep/raidR.gif" title="<!--{$rep.tipo}--> subita">
							<!--{elseif ($rep.tipo == 'Spionaggio')}-->
								<img src="/image/rep/spiaR.gif" title="<!--{$rep.tipo}--> subito">
							<!--{elseif ($rep.tipo == 'Attacco')}-->
								<img src="/image/rep/attaccoR.gif" title="<!--{$rep.tipo}--> subito">
							<!--{elseif ($rep.tipo == 'Distruzione')}-->
								<img src="/image/rep/distruzioneR.gif" title="<!--{$rep.tipo}--> subita">
							<!--{elseif ($rep.tipo == 'Assedio')}-->
								<img src="/image/rep/assedioR.gif" title="<!--{$rep.tipo}--> subito">
							<!--{else}-->
								<!--{$rep.tipo}-->
							<!--{/if}-->
						<!--{/if}-->
					</td>
					<td><!--{$rep.attaccante}--></td>
					<td><!--{$rep.difensore}--></td>
					<td><!--{$rep.bottino|prettyNumber:1}-->k - <!--{$rep.perc}-->%</td>
					<td><a href="messaggi.php?mode=detReport&id=<!--{$rep.id}-->">Apri</a></td>
				</tr>
				<!--{/foreach}-->
				</tbody>
			</table>
		</td>
	</tr>
		<tr>
			<td colspan="2">
				<form action="alleanze.php?mode=reportAlly" method="post">
				<table class="lista norow">
					<tr>
						<td colspan="2">&nbsp;</td>
					</tr>
					<tr>
						<td>Attacchi Effettuati &nbsp;</td>
						<td>
							<label><!--{html_checkbox name="filtro[raid_att]" value=$filtro.raid_att}--> <img src="/image/rep/raid.gif"></label>
							<!-- <label><!--{html_checkbox name="filtro[spy_att]" value=$filtro.spy_att}--> <img src="/image/rep/spia.gif"></label> -->
							<label><!--{html_checkbox name="filtro[att_att]" value=$filtro.att_att}--> <img src="/image/rep/attacco.gif"></label>
							<label><!--{html_checkbox name="filtro[dis_att]" value=$filtro.dis_att}--> <img src="/image/rep/distruzione.gif"></label>
							<label><!--{html_checkbox name="filtro[ass_att]" value=$filtro.ass_att}--> <img src="/image/rep/assedio.gif"></label>
						</td>
					</tr>
					<tr>
						<td> Attacchi Subiti &nbsp;</td>
						<td>
							<label><!--{html_checkbox name="filtro[raid_dif]" value=$filtro.raid_dif}--> <img src="/image/rep/raidR.gif"></label>
							<!-- <label><!--{html_checkbox name="filtro[spy_dif]" value=$filtro.spy_dif}--> <img src="/image/rep/spiaR.gif"></label> -->
							<label><!--{html_checkbox name="filtro[att_dif]" value=$filtro.att_dif}--> <img src="/image/rep/attaccoR.gif"></label>
							<label><!--{html_checkbox name="filtro[dis_dif]" value=$filtro.dis_dif}--> <img src="/image/rep/distruzioneR.gif"></label>
							<label><!--{html_checkbox name="filtro[ass_dif]" value=$filtro.ass_dif}--> <img src="/image/rep/assedioR.gif"></label>
						</td>
					</tr>
					<tr>
						<td style="text-align:center;" colspan="2"><input type="submit" name="filtra" value="filtra"></td>
					</tr>
				</table>
				</form>
			</td>
		</tr>
</table>
<!--{/if}-->

<!--{if ($descrizione)}-->
<form accept="alleanze.php?mode=descrizione" method="post">
<center>
<table class="table">
	<tr>
		<th class="title">Cambia la Descrizione</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td><textarea name="descrizione" style="width:600px; height:600px;"><!--{$desc}--></textarea></th>
	</tr>
	<tr>
		<td style="text-align:center"><input type="submit" name="Salva" value="Salva"></td>
	</tr>
</table>
</center>
</form>
<!--{/if}-->

<!--{if ($cambiaNome)}-->
<form accept="alleanze.php?mode=cambiaNome" method="post">
<center>
<table class="table">
	<tr>
		<th class="title">Cambia il nome dell'alleanza</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td><input type="text" name="nome" value="<!--{$alleanza.nome}-->"></td>
	</tr>
	<tr>
		<td style="text-align:center"><input type="submit" name="Salva" value="Salva"></td>
	</tr>
</table>
</center>
</form>
<!--{/if}-->

<!--{if ($cassa)}-->
<center>
<table class="table">
	<tr>
		<td style="width:50%">
		
			<table>
				<tr>
					<th class="title">Contribuisci</th>
				</tr>
				<!--{if ($villAlly)}-->
				<tr>
					<td>Per contribuire, seleziona un tuo villaggio a destra</td>
				</tr>
				<!--{else}-->
				<tr>
					<td>
						<form action="cassa.php" method="post">
						<table>
							<thead>
								<tr>
									<th width="100px">Risorsa</th>
									<th>Versamento</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td>
										<a href="javascript:void(0)" onClick="util.addRes('argilla','max','ris_argilla')"><img src="/image/misc/max.gif"></a>
										<a href="javascript:void(0)" onClick="util.addRes('argilla','10000','ris_argilla')"><img src="/image/misc/10k.gif"></a>
										<img src="/image/misc/argilla.gif">
									</td>
									<td><input type="text" name="ris[argilla]" size="8" id="ris_argilla"></td>
								</tr>
								<tr>
									<td>
										<a href="javascript:void(0)" onClick="util.addRes('pietra','max','ris_pietra')"><img src="/image/misc/max.gif"></a>
										<a href="javascript:void(0)" onClick="util.addRes('pietra','10000','ris_pietra')"><img src="/image/misc/10k.gif"></a>
										<img src="/image/misc/pietra.gif">
									</td>
									<td><input type="text" name="ris[pietra]" size="8" id="ris_pietra"></td>
								</tr>
								<tr>
									<td>
										<a href="javascript:void(0)" onClick="util.addRes('ferro','max','ris_ferro')"><img src="/image/misc/max.gif"></a>
										<a href="javascript:void(0)" onClick="util.addRes('ferro','10000','ris_ferro')"><img src="/image/misc/10k.gif"></a>
										<img src="/image/misc/ferro.gif">
									</td>
									<td><input type="text" name="ris[ferro]" size="8" id="ris_ferro"></td>
								</tr>
								<tr>
									<td>
										<a href="javascript:void(0)" onClick="util.addRes('legno','max','ris_legno')"><img src="/image/misc/max.gif"></a>
										<a href="javascript:void(0)" onClick="util.addRes('legno','10000','ris_legno')"><img src="/image/misc/10k.gif"></a>
										<img src="/image/misc/legno.gif">
									</td>
									<td><input type="text" name="ris[legno]" size="8" id="ris_legno"></td>
								</tr>
								<tr>
									<td>
										<a href="javascript:void(0)" onClick="util.addRes('gibli','max','ris_gibli')"><img src="/image/misc/max.gif"></a>
										<a href="javascript:void(0)" onClick="util.addRes('gibli','10000','ris_gibli')"><img src="/image/misc/10k.gif"></a>
										<img src="/image/misc/gibli.gif">
									</td>
									<td><input type="text" name="ris[gibli]" size="8" id="ris_gibli"></td>
								</tr>
							</tbody>
							<tfoot>
								<tr>
									<td colspan="2"><center><input type="submit" name="Invia" value="Invia"></center></td>
								</tr>
							</tfoot>
						</table>
						</form>
					</td>
				</tr>
			<!--{/if}-->
			</table>
		</td>
		<td style="width:50%">
			
			<table>
				<tr>
					<th class="title">Stato Cassa Alleanza</th>
				</tr>
				<tr>
					<td>
						<!--{if ($gestisciCassa)}-->
						<form action="cassa.php" method="post">
						<table>
							<thead>
								<tr>
									<th>Risorsa</th>
									<th>Presente</th>
									<th>Richiesta</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td><img src="/image/misc/argilla.gif"></td>
									<td><!--{$ally.argilla|prettyNumber}--></td>
									<td><input type="text" name="ris[argilla]" value="<!--{$ally.t_argilla|prettyNumber}-->" size="8"></td>
								</tr>
								<tr>
									<td><img src="/image/misc/pietra.gif"></td>
									<td><!--{$ally.pietra|prettyNumber}--></td>
									<td><input type="text" name="ris[pietra]" value="<!--{$ally.t_pietra|prettyNumber}-->" size="8"></td>
								</tr>
								<tr>
									<td><img src="/image/misc/ferro.gif"></td>
									<td><!--{$ally.ferro|prettyNumber}--></td>
									<td><input type="text" name="ris[ferro]" value="<!--{$ally.t_ferro|prettyNumber}-->" size="8"></td>
								</tr>
								<tr>
									<td><img src="/image/misc/legno.gif"></td>
									<td><!--{$ally.legno|prettyNumber}--></td>
									<td><input type="text" name="ris[legno]" value="<!--{$ally.t_legno|prettyNumber}-->" size="8"></td>
								</tr>
								<tr>
									<td><img src="/image/misc/gibli.gif"></td>
									<td><!--{$ally.gibli|prettyNumber}--></td>
									<td><input type="text" name="ris[gibli]" value="<!--{$ally.t_gibli|prettyNumber}-->" size="8"></td>
								</tr>
								<tr>
									<td colspan="3"><center><input type="submit" name="Salva" value="Salva"></center></td>
								</tr>
							</tbody>
						</table>
						</form>
						<!--{else}-->
						<table>
							<thead>
								<tr>
									<th>Risorsa</th>
									<th>Presente</th>
									<th>Richiesta</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td><img src="/image/misc/argilla.gif"></td>
									<td><!--{$ally.argilla|prettyNumber}--></td>
									<td><!--{$ally.t_argilla|prettyNumber}--></td>
								</tr>
								<tr>
									<td><img src="/image/misc/pietra.gif"></td>
									<td><!--{$ally.pietra|prettyNumber}--></td>
									<td><!--{$ally.t_pietra|prettyNumber}--></td>
								</tr>
								<tr>
									<td><img src="/image/misc/ferro.gif"></td>
									<td><!--{$ally.ferro|prettyNumber}--></td>
									<td><!--{$ally.t_ferro|prettyNumber}--></td>
								</tr>
								<tr>
									<td><img src="/image/misc/legno.gif"></td>
									<td><!--{$ally.legno|prettyNumber}--></td>
									<td><!--{$ally.t_legno|prettyNumber}--></td>
								</tr>
								<tr>
									<td><img src="/image/misc/gibli.gif"></td>
									<td><!--{$ally.gibli|prettyNumber}--></td>
									<td><!--{$ally.t_gibli|prettyNumber}--></td>
								</tr>
							</tbody>
						</table>
						<!--{/if}-->
					</td>
				</tr>
			</table>			
			
		</td>
	</tr>
	<tr>
		<td colspan="2"><br></td>
	</tr>
	<tr>
		<td colspan="2">
			<table>
				<tr>
					<th class="title">Note per le donazioni</th>
				</tr>
				<tr>
					<td>
						<!--{if ($gestisciCassa)}-->
						<form action="cassa.php" method="post">
							<textarea name="note" style="width:540px; height:70px;"><!--{$ally.note}--></textarea><br>
							<center><input type="submit" name="SalvaNote" value="Salva"></center>
						</form>
						<!--{else}-->
						<div style="width:540px; height:70px; overflow:auto;"><!--{$ally.note}--></div>
						<!--{/if}-->
					</td>
				</tr>
			</table>
		</td>
	</tr>
</table>
<table class="table">
	<tr>
		<td><br></td>
	</tr>
	<tr>
		<th class="title">Contribuenti ( cifre in migliaia )</th>
	</tr>
	<tr>
		<td>
			<table>
				<thead>
					<tr>
						<th>Player</th>
						<th>Argilla</th>
						<th>Pietra</th>
						<th>Ferro</th>
						<th>Legno</th>
						<th>Ghibli</th>
						<th>Totale</th>
					</tr>
				</thead>
				<tbody>
					<!--{foreach item=pl from=$players}-->
					<tr>
						<td><!--{$pl.username}--></td>
						<td><!--{$pl.d_argilla|prettyNumber}--></td>
						<td><!--{$pl.d_pietra|prettyNumber}--></td>
						<td><!--{$pl.d_ferro|prettyNumber}--></td>
						<td><!--{$pl.d_legno|prettyNumber}--></td>
						<td><!--{$pl.d_gibli|prettyNumber}--></td>
						<td><!--{$pl.d_tot|prettyNumber}--></td>
					</tr>
					<!--{/foreach}-->
				</tbody>
			</table>
		</td>
	</tr>
	<tr>
		<td>
			&nbsp;<br><br><br>
			Le cifre dei contribuenti sono in migliaia, vale a dire, se viene segnato "10" in realt&agrave; la cifra versata &egrave; "10.000"<br><br>
			Le risorse che vengono donate all'alleanza possono essere spese per le ricerche dell'alleanza o per sviluppare gli edifici degli Avamposti di Ricerca.<br>
			Una volta donate le risorse non possono essere restituite.<br>
			Nel caso l'alleanza venga sciolta le ricerche dell'alleanza,le risorse nella cassa,gli Avamposti di Ricerca verranno perduti.<br>
			Non possono essere 'passati' ad altre alleanze o fusi in qualsivoglia modo.
		</td>
	</tr>
</table>
</center>
<!--{/if}-->

<!--{if ($rinomina)}-->
<form action="alleanze.php?mode=fonda" method="post">
<center>
<table class="table">
	<tr>
		<th class="title">Rinomina villaggi d'alleanza</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td>
			<table class="lista">
				<thead>
					<tr>
						<th>Coordinate</th>
						<th>Nome</th>
					</tr>
				</thead>
				<tbody>
					<!--{foreach item=aVill from=$aVillaggi}-->
					<tr>
						<td>(<!--{$aVill.x}-->|<!--{$aVill.y}-->)</a></td>
						<td><input type="text" name="vill[<!--{$aVill.id}-->]" value="<!--{$aVill.nome}-->"></td>
					</tr>
					<!--{/foreach}-->
				</tbody>
			</table>
		</td>
	</tr>
	<tr>
		<td>
			<input type="submit" name="Rinomina" value="Rinomina"> 
		</td>
	</tr>
</table>
</center>
</form>
<br><br>
<!--{/if}-->

<!--{if ($fonda)}-->
<form action="alleanze.php?mode=fonda" method="post">
<center>
<table class="table">
	<tr>
		<th class="title" colspan="2">Fonda un nuovo villaggio d'alleanza</th>
	</tr>
	<tr>
		<td colspan="2"><br><br></td>
	</tr>
	<tr>
		<td width="100">Coordinate</td>
		<td><input type="text" name="x" size="2">|<input type="text" name="y" size="2"></td>
	</tr>
	<tr>
		<td colspan="2"><input type="submit" name="Fonda" value="Fonda"></td>
	</tr>
</table>
</center>
</form>
<!--{/if}-->

<!--{if ($gestioneForum)}--> 
<center>
<form action="alleanze.php?mode=gestioneForum" method="post">
<table class="table">
	<tr>
		<th class="title" colspan="5">Forum Attuali</th>
	</tr>
	<tr>
		<th>Ordine</th>
		<th>Nome del forum</th>
		<th>Tipo Forum</th>
		<th>Modifica</th>
		<th>Elimina</th>
	</tr>
	<!--{foreach item=for from=$forum}-->
	<tr>
		<td><input type="text" name="ordine[<!--{$for.id}-->]" value="<!--{$for.ordine}-->" size="2"></td>
		<td><!--{$for.nome}--></td>
		<td><!--{if ($for.spam)}-->Spam<!--{else}-->Normale<!--{/if}--></td>
		<td><a href="alleanze.php?mode=editForum&id=<!--{$for.id}-->">Modifica</a></td>
		<td><a href="alleanze.php?mode=deleteForum&id=<!--{$for.id}-->">Elimina</a></td>
	</tr>
	<!--{/foreach}-->
	<tr>
		<td colspan="5"><input type="submit" name="Ordina" value="Ordina"></td>
	</tr>
</table>
</form>
<br><br>
<form action="alleanze.php?mode=gestioneForum" method="post">
<table class="table">
	<tr>
		<th class="title" colspan="2">Crea un nuovo forum</th>
	</tr>
	<tr>
		<td width="100">Nome</td>
		<td><input type="text" name="nome"></td>
	</tr>
	<tr>
		<td width="100">Tipologia</td>
		<td>
			<select name="tipo">
				<option value="normale">Forum Normale</option>
				<option value="spam">Forum Spam</option>
			</select>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<strong>Forum Normale:</strong> Nei forum normali i messaggi vengono segnati come 'importanti', in questi forum si scrivono messaggi utili per l'alleanza
			che devono essere letti il prima possibile, es: richieste per difendere villaggi, avvertimenti su attacchi in corso, organizzazione attacchi etc..<br>
			<br>
			<strong>Forum Spam:</strong> Nei forum spam i messaggi vegnono segnalati, ma non vengono segnalati tra i messaggi importanti, in questi forum di solito si
			 discute di argomenti non urgenti come decidere se allearsi o meno con un alleanza, fare pattti con altre, decidere la tassa dell'alleanza o anche fare due chiacchiere
			 con gli altri giocatori dell'alleanza, non essendo segnati come urgenti i tuoi giocatori sapranno che possono leggerli quando hanno tempo.
		</td>
	</tr>
	<tr>
		<td colspan="2"><input type="submit" name="Crea" value="Crea"></td>
	</tr>
</table>
</center>
</form>
<!--{/if}--> 

<!--{if ($editForum)}-->
<form action="alleanze.php?mode=editForum&id=<!--{$forum.id}-->" method="post">
<table class="table">
	<tr>
		<th class="title" colspan="2">Modifica il forum <!--{$forum.nome}--></th>
	</tr>
	<tr>
		<td width="100">Nome</td>
		<td><input type="text" name="nome" value="<!--{$forum.nome}-->"></td>
	</tr>
	<tr>
		<td width="100">Tipologia</td>
		<td>
			<select name="tipo">
				<!--{if ($forum.spam)}-->
				<option value="normale">Forum Normale</option>
				<option value="spam" selected>Forum Spam</option>
				<!--{else}-->
				<option value="normale" selected>Forum Normale</option>
				<option value="spam">Forum Spam</option>
				<!--{/if}-->
			</select>
			<br><br>
		</td>
	</tr>
	<tr>
		<td width="100">Permessi di Lettura</td>
		<td><!--{foreach item=gr from=$gruppi}-->
				<!--{html_checkbox name=$gr.read.name value=$gr.read.val}--> <!--{$gr.ruolo}--><br>
			<!--{/foreach}-->
			<br><br>
		</td>
	</tr>
	<tr>
		<td width="100">Permessi di Scrittura</td>
		<td>
			<!--{foreach item=gr from=$gruppi}-->
				<!--{html_checkbox name=$gr.write.name value=$gr.write.val}--> <!--{$gr.ruolo}--><br>
			<!--{/foreach}-->
			<br><br>
		</td>
	</tr>
	<tr>
		<td width="100">Permessi di Moderazione</td>
		<td>
			<!--{foreach item=gr from=$gruppi}-->
				<!--{html_checkbox name=$gr.edit.name value=$gr.edit.val}--> <!--{$gr.ruolo}--><br>
			<!--{/foreach}-->
			<br><br>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<input type="submit" name="Modifica" value="Modifica">
			 - <a href="alleanze.php?mode=gestioneForum">Torna alla gestione forum</a>
			 - <a href="alleanze.php">Torna alla pagina alleanza</a>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<br><br><br>
			<strong>Forum Normale:</strong> Nei forum normali i messaggi vengono segnati come 'importanti', in questi forum si scrivono messaggi utili per l'alleanza
			che devono essere letti il prima possibile, es: richieste per difendere villaggi, avvertimenti su attacchi in corso, organizzazione attacchi etc..<br>
			<br>
			<strong>Forum Spam:</strong> Nei forum spam i messaggi vegnono segnalati, ma non vengono segnalati tra i messaggi importanti, in questi forum di solito si
			 discute di argomenti non urgenti come decidere se allearsi o meno con un alleanza, fare pattti con altre, decidere la tassa dell'alleanza o anche fare due chiacchiere
			 con gli altri giocatori dell'alleanza, non essendo segnati come urgenti i tuoi giocatori sapranno che possono leggerli quando hanno tempo.
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<br><br><br>
			Per ogni forum è possibile definire alcuni permessi speciali per rendere il forum privato ai soli responsabili, disabilitare un gruppo di utenti fastidiosi
			 usare il forum come vetrina o altro, di seguito puoi utilizzare i check per definire come vuoi che funzioni il forum.<br>
			Alcuni esempi pratici:<br>
			<br>
			<b>Forum dedicato agli amministratori</b>, in questo modo si possono prendere decisioni delicate in tutta sicurezza senza che altri giocatori siano coinvolti
			<br><i>Per fare questo disabilita i permessi di lettura a tutti i gruppi tranne che ai gruppi 'dirigenti'</i>
			<br><br>
			<b>Forum bacheca con gli annunci</b>, in questo caso vogliamo creare un forum visibile da tutti, ma dove nessuno possa scrivere in modo che non si crei confusione
			<br><i>Per fare questo dobbiamo disabilitare i permessi di scrittura a tutti, tranne che al fondatore o ai dirigenti</i>
			<br><br>
			<b>Forum per gruppi di attacco</b>, si vuole creare un forum dove alcuni gruppi di attacco possano organizzarsi autonomamente senza coinvolgere gli altri
			<br><i>Per fare questo vanno disabilitati i permessi di lettura a tutti tranne che al gruppo opportunamente creato, ovviamente possiamo crearne più di uno per ogni gruppo di attacco</i>
			<br><br>
			<b>Forum anti-spam</b>, se alcuni player continuano a scrivere e a disturbare è possibile disabilitarli in modo che solo i giocatori 'seri' possano scrivere
			<br><i>Per fare questo creeremo un gruppo di player dove inseriremo tutti i disturbatori e gli toglieremo i permessi di scrittura</i>
		</td>
	</tr>
</table>
</center>
</form>
<!--{/if}-->

<!--{include file="footer.tpl"}-->
