<!--{include file="header.tpl"}-->
<link href="template/css/missione.css" rel="stylesheet" type="text/css" />
<script src="template/js/missione.js" type="text/javascript"></script>

<!--{if ($info != '')}-->
<span class="alert" style="display:block;"><!--{$info}--></span>
<!--{/if}-->

<!--{if ($mode == 'scelta')}--> 
	<div id="miss_map" style="background-image:url(/missioni/map/base.jpg)">
		<!--{foreach item=miss from=$missioni}-->
			<a class="mpoint <!--{$miss.color}-->" 
				style="left:<!--{$miss.x}-->px; top:<!--{$miss.y}-->px;" 
				idMiss="<!--{$miss.id}-->"
				href="missione.php?mode=start&id=<!--{$miss.id}-->"></a>
		<!--{/foreach}-->
		<div class="miss_pg" style="top:150px; left:90px; display:none;"> 
			<div style="background-image:url(/user/<!--{$user.avatar}-->_thumb.jpg?v=<!--{$user.avatar_v}-->)"></div>
		</div>
		<div class="miss_target" style="display:none;">
			<div style="background-image:url(/missioni/tpl/box_montagna.png);"></div>
		</div>
	</div>
	
	Attualmente possiedi: <!--{$status.point.point+$status.point.plus}--> di cui <!--{$status.point.plus}--> acquistati
	<br><br>
	Lista missioni:
	<table>
		<tr>
			<th>Nome Missione</th>
			<th>Dettagli</th>
			<th>Costo Punti</th>
			<th>Inizia</th>
		</tr>
		<!--{foreach item=miss from=$missioni}-->
		<tr>
			<td><!--{$miss.nome}--></td>
			<td><!--{$miss.testo}--></td>
			<td><!--{$miss.punti}--></td>
			<td><a href="missione.php?mode=start&id=<!--{$miss.id}-->">Inizia</a></td>
		</tr>
		<!--{/foreach}-->
	</table>

<!--{elseif ($mode == 'step')}-->
	<table>
		<tr>
			<td>Titolo</td>
			<td><!--{$step.titolo}--></td>
		</tr>
		<tr>
			<td>Testo</td>
			<td><!--{$step.testo}--></td>
		</tr>
		<!--{if ($step.remaning > 0)}-->
		<tr>
			<td colspan="2">Termina tra <!--{$step.remaning}--> sec</td>
		</tr>
		<!--{else}-->
		<tr>
			<td colspan="2"><a href="missione.php?mode=procedi">Procedi</a></td>
		</tr>
		<!--{/if}-->
	</table>
<!--{/if}-->

<!--{include file="footer.tpl"}-->
