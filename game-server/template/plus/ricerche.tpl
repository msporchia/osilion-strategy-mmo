<img src="/image/plus/b/ricercatore.png" class="plus_header">
<p>
	<table class="plusl lista">
		<tr>
			<th colspan="2">Slot</th>
			<th>Scadenza</th>
			<th>Costo</th>
			<th width="100">Acquista</th>
		</tr>
		<tr>
			<td width="16"><!--{$smarty.const.LIMITE_CODA_RICERCHE}--></td>
			<td>Slot</td>
			<td>Illimitato!</td>
			<td colspan="2">GRATIS!</td>
		</tr>
	<!--{foreach item=att key=id from=$ric_att}-->
		<tr>
			<td class="<!--{$att.numClass}-->"><!--{$smarty.const.PLUS_CODAR_NUM}--></td>
			<td class="<!--{$att.numClass}-->">Slot</td>
			<td class="<!--{$att.timeClass}-->"><!--{if (!$att.scaduto)}--><!--{$att.end|remaning}--><!--{else}-->Scaduto<!--{/if}--></td>
			<td><!--{$smarty.const.PLUS_CODAR_PAY}--> <img src="/image/plus/diamanti.png"></td>
			<td>
					<a href="/plus.php?mode=codar&id=<!--{$att.id}-->">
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
		<td class="plus_tot"><!--{$ric_tot}--></td>
		<td class="plus_tot" colspan="50">Slot Totali</td>
	</tr>
	<tr>
		<td colspan="50" class="norow"><br></td>
	</tr>
	<tr>
		<td colspan="50">
			<a href="/plus.php?mode=codar" class="plus_box"><img src="/image/plus/box_add_1.png"></a>
			Ottieni <strong><!--{$smarty.const.PLUS_CODAR_NUM}--> slot</strong> con soli <strong><!--{$smarty.const.PLUS_CODAR_PAY}--><img src="/image/plus/diamanti.png"></strong><br>
			Gli slot si sommano a quelli che hai gi&agrave; e hanno una durata di <strong><!--{$smarty.const.PLUS_DAY}--> giorni</strong>
		</td>
	</tr>
	<tr>
		<td colspan="50"><br></td>
	</tr>
	<tr>
		<td colspan="50">
			L'Alchimista Varlak ti aiuta a sviluppare le ricerche in modo pi&ugrave; efficiente, grazie alla sua esperienza puoi inserire pi&ugrave; ricerche nelle Ricerche in Coda!<br><br>
			Senza il suo aiuto hai a disposizione 1 slot, ovvero puoi mettere una ricerca in coda per svilupparla appena possibile.<br>						Con l'Alchimista Varlak guadagni 1 slot aggiuntivo (ovvero una ricerca in pi&ugrave; nelle Ricerche in Coda) per ogni volta che lo attivi.<br><br>
			Questa funzione &egrave; cumulabile, puoi aumentare il numero di slot disponibili a tuo piacimento, puoi anche prolungarne la durata.
		</td>
	</tr>
</table>
</p>