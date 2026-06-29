<tr>
	<td><input type="text" name="premio[<!--{$id}-->][prob]" style="width:20px;"></td>
	<td><input type="text" name="premio[<!--{$id}-->][testo]"></td>
	<td>
		<select name="premio[<!--{$id}-->][tipo]" onChange="Step.setPremio(<!--{$id}-->,this.value);">
			<option value="Nulla">Nulla</option>
			<option value="Risorse">Risorse</option>
			<option value="Diamanti">Diamanti</option>
			<option value="Popolani">Popolani</option>
			<option value="Missione">Missione</option>
		</select>
	</td>
	<td id="premio_<!--{$id}-->"><!--{include file="miss/ajax_set_premio.tpl" id=$id sel=$sel}--></td>
</tr> 