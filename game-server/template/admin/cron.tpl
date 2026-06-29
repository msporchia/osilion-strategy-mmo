<form name="invia" action="cron.php" method="post">
	<table>
		<tr>
			<th colspan="2">ID Cron</th>
		</tr>
    <tr>
      <td>ID Cron</td>
      <td><input type="text" name="id"></td>
		<tr>
			<td colspan="2"><input type="submit" name="truppe" value="truppe"></td>
		</tr>
		<tr>
			<td colspan="2"><input type="submit" name="generale" value="generale"></td>
		</tr>
		<tr>
			<td colspan="2"><input type="submit" name="struttue" value="strutture"></td>
		</tr>
		<tr>
			<td colspan="2"><a href="cron.php?mode=fixRientro">Fai rientrare le truppe in limbo</a></td>
		</tr>
	</table>
</form>
