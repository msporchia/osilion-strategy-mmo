<img src="/image/plus/b/capitano.png" class="plus_header">
<p>
	<table class="plusl lista">
		<tr>
			<th colspan="2">N. Slot</th>
			<th>Scadenza</th>
			<th>Costo</th>
			<th width="100">Acquista</th>
		</tr>
		<tr>
			<td width="16"><!--{$smarty.const.LIMITE_CODA_ADDESTRATORI}--></td>
			<td>Slot</td>
			<td>Illimitato!</td>
			<td colspan="2">GRATIS!</td>
		</tr>
	<!--{foreach item=att key=id from=$add_att}-->
		<tr>
			<td class="<!--{$att.numClass}-->"><!--{$smarty.const.PLUS_CODAA_NUM}--></td>
			<td class="<!--{$att.numClass}-->">Slot</td>
			<td class="<!--{$att.timeClass}-->"><!--{if (!$att.scaduto)}--><!--{$att.end|remaning}--><!--{else}-->Scaduto<!--{/if}--></td>
			<td><img src="/image/plus/diamanti.png"> <!--{$smarty.const.PLUS_CODAA_PAY}--></td>
			<td>
					<a href="/plus.php?mode=codaa&id=<!--{$att.id}-->">
						<!--{if ($att.scaduto)}-->
						<img src="/image/plus/acquista.png">
							<!--{else}-->
						<img src="/image/plus/prolunga.png">
						<!--{/if}-->
					</a>
			</td>
		</tr>
	<!--{/foreach}-->
	<tr>
		<td class="plus_tot"><!--{$add_tot}--></td>
		<td class="plus_tot" colspan="50">Slot Totali</td>
	</tr>
	<tr>
		<td colspan="50" class="norow"><br></td>
	</tr>
	<tr>
		<td colspan="50">
			<a href="/plus.php?mode=codaa" class="plus_box"><img src="/image/plus/box_add_2.png"></a>
			Ottieni <strong><!--{$smarty.const.PLUS_CODAA_NUM}--> slot</strong> con soli <strong><!--{$smarty.const.PLUS_CODAA_PAY}--><img src="/image/plus/diamanti.png"></strong><br>
			Gli slot si sommano a quelli che hai gi&agrave; e hanno una durata di <strong><!--{$smarty.const.PLUS_DAY}--> giorni</strong>
		</td>
	</tr>
	<tr>
		<td colspan="50"><br></td>
	</tr>
	<tr>
		<td colspan="50">
			L'Addestratore Varlak permette di gestire maggiori ordini nella Coda Addestramento, in questo modo potrai addestrare il tuo esercito in modo costante senza perdite di tempo.<br><br>
			La Coda Addestramento ha effetto appena gli addestratori sono disponibili e appena hai le risorse e la popolazione sufficienti.<br><br>						Questa funzione &egrave; cumulabile, puoi aumentare il numero di slot disponibili a tuo piacimento, puoi anche prolungarne la durata.
		</td>
	</tr>
</table>
</p>