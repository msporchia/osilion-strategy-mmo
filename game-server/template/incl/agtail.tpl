<div style="background-image: url(/image/grafica/gtail.gif); color: white; background-repeat: no-repeat; width: 678px; height: 164px; position: absolute; top: 529px; z-index:300">
	<div style="position: absolute; left:20px; width:200px;">
		<!--{if ($inProduzione)}-->
			<div style="position: absolute; left: 0px; top: 20px; font-size: 11px;" >
				<b><!--{$costruzione.nome}--> Liv.<!--{$costruzione.livello}--></b><br>
				<a class="tt" href="village.php?mode=annullaStruttura&idVill=<!--{$villaggio.id}-->">
					<img src="image/delete.png">
					<em>Annulla la struttura in costruzione<br><i>Perderai tutte le risorse spese</i></em>
				</a>
				Termina il <b><!--{$costruzione.stru_end|date_format:"%d %H:%M:%S"}--></b>
			</div>
			<img style="position: absolute; left: 170px; top: 20px;"  src="image/buildings/t/<!--{$costruzione.immagine}-->" class="gbuild">
			<div style="position:absolute; top: 63px; left: 30px; background-image:url(/image/misc/barra_off_t.gif);" id="barra" totalTime="<!--{$costruzione.buildTime}-->" endTime="<!--{$costruzione.stru_end-$smarty.now}-->">
				<div id="avanzamento" style="background-image:url(/image/misc/barra_on_t.gif); width:<!--{$costruzione.status}-->%;"></div>
				<div id="build_status"><!--{$costruzione.status}-->%</div>
			</div>
		<!--{else}-->
			<div style="position: absolute; left: 55px; top: 30px; width:150px;" >
				<b>La tua alleanza non sta costruendo nulla</b>
			</div>
		<!--{/if}-->
	</div>

	<div style="position: absolute; left:298px; top:2px; width:80px; margin-top: 2px; color:white;">
		<!--{include file="incl/agstail.tpl" coda=$codaStrutture[0]}-->
	</div>
	<div style="position: absolute; left:394px; top:2px; width:80px; margin-top: 2px; color:white;">
		<!--{include file="incl/agstail.tpl" coda=$codaStrutture[1]}-->
	</div>
	<div style="position: absolute; left:491px; top:2px; width:80px; margin-top: 2px; color:white;">
		<!--{include file="incl/agstail.tpl" coda=$codaStrutture[2]}-->
	</div>
	<div style="position: absolute; left:586px; top:2px; width:80px; margin-top: 2px; color:white;">
		<!--{include file="incl/agstail.tpl" coda=$codaStrutture[3]}-->
	</div>

	<div style="position: absolute; left:11px; top:82px; width:80px; margin-top: 2px; color:white;">
		<!--{include file="incl/agstail.tpl" coda=$codaStrutture[4]}-->
	</div>
	<div style="position: absolute; left:107px; top:82px; width:80px; margin-top: 2px; color:white;">
		<!--{include file="incl/agstail.tpl" coda=$codaStrutture[5]}-->
	</div>
	<div style="position: absolute; left:203px; top:82px; width:80px; margin-top: 2px; color:white;">
		<!--{include file="incl/agstail.tpl" coda=$codaStrutture[6]}-->
	</div>

	<div style="position: absolute; left:298px; top:82px; width:80px; margin-top: 2px; color:white;">
		<!--{include file="incl/agstail.tpl" coda=$codaStrutture[7]}-->
	</div>
	<div style="position: absolute; left:394px; top:82px; width:80px; margin-top: 2px; color:white;">
		<!--{include file="incl/agstail.tpl" coda=$codaStrutture[8]}-->
	</div>
	<div style="position: absolute; left:491px; top:82px; width:80px; margin-top: 2px; color:white;">
		<!--{include file="incl/agstail.tpl" coda=$codaStrutture[9]}-->
	</div>
	<div style="position: absolute; left:586px; top:82px; width:80px; margin-top: 2px; color:white;">
		<!--{include file="incl/agstail.tpl" coda=$codaStrutture[10]}-->
	</div>
</table>
</div>
