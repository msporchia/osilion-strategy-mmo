<img src="/image/plus/b/ingegnere.png" class="plus_header">
<p>
	<table class="plusl lista">
		<tr>
			<th colspan="2">Slot</th>
			<th>Scadenza</th>
			<th>Costo</th>
			<th width="100">Acquista</th>
		</tr>
		<tr>
			<td width="16"><!--{$smarty.const.LIMITE_CODA_STRUTTURE}--></td>
			<td>Slot</td>
			<td>Illimitato!</td>
			<td colspan="2">GRATIS!</td>
		</tr>
	<!--{foreach item=att key=id from=$ing_att}-->
		<tr>
			<td class="<!--{$att.numClass}-->"><!--{$smarty.const.PLUS_CODA_NUM}--></td>
			<td class="<!--{$att.numClass}-->">Slot</td>
			<td class="<!--{$att.timeClass}-->"><!--{if (!$att.scaduto)}--><!--{$att.end|remaning}--><!--{else}-->Scaduto<!--{/if}--></td>
			<td><!--{$smarty.const.PLUS_CODA_PAY}--> <img src="/image/plus/diamanti.png"></td>
			<td>
					<a href="/plus.php?mode=coda&id=<!--{$att.id}-->">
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
		<td class="plus_tot"><!--{$ing_tot}--></td>
		<td class="plus_tot" colspan="50">Slot Totali</td>
	</tr>
	<tr>
		<td colspan="50" class="norow"><br></td>
	</tr>
	<tr>
		<td colspan="50">
			<a href="/plus.php?mode=coda" class="plus_box"><img src="/image/plus/box_add_2.png"></a>
			Ottieni <strong><!--{$smarty.const.PLUS_CODA_NUM}--> slot</strong> con soli <strong><!--{$smarty.const.PLUS_CODA_PAY}--><img src="/image/plus/diamanti.png"></strong><br>
			Gli slot si sommano a quelli che hai gi&agrave; e hanno una durata di <strong><!--{$smarty.const.PLUS_DAY}--> giorni</strong>
		</td>
	</tr>
	<tr>
		<td colspan="50"><br></td>
	</tr>
	<tr>
		<td colspan="50">
			L'Ingegnere Varlak ti aiuta a sviluppare i tuoi villaggi in modo pi&ugrave; efficiente, grazie alla sua esperienza puoi inserire pi&ugrave; edifici nelle Strutture in Coda!<br><br>
			Senza il suo aiuto hai a disposizione 3 slot, ovvero puoi mettere fino a tre edifici in coda che verranno costruiti appena possibile.<br>						Con l'Ingegnere Varlak guadagni 2 slot aggiuntivi (ovvero due edifici in pi&ugrave; nelle Strutture in Coda) per ogni volta che lo attivi.<br><br>
			Questa funzione &egrave; cumulabile, puoi aumentare il numero di slot disponibili a tuo piacimento, puoi anche prolungarne la durata.

		</td>
	</tr>
</table>
</p>