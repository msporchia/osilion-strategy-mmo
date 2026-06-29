<!--{include file="header.tpl" page=1}-->

<!--{if ($list)}-->
<table>
  <tr>
    <th>Azioni disponibili</th>
  </tr>
  <tr>
    <td>
      <a href="/<!--{$ser.num}-->/coupon.html?mode=addCoupon">Aggiungi Coupon</a><br>
      <a href="/<!--{$ser.num}-->/coupon.html?mode=addGold">Regala Gold</a><br>
    </td>
  </tr>
</table>
<br><br><br>
<table>
  <tr>
    <th colspan="5">Lista Coupon Disponibili</th>
  </tr>
  <tr>
    <th>Nome</th>
    <th>Codice</th>
    <th>Gold</th>
    <th>Utenti</th>
    <th>Elimina</th>
  </tr>
  <!--{foreach item=val from=$coupons}-->
  <tr>
    <td><!--{$val.nome}--></td>
    <td><!--{$val.codice}--></td>
    <td><!--{$val.gold}--></td>
    <td><!--{$val.num}--></td>
    <td><a href="/<!--{$ser.num}-->/coupon.html?mode=del&id=<!--{$val.id}-->">DEL</a></td>
  </tr>
  <!--{/foreach}-->
</table>
<!--{/if}-->
<!--{if ($addCoupon)}-->
<form action="/<!--{$ser.num}-->/coupon.html?mode=addCoupon" method="post">
<table>
  <tr>
    <th colspan="2">Aggiunta Coupon Disponibili</th>
  </tr>
  <tr>
    <td>Nome</td>
    <td><input type="text" name="nome"></td>
  </tr>
  <tr>
    <td>Codice</td>
    <td><input type="text" name="codice" value="<!--{$code}-->"></td>
  </tr>
  <tr>
    <td>Gold</td>
    <td><input type="text" name="gold"></td>
  </tr>
  <tr>
    <td>Valido</td>
    <td>- per ora valgono sempre.. -</td>
  </tr>
  <tr>
    <td colspan="2" style="text-align:center;"><input type="submit" name="Aggiungi" value="Aggiungi"></td>
  </tr>
</table>
</form>
<!--{/if}-->
<!--{if ($addGold)}-->
<form action="/<!--{$ser.num}-->/coupon.html?mode=addGold" method="post">
<table>
  <tr>
    <th colspan="2">Aggiunta Gold per tutto il server</th>
  </tr>
  <tr>
    <td>Quantit&agrave;</td>
    <td><input type="text" name="num"></td>
  </tr>
  <tr>
    <td colspan="2">Testo ( Opzionale )</td>
  </tr>
  <tr>
    <td colspan="2"><textarea name="testo" style="width:250px; height:500px">per ora non funziona il testo, mandalo a mano dal server</textarea></td>
  </tr>
  <tr>
    <td colspan="2" style="text-align:center;"><input type="submit" name="Regala" value="Regala"></td>
  </tr>
</table>
</form>
<!--{/if}-->

<!--{include file="footer.tpl" page=1}-->
