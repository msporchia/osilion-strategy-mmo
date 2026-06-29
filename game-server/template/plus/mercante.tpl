<img src="/image/plus/b/mercato.png" class="plus_header">
<p>
	<table class="plusl lista">
	<!--{if ($mer_att)}-->
	<tr>
		<td width="150">Tasso del Mercato</td>
		<td width="50" style="text-align:right;"><strong><!--{$mer_tasso}-->%</strong></td>
		<td></td>
	</tr>
	<tr>
		<td>Sconto Mercante</td>
		<td style="text-align:right;"><strong>-2.7%</strong></td>
		<td></td>
	</tr>
	<tr>
		<td>Tasso Attuale</td>
		<td style="text-align:right;"><strong><!--{$mer_tassoSc}-->%</strong></td>
		<td></td>
	</tr>
	<tr>
		<td colspan="50">&nbsp;</td>
	</tr>
	<tr>
		<td>Scadenza Miglioria</td>
		<td colspan="2" class="<!--{$mer_class}-->"><strong><!--{$mer_sca.end|remaning}--></strong></td>
	</tr>
	<!--{else}-->
	<tr>
		<td width="150">Tasso Attuale</td>
		<td width="50" style="text-align:right;"><strong><!--{$mer_tasso}-->%</strong></td>
		<td></td>
	</tr>
	<tr>
		<td>Mercante Varlak</td>
		<td style="text-align:right;"><strong>-2.7%</strong></td>
		<td style="color:red;">(non attivo)</td>
	</tr>
	<tr>
		<td>Tasso Scontato</td>
		<td style="text-align:right;"><strong><!--{$mer_tassoSc}-->%</strong> </td>
		<td style="color:red;"> (non attivo) </td>
	</tr>
	<!--{/if}-->
	<tr>
		<td colspan="50">&nbsp;</td>
	</tr>
	<tr>
		<td colspan="50">
			<a href="/plus.php?mode=mercato" class="plus_box">
				<!--{if ($mer_att)}-->
				<img src="/image/plus/box_rinn.png">
				<!--{else}-->
				<img src="/image/plus/box_acq.png">
				<!--{/if}-->
			</a>
			Ottieni i servigi del Mercante Varlak<br>						per <strong><!--{$smarty.const.PLUS_DAY}--> giorni</strong> con soli <strong><!--{$smarty.const.PLUS_MERCATO_PAY}--><img src="/image/plus/diamanti.png"></strong><br>
			Riduci il costo delle transazioni nel mercato!
		</td>
	</tr>
	<tr>
		<td colspan="50"><br></td>
	</tr>
	<tr>
		<td colspan="50">
			Il Mercante Varlak permette ai tuoi mercanti di svolgere scambi a tassi pi&ugrave; convenienti per 7 giorni o pi&ugrave; giorni.<br><br>
			Il risparmio che otterrai equivale al 2.7% (rispetto al totale versato) sulle tasse che dovrai pagare per ogni transazione svolta nel Mercato!<br>						Con la ricerca Commercio di livello 10 ad esempio, attivando il Mercante Varlak le tasse sul mercato passano dal 3% allo 0.3%<br><br>
			Questa funzione non &egrave; cumulabile e pu&ograve; essere attivata soltanto una volta, ma pu&ograve; essere prolungata nel tempo.
		</td>
	</tr>
</table>
</p>