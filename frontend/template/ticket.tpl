<!--{include file="header.tpl" page=1}-->	

<!--{if ($add)}-->
  <div class="pagina">
    <div>&nbsp;</div>
    <div>
      <form action="ticket.html?mode=ins" method="post">
        <tit>Richiedi Assistenza</tit>
        <cont>
          <!--{if (!$logged)}-->
          <input type="text" name="email" value="<!--{$dati.email}-->"> <strong>Inserisci la tua e-mail</strong><br>		  (La mail deve essere corretta altrimenti non avremo modo di risponderti!)		  <br><br>
          <!--{/if}-->
          <select name="idTipologia">
          <!--{html_options options=$arg selected=$dati.idTipologia}-->
          </select> <strong>Seleziona l'argomento</strong><br>
          <select name="server">
          <!--{html_options options=$serv selected=$dati.server}-->
          </select> <strong>Seleziona il server</strong><br>
          <br>
          <input type="text" name="titolo" value="<!--{$dati.titolo}-->"> <strong>La tua domanda</strong><br><br>		  Al fine di permetterci di aiutarti al meglio, descrivi qui sotto le tue esigenze o i tuoi problemi dandoci pi&ugrave; informazioni possibili.<br>
          <textarea name="testo"><!--{$dati.testo}--></textarea>
        </cont>
        <send><input type="submit" name="Invia" value="" class="invia"></send>
      </form>
    </div>
    <div>&nbsp;</div>
  </div>
  
  <!--{if ($logged)}-->
  <div class="pagina">
    <div>&nbsp;</div>
    <div>
      <tit>I tuoi Ticket</tit>
      <br><br>
      <cont>
        <!--{if (sizeof($ticket) > 0)}-->
        <table class="lista">
          <tr>
            <th></th>
            <th>Risposte</th>
            <th>Data</th>
            <th>Server</th>
            <th>Titolo</th>
          </tr>
          <!--{foreach item=tick from=$ticket}-->
          <tr>
            <td>
              
              <!--{if ($tick.adminRead == 0)}--><a href="/ticket.html?mode=detail&id=<!--{$tick.id}-->" title="In attesa di risposta da un admin"><img src="/image/img_wait.gif"></a>
              <!--{elseif ($tick.userRead == 0)}--><a href="/ticket.html?mode=detail&id=<!--{$tick.id}-->" title="&egrave; presente un nuovo messaggio"><img src="/image/img_toRead.gif" ></a>
              <!--{else}--><a href="/ticket.html?mode=detail&id=<!--{$tick.id}-->" title="Hai gi&agrave; letto questo messaggio"><img src="/image/img_read.gif"></a>
              <!--{/if}-->
              
            </td>
            <td><a href="/ticket.html?mode=detail&id=<!--{$tick.id}-->"><!--{$tick.num}--></a></td>
            <td><a href="/ticket.html?mode=detail&id=<!--{$tick.id}-->"><!--{$tick.data|data}--></a></td>
            <td><a href="/ticket.html?mode=detail&id=<!--{$tick.id}-->"><!--{$tick.server}--></a></td>
            <td><a href="/ticket.html?mode=detail&id=<!--{$tick.id}-->"><!--{$tick.titolo}--></a></td>
          </tr>
          <!--{/foreach}-->
        </table>
		<br><br><br>
		<strong>Legenda:</strong><br><br>
		<a href="/ticket.html?mode=detail&id=<!--{$tick.id}-->"  title="In attesa di risposta da un admin"><img src="/image/img_wait.gif"></a> In attesa di risposta da un admin<br>
        <a href="/ticket.html?mode=detail&id=<!--{$tick.id}-->"  title="Hai gi&agrave; letto questo messaggio"><img src="/image/img_read.gif"></a> Hai gi&agrave; letto questo messaggio<br>
        <a href="/ticket.html?mode=detail&id=<!--{$tick.id}-->" title="&Egrave; presente un nuovo messaggio"><img src="/image/img_toRead.gif" ></a> &Egrave; presente un nuovo messaggio<br>
        <!--{else}-->
        Attualmente non ci sono tuoi ticket.
        <!--{/if}-->
      </cont>
    </div>
    <div>&nbsp;</div>
  </div>
  <!--{/if}-->
  
<!--{/if}-->

<!--{if ($detail)}-->
  <div class="pagina">
    <div>&nbsp;</div>
    <div>
      <form action="ticket.html?mode=reply" method="post">
        <tit>Dettagli Ticket #<!--{$tick.id}--></tit>
        <cont>
          <table>
            <tr>
              <td>Tipologia: <strong><!--{$tick.tipologia}--></strong></td>
              <td>Server: <strong><!--{$tick.server}--></strong></td>
            </tr>
            <tr>
              <td>Titolo: <strong><!--{$tick.titolo}--></strong></td>
              <td><!--{if ($tick.idPlayer)}-->ID Utente: #<!--{$tick.idPlayer}--><!--{/if}--></td>
            </tr>
          </table>
          <br>
          <strong><a href="/ticket.html?mode=detail&id=<!--{$tick.id}-->&code=<!--{$tick.code}-->">Link al Ticket</a></strong><br>
          <br>
          <br>
          <table class="lista">
          <!--{foreach item=mess from=$msg}-->
          <tr>
            <td>
              <!--{$mess.data|data}--> |
              <!--{if ($mess.admin)}--> <strong>Admin</strong> Scrive:
              <!--{elseif ($mess.supporter)}--> <strong>Supporter</strong> Scrive:
              <!--{else}--> <strong>Utente</strong> Scrive:
              <!--{/if}--><br><br>
              <blockquote><!--{$mess.testo|nl2br}--></blockquote>
            </td>
          </tr>
          <!--{/foreach}-->
          </table>
          <br><br>
          <!--{if ($lock)}--><br><br><span style="color:red; font-weight:bold;">ATTENZIONE!! UN ADMIN STA GIA' GUARDANDO QUESTO TOPIC!!!!</span><br><br><!--{/if}-->
          <!--{if ($myLock)}--><br><br>Stai bloccando questo ticket.<br>
		  Se vuoi che siano altri a rispondere devi sbloccarlo qui: <a href="/ticket.html?mode=unlock&id=<!--{$tick.id}-->"><strong>SBLOCCA</strong></a><br><br><!--{/if}-->
		  <!--{if ($close)}-->Se pensi che il problema sia risolto e che non ci sia bisogno di rispondere all'utente
          <br><a href="/ticket.html?mode=close&id=<!--{$tick.id}-->"><strong>Chiudi senza rispondere e nascondi il ticket</strong></a><br><br>
		  Oppure torna alla <a href="/ticket.html"><strong>Lista ticket aperti</strong></a><br><br><!--{/if}-->
          <textarea name="testo" name="testo"></textarea>
          <br>
          <input type="hidden" name="id" value="<!--{$tick.id}-->">
          <input type="hidden" name="code" value="<!--{$tick.code}-->">
        </cont>
        <send><input type="submit" name="Invia" value="" class="invia"></send>
      </form>
    </div>
    <div>&nbsp;</div>
  </div>
<!--{/if}-->

<!--{if ($list)}-->
  <div class="pagina">
    <div>&nbsp;</div>  
    <div>
      <tit>Lista Ticket Admin</tit>
      <cont>
        <br>
        <a href="/ticket.html?mode=add">Vai alla pagina 'Aggiungi un Ticket'</a>
        <br><br>
        <table class="lista">
          <tr>
            <th>Server</th>
            <th>Tipologia</th>
            <th>Titolo</th>
            <th>Nr.Msg</th>
            <th>Lock</th>
          </tr>
          <!--{foreach item=tick from=$ticket}-->
          <tr>
            <td><!--{$tick.server}--></td>
            <td><!--{$tick.tipologia}--></td>
            <td><a href="/ticket.html?mode=detail&id=<!--{$tick.id}-->"><!--{$tick.titolo}--></a></td>
            <td><!--{$tick.num}--></td>
            <td><!--{if (($tick.lock_idPlayer != $user.id) && ($tick.lock_idPlayer > 0))}-->Bloccato<!--{/if}-->        </td>
          </tr>
          <!--{/foreach}-->
        </table>
      </cont>
    </div>
    <div>&nbsp;</div>
  </div>
<!--{/if}-->

<!--{include file="footer.tpl" page=1}-->
