<!--{if ($coda.nome != '')}-->
	<!--{if ($coda.requisiti == '')}-->
		<!--{if ($coda.tempo != 0)}-->
			<span style="font-weight:bold; font-size:9px; display:block; height:23px; color:#94816c; padding-bottom: 1px;"><!--{$coda.nome}--> Liv.<!--{$coda.livelloTail}--></span>
		<!--{else}-->
			<span style="font-weight:bold; font-size:9px; display:block; height:23px; padding-bottom: 1px;"><!--{$coda.nome}--> Liv.<!--{$coda.livelloTail}--></span>
		<!--{/if}-->
	<!--{else}-->
		<span style="font-weight:bold; font-size:9px; display:block; height:23px; color:#94816c; padding-bottom: 1px;"><!--{$coda.nome}--> Liv.<!--{$coda.livelloTail}--></span>
	<!--{/if}-->

	<img src="image/buildings/t/<!--{$coda.immagine}-->" class="gbuild">

	<a class="tt point" href="javascript:void(0)" onClick="deaccoda(<!--{$coda.id}-->)" style="position: absolute; top: 46px; left: 64px;  z-index:500;">
		<img src="image/buildings/t/delete.gif">
		<em>Clicca per togliere dalla coda l'edificio</em>
	</a>
	<br>

	<!--{if ($coda.requisiti == '')}-->
		<!--{if ($coda.tempo != 0)}-->
			<a class="tt" style="position: absolute; top: 46px; left:0px; z-index:500;">
				<img src="image/buildings/t/warn.gif">
				<em>Dona risorse all'alleanza per procedere</em>
			</a>
		<!--{/if}-->
	<!--{else}-->
		<span class="tt" style="position: absolute; top: 46px; left:0px; z-index:500;">
			<img src="image/buildings/t/warn.gif">
			<em><!--{$coda.requisiti}--></em>
		</span>
	<!--{/if}-->
<!--{/if}-->
