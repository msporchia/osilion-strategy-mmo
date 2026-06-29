<!--{if ($newTicket)}-->
  Buongiorno,<br>
  E' Stato inserito un nuovo ticket:
  <a href="<!--{$smarty.const.SERVERPATH}-->/ticket.html?mode=detail&id=<!--{$msg.idTopic}-->&code=<!--{$top.code}-->">LINK</a><br><br>
  Server: <strong><!--{$top.server}--></strong> |  Tipologia: <strong><!--{$top.tipologia}--></strong> |  Titolo: <strong><!--{$top.titolo}--></strong><br><br>
  Testo del Messaggio:  <blockquote><!--{$msg.testo|nl2br}--></blockquote>  <br><br>
  Per rispondere clicca <strong><a href="<!--{$smarty.const.SERVERPATH}-->/ticket.html?mode=detail&id=<!--{$msg.idTopic}-->&code=<!--{$top.code}-->">QUI</a></strong>  <br><br>

  <strong>ATTENZIONE: NON RISPONDERE A QUESTA E-MAIL!</strong><br>
  Questa mail &egrave; generata automaticamente dal sistema per tenerti informato<br>
  Per rispondere allo staff premi sul link sopra!
<!--{/if}-->
<!--{if ($newTicket_nonLoggato)}-->
  Buongiorno,<br>
  Ti confermiamo che abbiamo ricevuto il tuo ticket: <a href="<!--{$smarty.const.SERVERPATH}-->/ticket.html?mode=detail&id=<!--{$msg.idTopic}-->&code=<!--{$top.code}-->">LINK</a><br><br>
  Server: <strong><!--{$top.server}--></strong> | Tipologia: <strong><!--{$top.tipologia}--></strong> | Titolo: <strong><!--{$top.titolo}--></strong><br><br>
  Il testo del tuo messaggio:<br>  <blockquote><!--{$msg.testo|nl2br}--></blockquote>  <br><br>
  Se vuoi aggiungere altre informazioni o visualizzare il ticket clicca <strong><a href="<!--{$smarty.const.SERVERPATH}-->/ticket.html?mode=detail&id=<!--{$msg.idTopic}-->&code=<!--{$top.code}-->">QUI</a></strong>  <br><br>
  Appena lo staff ti risponder&agrave; ti invieremo una nuova e-mail con il link per leggere la risposta!  <br><br>

  <strong>ATTENZIONE: NON RISPONDERE A QUESTA E-MAIL!</strong><br>
  Questa mail &egrave; generata automaticamente dal sistema per tenerti informato<br>
  Per rispondere allo staff premi sul link sopra!
<!--{/if}-->
<!--{if (($userNotify) || ($adminNotify))}-->
  Buongiorno,<br>  
  <!--{if ($userNotify)}-->  Un membro dello staff ha risposto al tuo ticket <strong>#<!--{$top.id}--></strong>  <a href="<!--{$smarty.const.SERVERPATH}-->/ticket.html?mode=detail&id=<!--{$top.id}-->&code=<!--{$top.code}-->">LINK</a><br>
  <!--{else}-->  Il giocatore ha risposto al ticket <strong>#<!--{$top.id}--></strong>  <a href="<!--{$smarty.const.SERVERPATH}-->/ticket.html?mode=detail&id=<!--{$top.id}-->">LINK</a><br>
  <!--{/if}-->   <br>
  Server: <strong><!--{$top.server}--></strong> | Tipologia: <strong><!--{$top.tipologia}--></strong> | Titolo: <strong><!--{$top.titolo}--></strong><br><br>  <br>
  <!--{foreach item=mess from=$msg}-->  <!--{$mess.data|data}--> |  <!--{if ($mess.admin)}--> <strong>Admin</strong> Scrive:  
  <!--{elseif ($mess.supporter)}--><strong>Supporter</strong> Scrive:  <!--{else}-->
  <strong>Utente</strong> Scrive:  <!--{/if}--><br>  <blockquote><!--{$mess.testo|nl2br}--></blockquote>  <br>  <hr>  <br>
  <!--{/foreach}-->  <br>
  <!--{if ($userNotify)}-->
    Per visualizzare il ticket clicca <a href="<!--{$smarty.const.SERVERPATH}-->/ticket.html?mode=detail&id=<!--{$top.id}-->&code=<!--{$top.code}-->">QUI</a><br>
  <!--{else}-->
    Per visualizzare il ticket clicca <a href="<!--{$smarty.const.SERVERPATH}-->/ticket.html?mode=detail&id=<!--{$top.id}-->">QUI</a><br>  <!--{/if}-->  <br><br>
  <!--{if ($userNotify)}-->
  <strong>ATTENZIONE: NON RISPONDERE A QUESTA E-MAIL!</strong><br>
  Questa mail &egrave; generata automaticamente dal sistema per tenerti informato<br>
  Per rispondere allo staff premi sul link sopra!
  <!--{/if}-->
<!--{/if}-->