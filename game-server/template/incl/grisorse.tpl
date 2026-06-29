<div style="width:678px;height:423px;position:relative; background-image:url(image/ris/risorse.gif);" id="gr_div">
	<div id="ge_4"></div>
	<div id="ge_40"></div>
	<div id="ge_41"></div>
	<div id="ge_1"></div>
	<div id="ge_18"></div>
	<div id="ge_19"></div>
	<div id="ge_3"></div>
	<div id="ge_30"></div>
	<div id="ge_31"></div>
	<div id="ge_2"></div>
	<div id="ge_20"></div>
	<div id="ge_21"></div>
	<div id="ge_5"></div>
	<div id="ge_8"><img src="/image/vill/torri.gif"></div>
	<div id="ge_80"><img src="/image/vill/torri.gif"></div>
	<div id="ge_10"><img src="/image/vill/trappole.gif"></div>

	<!--{foreach item=stru from=$strutture.r}-->
	<div id="gc_<!--{$stru.id}-->" class="cers" style="display:none;"></div>
	<div id="gl_<!--{$stru.id}-->" class="liv"><!--{$stru.livello}--></div>
	<!--{/foreach}-->

	<div id="gc_5" class="cerb" style="display:none;"></div>
	<div id="gl_5" class="liv"><!--{$build[5].livello}--></div>
	<div id="gc_10" class="cerb" style="display:none;"></div>
	<div id="gl_10" class="liv"><!--{$build[10].livello}--></div>

	<div id="gv_d_8"><img src="/image/vill/torrente.gif"></div>

	<div id="gm_d_19"><img src="/image/vill/ferro1.gif"></div>
	<div id="gm_d_1"><img src="/image/vill/ferro2.gif"></div>
	<div id="gm_d_18"><img src="/image/vill/ferro3.gif"></div>

	<div id="gm_d_3"><img src="/image/vill/argilla1.gif"></div>
	<div id="gm_d_30"><img src="/image/vill/argilla2.gif"></div>
	<div id="gm_d_31"><img src="/image/vill/argilla3.gif"></div>

	<div id="gm_d_4"><img src="/image/vill/legna1.gif"></div>
	<div id="gm_d_40"><img src="/image/vill/legna2.gif"></div>
	<div id="gm_d_41"><img src="/image/vill/legna3.gif"></div>

	<div id="gm_d_2"><img src="/image/vill/pietra1.gif"></div>
	<div id="gm_d_20"><img src="/image/vill/pietra2.gif"></div>
	<div id="gm_d_21"><img src="/image/vill/pietra3.gif"></div>

	<div id="gv_o"><img src="/image/vill/overall.gif" usemap="#mris" style="height: 420px; width: 678px;"></div>
</div>

<map name="mris" id="mris">

	<area id="gm_4" shape="rect" coords="270,20,370,120" idEd="4">
	<area id="gm_40" shape="rect" coords="400,40,500,140" idEd="40"/>
	<area id="gm_41" shape="rect" coords="500,30,600,130" idEd="41"/>

	<area id="gm_1" shape="rect" coords="0,150,100,250" idEd="1"/>
	<area id="gm_18" shape="rect" coords="110,230,220,330" idEd="18"/>
	<area id="gm_19" shape="rect" coords="0,250,100,350" idEd="19"/>

	<area id="gm_3" shape="rect" coords="0,0,100,100" idEd="3"/>
	<area id="gm_30" shape="rect" coords="80,20,180,120" idEd="30"/>
	<area id="gm_31" shape="rect" coords="180,0,280,100" idEd="31"/>

	<area id="gm_2" shape="rect" coords="400,320,500,420" idEd="2"/>
	<area id="gm_20" shape="rect" coords="540,320,640,420" idEd="20"/>
	<area id="gm_21" shape="rect" coords="580,270,680,370" idEd="21"/>

	<area id="gm_5" shape="rect" coords="240,110,480,230" idEd="5"/>

	<area id="gm_8" shape="rect" coords="300,335,400,435" idEd="8"/>

	<area id="gm_10" shape="rect" coords="140,330,320,430" idEd="10"/>

</map>
