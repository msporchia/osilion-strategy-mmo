<!--{include file="header.tpl"}-->

<!--{if ($info != '')}-->
<div>
	Info: <!--{$info}-->
</div>
<!--{/if}-->
<table>
	<tr>
		<th colspan="5">Bug/Feature List</th>
	</tr>
	<tr>
		<th width="50px">Priorita</th>
		<th width="150px">Titolo</th>
		<th width="200px">Testo</th>
		<th width="100px">Stato</th>
		<th width="30px">Elimina</th>
	</tr>
	<!--{foreach item=dato from=$dati}-->
	<tr>
		<td><span class="editable" nomeCampo="priorita" idRecord="<!--{$dato.id}-->"><!--{$dato.priorita}--></span></td>
		<td><span class="editable" nomeCampo="titolo" idRecord="<!--{$dato.id}-->"><!--{$dato.titolo}--></span></td>
		<td><span class="editable" nomeCampo="testo" idRecord="<!--{$dato.id}-->"><!--{$dato.testo}--></span></td>
		<td><span class="editable" nomeCampo="stato" idRecord="<!--{$dato.id}-->"><!--{$dato.stato}--></span></td>
		<td><a href="tracker.php?mode=delete&id=<!--{$dato.id}-->"><img src="/image/delete.png"></a></td>
	</tr>
	<!--{/foreach}-->
</table>
<script>
$$(".editable").each(function(td)
{
	var idRecord = $(td).readAttribute('idRecord');
	var nomeCampo = $(td).readAttribute('nomeCampo');
	var source = 'tracker.php?mode=edit&id='+idRecord+'&campo='+nomeCampo;
	new Ajax.InPlaceEditor(	td,source,{cancelButton: true,size:5});
});

</script>
<br><br><br>
<form action="tracker.php" method="post">
<table>
	<tr>
		<th colspan="2">Aggiungi Richiesta/Bug</th>
	</tr>
	<tr>
		<td>Titolo</td>
		<td><input type="text" name="titolo"></td>
	</tr>
	<tr>
		<td>Testo</td>
		<td><textarea name="testo"></textarea>
	</td>
	<tr>
		<td>Priorita</td>
		<td><input type="text" name="priorita" size="2"></td>
	</tr>
	<tr>
		<th colspan="2"><input type="submit" name="Add" value="Add"></th>
	</tr>
</table>
</form>
<!--{include file="footer.tpl"}-->
