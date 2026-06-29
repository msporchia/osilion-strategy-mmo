<table class="lista">
	<tr>
		<td colspan="2" style="text-align:center;"><b><!--{$addestratori.liberi}--></b> Liberi su <b><!--{$addestratori.max}--></b></td>
	</tr>
	<!--{foreach item=elem from=$add_addestra}-->
	<tr>
		<td style="width:40px;"><img src="image/units/<!--{$elem.immagine}-->" heigth="40" width="40"></td>
		<td>
			<table>
				<tr>
					<td><img src="image/misc/sum.gif"> <b><!--{$elem.quantita}--></b></td>
				</tr>
				<tr>
					<td>
						<img src="image/misc/time.gif">
						<span class="decrementaFast" ajaxUpdate="1"><!--{$elem.end-$smarty.now|prettyTime}--></span>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<!--{/foreach}-->
	<tr>
		<td colspan="2">&nbsp;</td>
	</tr>
	<tr>
		<td colspan="2" style="text-align:center; font-weight:bold;">Coda Addestramento</td>
	</tr>
	<!--{foreach item=elem from=$add_incoda}-->
	<tr>
		<td style="width:40px;"><img src="image/units/<!--{$elem.immagine}-->" heigth="40" width="40"></td>
		<td>
			<table>
				<tr>
					<td><img src="image/misc/sum.gif"> <b><!--{$elem.quantita}--></b></td>
					<td style="text-align:right"><a href="javascript:void(0)"  onClick="deaccodaTruppe(<!--{$elem.id}-->)"><img src="image/delete.png"></a></td>
				</tr>
				<tr>
					<td colspan="2">
						<a class="tt" href="javascript:void(0)">
							<img src="image/warn.gif">
							<em>
								<!--{if ($elem.requisiti != '')}-->
									Mancano i requisiti
								<!--{elseif ($elem.tempo > 0)}-->
									Mancano risorse / popolazione
								<!--{else}-->
									In coda
								<!--{/if}-->
							</em>
						</a>
						<!--{if ($elem.tempo > 0)}-->
							<span class="decrementa" ajaxUpdate="1"><!--{$elem.tempo|prettyTime}--></span>
						<!--{/if}-->
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<!--{/foreach}-->
</table>
