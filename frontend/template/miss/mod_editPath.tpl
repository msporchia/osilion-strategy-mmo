<form action="/<!--{$ser.num}-->/missioni.html?mode=editPath&idMissione=<!--{$missAtt.id}-->&id=<!--{$path.id}-->" method="post">
<table> 
	<tr>
		<th colspan="2">Crea Path per Missione <!--{$missAtt.nome}--></th>
	</tr>
	<tr>
		<td>Start Path</td>
		<td><!--{html_options name="idFrom" id="idFrom" options=$tMiss selected=$path.idFrom onChange="Path.changeMiss();"}--></td>
	</tr>
	<tr>
		<td>Target Path</td>
		<td><!--{html_options name="idTo" id="idTo" options=$tMiss selected=$path.idTo onChange="Path.changeMiss();"}--></td>
	</tr>
	<tr>
		<td>Path</td>
		<td>
			<textarea name="steps" id="steps"><!--{$path.steps}--></textarea> 
			<br><a onClick="Path.clear()">Pulisci</a> ( non cancellare direttamente da textarea, usa pulisci )<br><br>
			<a onClick="Path.test()">Prova</a>
		</td>
	</tr>
	<tr>
		<td colspan="2"><input type="submit" name="Salva" value="Salva"></td>
	</tr>
</table>
</form>	
<div id="miss_map" style="background-image:url(http://<!--{$ser.num}-->.osilion.com/missioni/map/<!--{$map.immagine}-->)" mode="path">
	<!--{foreach item=miss from=$missioni}-->
		<!--{if ($miss.id == $path.idFrom)}-->
			<a class="mpoint psel"
			style="left:<!--{$miss.x}-->px; top:<!--{$miss.y}-->px;" 
			idMiss="<!--{$miss.id}-->" 
			href="missione.php?mode=edit&id=<!--{$miss.id}-->"></a> 
		<!--{elseif ($miss.id == $path.idTo)}-->
			<a class="mpoint pgreen" 
			style="left:<!--{$miss.x}-->px; top:<!--{$miss.y}-->px;"
			idMiss="<!--{$miss.id}-->"
			href="missione.php?mode=edit&id=<!--{$miss.id}-->"></a>
		<!--{else}-->
			<a class="mpoint" 
			style="left:<!--{$miss.x}-->px; top:<!--{$miss.y}-->px; display:none;" 
			idMiss="<!--{$miss.id}-->"
			href="missione.php?mode=edit&id=<!--{$miss.id}-->"></a>
		<!--{/if}-->
	<!--{/foreach}-->
	<div class="base_pos" style="left:<!--{$map.x}-->px; top:<!--{$map.y}-->px;" ></div>
	<div class="miss_pg" style="display:none;"></div>
</div>
<script>
	Path.recompile();
</script> 