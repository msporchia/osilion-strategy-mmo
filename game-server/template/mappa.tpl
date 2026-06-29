<!--{include file="header.tpl"}-->

<script src="template/js/map.js?v=0.1c" type="text/javascript"></script>
<style>
#mapCont { background-image:url(/image/map/bg_mappa.gif); background-repeat:no-repeat; width:491px; height:491px; position:relative; padding-top:18px; padding-left:18px; }
#mappa { overflow: hidden; z-index: 400; position:relative; width:456px; height:456px;}
#mappa div { width:455px; height:455px; position: absolute; }
#mappa div div { width:35px; height:35px; position: absolute; float:left; margin:0px; }

/* Patti */
.se { border:1px solid #c7d9ff; margin:1px !important; width:31px !important; height:31px !important; }
.as { border:1px solid #5084ed; margin:1px !important; width:31px !important; height:31px !important; }
.ag { border:1px solid #c01414; margin:1px !important; width:31px !important; height:31px !important; }
.av { border:1px solid black; margin:1px !important; width:31px !important; height:31px !important; }
.ap { border:1px solid #858585; margin:1px !important; width:31px !important; height:31px !important; }
.aa { border:1px solid #176b9c; margin:1px !important; width:31px !important; height:31px !important; }
.na { border:1px solid #8c0a0a; margin:1px !important; width:31px !important; height:31px !important; }

.vi1 { background-image:url(/image/map/vill_1.jpg); }
.vi2 { background-image:url(/image/map/vill_2.jpg); }
.vi3 { background-image:url(/image/map/vill_3.jpg); }
.vi4 { background-image:url(/image/map/vill_4.jpg); }

.val { background-image:url(/image/map/avill.jpg); }

.co1 { background-image:url(/image/map/col_1.jpg); }
.co2 { background-image:url(/image/map/col_2.jpg); }
.co3 { background-image:url(/image/map/col_3.jpg); }
.co4 { background-image:url(/image/map/col_4.jpg); }

.in0 { background-image:url(/image/map/inabitato0.jpg); }
.in1 { background-image:url(/image/map/inabitato1.jpg); }
.in2 { background-image:url(/image/map/inabitato2.jpg); }
.in3 { background-image:url(/image/map/inabitato3.jpg); }
.in4 { background-image:url(/image/map/inabitato4.jpg); }
.in5 { background-image:url(/image/map/inabitato5.jpg); }
.in6 { background-image:url(/image/map/inabitato6.jpg); }
.in7 { background-image:url(/image/map/inabitato7.jpg); }
.in8 { background-image:url(/image/map/inabitato8.jpg); }
.in9 { background-image:url(/image/map/inabitato9.jpg); }
.in10 { background-image:url(/image/map/inabitato10.jpg); }
.in11 { background-image:url(/image/map/inabitato11.jpg); }
.in12 { background-image:url(/image/map/inabitato12.jpg); }
.in13 { background-image:url(/image/map/inabitato13.jpg); }
.in14 { background-image:url(/image/map/inabitato14.jpg); }
.in15 { background-image:url(/image/map/inabitato15.jpg); }
</style>
<div id='mapCont'>
	<div  id='mappa'>
		<div id='q1000_1000'>
			<!--{foreach name=ciloEst key=xKey item=yMap from=$map}-->
				<!--{foreach key=yKey item=vill from=$yMap}-->
					<div style="top:<!--{$vill.yPos*35}-->px; left:<!--{$vill.xPos*35}-->px" onClick="map.clickInfo(event,'<!--{$xKey}-->','<!--{$yKey}-->')" onMouseOver="map.showInfo('<!--{$xKey}-->','<!--{$yKey}-->')" onMouseOut="map.clearInfo()" class="<!--{$vill.class}-->">&nbsp;</div>
				<!--{/foreach}-->
			<!--{/foreach}-->
		</div>
	</div>

	<div style="position:absolute; top:0px; left:500px; width:160px; height:138px; background-image:url(/image/map/frecce.gif);">
		<div style="position:relative; top:7px; left:15px; height:50px; width:30px; cursor: url(/image/misc/hand.gif), pointer;" onClick="map.shift('-','-');"></div>
		<div style="position:relative; top:-10px; left:0px; height:40px; width:30px; cursor: url(/image/misc/hand.gif), pointer;" onClick="map.shift('-','=');"></div>
		<div style="position:relative; top:-5px; left:0px; height:40px; width:50px; cursor: url(/image/misc/hand.gif), pointer;" onClick="map.shift('-','+');"></div>
		<div style="position: relative; top:-25px; left:55px; height:40px; width:50px; cursor: url(/image/misc/hand.gif), pointer;" onClick="map.shift('=','+');"></div>
		<div style="position: relative; top:-90px; left:110px; height:40px; width:50px; cursor: url(/image/misc/hand.gif), pointer;" onClick="map.shift('+','+');"></div>
		<div style="position: relative; top:-175px; left:120px; height:40px; width:50px; cursor: url(/image/misc/hand.gif), pointer;" onClick="map.shift('+','=');"></div>
		<div style="position: relative; top: -250px; left: 100px; height: 40px; width: 50px; cursor: url(/image/misc/hand.gif), pointer;" onClick="map.shift('+','-');"></div>
		<div style="position: relative; top: -300px; left: 55px; height: 40px; width: 50px; cursor: url(/image/misc/hand.gif), pointer;" onClick="map.shift('=','-');"></div>
	</div>


	<div style="position:absolute; top:240px; left:500px; width:200px;">
		<table width="300">
			<tr>
				<td style="width:80px;"><b>X</b></td>
				<td id="info_x"></td>
			</tr>
			<tr>
				<td><b>Y</b></td>
				<td id="info_y"></td>
			</tr>
			<tr>
				<td><b>Villaggio</b></td>
				<td id="info_villaggio"></td>
			</tr>
			<tr>
				<td><b>Username</b></td>
				<td id="info_username"></td>
			</tr>
			<tr>
				<td><b>Punti Player</b></td>
				<td id="info_punti"></td>
			</tr>
			<tr>
				<td><b>Classifica</b></td>
				<td id="info_posiz"></td>
			</tr>
			<tr>
				<td><b>Villaggi</b></td>
				<td id="info_numVillaggi"></td>
			</tr>
			<tr>
				<td><b>Alleanza</b></td>
				<td id="info_alleanza"></td>
			</tr>
		</table>
	</div>

	<div style="position:absolute; top:170px; left:550px; width:150px;">
		X<input id="x_c" type="text" value="<!--{$x}-->" size="2"><br>
		Y<input id="y_c" type="text" value="<!--{$y}-->" size="2"><br>
		<input type="button" name="Centra" value="Centra" onClick="map.move($('x_c').value,$('y_c').value)">
	</div>
</div>


<script>

var mapInfo = '<!--{$mapInfo}-->';
var map = new Mappa('<!--{$x}-->','<!--{$y}-->','<!--{$smarty.const.MAPPA_DIMX}-->');
map.compileMap(mapInfo,1000,1000);
</script>

<!--{include file="footer.tpl"}-->
