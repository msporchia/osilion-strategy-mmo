<!--{include file="header.tpl" page=1}-->
<form action="/<!--{$ser.num}-->/faq.html?idQuest=<!--{$att.id}-->" method="post">
<table>
  <tr>
    <td>Domanda Attuale</td>
  </tr>
  <tr>
    <td><input type="text" name="domanda" value="<!--{$att.domanda}-->" style="width: 400px;"></td>
  </tr>
  <tr>
    <td><textarea name="risposta"><!--{$att.risposta}--></textarea></td>
  </tr>
  <tr>
    <td><input type="submit" name="Salva" value="Salva"></td>
  </tr>
</table>
</form>
<br><br>
<form action="/<!--{$ser.num}-->/faq.html?idQuest=<!--{$att.id}-->" method="post">
<table>
  <tr>
    <td colspan="2">Domande successive</td>
  </tr>
  <!--{foreach item=dom from=$child}-->
  <tr>
    <td><input type="text" name="ordine[<!--{$dom.id}-->]" value="<!--{$dom.ordine}-->" style="width:20px;"></td>
    <td><a href="/<!--{$ser.num}-->/faq.html?idQuest=<!--{$dom.id}-->"><!--{$dom.domanda}--></a></td>
    <td><a href="/<!--{$ser.num}-->/faq.html?idQuest=<!--{$att.id}-->&delete=<!--{$dom.id}-->">Elimina</a></td>
  </tr>
  <!--{/foreach}-->
  <tr>
    <td colspan="3"><input type="submit" name="Ordina" value="Ordina"></td>
  </tr>
</table>
</form>
<br><br>
<form action="/<!--{$ser.num}-->/faq.html?idQuest=<!--{$att.id}-->" method="post">
<table>
  <tr>
    <td colspan="3">Aggiungi una domanda</td>
  </tr>
  <tr>
    <td><input type="text" name="ordine" value=""style="width:20px;"></td>
    <td colspan="2"><input type="text" name="domanda" value="" style="width: 400px;"></td>
  </tr>
  <tr>
    <td colspan="3"><input type="submit" name="Aggiungi" value="Aggiungi"></td>
  </tr>
</table>
</form>
<br><br>
<a href="/<!--{$ser.num}-->/faq.html?idQuest=<!--{$att.idPadre}-->">Su di un livello</a>
<!--{include file="footer.tpl" page=1}-->
