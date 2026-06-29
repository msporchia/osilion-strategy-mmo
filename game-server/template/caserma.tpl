<!--{include file="header.tpl"}-->
<!--{* Parte centrale dinamica *}-->

<script src="/template/js/caserma.js?v=0.1a" language="javascript" type="text/javascript"></script>
<script>
var truppe = [];
<!--{foreach from=$truppe item=truppa}-->
truppe[<!--{$truppa.id}-->] = {argilla:'<!--{$truppa.costo.argilla}-->',pietra:'<!--{$truppa.costo.pietra}-->',ferro:'<!--{$truppa.costo.ferro}-->',legno:'<!--{$truppa.costo.legno}-->',gibli:'<!--{$truppa.costo.gibli}-->',maxAdd:'<!--{$truppa.addestrabile}-->'};
<!--{/foreach}-->
actualMode = 'caserma';
</script>
<!--{if ($info != '')}-->
<span class="alert"><!--{$info}--></span>
<br><br>
<!--{/if}-->
<center>
<table class="table" style="width:95%">
	<tr>
		<th class="title" colspan="2">Truppe Presenti</th>
	<tr>
		<td colspan="2">
			<div id="precampo_med" style="margin-top: -25px;">
				<div id="campo_med">
					<div id="ranged_med">
						<div class="troop" style="left:-10px;">
							<img src="image/units/Padrefondatore.gif"><br>
							<span class="vivi" id="tru_100"><!--{$presenti[100].quantita}--></span>
						</div>
						<div class="troop" style="left:40px;">
							<img src="image/units/Biga.gif"><br>
							<span class="vivi" id="tru_12"><!--{$presenti[12].quantita}--></span>
						</div>
						<div class="troop" style="left:91px;">
							<img src="image/units/Arciere.gif"><br>
							<span class="vivi" id="tru_2"><!--{$presenti[2].quantita}--></span>
						</div>
						<div class="troop" style="left:144px;">
							<img src="image/units/Balestriere.gif"><br>
							<span class="vivi" id="tru_10"><!--{$presenti[10].quantita}--></span>
						</div>
						<div class="troop" style="left:200px;">
							<img src="image/units/Catapulta.gif"><br>
							<span class="vivi" id="tru_17"><!--{$presenti[17].quantita}--></span>
						</div>
						<div class="troop" style="left:253px;">
							<img src="image/units/Fromboliere.gif"><br>
							<span class="vivi" id="tru_9"><!--{$presenti[9].quantita}--></span>
						</div>
						<div class="troop" style="left:305px;">
							<img src="image/units/Arcierecavallo.gif"><br>
							<span class="vivi" id="tru_5"><!--{$presenti[5].quantita}--></span>
						</div>
						<div class="troop" style="left:358px;">
							<img src="image/units/Carroguerra.gif"><br>
							<span class="vivi" id="tru_16"><!--{$presenti[16].quantita}--></span>
						</div>
					</div>

					<div id="melee_med">
						<div class="troop" style="left:0px;">
							<img src="image/units/Warlord.gif"><br>
							<span class="vivi" id="tru_7"><!--{$presenti[7].quantita}--></span>
						</div>
						<div class="troop" style="left:54px;">
							<img src="image/units/Miliziano.gif"><br>
							<span class="vivi" id="tru_15"><!--{$presenti[15].quantita}--></span>
						</div>
						<div class="troop" style="left:111px;">
							<img src="image/units/Spadaccino.gif"><br>
							<span class="vivi" id="tru_1"><!--{$presenti[1].quantita}--></span>
						</div>
						<div class="troop" style="left:170px;">
							<img src="image/units/Picchiere.gif"><br>
							<span class="vivi" id="tru_3"><!--{$presenti[3].quantita}--></span>
						</div>
						<div class="troop" style="left:229px;">
							<img src="image/units/Paladino.gif"><br>
							<span class="vivi" id="tru_11"><!--{$presenti[11].quantita}--></span>
						</div>
						<div class="troop" style="left:290px;">
							<img src="image/units/Guardiarmata.gif"><br>
							<span class="vivi" id="tru_8"><!--{$presenti[8].quantita}--></span>
						</div>
						<div class="troop" style="left:347px;">
							<img src="image/units/Lancierecavallo.gif"><br>
							<span class="vivi" id="tru_6"><!--{$presenti[6].quantita}--></span>
						</div>
						<div class="troop" style="left:410px;">
							<img src="image/units/Cavaliere.gif"><br>
							<span class="vivi" id="tru_4"><!--{$presenti[4].quantita}--></span>
						</div>
					</div>
				</div>
			</div>
		</td>
	</tr>
	<tr>
		<th class="title">Addestra Truppe</th>
		<th class="title" width="135">Addestratori</th>
	</tr>
	<form name="addestra" action="caserma.php" method="post">
	<tr>
		<td>
			<table class="lista nover">
				<!--{html_table_custom loop=$truppe cols=2 name=truppa}-->
				<td width="10%" valign="top"><img src="image/units/<!--{$truppa.immagine}-->" heigth="60" width="60"></td>
				<td >
					<a class="tt">
						<span style="font-size:15px; font-weight:bold; color:#826040;"><!--{$truppa.nome}--></span>
						<em>
							<div style="width:200px;">
							<img src="image/misc/omino.gif"> <b>1</b><br>
							<img src="image/misc/argilla.gif"> <b><!--{$truppa.costo.argilla}--></b><br>
							<img src="image/misc/pietra.gif"> <b><!--{$truppa.costo.pietra}--></b><br>
							<img src="image/misc/ferro.gif"> <b><!--{$truppa.costo.ferro}--></b><br>
							<img src="image/misc/legno.gif"> <b><!--{$truppa.costo.legno}--></b><br>
							<img src="image/misc/time.gif"> <b><!--{$truppa.tempo|prettyTime}--></b>
							</div>
						</em>
					</a>
					<br>
					<!--{if (($truppa.requisiti == '') || ($user.incoda_add))}-->
					<input type="button" name="Addestra" value="Addestra" onClick="addestraTruppe(<!--{$truppa.id}-->);">
					<input type="text" size="4" name="truppa[<!--{$truppa.id}-->]" id="truppa_<!--{$truppa.id}-->"> <a onClick="truppeMax(<!--{$truppa.id}-->,'ris');">Max</a> <a onClick="truppeMax(<!--{$truppa.id}-->,'max');"><!--{$truppa.addestrabile}--></a><br>
					<!--{/if}-->
					<!--{if ($truppa.requisiti != '')}-->
					<i>Requisiti Mancanti:</i><br><span style="color:#b96e6e;"><!--{$truppa.requisiti}--></span>
					<!--{/if}-->
				</td>
				<!--{/html_table_custom}-->
			</table>
		</td>
		<td>
			<div id="caserma">
				<!--{include file="incl/caserma.tpl"}-->
			</div>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			&nbsp;<br><br><br>
			Per addestrare il tuo esercito hai bisogno di addestratori,
			il numero di addestratori dipende dal livello della caserma;
			mentre il numero delle truppe addestrabili da ogni addestratore dipende dalla ricerca Accademia Militare.<br>
			Per ogni unit&agrave; addestrata perderai un popolano che lavora nelle miniere,
			quindi fai attenzione a non addestrare troppe unit&agrave; o le tue miniere non produrranno pi&ugrave; risorse.
		</td>
	</tr>
	</form>

</table>
</center>
<!--{include file="footer.tpl"}-->
