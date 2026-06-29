<!--{if ($info != '')}-->
<table>
	<tr>
		<td><b>Info</b></td>
		<td><!--{$info}--></td>
	</tr>
</table>
<!--{/if}-->
<table>
	<tr>
		<th colspan="2">Processo</th>
	</tr>
	<tr>
		<td><b>Stato</b></td>
		<td><!--{$pStatus}--></td>
	</tr>
	<tr>
		<td><b>Info</b></td>
		<td><!--{$pInfo}--></td>
	</tr>
	<tr>
		<td><b>Comandi</b></td>
		<td><a href="botManage.php?mode=start">Start</a> / <a href="botManage.php?mode=startDebug">Start+Debug</a> / <a href="botManage.php?mode=kill">Kill</a> / <a href="botManage.php?mode=forceStart">Force Start</a></td>
	</tr>
	<tr>
		<td><b>Debug Info</b></td>
		<td><a href="debug.html" target="_debug">Link</a></td>
	<tr>
		<th colspan="2">BOT</th>
	</tr>
	<tr>
		<td><b>Ultimo Aggiornamento</b></td>
		<td><!--{$bStatus.lastUpdate|data}--></td>
	</tr>
	<tr>
		<td><b>Ultimo Cron Check</b></td>
		<td><!--{$bStatus.lastCheck|data}--></td>
	</tr>
	<tr>
		<td><b>Stato</b></td>
		<td><!--{$bStatus.status}--></td>
	</tr>
	<tr>
		<td><b>Memoria utilizzata</b></td>
		<td><!--{$bStatus.memoryUsage}--></td>
	</tr>
	<tr>
		<td><b>Comandi</b></td>
		<td><a href="botManage.php?mode=play">Play</a> / <a href="botManage.php?mode=pause">Pause</a> / <a href="botManage.php?mode=stop">Stop</a> / <a href="botManage.php?mode=restart">Restart</a></td>
	</tr>
</table>
<table>
	<tr>
		<th colspan="2">Eventi in Attesa</th>
	</tr>
	<tr>
		<td><b>Eventi in Attesa</b></td>
		<td><!--{$bWaiting.num}--></td>
	</tr>
	<tr>
		<td><b>Eventi nei prossimi 10 secondi</b></td>
		<td><!--{$bNextWaiting.num}--></td>
	</tr>
	<!--{if ($bWaiting.num > 0)}-->
	<tr>
		<td width="200px">ID</td>
		<td width="200px">Orario</td>
		<td width="200px">Tipologia</td>
		<td>Link</td>
	</tr>
	<!--{foreach item=cron from=$detailWaiting}-->
	<tr>
		<td><!--{$cron.id}--></td>
		<td><!--{$cron.cron|data}--></td>
		<td>
			<!--{if ($cron.tipologia == 1)}-->
			Truppe
			<!--{/if}-->
			<!--{if ($cron.tipologia == 2)}-->
			Fine Struttura
			<!--{/if}-->
			<!--{if ($cron.tipologia == 3)}-->
			Fine Truppa
			<!--{/if}-->
			<!--{if ($cron.tipologia == 4)}-->
			Fine Ricerca
			<!--{/if}-->
			<!--{if ($cron.tipologia == 5)}-->
			Coda Struttura
			<!--{/if}-->
			<!--{if ($cron.tipologia == 6)}-->
			Fondazione Villaggio
			<!--{/if}-->
			<!--{if ($cron.tipologia == 7)}-->
			Coda Ricerche
			<!--{/if}-->
		</td>
		<td><!--{$cron.id_link}--></td>
	</tr>
	<!--{/foreach}-->
	<!--{/if}-->
	<tr>
		<td colspan="2"><a href="botManage.php">Aggiorna</a></td>
	</tr>
</table>
