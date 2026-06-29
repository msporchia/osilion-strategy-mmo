<div>
  <tit>
    <!--{$ut.username}-->
    <!--{if (!$ut.sitt.accettato)}-->
    <a href="/server_<!--{$ser.num}-->.html?mode=delSitter&id=<!--{$ut.sitt.id}-->" class="del_sit">&nbsp;</a>
    <!--{else}-->
    <a href="/server_<!--{$ser.num}-->.html?mode=delSitter&id=<!--{$ut.sitt.id}-->" class="del_sit">&nbsp;</a>
    <!--{/if}-->
  </tit>
  <table>
  <!--{if (!$ut.sitt.accettato)}-->
    <tr>
      <td>Username</td>
      <td><strong><!--{$ut.username}--></strong></td>
    </tr>
    <tr>
      <td>Alleanza</td>
      <td><strong><!--{$ut.alleanza}--></strong></td>
    </tr>
    <tr>
      <td colspan="2">
        <br><br><a href="/server_<!--{$ser.num}-->.html?mode=acceptSitter&id=<!--{$ut.sitt.id}-->"><b>Accetta di essere su sitter</b></a><br>		(puoi essere sitter di massimo tre giocatori)
        <br><br><a href="/server_<!--{$ser.num}-->.html?mode=delSitter&id=<!--{$ut.sitt.id}-->"><b>Declina la richiesta</b></a>
      </td>
    </tr>
  <!--{else}-->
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
      <td>Ultimo login player</td>
      <td>
        <!--{if ($ut.lastLogin > 0)}-->
        <strong><!--{$ut.lastLogin|data}--></strong>
        <!--{else}-->
        <strong>Mai effettuato</strong>
        <!--{/if}-->
      </td>
    </tr>
    <tr>
      <td>Data tuo ultimo login</td>
      <td>
        <!--{if ($ut.sitt.lastLogin > 0)}-->
        <strong><!--{$ut.sitt.lastLogin|data}--></strong>
        <!--{else}-->
        <strong>Mai effettuato</strong>
        <!--{/if}-->
      </td>
    </tr>
    <tr>
      <td>Tuo ultimo IP</td>
      <td>
        <!--{if ($ut.sitt.lastLogin > 0)}-->
        <strong><!--{$ut.sitt.lastIp}--></strong>
        <!--{else}-->
        <strong>Mai effettuato</strong>
        <!--{/if}-->
      </td>
    </tr>

    <tr>
      <td colspan="2">
        <br>
        <a href="/server_<!--{$ser.num}-->.html?mode=loginServ&idUser=<!--{$ut.id}-->" class="accedi">&nbsp;</a>
      </td>
    </tr>
  <!--{/if}-->
  </table>
</div>