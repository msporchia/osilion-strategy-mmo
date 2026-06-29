<!--{if ($mess.attaccante != '')}-->
<table>
	<tr>
		<td colspan="2" style="text-align:center;">
			<div id="repbar">
				<div id="r_ind2" class="repb dis" onClick="rep.rewind()"></div>
				<div id="r_ind" class="repb dis" onClick="rep.prev()"></div>
				<div id="r_centr" class="repb dis"></div>
				<div id="r_play" class="repb dis" onClick="rep.play()"></div>
				<div id="r_av" class="repb dis" onClick="rep.next()"></div>
				<div id="r_av2" class="repb dis" onClick="rep.last()"></div>
				<a id="linkAll" class="repb" href="messaggi.php?mode=detReport&id=<!--{$mess.id}-->"></a>
			</div>
		</td>
	</tr>
</table>
<!--{/if}-->
<!--{if ($sim == '')}-->
<div id="precampo">
	<div id="campo">

		<div id="ranged">
			<div class="troop" style="left:0px;">
				<img src="image/units/Biga.gif"><br>
				<span class="vivi" id="av_12"><!--{$rep.att.in[12]}--></span><br>
				<span class="totmorti" id="at_12"><!--{$rep.att.mor[12]}--></span><br>
				<span class="rinfo" id="ar_12"><!--{$rep.att.rin[12]}--></span><br>
				<span class="morti" id="am_12"></span>
			</div>
			<div class="troop" style="left:54px;">
				<img src="image/units/Arciere.gif"><br>
				<span class="vivi" id="av_2"><!--{$rep.att.in[2]}--></span><br>
				<span class="totmorti" id="at_2"><!--{$rep.att.mor[2]}--></span><br>
				<span class="rinfo" id="ar_2"><!--{$rep.att.rin[2]}--></span><br>
				<span class="morti" id="am_2"></span>
			</div>
			<div class="troop" style="left:108px;">
				<img src="image/units/Balestriere.gif"><br>
				<span class="vivi" id="av_10"><!--{$rep.att.in[10]}--></span><br>
				<span class="totmorti" id="at_10"><!--{$rep.att.mor[10]}--></span><br>
				<span class="rinfo" id="ar_10"><!--{$rep.att.rin[10]}--></span><br>
				<span class="morti" id="am_10"></span>
			</div>
			<div class="troop" style="left:162px;">
				<img src="image/units/Catapulta.gif"><br>
				<span class="vivi" id="av_17"><!--{$rep.att.in[17]}--></span><br>
				<span class="totmorti" id="at_17"><!--{$rep.att.mor[17]}--></span><br>
				<span class="rinfo" id="ar_17"><!--{$rep.att.rin[17]}--></span><br>
				<span class="morti" id="am_17"></span>
			</div>
			<div class="troop" style="left:216px;">
				<img src="image/units/Fromboliere.gif"><br>
				<span class="vivi" id="av_9"><!--{$rep.att.in[9]}--></span><br>
				<span class="totmorti" id="at_9"><!--{$rep.att.mor[9]}--></span><br>
				<span class="rinfo" id="ar_9"><!--{$rep.att.rin[9]}--></span><br>
				<span class="morti" id="am_9"></span>
			</div>
			<div class="troop" style="left:270px;">
				<img src="image/units/Arcierecavallo.gif"><br>
				<span class="vivi" id="av_5"><!--{$rep.att.in[5]}--></span><br>
				<span class="totmorti" id="at_5"><!--{$rep.att.mor[5]}--></span><br>
				<span class="rinfo" id="ar_5"><!--{$rep.att.rin[5]}--></span><br>
				<span class="morti" id="am_5"></span>
			</div>
			<div class="troop" style="left:324px;">
				<img src="image/units/Carroguerra.gif"><br>
				<span class="vivi" id="av_16"><!--{$rep.att.in[16]}--></span><br>
				<span class="totmorti" id="at_16"><!--{$rep.att.mor[16]}--></span><br>
				<span class="rinfo" id="ar_16"><!--{$rep.att.rin[16]}--></span><br>
				<span class="morti" id="am_16"></span>
			</div>
		</div>

		<div id="melee">
			<div class="troop" style="left:0px;">
				<img src="image/units/Warlord.gif"><br>
				<span class="vivi" id="av_7"><!--{$rep.att.in[7]}--></span><br>
				<span class="totmorti" id="at_7"><!--{$rep.att.mor[7]}--></span><br>
				<span class="rinfo" id="ar_7"><!--{$rep.att.rin[7]}--></span><br>
				<span class="morti" id="am_7"></span>
			</div>
			<div class="troop" style="left:54px;">
				<img src="image/units/Miliziano.gif"><br>
				<span class="vivi" id="av_15"><!--{$rep.att.in[15]}--></span><br>
				<span class="totmorti" id="at_15"><!--{$rep.att.mor[15]}--></span><br>
				<span class="rinfo" id="ar_15"><!--{$rep.att.rin[15]}--></span><br>
				<span class="morti" id="am_15"></span>
			</div>
			<div class="troop" style="left:108px;">
				<img src="image/units/Spadaccino.gif"><br>
				<span class="vivi" id="av_1"><!--{$rep.att.in[1]}--></span><br>
				<span class="totmorti" id="at_1"><!--{$rep.att.mor[1]}--></span><br>
				<span class="rinfo" id="ar_1"><!--{$rep.att.rin[1]}--></span><br>
				<span class="morti" id="am_1"></span>
			</div>
			<div class="troop" style="left:162px;">
				<img src="image/units/Picchiere.gif"><br>
				<span class="vivi" id="av_3"><!--{$rep.att.in[3]}--></span><br>
				<span class="totmorti" id="at_3"><!--{$rep.att.mor[3]}--></span><br>
				<span class="rinfo" id="ar_3"><!--{$rep.att.rin[3]}--></span><br>
				<span class="morti" id="am_3"></span>
			</div>
			<div class="troop" style="left:216px;">
				<img src="image/units/Paladino.gif"><br>
				<span class="vivi" id="av_11"><!--{$rep.att.in[11]}--></span><br>
				<span class="totmorti" id="at_11"><!--{$rep.att.mor[11]}--></span><br>
				<span class="rinfo" id="ar_11"><!--{$rep.att.rin[11]}--></span><br>
				<span class="morti" id="am_11"></span>
			</div>
			<div class="troop" style="left:270px;">
				<img src="image/units/Guardiarmata.gif"><br>
				<span class="vivi" id="av_8"><!--{$rep.att.in[8]}--></span><br>
				<span class="totmorti" id="at_8"><!--{$rep.att.mor[8]}--></span><br>
				<span class="rinfo" id="ar_8"><!--{$rep.att.rin[8]}--></span><br>
				<span class="morti" id="am_8"></span>
			</div>
			<div class="troop" style="left:324px;">
				<img src="image/units/Lancierecavallo.gif"><br>
				<span class="vivi" id="av_6"><!--{$rep.att.in[6]}--></span><br>
				<span class="totmorti" id="at_6"><!--{$rep.att.mor[6]}--></span><br>
				<span class="rinfo" id="ar_6"><!--{$rep.att.rin[6]}--></span><br>
				<span class="morti" id="am_6"></span>
			</div>
			<div class="troop" style="left:379px;">
				<img src="image/units/Cavaliere.gif"><br>
				<span class="vivi" id="av_4"><!--{$rep.att.in[4]}--></span><br>
				<span class="totmorti" id="at_4"><!--{$rep.att.mor[4]}--></span><br>
				<span class="rinfo" id="ar_4"><!--{$rep.att.rin[4]}--></span><br>
				<span class="morti" id="am_4"></span>
			</div>
		</div>







		<div id="ranged2">
			<div class="troop" style="left:0px;">
				<img src="image/units/Biga.gif"><br>
				<span class="vivi" id="dv_12"><!--{$rep.dif.in[12]}--></span><br>
				<span class="totmorti" id="dt_12"><!--{$rep.dif.mor[12]}--></span><br>
				<span class="rinfo" id="dr_12"><!--{$rep.dif.rin[12]}--></span><br>
				<span class="morti" id="dm_12"></span>
			</div>
			<div class="troop" style="left:54px;">
				<img src="image/units/Arciere.gif"><br>
				<span class="vivi" id="dv_2"><!--{$rep.dif.in[2]}--></span><br>
				<span class="totmorti" id="dt_2"><!--{$rep.dif.mor[2]}--></span><br>
				<span class="rinfo" id="dr_2"><!--{$rep.dif.rin[2]}--></span><br>
				<span class="morti" id="dm_2"></span>
			</div>
			<div class="troop" style="left:108px;">
				<img src="image/units/Balestriere.gif"><br>
				<span class="vivi" id="dv_10"><!--{$rep.dif.in[10]}--></span><br>
				<span class="totmorti" id="dt_10"><!--{$rep.dif.mor[10]}--></span><br>
				<span class="rinfo" id="dr_10"><!--{$rep.dif.rin[10]}--></span><br>
				<span class="morti" id="dm_10"></span>
			</div>
			<div class="troop" style="left:162px;">
				<img src="image/units/Catapulta.gif"><br>
				<span class="vivi" id="dv_17"><!--{$rep.dif.in[17]}--></span><br>
				<span class="totmorti" id="dt_17"><!--{$rep.dif.mor[17]}--></span><br>
				<span class="rinfo" id="dr_17"><!--{$rep.dif.rin[17]}--></span><br>
				<span class="morti" id="dm_17"></span>
			</div>
			<div class="troop" style="left:216px;">
				<img src="image/units/Fromboliere.gif"><br>
				<span class="vivi" id="dv_9"><!--{$rep.dif.in[9]}--></span><br>
				<span class="totmorti" id="dt_9"><!--{$rep.dif.mor[9]}--></span><br>
				<span class="rinfo" id="dr_9"><!--{$rep.dif.rin[9]}--></span><br>
				<span class="morti" id="dm_9"></span>
			</div>
			<div class="troop" style="left:270px;">
				<img src="image/units/Arcierecavallo.gif"><br>
				<span class="vivi" id="dv_5"><!--{$rep.dif.in[5]}--></span><br>
				<span class="totmorti" id="dt_5"><!--{$rep.dif.mor[5]}--></span><br>
				<span class="rinfo" id="dr_5"><!--{$rep.dif.rin[5]}--></span><br>
				<span class="morti" id="dm_5"></span>
			</div>
			<div class="troop" style="left:324px;">
				<img src="image/units/Carroguerra.gif"><br>
				<span class="vivi" id="dv_16"><!--{$rep.dif.in[16]}--></span><br>
				<span class="totmorti" id="dt_16"><!--{$rep.dif.mor[16]}--></span><br>
				<span class="rinfo" id="dr_16"><!--{$rep.dif.rin[16]}--></span><br>
				<span class="morti" id="dm_16"></span>
			</div>
		</div>

		<div id="melee2">
			<div class="troop" style="left:0px;">
				<img src="image/units/Warlord.gif"><br>
				<span class="vivi" id="dv_7"><!--{$rep.dif.in[7]}--></span><br>
				<span class="totmorti" id="dt_7"><!--{$rep.dif.mor[7]}--></span><br>
				<span class="rinfo" id="dr_7"><!--{$rep.dif.rin[7]}--></span><br>
				<span class="morti" id="dm_7"></span>
			</div>
			<div class="troop" style="left:54px;">
				<img src="image/units/Miliziano.gif"><br>
				<span class="vivi" id="dv_15"><!--{$rep.dif.in[15]}--></span><br>
				<span class="totmorti" id="dt_15"><!--{$rep.dif.mor[15]}--></span><br>
				<span class="rinfo" id="dr_15"><!--{$rep.dif.rin[15]}--></span><br>
				<span class="morti" id="dm_15"></span>
			</div>
			<div class="troop" style="left:108px;">
				<img src="image/units/Spadaccino.gif"><br>
				<span class="vivi" id="dv_1"><!--{$rep.dif.in[1]}--></span><br>
				<span class="totmorti" id="dt_1"><!--{$rep.dif.mor[1]}--></span><br>
				<span class="rinfo" id="dr_1"><!--{$rep.dif.rin[1]}--></span><br>
				<span class="morti" id="dm_1"></span>
			</div>
			<div class="troop" style="left:162px;">
				<img src="image/units/Picchiere.gif"><br>
				<span class="vivi" id="dv_3"><!--{$rep.dif.in[3]}--></span><br>
				<span class="totmorti" id="dt_3"><!--{$rep.dif.mor[3]}--></span><br>
				<span class="rinfo" id="dr_3"><!--{$rep.dif.rin[3]}--></span><br>
				<span class="morti" id="dm_3"></span>
			</div>
			<div class="troop" style="left:216px;">
				<img src="image/units/Paladino.gif"><br>
				<span class="vivi" id="dv_11"><!--{$rep.dif.in[11]}--></span><br>
				<span class="totmorti" id="dt_11"><!--{$rep.dif.mor[11]}--></span><br>
				<span class="rinfo" id="dr_11"><!--{$rep.dif.rin[11]}--></span><br>
				<span class="morti" id="dm_11"></span>
			</div>
			<div class="troop" style="left:270px;">
				<img src="image/units/Guardiarmata.gif"><br>
				<span class="vivi" id="dv_8"><!--{$rep.dif.in[8]}--></span><br>
				<span class="totmorti" id="dt_8"><!--{$rep.dif.mor[8]}--></span><br>
				<span class="rinfo" id="dr_8"><!--{$rep.dif.rin[8]}--></span><br>
				<span class="morti" id="dm_8"></span>
			</div>
			<div class="troop" style="left:324px;">
				<img src="image/units/Lancierecavallo.gif"><br>
				<span class="vivi" id="dv_6"><!--{$rep.dif.in[6]}--></span><br>
				<span class="totmorti" id="dt_6"><!--{$rep.dif.mor[6]}--></span><br>
				<span class="rinfo" id="dr_6"><!--{$rep.dif.rin[6]}--></span><br>
				<span class="morti" id="dm_6"></span>
			</div>
			<div class="troop" style="left:379px;">
				<img src="image/units/Cavaliere.gif"><br>
				<span class="vivi" id="dv_4"><!--{$rep.dif.in[4]}--></span><br>
				<span class="totmorti" id="dt_4"><!--{$rep.dif.mor[4]}--></span><br>
				<span class="rinfo" id="dr_4"><!--{$rep.dif.rin[4]}--></span><br>
				<span class="morti" id="dm_4"></span>
			</div>
		</div>

		<div id="torri">
			<div class="troop" style="left:-20px;">
				<img src="image/units/torri.gif" style="height:40px; width:23px;"><br>
					<span class="vivi torre" id="fv_8_1">
					<!--{if ($rep.fis.in[8].num != '')}-->
						<!--{$rep.fis.in[8].num}--> 
						<span>(<!--{$rep.fis.in[8].status}-->%)</span>
					<!--{/if}-->
				</span>
				<span class="totmorti torre" id="ft_8_1">
					<!--{if ($rep.fis.mor[8] != '')}-->
						<!--{$rep.fis.mor[8].num}--> 
						<span>(<!--{$rep.fis.mor[8].status}-->%)</span>
					<!--{/if}-->
				</span>
				<span class="rinfo torre" id="fr_8_1">
					<!--{if ($rep.fis.rin[8] != '')}-->
						<!--{$rep.fis.rin[8].num}--> 
						<span>(<!--{$rep.fis.rin[8].status}-->%)</span>
					<!--{/if}-->
				</span>
				<span class="morti torre" id="fm_8_1"></span>
			</div>
			<div class="troop" style="left:400px;">
				<img src="image/units/torri.gif" style="height:40px; width:23px;"><br>
				<span class="vivi torre" id="fv_8_2">
					<!--{if ($rep.fis.in[8].num != '')}-->
						<!--{$rep.fis.in[8].num}--> 
						<span>(<!--{$rep.fis.in[8].status}-->%)</span>
					<!--{/if}-->
				</span>
				<span class="totmorti torre" id="ft_8_2">
					<!--{if ($rep.fis.mor[8] != '')}-->
						<!--{$rep.fis.mor[8].num}--> 
						<span>(<!--{$rep.fis.mor[8].status}-->%)</span>
					<!--{/if}-->
				</span>
				<span class="rinfo torre" id="fr_8_2">
					<!--{if ($rep.fis.rin[8] != '')}-->
						<!--{$rep.fis.rin[8].num}--> 
						<span>(<!--{$rep.fis.rin[8].status}-->%)</span>
					<!--{/if}-->
				</span>
				<span class="morti torre" id="fm_8_2"></span>
			</div>
		</div>


	</div>
</div>
<br>
<style>
#repbar
{
	width:300px !important;
}
#campo
{
	letter-spacing:-1px;
}
#linkAll
{
	display:block;
	position:relative;
	background-image:url(/image/rep/link.gif);
	left:40px;
}
#box_att,#box_dif
{
	width:209px;
	height:90px;
	padding-top:12px;
	background-repeat:no-repeat;	
}
#box_att
{
	float:left;
	padding-left:10px;
	background-image:url(/image/rep/boxatt.jpg);
}
#box_dif
{
	padding-right:10px;
	float:right;
	background-image:url(/image/rep/boxdif.jpg);
	text-align:right;
}
#rep_info
{
	background-image:url(/image/rep/boxinfo.jpg);
	width:440px;
}
.annulla
{
	display:block;
	width:178px;
	height:18px;
	padding-left:20px;
	background-image:url(/image/rep/annulla.jpg);
	color:#451111 !important;
	font-weight:bold;
}
.annulla:hover {background-position:0px 18px; }
.rep_cata,.rep_info,.rep_trap,.rep_razia
{
	background-repeat:no-repeat;
	background-position:top left;
	padding-left:55px;
	min-height:33px;
}
.rep_cata { background-image:url(/image/rep/rep_cata.jpg); }
.rep_info { background-image:url(/image/rep/rep_info.jpg); }
.rep_trap { background-image:url(/image/rep/rep_trap.jpg); }
.rep_razia { background-image:url(/image/rep/rep_razia.jpg); }

#box_info
{
  background-image:url(/image/rep/info_body.jpg);
  background-repeat:repeat-y;
  background-position:left top;
}
#box_info > div
{
  background-image:url(/image/rep/info_foot.jpg);
  background-position:bottom left;
  background-repeat:no-repeat;
}
#box_info > div > div
{
  background-image:url(/image/rep/info_head.jpg);
  background-repeat:no-repeat;
  background-position:left top;
  padding-top:10px; /* Dimensione Header + Qualche px di spaziatura */
  padding-bottom:10px; /* Dimensione Footer + Quallche px di spaziatura */
  min-height:100px; /* Dimensione header + footer + qualche px di spaziatura */
  padding-left: 10px; /* Padding sx per rientrare nei bordi */
  padding-right: 10px; /* Padding dx per rientrare nei bordi */
  width: 422px; /* Dimensione Immagine - (PaddingRight+PaddingLeft+QualchePx) */
}
</style>

<div style="width:440px">
	<!--{if (!$mess.end)}-->
	&nbsp;&nbsp;&nbsp;&nbsp;  Lo scontro non &egrave; ancora terminato
		<!--{if ($mess.ritira)}-->
		&nbsp;&nbsp;&nbsp;&nbsp;  <a href="generale.php?mode=annullaAss&id=<!--{$mess.id}-->">Annulla l'assedio</a>
		<!--{/if}-->
	<!--{/if}-->
	<div id="box_att">
		<table>
			<tr>
				<td><a href="/messaggi.php?mode=send&username=<!--{$mess.att.ut.username}-->"><img src="/image/rep/mess.jpg"></a></td>
				<td><a href="/profilo.php?mode=show&idUser=<!--{$mess.att.ut.id}-->"><img src="/image/rep/player.jpg"></a></td>
				<td><a href="/profilo.php?mode=show&idUser=<!--{$mess.att.ut.id}-->"><!--{$mess.att.ut.username}--></a></td>
			</tr>
			<tr>
				<td><a href="/generale.php?mode=show&action=raida&x=<!--{$mess.att.vill.x}-->&y=<!--{$mess.att.vill.y}-->"><img src="/image/rep/attacca.jpg"></a></td>
				<td><a href="/mappa.php?x=<!--{$mess.att.vill.x}-->&y=<!--{$mess.att.vill.y}-->"><img src="/image/rep/vill.jpg"></a></td>
				<td><a href="/mappa.php?x=<!--{$mess.att.vill.x}-->&y=<!--{$mess.att.vill.y}-->"><!--{$mess.att.vill.nome}--> (<!--{$mess.att.vill.x}-->|<!--{$mess.att.vill.y}-->)</a></td>
			</tr>
				<tr>
				<!--{if ($mess.att.all.id > 0)}-->
					<td><a href="/alleanze.php?mode=detail&id=<!--{$mess.att.all.id}-->"><img src="/image/rep/ally.jpg"></a></td>
					<td colspan="2"><a href="/alleanze.php?mode=detail&id=<!--{$mess.att.all.id}-->"><!--{$mess.att.all.nome}--></a></td>
				<!--{else}-->
					<td><img src="/image/rep/ally.jpg"></td>
					<td colspan="2"><!--{$mess.att.all.nome}--></td>
				<!--{/if}-->
			</tr>
		</table>
		<!--{if ((!$mess.end) && ($mess.ritira))}-->
		<a href="generale.php?mode=annullaAss&id=<!--{$mess.id}-->" class="annulla">Abbandona l'assedio</a>
		<!--{/if}-->
	</div>		
	<div id="box_dif">
		<table>
			<tr>
				<td><a href="/profilo.php?mode=show&idUser=<!--{$mess.dif.ut.id}-->"><!--{$mess.dif.ut.username}--></a></td>
				<td><a href="/profilo.php?mode=show&idUser=<!--{$mess.dif.ut.id}-->"><img src="/image/rep/player.jpg"></a></td>
				<td><a href="/messaggi.php?mode=send&username=<!--{$mess.dif.ut.username}-->"><img src="/image/rep/mess.jpg"></a></td>
			</tr>
			<tr>
				<td><a href="/mappa.php?x=<!--{$mess.dif.vill.x}-->&y=<!--{$mess.dif.vill.y}-->">(<!--{$mess.dif.vill.x}-->|<!--{$mess.dif.vill.y}-->) <!--{$mess.dif.vill.nome}--></a></td>
				<td><a href="/mappa.php?x=<!--{$mess.dif.vill.x}-->&y=<!--{$mess.dif.vill.y}-->"><img src="/image/rep/mappa.jpg"></a></td>
				<td><a href="/generale.php?mode=show&action=raida&x=<!--{$mess.dif.vill.x}-->&y=<!--{$mess.dif.vill.y}-->"><img src="/image/rep/attacca.jpg"></a></td>
			</tr>
			<tr>
				<!--{if ($mess.dif.all.id > 0)}-->
					<td colspan="2"><a href="/alleanze.php?mode=detail&id=<!--{$mess.dif.all.id}-->"><!--{$mess.dif.all.nome}--></a></td>
					<td style="text-align: left;"><a href="/alleanze.php?mode=detail&id=<!--{$mess.dif.all.id}-->"><img src="/image/rep/ally.jpg"></a></td>
				<!--{else}-->
					<td colspan="2"><!--{$mess.dif.all.nome}--></td>
					<td style="text-align: left;"><img src="/image/rep/ally.jpg"></td>
				<!--{/if}-->
			</tr>
		</table>
	</div>
	<div style="clear:both;"></div>
	<div id="box_info">
		<div>
			<div id="rep_info">
				<!--{$rep.info}-->
			</div>
		</div>
	</div>
</div>
<!--{else}-->
<div id="precampo">
	<div id="campo">

		<div id="ranged">
			<div class="troop" style="left:0px;">
				<img src="image/units/Biga.gif"><br>
				<span class="vivi">
					<input type="text" name="attaccante[12]" value="<!--{$sim.att[12]}-->" class="numTr"><br>
					<input type="text" name="upAtt[12]" value="<!--{$sim.upAtt[12]}-->" class="upAtt">
				</span><br>
				<span class="totmorti" id="at_12"><!--{$rep.att.mor[12]}--></span>
			</div>
			<div class="troop" style="left:54px;">
				<img src="image/units/Arciere.gif"><br>
				<span class="vivi">
					<input type="text" name="attaccante[2]" value="<!--{$sim.att[2]}-->" class="numTr"><br>
					<input type="text" name="upAtt[2]" value="<!--{$sim.upAtt[2]}-->" class="upAtt">
				</span><br>
				<span class="totmorti" id="at_2"><!--{$rep.att.mor[2]}--></span>
			</div>
			<div class="troop" style="left:108px;">
				<img src="image/units/Balestriere.gif"><br>
				<span class="vivi">
					<input type="text" name="attaccante[10]" value="<!--{$sim.att[10]}-->" class="numTr"><br>
					<input type="text" name="upAtt[10]" value="<!--{$sim.upAtt[10]}-->" class="upAtt">
				</span><br>
				<span class="totmorti" id="at_10"><!--{$rep.att.mor[10]}--></span>
			</div>
			<div class="troop" style="left:162px;">
				<img src="image/units/Catapulta.gif"><br>
				<span class="vivi">
					<input type="text" name="attaccante[17]" value="<!--{$sim.att[17]}-->" class="numTr"><br>
					<input type="text" name="upAtt[17]" value="<!--{$sim.upAtt[17]}-->" class="upAtt">
				</span><br>
				<span class="totmorti" id="at_17"><!--{$rep.att.mor[17]}--></span>
			</div>
			<div class="troop" style="left:216px;">
				<img src="image/units/Fromboliere.gif"><br>
				<span class="vivi">
					<input type="text" name="attaccante[9]" value="<!--{$sim.att[9]}-->" class="numTr"><br>
					<input type="text" name="upAtt[9]" value="<!--{$sim.upAtt[9]}-->" class="upAtt">
				</span><br>

				<span class="totmorti" id="at_9"><!--{$rep.att.mor[9]}--></span>
			</div>
			<div class="troop" style="left:270px;">
				<img src="image/units/Arcierecavallo.gif"><br>
				<span class="vivi">
					<input type="text" name="attaccante[5]" value="<!--{$sim.att[5]}-->" class="numTr"><br>
					<input type="text" name="upAtt[5]" value="<!--{$sim.upAtt[5]}-->" class="upAtt">
				</span><br>
				<span class="totmorti" id="at_5"><!--{$rep.att.mor[5]}--></span>
			</div>
			<div class="troop" style="left:324px;">
				<img src="image/units/Carroguerra.gif"><br>
				<span class="vivi">
					<input type="text" name="attaccante[16]" value="<!--{$sim.att[16]}-->" class="numTr"><br>
					<input type="text" name="upAtt[16]" value="<!--{$sim.upAtt[16]}-->" class="upAtt">
				</span><br>
				<span class="totmorti" id="at_16"><!--{$rep.att.mor[16]}--></span>
			</div>
		</div>

		<div id="melee">
			<div class="troop" style="left:0px;">
				<img src="image/units/Warlord.gif"><br>
				<span class="vivi">
					<input type="text" name="attaccante[7]" value="<!--{$sim.att[7]}-->" class="numTr"><br>
					<input type="text" name="upAtt[7]" value="<!--{$sim.upAtt[7]}-->" class="upAtt">
				</span><br>
				<span class="totmorti" id="at_7"><!--{$rep.att.mor[7]}--></span>
			</div>
			<div class="troop" style="left:54px;">
				<img src="image/units/Miliziano.gif"><br>
				<span class="vivi">
					<input type="text" name="attaccante[15]" value="<!--{$sim.att[15]}-->" class="numTr"><br>
					<input type="text" name="upAtt[15]" value="<!--{$sim.upAtt[15]}-->" class="upAtt">
				</span><br>
				<span class="totmorti" id="at_15"><!--{$rep.att.mor[15]}--></span>
			</div>
			<div class="troop" style="left:108px;">
				<img src="image/units/Spadaccino.gif"><br>
				<span class="vivi">
					<input type="text" name="attaccante[1]" value="<!--{$sim.att[1]}-->" class="numTr"><br>
					<input type="text" name="upAtt[1]" value="<!--{$sim.upAtt[1]}-->" class="upAtt">
				</span><br>
				<span class="totmorti" id="at_1"><!--{$rep.att.mor[1]}--></span>
			</div>
			<div class="troop" style="left:162px;">
				<img src="image/units/Picchiere.gif"><br>
				<span class="vivi">
					<input type="text" name="attaccante[3]" value="<!--{$sim.att[3]}-->" class="numTr"><br>
					<input type="text" name="upAtt[3]" value="<!--{$sim.upAtt[3]}-->" class="upAtt">
				</span><br>
				<span class="totmorti" id="at_3"><!--{$rep.att.mor[3]}--></span>
			</div>
			<div class="troop" style="left:216px;">
				<img src="image/units/Paladino.gif"><br>
				<span class="vivi">
					<input type="text" name="attaccante[11]" value="<!--{$sim.att[11]}-->" class="numTr"><br>
					<input type="text" name="upAtt[11]" value="<!--{$sim.upAtt[11]}-->" class="upAtt">
				</span><br>
				<span class="totmorti" id="at_11"><!--{$rep.att.mor[11]}--></span>
			</div>
			<div class="troop" style="left:270px;">
				<img src="image/units/Guardiarmata.gif"><br>
				<span class="vivi">
					<input type="text" name="attaccante[8]" value="<!--{$sim.att[8]}-->" class="numTr"><br>
					<input type="text" name="upAtt[8]" value="<!--{$sim.upAtt[8]}-->" class="upAtt">
				</span><br>
				<span class="totmorti" id="at_8"><!--{$rep.att.mor[8]}--></span>
			</div>
			<div class="troop" style="left:324px;">
				<img src="image/units/Lancierecavallo.gif"><br>
				<span class="vivi">
					<input type="text" name="attaccante[6]" value="<!--{$sim.att[6]}-->" class="numTr"><br>
					<input type="text" name="upAtt[6]" value="<!--{$sim.upAtt[6]}-->" class="upAtt">
				</span><br>
				<span class="totmorti" id="at_6"><!--{$rep.att.mor[6]}--></span>
			</div>
			<div class="troop" style="left:379px;">
				<img src="image/units/Cavaliere.gif"><br>
				<span class="vivi">
					<input type="text" name="attaccante[4]" value="<!--{$sim.att[4]}-->" class="numTr"><br>
					<input type="text" name="upAtt[4]" value="<!--{$sim.upAtt[4]}-->" class="upAtt">
				</span><br>
				<span class="totmorti" id="at_4"><!--{$rep.att.mor[4]}--></span>
			</div>
		</div>







		<div id="ranged2">
			<div class="troop" style="left:0px;">
				<img src="image/units/Biga.gif"><br>
				<span class="vivi">
					<input type="text" name="difensore[12]" value="<!--{$sim.dif[12]}-->" class="numTr"><br>
					<input type="text" name="upDif[12]" value="<!--{$sim.upDif[12]}-->" class="upDif">
				</span><br>
				<span class="totmorti" id="dt_12"><!--{$rep.dif.mor[12]}--></span>
			</div>
			<div class="troop" style="left:54px;">
				<img src="image/units/Arciere.gif"><br>
				<span class="vivi">
					<input type="text" name="difensore[2]" value="<!--{$sim.dif[2]}-->" class="numTr"><br>
					<input type="text" name="upDif[2]" value="<!--{$sim.upDif[2]}-->" class="upDif">
				</span><br>
				<span class="totmorti" id="dt_2"><!--{$rep.dif.mor[2]}--></span>
			</div>
			<div class="troop" style="left:108px;">
				<img src="image/units/Balestriere.gif"><br>
				<span class="vivi">
					<input type="text" name="difensore[10]" value="<!--{$sim.dif[10]}-->" class="numTr"><br>
					<input type="text" name="upDif[10]" value="<!--{$sim.upDif[10]}-->" class="upDif">
				</span><br>
				<span class="totmorti" id="dt_10"><!--{$rep.dif.mor[10]}--></span>
			</div>
			<div class="troop" style="left:162px;">
				<img src="image/units/Catapulta.gif"><br>
				<span class="vivi">
					<input type="text" name="difensore[17]" value="<!--{$sim.dif[17]}-->" class="numTr"><br>
					<input type="text" name="upDif[17]" value="<!--{$sim.upDif[17]}-->" class="upDif">
				</span><br>
				<span class="totmorti" id="dt_17"><!--{$rep.dif.mor[17]}--></span>
			</div>
			<div class="troop" style="left:216px;">
				<img src="image/units/Fromboliere.gif"><br>
				<span class="vivi">
					<input type="text" name="difensore[9]" value="<!--{$sim.dif[9]}-->" class="numTr"><br>
					<input type="text" name="upDif[9]" value="<!--{$sim.upDif[9]}-->" class="upDif">
				</span><br>
				<span class="totmorti" id="dt_9"><!--{$rep.dif.mor[9]}--></span>
			</div>
			<div class="troop" style="left:270px;">
				<img src="image/units/Arcierecavallo.gif"><br>
				<span class="vivi">
					<input type="text" name="difensore[5]" value="<!--{$sim.dif[5]}-->" class="numTr"><br>
					<input type="text" name="upDif[5]" value="<!--{$sim.upDif[5]}-->" class="upDif">
				</span><br>
				<span class="totmorti" id="dt_5"><!--{$rep.dif.mor[5]}--></span>
			</div>
			<div class="troop" style="left:324px;">
				<img src="image/units/Carroguerra.gif"><br>
				<span class="vivi">
					<input type="text" name="difensore[16]" value="<!--{$sim.dif[16]}-->" class="numTr"><br>
					<input type="text" name="upDif[16]" value="<!--{$sim.upDif[16]}-->" class="upDif">
				</span><br>
				<span class="totmorti" id="dt_16"><!--{$rep.dif.mor[16]}--></span>
			</div>
		</div>

		<div id="melee2">
			<div class="troop" style="left:0px;">
				<img src="image/units/Warlord.gif"><br>
				<span class="vivi">
					<input type="text" name="difensore[7]" value="<!--{$sim.dif[7]}-->" class="numTr"><br>
					<input type="text" name="upDif[7]" value="<!--{$sim.upDif[7]}-->" class="upDif">
				</span><br>
				<span class="totmorti" id="dt_7"><!--{$rep.dif.mor[7]}--></span>
			</div>
			<div class="troop" style="left:54px;">
				<img src="image/units/Miliziano.gif"><br>
				<span class="vivi">
					<input type="text" name="difensore[15]" value="<!--{$sim.dif[15]}-->" class="numTr"><br>
					<input type="text" name="upDif[15]" value="<!--{$sim.upDif[15]}-->" class="upDif">
				</span><br>
				<span class="totmorti" id="dt_15"><!--{$rep.dif.mor[15]}--></span>
			</div>
			<div class="troop" style="left:108px;">
				<img src="image/units/Spadaccino.gif"><br>
				<span class="vivi">
					<input type="text" name="difensore[1]" value="<!--{$sim.dif[1]}-->" class="numTr"><br>
					<input type="text" name="upDif[1]" value="<!--{$sim.upDif[1]}-->" class="upDif">
				</span><br>
				<span class="totmorti" id="dt_1"><!--{$rep.dif.mor[1]}--></span>
			</div>
			<div class="troop" style="left:162px;">
				<img src="image/units/Picchiere.gif"><br>
				<span class="vivi">
					<input type="text" name="difensore[3]" value="<!--{$sim.dif[3]}-->" class="numTr"><br>
					<input type="text" name="upDif[3]" value="<!--{$sim.upDif[3]}-->" class="upDif">
				</span><br>
				<span class="totmorti" id="dt_3"><!--{$rep.dif.mor[3]}--></span>
			</div>
			<div class="troop" style="left:216px;">
				<img src="image/units/Paladino.gif"><br>
				<span class="vivi">
					<input type="text" name="difensore[11]" value="<!--{$sim.dif[11]}-->" class="numTr"><br>
					<input type="text" name="upDif[11]" value="<!--{$sim.upDif[11]}-->" class="upDif">
				</span><br>
				<span class="totmorti" id="dt_11"><!--{$rep.dif.mor[11]}--></span>
			</div>
			<div class="troop" style="left:270px;">
				<img src="image/units/Guardiarmata.gif"><br>
				<span class="vivi">
					<input type="text" name="difensore[8]" value="<!--{$sim.dif[8]}-->" class="numTr"><br>
					<input type="text" name="upDif[8]" value="<!--{$sim.upDif[8]}-->" class="upDif">
				</span><br>
				<span class="totmorti" id="dt_8"><!--{$rep.dif.mor[8]}--></span>
			</div>
			<div class="troop" style="left:324px;">
				<img src="image/units/Lancierecavallo.gif"><br>
				<span class="vivi">
					<input type="text" name="difensore[6]" value="<!--{$sim.dif[6]}-->" class="numTr"><br>
					<input type="text" name="upDif[6]" value="<!--{$sim.upDif[6]}-->" class="upDif">
				</span><br>
				<span class="totmorti" id="dt_6"><!--{$rep.dif.mor[6]}--></span>
			</div>
			<div class="troop" style="left:379px;">
				<img src="image/units/Cavaliere.gif"><br>
				<span class="vivi">
					<input type="text" name="difensore[4]" value="<!--{$sim.dif[4]}-->" class="numTr"><br>
					<input type="text" name="upDif[4]" value="<!--{$sim.upDif[4]}-->" class="upDif">
				</span><br>
				<span class="totmorti" id="dt_4"><!--{$rep.dif.mor[4]}--></span>
			</div>
		</div>

		<div id="torri">
			<div class="troop" style="left:-20px;">
				<img src="image/units/torri.gif" style="height:40px; width:23px;"><br>
				<span class="vivi"><input type="text" name="difese[8]" value="<!--{$sim.difese[8]}-->" size="2"></span><br>
				<span class="morti"><!--{$rep.difese.mor[8]}--><br><!--{$rep.difese.status[8]}--></span>
			</div>
		</div>
	</div>
</div>
<!--{/if}-->
