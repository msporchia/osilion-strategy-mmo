<div style="width:678px;height:423px;position:relative; background-image:url(image/vill/sfondo02.gif);" id="gv_div">

	<!--{foreach item=stru from=$strutture.v}-->
	<div id="ga_<!--{$stru.id}-->"><img src="/image/vill/<!--{$stru.img}-->"></div>
	<div id="gal_<!--{$stru.id}-->" class="liv"><!--{$stru.livello}--></div>
	<!--{/foreach}-->

	<div id="ga_1"><img src="/image/vill/empty.gif"></div>
	<div id="gal_1" class="liv"><!--{$build[1].livello}--></div>

	<div id="ga_4"><img src="/image/vill/empty.gif"></div>
	<div id="gal_4" class="liv"><!--{$build[4].livello}--></div>

	<div id="gv_d_7"><img src="/image/vill/mura01.gif"></div>
	<div id="gv_d_9"><img src="/image/vill/centroricerca.gif"></div>

	<div id="gca_1" class="cer" style="display:none;"></div>
	<div id="gca_2" class="cer" style="display:none;"></div>
	<div id="gca_3" class="cer" style="display:none;"></div>
	<div id="gca_4" class="cerb" style="display:none;"></div>
	
	<div id="gv_o"><img src="/image/vill/overall.gif" usemap="#mvill" style="height: 420px; width: 678px;"></div>
</div>

<map name="mvill" id="mvill">
	<area id="gm_1" shape="rect" coords="0,310,253,423" idEd="1"/>
	<area id="gm_2" shape="rect" coords="550,200,650,280" idEd="2"/>
	<area id="gm_3" shape="rect" coords="90,20,190,90" idEd="3">
	<area id="gm_4" shape="rect" coords="180,80,480,300" idEd="4"/>
	
</map>
