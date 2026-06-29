<div>
	<table>
		<tr>
			<th colspan="50"><!--{$build.nome}--></th>
		</tr>
		<!--{if (sizeof($costi) > 0)}-->
		<tr>
			<th style="width:50px;">Livello</th>
			<!--{if ($research)}-->
			<th colspan="5" style="text-align:center;">Costo</th>
			<!--{else}-->
			<th colspan="4" style="text-align:center;">Costo</th>
			<!--{/if}-->
			<!--{if ($produzione)}-->
			<th style="width:100px;">Tempo</th>
			<th style="width:80px;">Produzione*</th>
			<!--{else}-->
			<th style="width:100px;" colspan="2">Tempo</th>
			<!--{/if}-->
		</tr>
		<!--{foreach key=livello item=costo from=$costi}-->
		<tr class="<!--{$costo.class}-->">
			<td><!--{$livello}--></td>
			<td style="width:100px;"><img src="image/misc/argilla.gif"> <!--{$costo.argilla|prettyNumber}--></td>
			<td style="width:100px;"><img src="image/misc/pietra.gif"> <!--{$costo.pietra|prettyNumber}--></td>
			<td style="width:100px;"><img src="image/misc/ferro.gif"> <!--{$costo.ferro|prettyNumber}--></td>
			<td style="width:100px;"><img src="image/misc/legno.gif"> <!--{$costo.legno|prettyNumber}--></td>
			<!--{if ($research)}-->
			<td style="width:100px;"><img src="image/misc/gibli.gif"> <!--{$costo.gibli|prettyNumber}--></td>
			<!--{/if}-->
			<!--{if ($produzione)}-->
			<td><img src="image/misc/time.gif"> <!--{$costo.tempo|prettyTime}--></td>
			<td><img src="image/misc/produzione.gif"> <!--{$costo.prod*250|prettyNumber}--></td>
			<!--{else}-->
			<td colspan="2"><img src="image/misc/time.gif"> <!--{$costo.tempo|prettyTime}--></td>
			<!--{/if}-->
		</tr>
		<!--{/foreach}-->
		<!--{if ($produzione)}-->
		<tr>
			<td colspan="50"><br><br><i>* La produzione &egrave; intesa per 1000 popolani in un ora, a percentuali di produzione equilibrate</i></td>
		</tr>
		<!--{/if}-->
		<!--{else}-->
		<tr>
			<td colspan="50">La struttura non pu&ograve; essere costruita qui</td>
		</tr>
		<!--{/if}-->
	</table>
</div>
