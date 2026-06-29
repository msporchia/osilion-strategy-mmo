<!--{include file="header.tpl" page=1}-->

<form action="/<!--{$ser.num}-->/edifici.html?idVill=<!--{$vill.id}-->" method="post">
<table>
  <tr>
    <th colspan="2">Edifici Villaggio: <!--{$vill.nome}--> (<!--{$vill.x}-->|<!--{$vill.y}-->)</th>
  </tr>
  <!--{foreach item=str from=$stru}-->
  <tr>
    <td><!--{$str.nome}--></td>
    <td>Liv. <input type="text" name="stru[<!--{$str.id}-->][livello]" value="<!--{$str.livello}-->" size="3"> Status <input type="text" name="stru[<!--{$str.id}-->][status]" value="<!--{$str.status}-->" size="3">%</td>
  </tr>
  <!--{/foreach}-->
  <tr>
    <td colspan="2" style="text-align:center;"><input type="submit" name="Aggiorna" value="Aggiorna"></td>
  </tr>
</table>
</form>

<!--{include file="footer.tpl" page=1}-->
