<!--{include file="header.tpl"}-->
<!--{* Parte centrale dinamica *}-->

<table>
		<tr>
			<th colspan="3">Dettagli Truppe</th>
		</tr>
		<!--{foreach name=truppe item=truppa from=$dati}-->
		<tr>
			<td width="10%" valign="top" rowspan="18"><img src="image/units/<!--{$truppa.immagine}-->"></td>
			<td>Nome</td>
			<td><b><!--{$truppa.nome}--></b></td>
		</tr>
		<tr>
			<td><img src="image/misc/argilla.gif"></td>
			<td><b><!--{$truppa.costo.argilla}--></b></td>
		</tr>
		<tr>
			<td><img src="image/misc/pietra.gif"></td>
			<td><b><!--{$truppa.costo.pietra}--></b></td>
		</tr>
		<tr>
			<td><img src="image/misc/ferro.gif"></td>
			<td><b><!--{$truppa.costo.ferro}--></b></td>
		</tr>
		<tr>
			<td><img src="image/misc/legno.gif"></td>
			<td><b><!--{$truppa.costo.legno}--></b></td>
		</tr>
		<tr>
			<td><img src="image/misc/gibli.gif"></td>
			<td><b><!--{$truppa.costo.gibli}--></b></td>
		</tr>
		<tr>
			<td>Tempo Addestramento</td>
			<td><b><!--{$truppa.tempo|prettyTime}--></b></td>
		</tr>
		<tr>
			<td>Massimo Addestrabile</td>
			<td><b><!--{$truppa.addestrabili}--></b></td>
		</tr>
		<tr>
			<td>Capienza</td>
			<td><b><!--{$truppa.capienza}--></b></td>
		</tr>
		<tr>
			<td>Velocita</td>
			<td><b><!--{$truppa.speed}--></b></td>
		</tr>
		<tr>
			<td>Valore Armatura</td>
			<td><b><!--{$truppa.difesa.valore}--></b></td>
		</tr>
		<tr>
			<td>Tipo Armatura</td>
			<td><b><!--{$truppa.difesa.tipo}--></b></td>
		</tr>
		<tr>
			<td>Attacco vs Leggera</td>
			<td><b><!--{$truppa.attacco.leggera}--></b></td>
		</tr>
		<tr>
			<td>Attacco vs Pesante</td>
			<td><b><!--{$truppa.attacco.pesante}--></b></td>
		</tr>
		<tr>
			<td>Attacco vs Maglie</td>
			<td><b><!--{$truppa.attacco.maglie}--></b></td>
		</tr>
		<tr>
			<td>Attacco vs Piastre</td>
			<td><b><!--{$truppa.attacco.piastre}--></b></td>
		</tr>
		<tr>
			<td>Attacco vs Magica</td>
			<td><b><!--{$truppa.attacco.magica}--></b></td>
		</tr>
		<tr>
			<td>Attacco vs Edifici</td>
			<td><b><!--{$truppa.attacco.edifici}--></b></td>
		</tr>
		<tr>
			<td colspan="3">&nbsp;</td>
		</tr>
		<!--{/foreach}-->
</table>

<!--{include file="footer.tpl"}-->