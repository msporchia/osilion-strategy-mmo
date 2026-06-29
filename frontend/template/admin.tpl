<!--{include file="header.tpl" page=1}-->

<!--{if ($search)}-->
<form action="/<!--{$ser.num}-->/user.html" method="post">
<table>
  <tr>
    <th colspan="2">Inserisci l'username di un account</th>
  </tr>
  <tr>
    <td>Username</td>
    <td><input type="text" name="username"></td>
  </tr>
  <tr>
    <td colspan="2" style="text-align:center;"><input type="submit" name="Cerca" value="Cerca"></td>
  </tr>
  <!--{if ($notFound)}-->
  <tr>
    <td colspan="2">Utente <strong><!--{$ricerca}--></strong> non trovato</td>
  </tr>
  <!--{/if}-->
</table>
</form>
<!--{/if}-->
<!--{if ($detail)}-->
<form action="/<!--{$ser.num}-->/user.html" method="post">
<table>
  <tr>
    <th colspan="2">Dettagli Utente</th>
  </tr>
  <tr>
    <td>Username</td>
    <td><input type="text" name="ut[username]" value="<!--{$ut.username}-->"></td>
  </tr>
  <tr>
    <td>ID Utente</td>
    <td><!--{$ut.id}--></td>
  </tr>
  <tr>
    <td>Ultimo Login</td>
    <td><!--{$ut.lastLogin|data}--></td>
  </tr>
  <tr>
    <td>Ultimo IP</td>
    <td><!--{$ut.lastIP}--></td>
  </tr>
  <tr>
    <td>Risorse</td>
    <td><img src="http://<!--{$ser.num}-->.osilion.com/image/misc/gibli.gif"> <input type="text" name="ut[gibli]" value="<!--{$ut.gibli}-->" size="10"><br></td>
  </tr>
  <tr>
    <td>Punti</td>
    <td>
      Totale: <input type="text" name="ut[punti]" value="<!--{$ut.punti}-->" size="8"><br>
      Ricerche: <input type="text" name="ut[p_ricerche]" value="<!--{$ut.p_ricerche}-->" size="8"><br>
      Esercito: <input type="text" name="ut[p_esercito]" value="<!--{$ut.p_esercito}-->" size="8"><br>
      Vari: <input type="text" name="ut[p_vari]" value="<!--{$ut.p_vari}-->" size="8"><br>
      Attacco: <input type="text" name="ut[p_att]" value="<!--{$ut.p_att}-->" size="8"><br>
      Difesa: <input type="text" name="ut[p_dif]" value="<!--{$ut.p_dif}-->" size="8">
    </td>
  </tr>
  <tr>
    <td>Talenti</td>
    <td><input type="text" name="ut[talenti]" value="<!--{$ut.talenti}-->" size="5"></td>
  </tr>
  <tr>
    <td>Gold</td>
    <td><input type="text" name="ut[gold]" value="<!--{$ut.gold}-->" size="5"></td>
  </tr>
  <tr>
    <td>Alleanza</td>
    <td><input type="text" name="ut[idAlleanza]" value="<!--{$ut.idAlleanza}-->" size="5"></td>
  </tr>
  <tr>
    <td>Ruolo</td>
    <td><input type="text" name="ut[idRuolo]" value="<!--{$ut.idRuolo}-->" size="5"></td>
  </tr>
  <tr>
    <td>Ricerche</td>
    <td><a href="/<!--{$ser.num}-->/ricerche.html?idUser=<!--{$ut.id}-->">Modifica ricerche / Stato ricerche</a></td>
  </tr>
  <tr>
    <td colspan="2" style="text-align:center;">
      <input type="submit" name="Update" value="Aggiorna">
      <input type="hidden" name="idUtente" value="<!--{$ut.id}-->">
    </td>
  </tr>
  <tr>
    <td colspan="2"><br><a href="/<!--{$ser.num}-->/user.html">Cerca un altro utente</a></td>
  </tr>
</table>
</form>
<br><br>
<table>
  <tr>
    <th></th>
    <th><img src="http://<!--{$ser.num}-->.osilion.com/image/misc/argilla.gif"></th>
    <th><img src="http://<!--{$ser.num}-->.osilion.com/image/misc/pietra.gif"></th>
    <th><img src="http://<!--{$ser.num}-->.osilion.com/image/misc/ferro.gif"></th>
    <th><img src="http://<!--{$ser.num}-->.osilion.com/image/misc/legno.gif"></th>
  </tr>
  <!--{foreach item=vil from=$vills}-->
  <tr>
    <td><a href="/<!--{$ser.num}-->/vill.html?idVill=<!--{$vil.id}-->"><!--{$vil.nome}--></a></td>
    <td><!--{$vil.argilla/1000|round}-->k</td>
    <td><!--{$vil.pietra/1000|round}-->k</td>
    <td><!--{$vil.ferro/1000|round}-->k</td>
    <td><!--{$vil.legno/1000|round}-->k</td>
  </tr>
  <!--{/foreach}-->
</table>
<!--{/if}-->
<!--{if ($detailVill)}-->
<form action="/<!--{$ser.num}-->/vill.html?idVill=<!--{$vill.id}-->" method="post">
<table>
  <tr>
    <th colspan="2">Dettagli Villaggio</th>
  </tr>
  <tr>
    <td>Nome</td>
    <td><input type="text" name="vill[nome]" value="<!--{$vill.nome}-->"></td>
  </tr>
  <tr>
    <td>ID Utente</td>
    <td><input type="text" name="vill[idUser]" value="<!--{$vill.idUser}-->"></td>
  </tr>
  <tr>
    <td>ID Alleanza</td>
    <td><input type="text" name="vill[idAlleanza]" value="<!--{$vill.idAlleanza}-->"></td>
  </tr>
  <tr>
    <td>Tipo</td>
    <td><input type="text" name="vill[tipo]" value="<!--{$vill.tipo}-->"><br>
    (F=Fond.,O=Conq.,C=Colonia)</td>
  </tr>
  <tr>
    <td>Originale</td>
    <td><input type="text" name="vill[tipoFond]" value="<!--{$vill.tipoFond}-->"></td>
  </tr>
  <tr>
    <td>ID Fondatore</td>
    <td><input type="text" name="vill[idFondatore]" value="<!--{$vill.idFondatore}-->"></td>
  </tr>
  <tr>
    <td>Spie</td>
    <td><input type="text" name="vill[spie]" value="<!--{$vill.spie}-->"></td>
  </tr>
  <tr>
    <td>Edifici</td>
    <td><a href="/<!--{$ser.num}-->/edifici.html?idVill=<!--{$vill.id}-->">Modifica edifici / Stato edifici</a></td>
  </tr>
  <tr>
    <td colspan="2" style="text-align:center;">
      <input type="submit" name="Update" value="Aggiorna">
    </td>
  </tr>
</table>
</form>
<br><br>
<form action="/<!--{$ser.num}-->/vill.html?idVill=<!--{$vill.id}-->" method="post">
<table>
  <tr>
    <th colspan="3">Risorse</th>
  </tr>
  <tr>
    <td><img src="http://<!--{$ser.num}-->.osilion.com/image/misc/omino.gif"></td>
    <td><input type="text" name="ris[popolazione]" value="" size="10"></td>
    <td><!--{$vill.popolazione|prettyNumber}--></td>
  </tr>
  <tr>
    <td><img src="http://<!--{$ser.num}-->.osilion.com/image/misc/argilla.gif"></td>
    <td><input type="text" name="ris[argilla]" value="" size="10"></td>
    <td><!--{$vill.argilla|prettyNumber}--></td>
  </tr>
  <tr>
    <td><img src="http://<!--{$ser.num}-->.osilion.com/image/misc/pietra.gif"></td>
    <td><input type="text" name="ris[pietra]" value="" size="10"></td>
    <td><!--{$vill.pietra|prettyNumber}--></td>
  </tr>
  <tr>
    <td><img src="http://<!--{$ser.num}-->.osilion.com/image/misc/ferro.gif"></td>
    <td><input type="text" name="ris[ferro]" value="" size="10"></td>
    <td><!--{$vill.ferro|prettyNumber}--></td>
  </tr>
  <tr>
    <td><img src="http://<!--{$ser.num}-->.osilion.com/image/misc/legno.gif"></td>
    <td><input type="text" name="ris[legno]" value="" size="10"></td>
    <td><!--{$vill.legno|prettyNumber}--></td>
  </tr>
  <tr>
    <td colspan="3" style="text-align:center;">
      <input type="submit" name="Aggiungi" value="Aggiungi">
    </td>
  </tr>
</table>
</form>
<br><br>
<form action="/<!--{$ser.num}-->/vill.html?idVill=<!--{$vill.id}-->" method="post">
<table>
  <tr>
    <th colspan="4">Truppe</th>
  </tr>
  <!--{html_table_custom loop=$truppe cols=2 name=truppa}-->
  <td width="10%" valign="top"><img src="http://<!--{$ser.num}-->.osilion.com/image/units/<!--{$truppa.immagine}-->" heigth="30" width="30"></td>
  <td><input type="text" size="4" name="truppa[<!--{$truppa.id}-->]" value="<!--{$truppa.num}-->"></td>
  <!--{/html_table_custom}-->
  <tr>
    <td colspan="4" style="text-align:center;">
      <input type="submit" name="Applica" value="Applica">
    </td>
  </tr>
</table>
</form>
<!--{/if}-->
<!--{if ($cron)}-->
  cron
<!--{/if}-->
<!--{if ($logs)}-->
  logs
<!--{/if}-->

<!--{include file="footer.tpl" page=1}-->
