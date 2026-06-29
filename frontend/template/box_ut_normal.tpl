<div>
  <tit><!--{$ut.username}--></tit>
  <table>
    <tr>
      <td>Username</td>
      <td><strong><!--{$ut.username}--></strong></td>
    </tr>
    <tr>
      <td>Villaggi</td>
      <td><strong><!--{$ut.numVillaggi}--></strong></td>
    </tr>
    <tr>
      <td>Alleanza</td>
      <td><strong><!--{$ut.alleanza}--></strong></td>
    </tr>
    <tr>
      <td>Data Ultimo Login</td>
      <td>
        <!--{if ($ut.lastLogin > 0)}-->
        <strong><!--{$ut.lastLogin|data}--></strong>
        <!--{else}-->
        <strong>Mai effettuato</strong>
        <!--{/if}-->
      </td>
    </tr>
    <tr>
      <td>IP Ultimo Login</td>
      <td><strong><!--{$ut.lastIp}--></strong></td>
    </tr>
    <tr>
      <td colspan="2">
        <br>
        <a href="/server_<!--{$ser.num}-->.html?mode=loginServ&idUser=<!--{$ut.id}-->" class="accedi">&nbsp;</a>
      </td>
    </tr>
  </table>
</div>

<div>
  <tit>I Sitter di <!--{$ut.username}--></tit>
  <form action="/server_<!--{$ser.num}-->.html?mode=addSitter&idUser=<!--{$ut.id}-->" method="post">
  <table>
    <!--{foreach item=sitt from=$ut.sitter}-->
    <tr style="border-top:1px dotted #c6c6b9;">
      <td>Username</td>
      <td><strong><!--{$sitt.username}--></strong> </td>
      <td rowspan="2"><a href="/server_<!--{$ser.num}-->.html?mode=delSitter&id=<!--{$sitt.id}-->" class="del_sit2"></a></td>
    </tr>
    <tr style="border-bottom:1px dotted #c6c6b9;">
      <td>Ultimo Login</td>
      <td><strong> <!--{if (!$sitt.accettato)}-->
              Richiesta inoltrata.
            <!--{else}-->
              <!--{if ($sitt.lastLogin > 0)}-->
              <!--{$sitt.lastLogin|data}-->
              <!--{else}-->
              Sitter Accettato.
              <!--{/if}-->
            <!--{/if}--></strong>
      </td>
    </tr>
    <tr>
      <td colspan="2">&nbsp;</td>
    </tr>
  <!--{/foreach}-->
  <!--{if (!$ut.maxSitter)}-->
    <tr style="border-top:1px dotted #c6c6b9;">
      <td colspan="2">Aggiungi un Nuovo Sitter</td>
      <td rowspan="2"><input type="submit" name="aggiungi" value="" class="add_sit"></td>
    </tr>
    <tr style="border-bottom:1px dotted #c6c6b9;">
      <td>Username</td>
      <td><input type="text" name="username" style="width:150px;"></td>
    </tr>
  <!--{/if}-->
  </table>
  </form>
</div>

