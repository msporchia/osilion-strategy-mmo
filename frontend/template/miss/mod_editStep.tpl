<form action="/<!--{$ser.num}-->/missioni.html?mode=editStep&id=<!--{$step.id}-->" method="post">
<table>
	<tr>
		<th colspan="2">Modifica Step <!--{$step.nome}--></th>
	</tr>
	<tr>
		<td>Nome</td>
		<td><input type="text" name="nome" value="<!--{$step.nome}-->"></td>
	</tr>
	<tr>
		<td>Numero</td>
		<td><input type="text" name="num" value="<!--{$step.num}-->"></td>
	</tr>	
	<tr>
		<td>Testo</td>
		<td><textarea name="testo"><!--{$step.testo}--></textarea></td>
	</tr>	
	<tr>
		<td>Scenario</td>
		<td>
			<!--{html_options name="bg_image" options=$bg_image selected=$step.bg_image onChange="Step.bg(this.value);"}--> Immagine di sfondo
			<br><!--{html_checkbox name="bg_self" value=$step.bg_self onClick="Step.self(this.value);"}--> Mostra te stesso
			<br><!--{html_options name="bg_pg" options=$pg_image selected=$step.bg_pg onChange="Step.pg(this.value);"}--> Pg Avversario
			<div id="step_map">
				<div id="step_self"></div>
				<div id="step_pg"></div>
			</div>
		</td>
	</tr>
	<tr>
		<td>Premio<br>
			<i>La somma delle probabilità deve essere 100</i>
		</td>
		<td>
			<table id="tab_premi">
				<tr>
					<th>P.</th>
					<th style="width:200px;">Messaggio</th>
					<td style="width:200px;">Premio</td>
					<td></td>
				</tr>
				<!--{include file="miss/ajax_premio.tpl" id="-100"}-->
			</table>
			<a onClick="Step.addPremio()">Aggiungi premio</a> 
		</td>
	</tr>
	<tr>
		<td>Possibili scelte</td>
		<td>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<input type="submit" name="Modifica" value="Modifica">
			<input type="hidden" name="idMissione" value="<!--{$step.idMissione}-->">
		</td>
	</tr>
</table>
</form>
