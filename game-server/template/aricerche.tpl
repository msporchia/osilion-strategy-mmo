<!--{include file="header.tpl"}-->
<script src="template/js/aresearch.js?v=0.1a" type="text/javascript"></script>

<div style="height: 30px;">
	<ul id="tabMenu">
		<li id="tr_bu"></li>
	</ul>
</div>
<script>
var tab = '<!--{$tab}-->';
var actualMode = 'aricerche';
</script>
<table>
	<tr>
		<td>
			<!--{foreach key=tipo item=tipologia from=$research}-->
			<div id='<!--{$tipo}-->' style='<!--{if ($tab != $tipo)}-->display:none;<!--{/if}-->'>
				<b><!--{$tip[$tipo].descrizione}--></b><br><br>
				<!--{foreach item=build from=$research[$tipo]}-->
				<div id="gr_<!--{$build.id}-->">
					<!--{include file="incl/aricerche.tpl"}-->
				</div>
				<!--{/foreach}-->
			</div>
			<!--{/foreach}-->
		</td>
		<td width="280px">
			<div id="rtail">
				<!--{include file="incl/artail.tpl"}-->
			</div>
		</td>
	</tr>
</table>

<!--{include file="footer.tpl"}-->
