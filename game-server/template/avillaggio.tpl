<!--{include file="header.tpl"}-->
<!--{if ($info != '')}-->
<span class="alert" style="display: block; position: absolute; left: 50%; width: 500px; margin-left: -250px; top: 30px;"><!--{$info}--></span>
<!--{/if}-->
<div style="height: 30px;">
	<ul id="tabMenu">
		<li id="tt_gv"></li>
		<li id="tt_r"></li>
	</ul>
</div>
<script>
<!--{if ($modoGrafico)}-->
actualMode = 'agrafico';
<!--{else}-->
actualMode = 'anormale';
<!--{/if}-->
var tab = '<!--{$tab}-->';
</script>
<!--{if ($modoGrafico)}-->
<div id="t_gv">
	<!--{include file="incl/agvillage.tpl"}-->
</div>
<div id="gtail">
	<!--{include file="incl/agtail.tpl"}-->
</div>
<!--{/if}-->

<!--{if (!$modoGrafico)}-->
<table>
	<tr>
		<td>
			<!--{foreach name=a key=tipo item=tipologia from=$strutture}-->
			<div id='<!--{$tipo}-->' style='<!--{if ($tab != $tipo)}-->display:none;<!--{/if}-->'>
				<b><!--{$tip[$tipo].descrizione}--></b><br><br>
				<!--{foreach name=strut item=build from=$strutture[$tipo]}-->
				<div id="gi_<!--{$build.id}-->">
					<!--{include file="incl/abuild.tpl"}-->
				</div>
				<!--{/foreach}-->
			</div>
			<!--{/foreach}-->
		</td>
		<td width="280px">
			<div id="tail">
				<!--{include file="incl/atail.tpl"}-->
			</div>
		</td>
	</tr>
</table>
<!--{/if}-->

<script src="/template/js/village.js?v=0.1a" language="javascript" type="text/javascript"></script>
<!--{if ($modoGrafico)}-->
<script src="/template/js/vgrafico.js?v=0.1a" language="javascript" type="text/javascript"></script>
<!--{/if}-->
<!--{include file="footer.tpl"}-->
