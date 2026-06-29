<div style="width:678px;height:423px;position:relative; background-image:url(image/vill/sfondo01.gif);" id="gv_div">

	<!--{foreach item=stru from=$strutture.v}-->
	<div id="ge_<!--{$stru.id}-->"><img src="/image/vill/<!--{$stru.img}-->"></div>
	<div id="gl_<!--{$stru.id}-->" class="liv"><!--{$stru.livello}--></div>
	<!--{/foreach}-->

	<div id="ge_9"><img src="/image/vill/empty.gif"></div>
	<div id="gl_9" class="liv"><!--{$build[9].livello}--></div>

	<div id="ge_11"><img src="/image/vill/castello.gif"></div>
	<div id="gl_11" class="liv"><!--{$build[11].livello}--></div>

	<div id="gv_d_1"><img src="/image/vill/cascata.gif"></div>
	<!--{if (!$notte)}-->
	<div id="gv_d_2"><img src="/image/vill/alchimista.gif"></div>
	<!--{/if}-->
	<div id="gv_d_4"><img src="/image/vill/addestramento.gif"></div>
	<div id="gv_d_5"><img src="/image/vill/fondo_fontana01.gif"></div>
	<div id="gv_d_6"><img src="/image/vill/fontana01.gif"></div>
	<div id="gv_d_7"><img src="/image/vill/mura01.gif"></div>

	<!--{if ($notte)}-->
	<div id="gv_d_n_1"><img src="/image/vill/night/sfondo01.gif"></div>

	<div id="gv_n_1" class="night"><img src="/image/vill/night/caserma01.gif"></div>
	<div id="gv_n_2" class="night"><img src="/image/vill/night/labalchimia01.gif"></div>
	<div id="gv_n_3" class="night"><img src="/image/vill/night/fabbro01.gif"></div>
	<div id="gv_n_4" class="night"><img src="/image/vill/night/castello01.gif"></div>
	<div id="gv_n_5" class="night"><img src="/image/vill/night/magazzino01.gif"></div>
	<div id="gv_n_6" class="night"><img src="/image/vill/night/officina01.gif"></div>
	<div id="gv_n_7" class="night"><img src="/image/vill/night/stalla01.gif"></div>
	<div id="gv_n_9" class="night"><img src="/image/vill/night/vuoto.gif"></div>
	<!--{/if}-->

	<div id="gc_17" class="cer" style="display:none;"></div>
	<div id="gc_16" class="cer" style="display:none;"></div>
	<div id="gc_6" class="cer" style="display:none;"></div>
	<div id="gc_11" class="cerb" style="display:none;"></div>
	<div id="gc_15" class="cer" style="display:none;"></div>
	<div id="gc_13" class="cer" style="display:none;"></div>
	<div id="gc_14" class="cer" style="display:none;"></div>
	<div id="gc_12" class="cerb" style="display:none;"></div>
	<div id="gc_9" class="cer" style="display:none;"></div>

	<div id="gv_o"><img src="/image/vill/overall.gif" usemap="#mvill" style="height: 420px; width: 678px;"></div>
</div>

<map name="mvill" id="mvill">
	<area id="gm_17" shape="rect" coords="70,40,183,130" idEd="17"/>
	<area id="gm_16" shape="rect" coords="300,40,413,153" idEd="16">
	<area id="gm_6" shape="rect" coords="160,240,273,333" idEd="6"/>
	<area id="gm_11" shape="rect" coords="270,120,420,263" idEd="11"/>
	<area id="gm_15" shape="rect" coords="540,120,653,253" idEd="15"/>
	<area id="gm_13" shape="rect" coords="420,300,533,383" idEd="13"/>
	<area id="gm_14" shape="rect" coords="290,320,403,463" idEd="14"/>
	<area id="gm_12" shape="rect" coords="120,100,268,213" idEd="12"/>
	<area id="gm_9" shape="rect" coords="0,310,253,423" idEd="9"/>
</map>
