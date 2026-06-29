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
			<br><br>Termina il <b><!--{$costruzione.ric_end|date_format:"%d %H:%M:%S"}--></b><br>
			<br><br>
		</td>
	</tr>
	<!--{else}-->
	<tr class="build">
		<td>La tua alleanza non sta ricercando nulla</td>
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
							<!--{if ($canUpgrade)}--><a href="javascript:void(0)"  onClick="deaccoda(<!--{$coda.id}-->)"><img src="image/delete.png"></a><!--{/if}-->
							<!--{if ($coda.requisiti == '')}-->
								<!--{if ($coda.tempo != 0)}-->
									<span style="color:#297917; font-weight:bold;"><!--{$coda.nome}--> Liv.<!--{$coda.livelloTail}--></span>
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
								<a class="tt" href="javascript:void(0)">
									<img src="image/warn.gif">
									<em>Dona risorse all'alleanza per procedere</em>
								</a>
								<!--{/if}-->
							<!--{else}-->
								<span class="tt" href="javascript:void(0)">
									<img src="image/warn.gif">
									<em>
										<!--{$coda.requisiti}-->
									</em>
								</span>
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
		<td>La tua alleanza non ha ricerche in coda</td>
	</tr>
	<!--{/if}-->
</table>
