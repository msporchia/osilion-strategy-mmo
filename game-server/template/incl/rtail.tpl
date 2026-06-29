<table>
	<tr class="build">
		<th>Struttura in Produzione</th>
	</tr>
	<!--{if ($inProduzione)}-->
	<tr class="build">
		<td style="text-align:center;">
			<b><!--{$costruzione.nome}--></b><br>
			Al livello <b><!--{$costruzione.livello}--></b><br>
			<img src="image/research/<!--{$costruzione.immagine}-->"><br><br>
				<div id="barra" totalTime="<!--{$costruzione.buildTime}-->" endTime="<!--{$costruzione.ric_end-$smarty.now}-->" style="margin-left: 30px;">
					<div id="avanzamento" style="width:<!--{$costruzione.status}-->%;"></div>
					<div id="build_status"><!--{$costruzione.status}-->%</div>
				</div>
			<br><br>
			<a class="tt" href="research.php?mode=annulla">
				<img src="image/delete.png">
				<em>Annulla la ricerca attuale<br><i>Perderai tutte le risorse spese</i></em>
			</a>
			Termina il <b><!--{$costruzione.ric_end|date_format:"%d %H:%M:%S"}--></b><br>
			<br><br>
		</td>
	</tr>
	<!--{else}-->
	<tr class="build">
		<td>I tuoi cittadini non stanno ricercando nulla</td>
	</tr>
	<!--{/if}-->
	<tr class="build">
		<th>Ricerche in Coda</th>
	</tr>
	<!--{if (sizeof($codaRicerche) > 0)}-->
	<tr>
		<td>
			<table>
				<!--{foreach item=coda from=$codaRicerche}-->
					<!--{if ($coda.nome != '')}-->
					<tr class="build">
						<td class="grigio">
							<a href="javascript:void(0)"  onClick="deaccoda(<!--{$coda.id}-->)"><img src="image/delete.png"></a>
							<a class="tt" href="javascript:void(0)">
							<!--{if ($coda.requisiti == '')}-->
								<!--{if ($coda.tempo != 0)}-->
									<!--{if ($coda.tempo == 10000000)}-->
										<span style="color:#297917; font-weight:bold;"><!--{$coda.nome}--> Liv.<!--{$coda.livelloTail}--></span>
									<!--{else}-->
										<span style="color:#e38724; font-weight:bold;"><!--{$coda.nome}--> Liv.<!--{$coda.livelloTail}--></span>
									<!--{/if}-->
								<!--{else}-->
									<!--{if ($coda.costo.gibli > $res.gibli)}-->
										<span style="color:#e38724; font-weight:bold;"><!--{$coda.nome}--> Liv.<!--{$coda.livelloTail}--></span>
									<!--{else}-->
										<span style="color:#4eb241; font-weight:bold;"><!--{$coda.nome}--> Liv.<!--{$coda.livelloTail}--></span>
									<!--{/if}-->
								<!--{/if}-->
							<!--{else}-->
								<span style="color:#7d7d7d; font-weight:bold;"><!--{$coda.nome}--> Liv.<!--{$coda.livelloTail}--></span>
							<!--{/if}-->
								<em>
									In coda sul villaggio: <!--{$coda.villaggio}-->
								</em>
							</a>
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
								<!--{else}-->
									<!--{if ($coda.costo.gibli > $res.gibli)}-->
										<img src="image/misc/gibli.gif"> <!--{$coda.costo.gibli-$res.gibli|prettyNumber}-->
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
		<td>Non hai nessuna ricerca in coda</td>
	</tr>
	<!--{/if}-->
</table>
