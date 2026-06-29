<form action="/<!--{$ser.num}-->/missioni.html?mode=editMap&id=<!--{$map.id}-->" method="post">
<table>
	<tr>
		<th colspan="2">Modifica Mappa</th>
	</tr>
	<tr>
		<td>Nome</td>
		<td><input type="text" name="nome" value="<!--{$map.nome}-->"></td>
	</tr>
	<tr>
		<td>Immagine</td>
		<td><!--{html_options name="immagine" options=$immagini selected=$map.immagine onChange="Map.change(this.value);"}--></td>
	</tr>
	<tr>
		<td>Coord Base PG</td>
		<td>
			<input type="text" name="x" id="base_x" value="<!--{$map.x}-->" style="width:25px">|<input  value="<!--{$map.y}-->" type="text" name="y" id="base_y" style="width:25px">
		</td>
	</tr>
	<tr>
		<td colspan="2"><input type="submit" name="Modifica" value="Modifica"></td>
	</tr>
	<tr>
		<td colspan="2"><a href="/<!--{$ser.num}-->/missioni.html">Torna alla lista mappe</a></td>
	</tr>
</table>
</form>	
<form action="/<!--{$ser.num}-->/missioni.html?mode=addMission" method="post">
<table>
	<tr>
		<th colspan="2">Gestione Missioni</th>
	</tr>
	<tr>
		<td colspan="2">Seleziona la missione su cui lavorare</td>
	</tr>
	<!--{foreach item=miss from=$missioni}-->
	<tr>
		<td colspan="2">
			<a href="/<!--{$ser.num}-->/missioni.html?mode=edit&id=<!--{$miss.id}-->">Gestisci <strong><!--{$miss.nome}--></strong></a>
		</td>
	</tr>
	<!--{/foreach}-->
	<tr>
		<td colspan="2"><p></p></td>
	</tr>
	<tr>
		<th colspan="2">Aggiungi una nuova missione</th>
	</tr> 
	<tr>
		<td>Nome</td>
		<td><input type="text" name="nome"></td>
	</tr>
	<tr>
		<td>Punti</td>
		<td><input type="text" name="punti"></td>
	</tr>
	<tr>
		<td>Testo</td>
		<td>
			<textarea name="testo"></textarea>
		</td>
	</tr>
	<tr>
		<td>Parametri</td>
		<td>
			<!--{html_checkbox name="toUnlock"}--> Da Sbloccare<br>
			<!--{html_checkbox name="hidden"}--> In lavorazione<br>
		</td>
	</tr>
	<tr>
		<td>Coordinate (in px)</td> 
		<td><input type="text" name="x" id="miss_x" style="width:25px">|<input type="text" name="y" id="miss_y" style="width:25px"></td>
	</tr>
	<tr>
		<td colspan="2">
			<input type="submit" name="Crea" value="Crea">
			<input type="hidden" name="idMappa" value="<!--{$map.id}-->">	
		</td>
	</tr>
</table>
</form>
<div id="miss_map" style="background-image:url(http://<!--{$ser.num}-->.osilion.com/missioni/map/<!--{$map.immagine}-->)">
	<!--{foreach item=miss from=$missioni}-->
		<a class="mpoint <!--{$miss.color}-->" 
			style="left:<!--{$miss.x}-->px; top:<!--{$miss.y}-->px;" 
			idMiss="<!--{$miss.id}-->"
			href="missione.php?mode=edit&id=<!--{$miss.id}-->"></a>
	<!--{/foreach}-->
	<a class="mpoint psel" id="p_sel" style="display:none;"></a>
	<div class="base_pos" style="left:<!--{$map.x}-->px; top:<!--{$map.y}-->px;" ></div>
</div> 
