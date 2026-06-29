<!--{include file="header.tpl" page=1}-->

<!--{if ($mode == 'search')}-->
<form action="/<!--{$ser.num}-->/ip.html?mode=username" method="post">
<table>
  <tr>
    <th colspan="2">Inserisci l'username di un account</th>
  </tr>
  <tr>
    <td>Username ( anche parziale )</td>
    <td><input type="text" name="username"></td>
  </tr>
  <tr>
  	<td>E-Mail ( anche parziale )</td>
  	<td><input type="text" name="email"></td>
  </tr>
  <tr>
    <td colspan="2" style="text-align:center;"><input type="submit" name="Cerca" value="Cerca"></td>
  </tr>
</table>
</form>
<form action="/<!--{$ser.num}-->/ip.html?mode=ip" method="post">
<table>
  <tr>
    <th colspan="2">Inserisci l'ip da cercare</th>
  </tr>
  <tr>
    <td>IP ( si possono usare * es: 182.158.12.* )</td>
    <td><input type="text" name="ip"></td>
  </tr>
  <tr>
    <td colspan="2" style="text-align:center;"><input type="submit" name="Cerca" value="Cerca"></td>
  </tr>
</table>
</form>
<!--{elseif ($mode == 'username')}-->
<table>
	<tr>
		<th colspan="3">Elenco player</th>
	</tr>
	<tr>
		<th>Username</th>
		<th>E-Mail</th>
		<th>Dettagli Giocatore</th>
		<th>Dettagli Account</th>
	</tr>
	<!--{foreach item=ut from=$utenti}-->
	<tr>
		<td><!--{$ut.username}--></td>
		<td><!--{$ut.email}--></td>
		<td><a href="/<!--{$ser.num}-->/ip.html?mode=detail_user&id=<!--{$ut.idUser}-->">Det</a></td>
		<td><a href="/<!--{$ser.num}-->/ip.html?mode=detail_player&id=<!--{$ut.idPlayer}-->">Det</a></td>
	</tr>
	<!--{/foreach}-->
</table>
<!--{elseif ($mode == 'ip')}-->
	Elenco accessi per l'ip <!--{$ip}-->
	<!--{include file="ip_detail.tpl" dati=$dati}-->
<!--{elseif ($mode == 'detail_user')}-->
	<table>
		<tr>
			<th colspan="4">Dettagli Username ( cosa è stato combinato su questo username )</th>
		</tr>
		<tr>
			<td>Username</td>
			<td><strong><!--{$user.username}--></strong></td>
			<td>E-Mail</td>
			<td><strong><!--{$user.email}--></strong></td>
		</tr>
		<tr>
			<td>Ultimo Username</td>
			<td><strong><!--{$user.lastLogin|data}--></strong></td>
			<td>Ultimo Player</td>
			<td><strong><!--{$user.play_lastLogin|data}--></strong></td>
		</tr>
		<tr>
			<td>Registrazione</td>
			<td><strong><!--{$user.register|data}--></strong></td>
			<td>Ultimo IP User</td>
			<td><strong><!--{$user.lastIp}--></strong></td>
		</tr>
	</table>
	<!--{include file="ip_detail.tpl" dati=$dati}-->
<!--{elseif ($mode == 'detail_player')}-->
	<table>
		<tr>
			<th colspan="4">Dettagli Player ( cosa ha combinato questo account )</th>
		</tr>
		<tr>
			<td>Username</td>
			<td><strong><!--{$user.username}--></strong></td>
			<td>E-Mail</td>
			<td><strong><!--{$user.email}--></strong></td>
		</tr>
		<tr>
			<td>Ultimo Username</td>
			<td><strong><!--{$user.lastLogin|data}--></strong></td>
			<td>Ultimo Player</td>
			<td><strong><!--{$user.play_lastLogin|data}--></strong></td>
		</tr>
		<tr>
			<td>Registrazione</td>
			<td><strong><!--{$user.register|data}--></strong></td>
			<td>Ultimo IP User</td>
			<td><strong><!--{$user.lastIp}--></strong></td>
		</tr>
	</table>
	<!--{include file="ip_detail.tpl" dati=$dati}-->
<!--{/if}-->

<!--{include file="footer.tpl" page=1}-->
