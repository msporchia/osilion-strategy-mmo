<!--{include file="header.tpl"}-->
<!--{if ($info != '')}-->
<span class="alert" style="display: block; position: absolute; left: 50%; width: 500px; margin-left: -250px; top: 30px;"><!--{$info}--></span>
<!--{/if}-->
<div style="height: 30px;">
	<ul id="tabMenu">
		<li id="tt_gr"></li>
		<li id="tt_gv"></li>
		<li id="tt_c"></li>
		<li id="tt_m"></li>
		<li id="tt_d"></li>
		<li id="tt_r"></li>
		<li id="tt_a"></li>
		<li id="tt_p"></li>
		<li id="tt_f"></li>
		<li id="tt_l"></li>
	</ul>
</div>
<script>
<!--{if ($modoGrafico)}-->
actualMode = 'grafico';
<!--{else}-->
actualMode = 'normale';
<!--{/if}-->
var tab = '<!--{$tab}-->';
</script>
<!--{if ($modoGrafico)}-->
<div id="t_gr" style="<!--{if ($tab != 't_gr')}-->display:none;<!--{/if}-->">
	<!--{include file="incl/grisorse.tpl"}-->
</div>
<div id="t_gv" style="<!--{if ($tab != 't_gv')}-->display:none;<!--{/if}-->">
	<!--{include file="incl/gvillage.tpl"}-->
</div>
<div id="gtail">
	<!--{include file="incl/gtail.tpl"}-->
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
					<!--{include file="incl/build.tpl"}-->
				</div>
				<!--{/foreach}-->
			</div>
			<!--{/foreach}-->
		</td>
		<td width="280px">
			<div id="tail">
				<!--{include file="incl/tail.tpl"}-->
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
