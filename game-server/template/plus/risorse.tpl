<img src="/image/plus/b/produzione.png" class="plus_header">
<p>
	<table class="plusl lista">
	<!--{if ($ris_att)}-->
	<tr>
		<td width="150">Produzione Base</td>
		<td width="50" style="text-align:right;"><strong>100%</strong></td>
		<td></td>
	</tr>
	<tr>
		<td>Miglioria Economa</td>
		<td style="text-align:right;"><strong>+20%</strong></td>
		<td></td>
	</tr>
	<tr>
		<td>Produzione Attuale</td>
		<td style="text-align:right;"><strong>120%</strong></td>
		<td></td>
	</tr>
	<tr>
		<td colspan="50">&nbsp;</td>
	</tr>
	<tr>
		<td>Scadenza Miglioria</td>
		<td colspan="2" class="<!--{$ris_class}-->"><strong><!--{$ris_sca.end|remaning}--></strong></td>
	</tr>
	<!--{else}-->
	<tr>
		<td width="150">Produzione Base</td>
		<td width="50" style="text-align:right;"><strong>100%</strong></td>
		<td></td>
	</tr>
	<tr>
		<td>Miglioria Economa</td>
		<td style="text-align:right;"><strong>+20%</strong></td>
		<td style="color:red;">(non attivo)</td>
	</tr>
	<tr>
		<td>Produzione Migliorata</td>
		<td style="text-align:right;"><strong>120%</strong> </td>
		<td style="color:red;"> (non attivo) </td>
	</tr>
	<!--{/if}-->
	<tr>
		<td colspan="50">&nbsp;</td>
	</tr>
	<tr>
		<td colspan="50">
			<a href="/plus.php?mode=risorse" class="plus_box">
				<!--{if ($ris_att)}-->
				<img src="/image/plus/box_rinn.png">
				<!--{else}-->
				<img src="/image/plus/box_acq.png">
				<!--{/if}-->
			</a>
			Ottieni i servigi del Minatore Varlak<br>						per <strong><!--{$smarty.const.PLUS_DAY}--> giorni</strong> con soli <strong><!--{$smarty.const.PLUS_RISORSE_PAY}--><img src="/image/plus/diamanti.png"></strong><br>
			Incrementa la produzione delle miniere del 20%
		</td>
	</tr>
	<tr>
		<td colspan="50"><br></td>
	</tr>
	<tr>
		<td colspan="50">
			Il Minatore Varlak aumenta del 20% la produzione di risorse delle miniere di tutti i tuoi villaggi/colonie.<br><br>
			Questa funzione non &egrave; cumulabile e pu&ograve; essere attivata soltanto una volta, ma pu&ograve; essere prolungata nel tempo.
		</td>
	</tr>
</table>
</p>