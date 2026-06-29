<table>
	<tr class="build">
		<th>Struttura in Produzione</th>
	</tr>
	<!--{if ($inProduzione)}-->
	<tr class="build">
		<td style="text-align:center;">
			<b><!--{$costruzione.nome}--></b><br>
			Al livello <b><!--{$costruzione.livello}--></b><br>
			<img src="image/buildings/<!--{$costruzione.immagine}-->"><br><br>
				<div id="barra" totalTime="<!--{$costruzione.buildTime}-->" endTime="<!--{$costruzione.stru_end-$smarty.now}-->" style="margin-left: 30px;">
					<div id="avanzamento" style="width:<!--{$costruzione.status}-->%;"></div>
					<div id="build_status"><!--{$costruzione.status}-->%</div>
				</div>
			<br><br>
			<a class="tt" href="village.php?mode=annullaStruttura&idVill=<!--{$villaggio.id}-->">
				<img src="image/delete.png">
				<em>Annulla la struttura in costruzione<br><i>Perderai tutte le risorse spese</i></em>
			</a>
			Termina il <b><!--{$costruzione.stru_end|date_format:"%d %H:%M:%S"}--></b><br>
			<br><br>
		</td>
	</tr>
	<!--{else}-->
	<tr class="build">
		<td>I tuoi cittadini non stanno producendo nulla</td>
	</tr>
	<!--{/if}-->
	<tr class="build">
		<th>Strutture in Coda</th>
	</tr>
	<!--{if (sizeof($codaStrutture) > 0)}-->
	<tr>
		<td>
			<table>
				<!--{foreach name=cod item=coda from=$codaStrutture}-->
					<!--{if ($coda.nome != '')}-->
					<tr class="build">
						<td class="grigio">
							<a href="javascript:void(0)"  onClick="deaccoda(<!--{$coda.id}-->)"><img src="image/delete.png"></a>
							<!--{if ($coda.requisiti == '')}-->
								<!--{if ($coda.tempo != 0)}-->
									<!--{if ($coda.tempo == 10000000)}-->
										<span style="color:#297917; font-weight:bold;"><!--{$coda.nome}--> Liv.<!--{$coda.livelloTail}--></span>
									<!--{else}-->
										<span style="color:#e38724; font-weight:bold;"><!--{$coda.nome}--> Liv.<!--{$coda.livelloTail}--></span>
									<!--{/if}-->
								<!--{else}-->
										<span style="color:#4eb241; font-weight:bold;"><!--{$coda.nome}--> Liv.<!--{$coda.livelloTail}--></span>
								<!--{/if}-->
							<!--{else}-->
								<span style="color:#7d7d7d; font-weight:bold;"><!--{$coda.nome}--> Liv.<!--{$coda.livelloTail}--></span>
							<!--{/if}-->
						</td>
						<td class="grigio" style="padding-right: 0px; padding-left:0px; width: 90px;">
							<!--{if ($coda.requisiti == '')}-->
								<!--{if ($coda.tempo != 0)}-->
								<!--{if ($coda.tempo == 10000000)}-->
								<a class="tt" href="javascript:void(0)">
									<img src="image/warn.gif">
									<em>Alza il magazzino</em>
								</a>
								<!--{else}-->
									<img src="image/misc/time.gif"> <span class="decrementa" ajaxUpdate="1"><!--{$coda.tempo|prettyTime}--></span>
								<!--{/if}-->
								<!--{/if}-->
							<!--{else}-->
								<span class="tt" href="javascript:void(0)">
									<img src="image/warn.gif">
									<em>
										<!--{$coda.requisiti}-->
									</em>
								</span>
								<!--{if (($coda.tempo != 0) && ($coda.tempo != 10000000))}-->
								 <span class="decrementa"><!--{$coda.tempo|prettyTime}--></span>
								<!--{/if}-->
							<!--{/if}-->
						</td>
					</tr>
					<!--{/if}-->
				<!--{/foreach}-->
			</table>
		</td>
	</tr>
	<!--{else}-->
	<tr class="build">
		<td>Non hai nessuna struttura in coda</td>
	</tr>
	<!--{/if}-->
</table>
