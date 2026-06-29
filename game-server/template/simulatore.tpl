<!--{include file="header.tpl"}-->
<!--{* Parte centrale dinamica *}-->
<center>
<table class="table">
	<form name="simula" action="simulatore.php" method="post">
	<tr>
		<th colspan="2" class="title">Simulatore</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td colspan="2">
			<div style="height:400px; text-align:left;">
				<div style="position:absolute; left:240px;">
					<!--{$report}-->
				</div>
			</div>
		</td>
	</tr>
	<tr>
		<td colspan="2" style="text-align:center"><input type="submit" name="raid" value="Razzia"> | <input type="submit" name="attacco" value="Attacco"></td>
	</tr>
	<tr>
		<td>
			<br><br>
			Il simulatore permette di valutare l'efficacia delle truppe e delle ricerche che le potenziano.
			<br>Inserisci il numero delle truppe desiderate dove &egrave; presente l'icona <img src="<!--{$smarty.const.STATIC_IMG}-->/inputNum.gif">
			<br>e il livelo di ricerca di potenziamento dove &egrave; presente l'icona <img src="<!--{$smarty.const.STATIC_IMG}-->/inputUp.gif">
			<br>Dopo di che clicca sul pulsante Razzia o Attacco per vedere il risultato dello scontro
		</td>
	</tr>
	</form>
</table>
</center>
<!--{include file="footer.tpl"}-->
