<form action="/<!--{$ser.num}-->/missioni.html?mode=edit&id=<!--{$missAtt.id}-->" method="post">
<table>
	<tr>
		<th colspan="2">Modifica Missione <!--{$missAtt.nome}--></th>
	</tr>
	<tr>
		<td>Nome</td>
		<td><input type="text" name="nome" value="<!--{$missAtt.nome}-->"></td>
	</tr>
	<tr>
		<td>Punti</td>
		<td><input type="text" name="punti" value="<!--{$missAtt.punti}-->"></td> 
	</tr>
	<tr>
		<td>Testo</td>
		<td>
			<textarea name="testo"><!--{$missAtt.testo}--></textarea>
		</td>
	</tr>
	<tr>
		<td>Parametri</td>
		<td>
			<!--{html_checkbox name="toUnlock" value=$missAtt.toUnlock}--> Da Sbloccare<br>
			<!--{html_checkbox name="hidden" value=$missAtt.hidden}--> In lavorazione<br>
		</td>
	</tr>
	<tr>
		<td>Coordinate (in px)</td> 
		<td>
			<input type="text" name="x" id="miss_x" style="width:25px" value="<!--{$missAtt.x}-->">
			|<input type="text" name="y" id="miss_y" style="width:25px" value="<!--{$missAtt.y}-->">
		</td>
	</tr>
	<tr>
		<td>Path</td>
		<td>
			<!--{foreach item=path from=$paths}-->
			<a href="/<!--{$ser.num}-->/missioni.html?mode=editPath&id=<!--{$path.id}-->&idMissione=<!--{$missAtt.id}-->">Modifica Path per <!--{$path.miss}--></a>
				 - <a href="/<!--{$ser.num}-->/missioni.html?mode=deletePath&id=<!--{$path.id}-->&idMissione=<!--{$missAtt.id}-->">Elimina</a><br>
			<!--{/foreach}-->
			<a href="/<!--{$ser.num}-->/missioni.html?mode=addPath&idMissione=<!--{$missAtt.id}-->">Crea Path</a>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<input type="submit" name="Modifica" value="Modifica">
		</td>
	</tr>
	<tr>
		<td colspan="2"><a href="/<!--{$ser.num}-->/missioni.html?mode=editMap&id=<!--{$map.id}-->">Torna alla mappa</a></td>
	</tr>
</table>
</form>	
<div id="miss_map" style="background-image:url(http://<!--{$ser.num}-->.osilion.com/missioni/map/<!--{$map.immagine}-->)">
	<!--{foreach item=miss from=$missioni}-->
		<!--{if ($miss.id == $missAtt.id)}-->
			<a class="mpoint psel" id="p_sel"
			style="left:<!--{$miss.x}-->px; top:<!--{$miss.y}-->px;" 
			idMiss="<!--{$miss.id}-->"
			href="missione.php?mode=edit&id=<!--{$miss.id}-->"></a> 
		<!--{else}-->
			<a class="mpoint <!--{$miss.color}-->" 
			style="left:<!--{$miss.x}-->px; top:<!--{$miss.y}-->px;" 
			idMiss="<!--{$miss.id}-->"
			href="missione.php?mode=edit&id=<!--{$miss.id}-->"></a>
		<!--{/if}-->
	<!--{/foreach}-->
	<div class="base_pos" style="left:<!--{$map.x}-->px; top:<!--{$map.y}-->px;" ></div>
</div>

<form action="/<!--{$ser.num}-->/missioni.html?mode=addStep" method="post">
<table>
	<tr>
		<th colspan="2">Gestione Step</th>
	</tr>
	<tr>
		<td colspan="2">Seleziona la step su cui lavorare</td>
	</tr>
	<!--{foreach item=step from=$steps}-->
	<tr>
		<td colspan="2">
			<a href="/<!--{$ser.num}-->/missioni.html?mode=editStep&id=<!--{$step.id}-->">Step <!--{$step.num}--> - <strong><!--{$step.nome}--></strong></a>
			 - <a href="/<!--{$ser.num}-->/missioni.html?mode=deleteStep&id=<!--{$step.id}-->&idMissione=<!--{$missAtt.id}-->">Elimina</a>
		</td>
	</tr>
	<!--{/foreach}-->
	<tr>
		<td colspan="2"><p></p></td>
	</tr>
	<tr>
		<th colspan="2">Aggiungi un nuovo step</th>
	</tr> 
	<tr>
		<td>Nome</td>
		<td><input type="text" name="nome" value="<!--{$stepAtt.nome}-->"></td>
	</tr>
	<tr>
		<td>Numero</td>
		<td><input type="text" name="num" value="<!--{$stepAtt.num}-->"></td>
	</tr>	
	<tr>
		<td>Testo</td>
		<td><textarea name="testo"><!--{$stepAtt.testo}--></textarea></td>
	</tr>	
	<tr>
		<td>Scenario</td>
		<td>
			<!--{html_options name="bg_image" options=$bg_image selected=$stepAtt.bg_image onChange="Step.bg(this.value);"}--> Immagine di sfondo
			<br><!--{html_checkbox name="bg_self" value=$stepAtt.bg_self onClick="Step.self(this.value);"}--> Mostra te stesso
			<br><!--{html_options name="bg_pg" options=$pg_image selected=$stepAtt.bg_pg onChange="Step.pg(this.value);"}--> Pg Avversario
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
			<input type="submit" name="Aggiungi" value="Aggiungi">
			<input type="hidden" name="idMissione" value="<!--{$missAtt.id}-->">
		</td>
	</tr>
</table>
</form>
