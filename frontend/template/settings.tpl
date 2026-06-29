<!--{include file="header.tpl" page=1}-->
<!--{if ($user.validato == 0)}-->
<div class="pagina">
  <div>&nbsp;</div>
  <div>
    <form action="opzioni.html?mode=validate" method="post">
    <tit>Convalida la tua E-Mail</tit>
    <cont>
      Finch&egrave; non convaliderai la tua e-mail non potrai inviare messaggi agli altri utenti!<br>
      Inoltre in caso di smarrimento della password non potrai a recuperarla e il tuo account andr&agrave; perduto.<br>
      <br>
      Se non hai ancora ricevuto l'e-mail puoi richiederla ora tramite il seguente link: <a href="settings.html?mode=rimanda"><strong>Rimanda il Codice</strong></a><br>
      <br>
      Appena ricevi l'e-mail potrai cliccare sul link all'interno della e-mail,<br>	  se per qualche motivo il link non funzionasse copia qui sotto il codice segreto che trovi all'interno della e-mail.	  	  <br><br>
      <input type="text" name="code"> Inserisci qui il codice che trovi nella e-mail<br>
      <input type="submit" name="Convalida" value="" class="invia">
      <br><br>
      Se non ti arriva l'e-mail verifica nella cartella spam,<br>
      Se il tuo indirizzo e-mail ti da problemi o non &egrave; esistente modificalo qui sotto.<br>
    </cont>
    </form>
  </div>
  <div>&nbsp;</div>
</div>
<br><br>
<!--{/if}-->
<div class="pagina">
  <div>&nbsp;</div>
  <div>
    <form action="opzioni.html" method="post">
      <tit>Cambia la tua E-Mail</tit>
      <cont>
        Per cambiare la tua e-mail compila il campo qui sotto.<br>
        Una volta cambiato il tuo indirizzo ti verr&agrave; inviata un e-mail al vecchio indirizzo, dovrai confermare il nuovo indirizzo<br>
        Questo per evitare che qualcuno entri in questa pagina e ti rubi l'account.<br><br>
        <input type="text" name="email" value="<!--{$user.email}-->"> <strong>Nuovo Indirizzo E-Mail</strong><br><br>
      </cont>
      <send><input type="submit" name="Salva" value="" class="salva"></send>    
    </form>
  </div>
  <div>&nbsp;</div>
</div>
<br><br>
<div class="pagina">
  <div>&nbsp;</div>
  <div>
    <form action="opzioni.html" method="post">
    <row>
      <tit>Cambia la tua Password</tit>
      <cont>
        Per cambiare la tua password compila i campi qui sotto.<br><br>
        <input type="password" name="old_pass"> <strong>La tua vecchia password</strong><br>
        <input type="password" name="newPass"> <strong>La tua nuova password</strong><br>
        <input type="password" name="re_newPass"> <strong>Riscrivi la nuova password</strong><br>
        <br>
      </cont>
      <send><input type="submit" name="Salva" value="" class="salva"></send>
    </row>
    </form>
  </div>
  <div>&nbsp;</div>
</div>
<br><br>
<div class="pagina">
  <div>&nbsp;</div>
  <div>
    <form action="opzioni.html" method="post">
    <row>
      <tit>Newsletter Osilion</tit>
      <cont>
        <!--{html_checkbox name="nl_info" value=$user.nl_info}--> Accetto di ricevere e-mail informative su Osilion ( nuovo regolamento / offerte / eventi / etc )<br><br>
        <!--{html_checkbox name="nl_server" value=$user.nl_server}--> Avvisami quando inizia un nuovo server!
      </cont>
      <send><input type="submit" name="Salva" value="" class="salva"></send>
    </row>
    </form>
  </div>
  <div>&nbsp;</div>
</div>
<br><br>
<div class="pagina">
  <div>&nbsp;</div>
  <div>
    <form>
    <row>
      <tit>Cancella il tuo Account</tit>
      <cont>
    Funzione in via di sviluppo..<br><br>
    Se ritieni necessario eliminare i tuoi dati in maniera permanente, puoi contattare gli amministratori nellla sezione <strong><a href="/ticket.html">Supporto</a></strong>
      </cont>
    </row>
    </form>
  </div>
  <div>&nbsp;</div>
</div>
<!--{include file="footer.tpl" page=1}-->
