<script>
	var baseMap = 'http://<!--{$ser.num}-->.osilion.com/missioni/map/';
</script>
<form action="/<!--{$ser.num}-->/missioni.html?mode=addMap" method="post">
<table>
	<tr>
		<th colspan="2">Gestione Missioni</th>
	</tr>
	<tr>
		<td colspan="2">Seleziona la mappa su cui lavorare</td>
	</tr>
	<!--{foreach item=map from=$maps}-->
	<tr>
		<td colspan="2">
			<a href="/<!--{$ser.num}-->/missioni.html?mode=editMap&id=<!--{$map.id}-->">Gestisci <strong><!--{$map.nome}--></strong></a>
			 - <a href="/<!--{$ser.num}-->/missioni.html?mode=deleteMap&id=<!--{$map.id}-->" onClick="return sure()">Elimina</a>
		</td>
	</tr>
	<!--{/foreach}-->
	<tr>
		<td colspan="2">Aggiungi una nuova mappa</td>
	</tr>
	<tr>
		<td>Nome</td>
		<td><input type="text" name="nome"></td>
	</tr>
	<tr>
		<td>Immagine</td>
		<td><!--{html_options name="immagine" options=$immagini onChange="Map.change(this.value);"}--></td>
	</tr>
	<tr>
		<td>Coord Base PG</td>
		<td>
			<input type="text" name="x" id="base_x" style="width:25px">|<input type="text" name="y" id="base_y" style="width:25px">
		</td>
	</tr>
	<tr>
		<td colspan="2"><input type="submit" name="Crea" value="Crea"></td>
	</tr>
</table>
</form> 
<div id="miss_map" style="background-image:url(http://<!--{$ser.num}-->.osilion.com/missioni/map/base.jpg)">
	<a class="mpoint psel" id="p_sel" style="display:none;"></a>
</div>
