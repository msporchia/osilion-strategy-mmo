<!--{if ($cerca)}-->
<form action="troop.php" method="get">
<table>
	<tr>
		<td>Nome Villaggio</td>
		<td><input type="text" name="nome"></td>
	</tr>
	<tr>
		<td>ID Villaggio</td>
		<td><input type="text" name="idVill"></td>
	</tr>
	<tr>
		<td colspan="2"><input type="submit" name="Cerca"></td>
	</tr>
</table>
</form>
<!--{else}-->
<link href="../template/css/style.css" rel="stylesheet" type="text/css" />
<link href="../template/css/page.css" rel="stylesheet" type="text/css" />
<link href="../template/css/pos.css" rel="stylesheet" type="text/css" />
<script src="../template/js/attack.js" type="text/javascript"></script>
<div id="precampo_med">
	<div id="campo_med">

		<div id="ranged_med">
			<div class="troop" style="left:-10px;">
				<span class="caserma" onclick="setTruppe(100,'<!--{$presenti[100].quantita}-->');"><img src="/image/units/Padrefondatore.gif"><br><!--{$presenti[100].quantita}--></span><br>
				<span><input type="text" name="troop[100]" id="troop_100" size="3" class="calc"></span>
			</div>
			<div class="troop" style="left:40px;">
				<span class="caserma" onclick="setTruppe(12,'<!--{$presenti[12].quantita}-->');"><img src="/image/units/Biga.gif"><br><!--{$presenti[12].quantita}--></span><br>
				<span><input type="text" name="troop[12]" id="troop_12" size="3" class="calc"></span>
			</div>
			<div class="troop" style="left:91px;">
				<span class="caserma" onclick="setTruppe(2,'<!--{$presenti[2].quantita}-->');"><img src="/image/units/Arciere.gif"><br><!--{$presenti[2].quantita}--></span><br>
				<span><input type="text" name="troop[2]" id="troop_2" size="3" class="calc"></span>
			</div>
			<div class="troop" style="left:144px;">
				<span class="caserma" onclick="setTruppe(10,'<!--{$presenti[10].quantita}-->');"><img src="/image/units/Balestriere.gif"><br><!--{$presenti[10].quantita}--></span><br>
				<span><input type="text" name="troop[10]" id="troop_10" size="3" class="calc"></span>
			</div>
			<div class="troop" style="left:200px;">
				<span class="caserma" onclick="setTruppe(17,'<!--{$presenti[17].quantita}-->');"><img src="/image/units/Catapulta.gif"><br><!--{$presenti[17].quantita}--></span><br>
				<span><input type="text" name="troop[17]" id="troop_17" size="3" class="calc"></span>
			</div>
			<div class="troop" style="left:253px;">
				<span class="caserma" onclick="setTruppe(9,'<!--{$presenti[9].quantita}-->');"><img src="/image/units/Fromboliere.gif"><br><!--{$presenti[9].quantita}--></span><br>
				<span><input type="text" name="troop[9]" id="troop_9" size="3" class="calc"></span>
			</div>
			<div class="troop" style="left:305px;">
				<span class="caserma" onclick="setTruppe(5,'<!--{$presenti[5].quantita}-->');"><img src="/image/units/Arcierecavallo.gif"><br><!--{$presenti[5].quantita}--></span><br>
				<span><input type="text" name="troop[5]" id="troop_5" size="3" class="calc"></span>
			</div>
			<div class="troop" style="left:358px;">
				<span class="caserma" onclick="setTruppe(16,'<!--{$presenti[16].quantita}-->');"><img src="/image/units/Carroguerra.gif"><br><!--{$presenti[16].quantita}--></span><br>
				<span><input type="text" name="troop[16]" id="troop_16" size="3" class="calc"></span>
			</div>
		</div>

		<div id="melee_med">
			<div class="troop" style="left:0px;">
				<span class="caserma" onclick="setTruppe(7,'<!--{$presenti[7].quantita}-->');"><img src="/image/units/Warlord.gif"><br><!--{$presenti[7].quantita}--></span><br>
				<span><input type="text" name="troop[7]" id="troop_7" size="3" class="calc"></span>
			</div>
			<div class="troop" style="left:54px;">
				<span class="caserma" onclick="setTruppe(15,'<!--{$presenti[15].quantita}-->');"><img src="/image/units/Miliziano.gif"><br><!--{$presenti[15].quantita}--></span><br>
				<span><input type="text" name="troop[15]" id="troop_15" size="3" class="calc"></span>
			</div>
			<div class="troop" style="left:111px;">
				<span class="caserma" onclick="setTruppe(1,'<!--{$presenti[1].quantita}-->');"><img src="/image/units/Spadaccino.gif"><br><!--{$presenti[1].quantita}--></span><br>
				<span><input type="text" name="troop[1]"id="troop_1"  size="3" class="calc"></span>
			</div>
			<div class="troop" style="left:170px;">
				<span class="caserma" onclick="setTruppe(3,'<!--{$presenti[3].quantita}-->');"><img src="/image/units/Picchiere.gif"><br><!--{$presenti[3].quantita}--></span><span><br>
				<input type="text" name="troop[3]" id="troop_3" size="3" class="calc"></span>
			</div>
			<div class="troop" style="left:229px;">
				<span class="caserma" onclick="setTruppe(11,'<!--{$presenti[11].quantita}-->');"><img src="/image/units/Paladino.gif"><br><!--{$presenti[11].quantita}--></span><br>
				<span><input type="text" name="troop[11]" id="troop_11" size="3" class="calc"></span>
			</div>
			<div class="troop" style="left:290px;">
				<span class="caserma" onclick="setTruppe(8,'<!--{$presenti[8].quantita}-->');"><img src="/image/units/Guardiarmata.gif"><br><!--{$presenti[8].quantita}--></span><br>
				<span><input type="text" name="troop[8]" id="troop_8" size="3" class="calc"></span>
			</div>
			<div class="troop" style="left:347px;">
				<span class="caserma" onclick="setTruppe(6,'<!--{$presenti[6].quantita}-->');"><img src="/image/units/Lancierecavallo.gif"><br><!--{$presenti[6].quantita}--></span><br>
				<span><input type="text" name="troop[6]" id="troop_6" size="3" class="calc"></span>
			</div>
			<div class="troop" style="left:410px;">
				<span class="caserma" onclick="setTruppe(4,'<!--{$presenti[4].quantita}-->');"><img src="/image/units/Cavaliere.gif"><br><!--{$presenti[4].quantita}--></span><br>
				<span><input type="text" name="troop[4]" id="troop_4" size="3" class="calc"></span>
			</div>
		</div>

	</div>
</div>
<!--{/if}-->
