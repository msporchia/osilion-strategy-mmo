<!--{include file="header.tpl" page=1}-->

<form action="/<!--{$ser.num}-->/ricerche.html?idUser=<!--{$ut.id}-->" method="post">
<table>
  <tr>
    <th colspan="2">Ricerche Account: <!--{$user.username}--></th>
  </tr>
  <!--{foreach item=ric from=$research}-->
  <tr>
    <td><!--{$ric.nome}--></td>
    <td>
      Liv. <input type="text" name="ric[<!--{$ric.id}-->][livello]" value="<!--{$ric.livello}-->" size="2">
      <input type="hidden" name="ric[<!--{$ric.id}-->][status]" value="100">
    </td>
  </tr>
  <!--{/foreach}-->
  <tr>
    <td colspan="2" style="text-align:center;"><input type="submit" name="Aggiorna" value="Aggiorna"></td>
  </tr>
</table>
</form>

<!--{include file="footer.tpl" page=1}-->
