<!--{include file="header.tpl"}-->
<!--{* Parte centrale dinamica *}-->
<script src="template/js/attack.js?v=0.1a" type="text/javascript"></script>
<script src="template/js/spy.js?v=0.1a" type="text/javascript"></script>

<!--{if ($info != '')}-->
<span class="alert" style="display:block;"><!--{$info}--></span>
<!--{/if}-->

<center>
<table class="table">
	<tr>
		<th colspan="2" class="title">Spionaggio</th>
	</tr>
	<tr>
		<td colspan="2"><br><br></td>
	</tr>
	<!--{if ($send)}-->
	<tr>
		<td colspan="2">
			<table class="lista">
				<thead>
					<tr>
						<th colspan="2" class="title">Spie Inviate</th>
					</tr>
				</thead>
				<tbody>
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
				</tbody>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="2"><br><br></td>
	</tr>
	<!--{/if}-->
	<tr>
		<td width="50%">
			<form name="invia" action="spionaggio.php" method="post">
			<table class="lista">
				<thead>
					<tr>
						<th class="title" colspan="3">Invia una spia</th>
					</tr>
					<tr>
						<td colspan="3">
							<br>
							Spie disponibli: <!--{$villaggio.spie}-->
							<br>
							<br>
						</td>
					</tr>
					<tr>
						<th colspan="3">Coordinate Bersaglio</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td style="text-align:right; width:120px;"><input type="text" name="x" size="3" value="<!--{$coord.x}-->" onKeyUp="updateDest(invia.x.value,invia.y.value)"></td>
						<td style="text-align:center; width:30px;"> | </td>
						<td style="text-align:left; width:120px;"><input type="text" name="y" size="3" value="<!--{$coord.y}-->" onKeyUp="updateDest(invia.x.value,invia.y.value)"></td>
					</tr>
					<tr>
						<td colspan="3"><br></td>
					</tr>
					<tr>
						<th colspan="3">Info Bersaglio</th>
					</tr>
					<tr>
						<td colspan="3"><span id='info'>Seleziona il bersaglio</span></td>
					</tr>
					<tr>
						<td colspan="3"><br></td>
					</tr>
					<tr>
						<td colspan="3" style="text-align:center;"><input type="submit" name="Invia" value="Invia una Spia"></td>
					</tr>
				</tbody>
			</table>
			</form>
		</td>
		<td>
			<form name="addestra" action="spionaggio.php" method="post">
			<table class="lista">
				<thead>
					<tr>
						<th class="title" colspan="10">Addestra nuove spie</th>
					</tr>
					<tr>
						<td colspan="10"><br><br></td>
					</tr>
					<tr>
						<th colspan="10">Numero spie da addestrare</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td colspan="10"><input type="text" name="quantita" size="3"></td>
					</tr>
					<tr>
						<td colspan="10"><br></td>
					</tr>
					<tr>
						<th colspan="10">Costo di una spia</th>
					</tr>
					<tr>
						<td><img src="image/misc/argilla.gif"></td>
						<td><b><!--{$req.argilla}--></b></td>
						<td><img src="image/misc/pietra.gif"></td>
						<td><b><!--{$req.pietra}--></b></td>
						<td><img src="image/misc/ferro.gif"></td>
						<td><b><!--{$req.ferro}--></b></td>
						<td><img src="image/misc/legno.gif"></td>
						<td><b><!--{$req.legno}--></b></td>
						<td><img src="image/misc/gibli.gif"></td>
						<td><b><!--{$req.gibli}--></b></td>
					</tr>
					<!--{if ($req.mancanti != '')}-->
					<tr>
						<td colspan="10">Richiede: <!--{$req.mancanti}--></td>
					</tr>
					<!--{/if}-->
					<tr>
						<td colspan="10">Massimo addestrabile: <!--{$req.addestrabile}--></td>
					</tr>
					<tr>
						<td colspan="10">Numero addestratori: <!--{$req.addestratori}--></td>
					</tr>
				 <tr>
						<td colspan="10"><br></td>
					</tr>
					<tr>
						<td style="text-align:center;" colspan="10"><input type="submit" name="Addestra" value="Addestra"></td>
					</tr>
				</tbody>
			</table>
			</form>
		</td>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td>
			<table class="lista">
				<!--{if (sizeof($movimentiSpie) == 0)}-->
				<thead>
					<tr>
						<th class="title">Movimenti di Spie</th>
					</tr>
					<tr>
						<td><br></td>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>Nessuna spia &egrave; in viaggio</td>
					</tr>
				</tbody>
				<!--{else}-->
				<thead>
					<tr>
						<th class="title" colspan="4">Movimenti di Spie</th>
					</tr>
					<tr>
						<td colspan="4"><br></td>
					</tr>
					<tr>
						<th>Missione</th>
						<th>Da</th>
						<th>A</th>
						<th>Alle</th>
					</tr>
				</thead>
				<tbody>
					<!--{foreach item=mov from=$movimentiSpie}-->
					<tr>
						<td><!--{$mov.missione}--></td>
						<td><!--{$mov.s_x}--> | <!--{$mov.s_y}--></td>
						<td><!--{$mov.d_x}--> | <!--{$mov.d_y}--></td>
						<td><!--{$mov.arrivo}--></td>
					</tr>
					<!--{/foreach}-->
				</tbody>
				<!--{/if}-->
			</table>
		</td>
		<td>
			<table class="lista">
				<thead>
					<tr>
						<th class="title" colspan="2">Truppe In Coda</th>
					</tr>
					<tr>
						<td colspan="2"><br></td>
					</tr>
					<!--{if (sizeof($codaSpie) > 0)}-->
					<tr>
						<th>Spie</th>
						<th>Alle</th>
					</tr>
					<!--{/if}-->
				</thead>
				<tbody>
					<!--{if (sizeof($codaSpie) > 0)}-->
						<!--{foreach item=elem from=$codaSpie}-->
						<tr>
							<td><!--{$elem.quantita}--> <!--{$elem.nome}--></td>
							<td><!--{$elem.end|date_format:"%d %H:%M:%S"}--></td>
						</tr>
						<!--{/foreach}-->
					<!--{else}-->
					<tr>
						<td colspan="2">Non ci sono spie in addestramento</td>
					</tr>
					<!--{/if}-->
				</tbody>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<br><br>
			<style>
			.sAlly { font-weight:bold; font-size:13px; }
			</style>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<table class="lista nover">
				<thead>
					<tr>
						<th class="title" colspan="2">Spie Presenti</th>
					</tr>
					<!--{if (sizeof($spyList) > 0)}-->
					<tr>
						<th colspan="2">Alleanza</th>
					</tr>
					<!--{/if}-->
				</thead>
				<tbody>
					<!--{if (sizeof($spyList) > 0)}-->
						<!--{foreach item=sAlly key=idAlly from=$spyList}-->
							<tr onClick="spy.hideShow('a',<!--{$idAlly}-->)">
								<td width="15">
									<!--{if ($sAlly.show)}-->
										<span id="hAlly_<!--{$idAlly}-->"><img src="/image/misc/meno.gif" alt="Riduci"></span>
										<span id="sAlly_<!--{$idAlly}-->" style="display:none;"><img src="/image/misc/piu.gif" alt="Espandi"></span>
									<!--{else}-->
										<span id="hAlly_<!--{$idAlly}-->" style="display:none;"><img src="/image/misc/meno.gif" alt="Riduci"></span>
										<span id="sAlly_<!--{$idAlly}-->"><img src="/image/misc/piu.gif" alt="Espandi"></span>
									<!--{/if}-->
								</td>
								<td class="sAlly">Alleanza: <!--{$sAlly.alleanza}--> (<!--{$sAlly.nPlayer}--> player)</td>
							</tr>
							<tr id="tAlly_<!--{$idAlly}-->" <!--{if (!$sAlly.show)}-->style="display:none;"<!--{/if}-->>
								<td></td>
								<td>
									<table>
										<!--{foreach item=sPlayer from=$sAlly.player}-->
										<tr onClick="spy.hideShow('p','<!--{$sPlayer.id}-->')">
											<td width="15">
												<span id="hPla_<!--{$sPlayer.id}-->" style="display:none;"><img src="/image/misc/meno.gif" alt="Riduci"></span>
												<span id="sPla_<!--{$sPlayer.id}-->"><img src="/image/misc/piu.gif" alt="Espandi"></span>
											</td>
											<td><!--{$sPlayer.username}--> (<!--{$sPlayer.nSpie}--> spie)</td>
										</tr>
										<tr id="tPla_<!--{$sPlayer.id}-->" style="display:none;">
											<td></td>
											<td id="cPla_<!--{$sPlayer.id}-->"></td>
										</tr>
										<!--{/foreach}-->
									</table>
								</td>
							</tr>
						<!--{/foreach}-->
					<!--{else}-->
						<tr>
							<td colspan="2">Non hai spie posizionate in altri villaggi</td>
						</tr>
					<!--{/if}-->
				</tbody>
			</table>
			</form>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			&nbsp;<br><br><br>
			Una volta addestrate delle spie potrai inviarle nei villaggi nemici e dare loro delle missioni da compiere,
			queste missioni potranno fallire, l'esito della missione pu&ograve; essere influenzato dal livello
			della ricerca Empatia di chi invia le spie e della ricerca Falconeria del giocatore avversario.
		</td>
	</td>
</table>
</center>

<!--{if (0 > 2)}-->
	<img src="image/units/spia.gif">
<!--{/if}-->

<!--{include file="footer.tpl"}-->
