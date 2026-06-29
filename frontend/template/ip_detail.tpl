<table>
<!--{foreach item=ipClass key=prefix from=$dati}-->
	<!--{if (sizeof($ipClass) > 1)}-->
	<tr>
		<th colspan="7"><br><br>Ip classe: <!--{$prefix}-->.*</td>
	</tr>
	<!--{/if}-->
	<!--{foreach item=ipAtt key=ipCur from=$ipClass}-->
		<tr>
			<th colspan="7"><br>Ip: <!--{$ipCur}--></th>  
		</tr>
		<tr>
			<th>E-Mail</th>
			<th>Username</th>
			<th>Tipo Login</th>
			<th width="50px">Numero</th>
			<th width="90px">Tempo</th>
			<th width="60px">% num</th>
			<th width="60px">% tempo</th>
		</tr>
		<!--{foreach item=dat from=$ipAtt}--> 
			<tr>
				<td><!--{$dat.player.email}--></td>
				<td><!--{$dat.user.username}--></td>
				<td>
					<!--{if ($dat.info == '')}-->
						<strong>d</strong>
					<!--{elseif ($dat.info == 'A')}-->
						a
					<!--{else}-->
						s
					<!--{/if}-->
				</td>
				<td><!--{$dat.num}--></td>
				<td><!--{$dat.tempo|prettyTime}-->
				<td><!--{$dat.perc_num}-->%</td>
				<td><!--{$dat.perc_tempo}-->%</td>
			</tr>
		<!--{/foreach}-->
	<!--{/foreach}--> 
<!--{/foreach}-->
</table>