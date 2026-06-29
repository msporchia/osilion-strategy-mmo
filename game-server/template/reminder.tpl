<!--{if ($remind_1)}-->
Salve mio signore,<br>
Il nostro popolo nel server <!--{$smarty.const.SERVERNAME}--> ha bisogno di te.<br>
Sono state trovate delle risorse nei pressi del nostro villaggio ma vanno raccolte prima che qualcuno le derubi.<br><br>
Premi sul link seguente per ordinare ai tuoi sudditi di portare le risorse all'interno del tuo villaggio!<br><br>
<a href="<!--{$smarty.const.SERVERPATH}-->/?mode=remind&type=remind_1&code=<!--{$code}-->&idUser=<!--{$idUser}-->">Ottieni le risorse! (1000 Ghibli)</a><br>
<br><br>
Cassandra
<!--{/if}-->
<!--{if ($remind_2)}-->
Salve mio signore,<br>
Il nostro popolo nel server <!--{$smarty.const.SERVERNAME}--> ha bisogno di te.<br>
Qualcuno ha provato a derubare le nostre risorse ma siamo riusciti a nasconderle,<br>
ora il nostro popolo attende i tuoi comandi per riportare le risorse nel magazzino!<br><br>
Premi sul link seguente per ordinare ai tuoi sudditi di trasportare immediatamente le risorse nel tuo villaggio!<br><br>
<a href="<!--{$smarty.const.SERVERPATH}-->/?mode=remind&type=remind_2&code=<!--{$code}-->&idUser=<!--{$idUser}-->">Ottieni le risorse! (10000 Ghibli e 10 Diamanti)</a><br>
<br><br>
Cassandra
<!--{/if}-->
<!--{if ($remind_3)}-->
Salve mio signore,<br>
Il tuo popolo &egrave; in rivolta, sono convinti che tu ti sia scordato di loro!<br>
Torna da noi e riprendi il comando!<br><br>
Ho chiesto un aiuto agli antichi Valkar i quali hanno deciso di donarti preziose risorse se non tarderai a tornare dal tuo popolo.<br><br>
Premi sul link seguente per ottenerle!<br><br>
<a href="<!--{$smarty.const.SERVERPATH}-->/?mode=remind&type=remind_3&code=<!--{$code}-->&idUser=<!--{$idUser}-->">Ottieni le risorse! (100000 Ghibli e 20 Diamanti)</a><br>
<br><br>
Cassandra
<!--{/if}-->
