<!--{if ($recovery)}-->
Ciao <b><!--{$user.username}--></b>,<br>
Non &egrave; possibile recuperare la tua vecchia password, questo per garantire la tua sicurezza<br>
<br>
E' per&ograve; possibile modificare la tua vecchia password inserendone una nuova, per fare questo premi sul link seguente:<br>
<a href="<!--{$smarty.const.SERVERPATH}-->/index.php?mode=modificaPass&confirm=<!--{$user.confirm}-->&idUser=<!--{$user.id}-->">Modifica la Password</a><br>
<br><br>
Se non sei stato tu a richiedere di cambiare la password o non intendi cambiarla, semplicemente ignora questa e-mail<br><br>
- Staff Osilion
<!--{/if}-->
<!--{if ($registrazione)}-->
Benvenuto su Osilion!<br>
<br>
Ti ricordiamo i tuoi dati per il login:<br><br>
Username: <b><!--{$user.username}--></b><br>
Password: <b><!--{$user.password}--></b>
<br><br>
<!--{if ($smarty.now < $smarty.const.SERVER_START)}-->
Il gioco inizier&agrave; il <b><!--{$smarty.const.SERVER_START|data}--></b> fino a quella data non potrai effettuare il login.<br>
Grazie alla pre-registrazione che hai appena effettuato ti sono state accreditate 50 risorse per tipo gratis!<br>
<br>
Verrai informato il giorno stesso con un promemoria che ti ricorda quando inizier&agrave; il server.<br><br>
<!--{/if}-->
Per effettuare il login accedi tramite questo link <a href="<!--{$smarty.const.SERVERPATH}-->/"><!--{$smarty.const.SERVERPATH}-->/</a><br><br>
<br>
<br>
Convalida la tua e-mail premendo sul link seguente<br>
<a href="<!--{$smarty.const.SERVERPATH}-->/?mode=validate&idUtente=<!--{$user.id}-->&code=<!--{$user.code}-->"><!--{$server}-->/?mode=validate&idUtente=<!--{$user.id}-->&code=<!--{$user.code}--></a>
<br><br>
Se ti fosse impossibile premere sul link o avessi problemi a copiare l'indirizzo, il codice da inserire nella pagina opzioni, presente nel gioco &egrave; il seguente: <!--{$user.code}--><br>
<br><br>
- Staff Osilion
<!--{/if}-->
<!--{if ($rimanda)}-->
Ciao <b><!--{$user.username}--></b>,<br>
Convalida la tua e-mail premendo sul link seguente<br>
<a href="<!--{$smarty.const.SERVERPATH}-->/?mode=validate&idUtente=<!--{$user.id}-->&code=<!--{$user.code}-->"><!--{$smarty.const.SERVERPATH}-->/?mode=validate&idUtente=<!--{$user.id}-->&code=<!--{$user.code}--></a>
<br><br>
Se ti fosse impossibile premere sul link o avessi problemi a copiare l'indirizzo, il codice da inserire nella pagina opzioni, presente nel gioco &egrave; il seguente: <!--{$user.code}--><br>
<br><br>
- Staff Osilion
<!--{/if}-->
