<img src="/image/plus/b/popolazione.png" class="plus_header">
<p>
	<table class="plusl lista">
	<!--{if ($pop_att)}-->
	<tr>
		<td width="150">Crescita Base</td>
		<td width="50" style="text-align:right;"><strong>100%</strong></td>
		<td></td>
	</tr>
	<tr>
		<td>Medico Varlak</td>
		<td style="text-align:right;"><strong>+20%</strong></td>
		<td></td>
	</tr>
	<tr>
		<td>Crescita Attuale</td>
		<td style="text-align:right;"><strong>120%</strong></td>
		<td></td>
	</tr>
	<tr>
		<td colspan="50">&nbsp;</td>
	</tr>
	<tr>
		<td>Scadenza Miglioria</td>
		<td colspan="2" class="<!--{$pop_class}-->"><strong><!--{$pop_sca.end|remaning}--></strong></td>
	</tr>
	<!--{else}-->
	<tr>
		<td width="150">Crescita Base</td>
		<td width="50" style="text-align:right;"><strong>100%</strong></td>
		<td></td>
	</tr>
	<tr>
		<td>Miglioria Levatrice</td>
		<td style="text-align:right;"><strong>+20%</strong></td>
		<td style="color:red;">(non attivo)</td>
	</tr>
	<tr>
		<td>Crescita Migliorata</td>
		<td style="text-align:right;"><strong>120%</strong> </td>
		<td style="color:red;"> (non attivo) </td>
	</tr>
	<!--{/if}-->
	<tr>
		<td colspan="50">&nbsp;</td>
	</tr>
	<tr>
		<td colspan="50">
			<a href="/plus.php?mode=popolazione" class="plus_box">
				<!--{if ($pop_att)}-->
				<img src="/image/plus/box_rinn.png">
				<!--{else}-->
				<img src="/image/plus/box_acq.png">
				<!--{/if}-->
			</a>
			Ottieni i servigi del Medico Varlak<br>						per <strong><!--{$smarty.const.PLUS_DAY}--> giorni</strong> con soli <strong><!--{$smarty.const.PLUS_POPOLAZIONE_PAY}--><img src="/image/plus/diamanti.png"></strong><br>
			Incrementa la crescita della popolazione del 20%
		</td>
	</tr>
	<tr>
		<td colspan="50"><br></td>
	</tr>
	<tr>
		<td colspan="50">
			Il Medico Varlak aumenta del 20% la Crescita Giornaliera della popolazione di tutti i tuoi villaggi/colonie.<br><br>
			Questa funzione non &egrave; cumulabile e pu&ograve; essere attivata soltanto una volta, ma pu&ograve; essere prolungata nel tempo.
		</td>
	</tr>
</table>
</p>