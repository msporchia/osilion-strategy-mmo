<!--{include file="header.tpl"}-->
<script src="template/js/attack_v2.js" type="text/javascript"></script>
<!--{if ($info != '')}-->
<span class="alert" style="display:block;"><!--{$info}--></span>
<!--{/if}-->

<!--{if ($send)}-->
<table>
	<tr>
		<th colspan="2">Truppe Inviate</th>
	</tr>
	<tr>
		<td>Missione </td>
		<td><!--{$report.missione}--></td>
	</tr>
	<tr>
		<td>Partenza da </td>
		<td><!--{$report.s_x}--> | <!--{$report.s_y}--></td>
	</tr>
	<tr>
		<td>Arrivo a </td>
		<td><!--{$report.d_x}--> | <!--{$report.d_y}--></td>
	</tr>
	<tr>
		<td>Orario Partenza </td>
		<td><!--{$report.partenza}--></td>
	</tr>
	<tr>
		<td>Orario Arrivo </td>
		<td><!--{$report.arrivo}--></td>
	</tr>
	<tr>
		<td>Durata Viaggio </td>
		<td><!--{$report.durata|prettyTime}--></td>
	</tr>
</table>
<!--{/if}-->

<!--{if ($show)}-->
	<!--{if ($presenti != '')}-->
	<form name="invia" action="generale.php" method="post" onsubmit="return confermaSubmit()">
		<table>
			<tr>
				<td colspan="2">
					<!--{include file="incl/truppe.tpl"}-->
				</td>
			</tr>
			<tr>
				<td style="text-align:right; width: 50%; padding:5px;">
					<input type="text" name="d_x" id="d_x" size="2" value="<!--{$coord.x}-->" class="calc">|
					<input type="text" name="d_y" id="d_y" size="2" value="<!--{$coord.y}-->" class="calc">
					<input type="hidden" name="s_x" value="<!--{$villaggio.x}-->" class="calc">
					<input type="hidden" name="s_y" value="<!--{$villaggio.y}-->" class="calc">
					<br><span id='info'><!--{$coord.info}--></span>
					<br><span id='infoMissione'><!--{$coord.infoMissione}--></span>
				</td>
				<td style="padding:5px;">
					<!--{html_lradio options=$missioni selected=$missione name='missione' separator='<br>' cols='2'}-->
				</td>
				<td>
			</tr>
			<tr>
				<td colspan="2" style="text-align:center;">
					<br>
					<input type="submit" name="Invia" value="Conferma Azione"><br><br>
				</td>
			</tr>
		</table>
	</form>
	<!--{/if}-->

	<br><br>
	<table class="table" style="width:100%">
		<tr>
			<th class="title" colspan="2">Ultimi Attacchi</th>
		</tr>
		<tr>
			<td colspan="2">
				<!--{if (sizeof($reports) > 0)}-->
				<table class="lista">
					<thead>
						<tr>
							<th width="70px">Tipo</th>
							<th width="90px">Ora</th>
							<th>Username</th>
							<th>Villaggio</th>
							<th>Bottino</th>
							<th>Link</th>
						</tr>
					</thead>
					<tbody>
					<!--{foreach item=rep from=$reports}-->
					<tr>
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
						<td><!--{$rep.time|data:1}--></td>
						<td>
							<!--{if ($rep.att)}-->
								<!--{$rep.difensore}-->
							<!--{else}-->
								<!--{$rep.attaccante}-->
							<!--{/if}-->
						</td>
						<td>
							<!--{if ($rep.att)}-->
								<span class="coord" style="cursor: url("/image/misc/hand.gif"), pointer;">(<!--{$rep.dif_x}-->|<!--{$rep.dif_y}-->)</span>
								 <!--{$rep.dif_vill}-->
							<!--{else}-->
								<span class="coord" style="cursor: url("/image/misc/hand.gif"), pointer;">(<!--{$rep.att_x}-->|<!--{$rep.att_y}-->)</span>
								<!--{$rep.att_vill}-->
							<!--{/if}-->
						</td>
						<td><!--{$rep.bottino|prettyNumber:1}-->k - <!--{$rep.perc}-->%</td>
						<td>
							<!--{if ($rep.tipo == 'Spionaggio')}-->
							<a href="messaggi.php?mode=spionaggio">Apri</a>
							<!--{else}-->
							<a href="messaggi.php?mode=detReport&id=<!--{$rep.id}-->">Apri</a>
							<!--{/if}-->
						</td>
					</tr>
					<!--{/foreach}-->
					</tbody>
				</table>
				<!--{else}-->
				Non hai ancora effettuato/subito nessun attacco
				<!--{/if}-->
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<form action="generale.php" method="post">
				<table class="lista norow">
					<tr>
						<td colspan="2">&nbsp;</td>
					</tr>
					<tr>
						<td>Attacchi Effettuati &nbsp;</td>
						<td>
							<label><!--{html_checkbox name="filtro[raid_att]" value=$filtro.raid_att}--> <img src="/image/rep/raid.gif"></label>
							<!--{* 
							<label><!--{html_checkbox name="filtro[spy_att]" value=$filtro.spy_att}--> <img src="/image/rep/spia.gif"></label>
							<label><!--{html_checkbox name="filtro[att_att]" value=$filtro.att_att}--> <img src="/image/rep/attacco.gif"></label>
							*}-->
							<label><!--{html_checkbox name="filtro[dis_att]" value=$filtro.dis_att}--> <img src="/image/rep/distruzione.gif"></label>
							<label><!--{html_checkbox name="filtro[ass_att]" value=$filtro.ass_att}--> <img src="/image/rep/assedio.gif"></label>
						</td>
					</tr>
					<tr>
						<td> Attacchi Subiti &nbsp;</td>
						<td>
							<label><!--{html_checkbox name="filtro[raid_dif]" value=$filtro.raid_dif}--> <img src="/image/rep/raidR.gif"></label>
							<!--{* 
							<label><!--{html_checkbox name="filtro[spy_dif]" value=$filtro.spy_dif}--> <img src="/image/rep/spiaR.gif"></label>
							<label><!--{html_checkbox name="filtro[att_dif]" value=$filtro.att_dif}--> <img src="/image/rep/attaccoR.gif"></label> 
							*}-->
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

	<br><br>

	<!--{if ($opzioni != '')}-->
	<table class="lista nover">
		<form name="Salva" action="generale.php" method="post">
		<tr>
			<th colspan="2" class="title">Ordini alle truppe</th>
		</tr>
		<tr>
			<td widht="10%" valign="top">In caso di assedio / demolizione</td>
			<td>
				<input type="radio" name="imp_raid" value="1" <!--{if ($villaggio.imp_raid)}--> checked="checked" <!--{/if}--> onClick="$('alert_raid').show()"> Esci dalle mura e combatti<br>
				<input type="radio" name="imp_raid" value="0" <!--{if (!$villaggio.imp_raid)}--> checked="checked" <!--{/if}--> onClick="$('alert_raid').hide()"> Rimani dietro le mura
			</td>
		</tr>
		<tr id="alert_raid" style="display:none;">
			<td colspan="50">
					<br>
					<span style="color:red; font-weight:bold;">ATTENZIONE</span>: lasciando le truppe fuori dalle mura un esercito pi&ugrave; potente potrebbe devastarle,
					utilizza questa funzione soltanto quando sei sicuro di non correre questo rischio.<br>
					<br>
			</td>
		</tr>
		<tr>
			<td colspan="2" style="text-align:center;"><input type="submit" name="Salva" value="Salva"></td>
		</tr>
		</form>
	</table>
	<!--{/if}-->

	<br><br>

	<table class="lista">
		<tr>
			<th colspan="3" class="title">Gestione Attacchi Coordinati</th>
		</tr>
		<tr>
			<td colspan="3">&nbsp;</td>
		</tr>
		<tr>
			<td colspan="3"><a href="generale.php?mode=creaCoordinato">Crea un nuovo Coordinato</a></td>
		</tr>
		<tr>
			<td colspan="3">&nbsp;</td>
		</tr>
		<!--{foreach item=coo from=$coordinati}-->
		<!--{if ($coo.idCreatore == $user.id)}-->
		<tr>
			<td>
				<!--{if ($coo.nome != '')}-->
				Coordinato <!--{$coo.nome}--> su (<!--{$coo.xDest}-->|<!--{$coo.yDest}-->)
				<!--{else}-->
				Coordinato su (<!--{$coo.xDest}-->|<!--{$coo.yDest}-->)
				<!--{/if}-->
			</td>
			<td width="100"><a href="generale.php?mode=gestisciCoordinato&id=<!--{$coo.id}-->">Gestisci</a></td>
			<td width="30"><a href="generale.php?mode=eliminaCoordinato&id=<!--{$coo.id}-->"><img src="image/delete.png"></a></td>
		</tr>
		<!--{/if}-->
		<!--{if ($coo.idUser == $user.id)}-->
		<tr>
			<td>
				<!--{if ($coo.nome != '')}-->
				Coordinato <!--{$coo.nome}--> su (<!--{$coo.xDest}-->|<!--{$coo.yDest}-->)
				<!--{else}-->
				Coordinato su (<!--{$coo.xDest}-->|<!--{$coo.yDest}-->)
				<!--{/if}-->
			</td>
			<td width="100">
				<!--{if ($coo.troop_array == '')}-->
				<a href="generale.php?mode=accettaCoordinato&id=<!--{$coo.id}-->">Partecipa</a>
				<!--{else}-->
				<a href="generale.php?mode=accettaCoordinato&id=<!--{$coo.id}-->">Modifica</a>
				<!--{/if}-->
			</td>
			<td width="30"><a href="generale.php?mode=rifiutaCoordinato&id=<!--{$coo.id}-->"><img src="image/delete.png"></a></td>
		</tr>
		<!--{/if}-->
		<!--{/foreach}-->
	</table>

	<!--{if (sizeof($alleati) > 0)}-->
	<br><br>
	<table class="lista nover">
		<tr>
			<th colspan="3" class="title">
				Truppe Alleate nel Villaggio
				<i>(<a href="generale.php?mode=rimandaTutto&idVill=<!--{$villaggio.id}-->">rimanda tutti</a>)</i>
			</th>
		</tr>
		<!--{foreach item=rinfo from=$alleati}-->
		<tr>
			<td width="200">
				<a href="messaggi.php?mode=send&username=<!--{$rinfo.username}-->"><img src="/image/misc/send.gif"></a>
					&nbsp;&nbsp;
				<a href="profilo.php?mode=show&idUser=<!--{$rinfo.idUser}-->"><!--{$rinfo.username}--></a>
			</td>
			<td>
				<table>
			  <!--{html_table_custom loop=$rinfo.truppe cols=3 name=tru}-->
				<td><img src="image/units/<!--{$tru.immagine}-->" style="width:40px; height:40px"> <!--{$tru.quantita}--> </td>
				<!--{/html_table_custom}-->
				</table>
			</td>
			<td><a href="generale.php?mode=rimanda&idRinforzo=<!--{$rinfo.id}-->">Rimanda</a></td>
		<!--{/foreach}-->
	</table>
	<!--{/if}-->

	<!--{if (sizeof($rinforzi) > 0)}-->
	<br><br>
  <table class="lista nover">
		<tr>
			<th colspan="3" class="title">Truppe in rinforzo ad altri villaggi</th>
		</tr>
		<!--{foreach item=rinfo from=$rinforzi}-->
		<tr>
			<td width="200">
				<!--{$rinfo.nomeVillaggio}--> (<!--{$rinfo.x}-->|<!--{$rinfo.y}-->)<br>
				<!--{if ($rinfo.username != '')}-->
				<br>
				<a href="messaggi.php?mode=send&username=<!--{$rinfo.username}-->"><img src="/image/misc/send.gif"></a>
				&nbsp;&nbsp;
				<a href="profilo.php?mode=show&idUser=<!--{$rinfo.idUserRinf}-->"><!--{$rinfo.username}--></a>
				<!--{/if}-->
			</td>
			<td>
				<table>
					<!--{html_table_custom loop=$rinfo.truppe cols=2 name=tru}-->
					<td><img src="image/units/<!--{$tru.immagine}-->" style="width:40px; height:40px"> <!--{$tru.quantita}--> </td>
					<!--{/html_table_custom}-->
				</table>
			</td>
			<td>
				<a href="generale.php?mode=ritiraTutto&id=<!--{$rinfo.id}-->">Ritira Tutto</a><br>
				<a href="generale.php?mode=ritira&id=<!--{$rinfo.id}-->">Ritira</a>
			</td>
		<!--{/foreach}-->
	</table>
	<!--{/if}-->
<!--{/if}-->

<!--{if ($ritira)}-->
	<form action="generale.php?mode=ritira" method="post">
	<table class="lista nover">
		<tr>
			<th colspan="2" class="title">Ritira le Truppe da <!--{$rinfo.nomeVillaggio}--> (<!--{$rinfo.x}-->|<!--{$rinfo.y}-->) <i><!--{$rinfo.username}--></i></th>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
		<!--{foreach item=tru from=$rinfo.truppe}-->
			<!--{if ($tru.nome != '')}-->
			<tr>
				<td><img src="image/units/<!--{$tru.immagine}-->"></td>
				<td><input type="text" name="troop[<!--{$tru.id}-->]" value="<!--{$tru.quantita}-->"></td>
			</tr>
			<!--{/if}-->
		<!--{/foreach}-->
		<tr>
			<td>Coordinate</td>
			<td><input type="text" name="x" id="d_x" size="2">|<input type="text" id="d_y" name="y" size="2"></td>
		</tr>
		<tr>
			<td colspan="2" style="text-align:center;">
				<input type="hidden" name="id" value="<!--{$idRinforzo}-->">
				<input type="submit" name="Ritira" value="Ritira">
			</td>
		</tr>
	</table>
	</form>
<!--{/if}-->

<!--{if ($creaCoordinato)}-->
	<center>
	<form action="generale.php?mode=creaCoordinato" method="post">
	<table class="table">
		<tr>
			<th colspan="2" class="title">Crea un Attacco Coordinato</th>
		</tr>
		<tr>
			<td colspan="2">&nbsp;</td>
		</tr>
		<tr>
			<td>Bersaglio</td>
			<td><input type="text" name="x" size="2">|<input type="text" name="y" size="2"></td>
		</tr>
		<tr>
			<td>Nome coordinato<br>
				<i>(opzionale)</i>
			</td>
			<td><input type="text" name="nome"></td>
		</tr>
		<tr>
			<td>Tipologia</td>
			<td>
				<input type="radio" name="missione" value="attacca" checked="checked"> Attacca<br>
				<input type="radio" name="missione" value="catapulta"> Demolisci<br>
				<input type="radio" name="missione" value="assedio"> Assedia
			</td>
		</tr>
		<tr>
			<td colspan="2" style="text-align:center;"><input type="submit" name="Crea" value="Crea"></td>
		</tr>
	</table>
	</form>
	</center>
<!--{/if}-->

<!--{if ($gestisciCoordinato)}-->
	<center>
	<table class="lista nover table">
		<tr>
			<th colspan="2" class="title">Gestisci un Attacco Coordinato</th>
		</tr>
		<tr>
			<td colspan="2">&nbsp;</td>
		</tr>
		<tr>
			<td>Bersaglio</td>
			<td><b>(<!--{$bers.x}-->|<!--{$bers.y}-->)</b> <!--{$bers.nome}--> (<!--{$bers.username}-->)</td>
		</tr>
		<tr>
			<td>Missione</td>
			<td><b><!--{$coordinato.missione}--></b></td>
		</tr>
		<!--{if ($coordinato.nome != '')}-->
		<tr>
			<td>Nome</td>
			<td><b><!--{$coordinato.nome}--></b></td>
		</tr>
		<!--{/if}-->
	</table>
	<br><br>
	<table class="lista table">
		<thead>
			<tr>
				<th colspan="6" class="title">Partecipanti</th>
			</tr>
			<tr>
				<th colspan="6">&nbsp;</th>
			</tr>
			<tr>
				<th>Username</th>
				<th>Villaggio</th>
				<th>Truppe</th>
				<th>Tempo</th>
				<th>Info</th>
				<th width="50">Elimina</th>
			</tr>
		</thead>
		<tbody>
			<!--{foreach item=part from=$partecipanti}-->
			<tr>
				<td><!--{$part.username}--></td>
				<td><!--{$part.nome}--></td>
				<td><!--{$part.truppe}--></td>
				<td><!--{if ($part.tempo != '')}--><!--{$part.tempo|prettyTime}--><!--{/if}--></td>
				<td>
					<!--{if ($part.info != '')}-->
						<a class="tt" href="javascript:void(0)">
							<img src="image/warn.gif">
							<em><!--{$part.info}--></em>
						</a>
					<!--{/if}-->
				</td>
				<td><a href="generale.php?mode=deletePartecipante&idUser=<!--{$part.idAttaccante}-->&idCoord=<!--{$part.idCoordinato}-->"><img src="image/delete.png"></a></td>
			</tr>
			<!--{/foreach}-->
		</tbody>
	</table>
	<!--{if ($tempoMax > 0)}-->
	<br><br>
	<form action="generale.php" method="post">
	<table class="lista nover table">
		<thead>
			<tr>
				<th class="title">Invia</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td>Invia le truppe di tutti i partecipanti<br>
				<b>ATTENZIONE</b>: assicurati che tutti abbiano le truppe pronte nel villaggio, altrimenti partiranno solo le unit&agrave; presenti in questo momento!
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td>Tempo di viaggio: <b><!--{$tempoMax|prettyTime}--></b></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td style="text-align:center;">
				<input type="hidden" name="idCoordinato" value="<!--{$coordinato.id}-->">
					<input type="submit" name="InviaCoord" value="Invia Coordinato">
				</td>
			</tr>
		</tbody>
	</table>
	</form>
	<!--{/if}-->
	<br><br>
	<form action="generale.php?mode=gestisciCoordinato" method="post">
	<table class="lista nover table">
		<thead>
			<tr>
			<th colspan="2" class="title">Invita un nuovo partecipante</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td colspan="2">&nbsp;</td>
			</tr>
			<tr>
				<td>Username</td>
				<td>
					<input name="username" type="text" style="width:350px;" autocomplete="off" size="30" class="auto_input" auto_type="username" auto_filter="ally_ally" auto_field="usernameUpdate"  />
					<div id="usernameUpdate" class="auto_field"></div>
				</td>
			</tr>
			<tr>
				<td colspan="2">&nbsp;</td>
			</tr>
			<tr>
			<td colspan="2" style="text-align:center;">
					<input type="hidden" name="idCoordinato" value="<!--{$coordinato.id}-->">
					<input type="submit" name="Invita" value="Invita">
				</td>
			</tr>
		</tbody>
	</table>
	</form>
</center>
<!--{/if}-->

<!--{if ($partecipa)}-->
	<form name="invia" action="generale.php" method="post">
	<table>
			<tr>
				<td>
					<!--{include file="incl/truppe.tpl"}-->
				</td>
			</tr>
			<tr>
				<td>
					L'attacco ha come bersaglio: <b>(<!--{$bers.x}-->|<!--{$bers.y}-->)</b> <!--{$bers.nome}--> (<!--{$bers.username}-->)<br>
					<br>
					L'attacco &egrave; stato organizzato da <b><!--{$coordinato.username}--></b><br>
					La missione &egrave; di tipo: <b><!--{$coordinato.missione}--></b><br><br>
				</td>
			</tr>
			<tr>
				<td>
					Inserisci l'esercito massimo che vuoi inviare.<br>
					Puoi inserire un numero pi&ugrave; grande delle truppe attualmente presenti, <br>
					il controllo verr&agrave; affettuato alla partenza.<br>
					<br>
					<br>
					L'esercito partir&agrave; quando il creatore dell'attacco dar&agrave; il via, fino a quel momento<br>
					il tuo esercito &egrave; libero di attaccare / rinforzare altre persone
				</td>
			</tr>
			<tr>
			<td style="text-align:center;">
					<br>
					<input type="hidden" name="idCoordinato" value="<!--{$coordinato.id}-->">
					<input type="submit" name="Partecipa" value="Partecipa"><br><br>
				</td>
			</tr>
		</table>
	</form>

<!--{/if}-->

<!--{include file="footer.tpl"}-->
