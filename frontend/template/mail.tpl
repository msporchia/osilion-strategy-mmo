<!--{if ($recovery)}-->
Ciao,<br>
Non &egrave; possibile recuperare la tua vecchia password, questo per garantire la tua sicurezza<br>
<br>
E' per&ograve; possibile modificare la tua vecchia password inserendone una nuova, per fare questo premi sul link seguente:<br>
<a href="<!--{$smarty.const.SERVERPATH}-->/modificaPass.html?confirm=<!--{$user.confirm}-->&idUser=<!--{$user.id}-->">Modifica la Password</a><br>
<br><br>
Se non sei stato tu a richiedere di cambiare la password o non intendi cambiarla, semplicemente ignora questa e-mail<br><br>
- Staff Osilion
<!--{/if}-->
<!--{if ($registrazione)}-->
Benvenuto su Osilion!<br>
<br>
Ti ricordiamo i tuoi dati per il login:<br><br>
Email: <b><!--{$user.email}--></b><br>
Password: <b><!--{$user.password}--></b>
<br><br>
Per effettuare il login accedi tramite questo link <a href="<!--{$smarty.const.SERVERPATH}-->/"><!--{$smarty.const.SERVERPATH}-->/</a><br><br>
Una volta collegato scegli il Server che preferisci e inizia subito a giocare!
<br>
<br>
Convalida la tua e-mail premendo sul link seguente<br>
<a href="<!--{$smarty.const.SERVERPATH}-->/validate.html?idUtente=<!--{$user.id}-->&code=<!--{$user.code}-->"><!--{$smarty.const.SERVERPATH}-->/validate.html?idUtente=<!--{$user.id}-->&code=<!--{$user.code}--></a>
<br><br>
Se ti fosse impossibile premere sul link o avessi problemi a copiare l'indirizzo, il codice da inserire nella pagina "Impostazioni Account" &egrave; il seguente: <!--{$user.code}--><br>
<br><br>
- Staff Osilion
<!--{/if}-->
<!--{if ($rimanda)}-->
Ciao,<br>
Convalida la tua e-mail premendo sul link seguente<br>
<a href="<!--{$smarty.const.SERVERPATH}-->/validate.html?idUtente=<!--{$user.id}-->&code=<!--{$user.code}-->"><!--{$smarty.const.SERVERPATH}-->/validate.html?idUtente=<!--{$user.id}-->&code=<!--{$user.code}--></a>
<br><br>
Se ti fosse impossibile premere sul link o avessi problemi a copiare l'indirizzo, il codice da inserire nella pagina "Impostazioni Account", presente nel gioco &egrave; il seguente: <!--{$user.code}--><br>
<br><br>
- Staff Osilion
<!--{/if}-->
<!--{if ($cambioEmail)}-->
Ciao <b><!--{$user.username}--></b>,<br>
Ti inviamo questa e-mail perch&egrave; stato richiesto un cambio di e-mail.<br>
Potrebbe essere un tentativo malevolo di appropriarsi del tuo account, per questo motivo ti chiediamo di confermare la tua intenzione di cambiare e-mail premendo sul link sottostante.<br>
<a href="<!--{$smarty.const.SERVERPATH}-->/changeEmail.html?idUtente=<!--{$user.id}-->&code=<!--{$user.code}-->"><!--{$smarty.const.SERVERPATH}-->/changeEmail.html?idUtente=<!--{$user.id}-->&code=<!--{$user.code}--></a>
<br><br>
Se non avessi richiesto il cambio e-mail, ti consigliamo <strong>vivamente</strong> di cambiare la tua password e di non fornirla a nessuno!, puoi cancellare questa e-mail, non premendo sul link annulli l'operazione.<br>
<br><br>
- Staff Osilion
<!--{/if}-->
<!--{if ($transazione)}-->
Con questa e-mail ti confermiamo l'avvenuto pagamento e il conseguente accredito dei tuoi nuovi diamanti.<br>
<br>
Nuovi diamanti: <strong><!--{$newGold}--></strong><br>
Diamanti attuali: <strong><!--{$user.gold}--></strong><br>
<br>
Ti ringraziamo per la tua fiducia e ti auguriamo buon divertimento con Osilion!<br>
<br>
- Staff Osilion
<!--{/if}-->