<?

$this->dati[10]['nome'] = 'Trappole';
$this->dati[10]['immagine'] = 'trappole.gif';
$this->dati[10]['id'] = 10;
$this->dati[10]['livMax'] = '20';
$this->dati[10]['vite'] = '10';
$this->dati[10]['molt_vite'] = '1.2';
$this->dati[10]['costo']['gibli'] = '0';
$this->dati[10]['costo']['legno'] = '50';
$this->dati[10]['costo']['ferro'] = '30';
$this->dati[10]['costo']['pietra'] = '15';
$this->dati[10]['costo']['argilla'] = '5';
$this->dati[10]['decremento']['avversari'] = '1';
$this->dati[10]['fattCosto'] = '1.55';
$this->dati[10]['tempo'] = '800';
$this->dati[10]['fattTempo'] = '1.2';
$this->dati[10]['vite'] = '5';
$this->dati[10]['molt_vite'] = '1.5';
$this->dati[10]['tipo'] = 't_r';
//$this->dati[10]['tipoG'] = 'v';
$this->dati[10]['descrizione'] = '
<font size="2">
<table border="0" cellpadding="6" >
<tr><td><b>Intrappola i tuoi aggressori causando loro ferite mortali.</b></td></tr>
<tr><td>
Le Trappole uccidono una percentuale dei tuoi assalitori prima che essi possano combattere.<br>
Maggiore sar&agrave; il livello delle trappole e maggiore saranno le perdite subite dagli avversari.<br>
<br>
Gli attaccanti possonno limitare i danni delle Trappole migliorando la ricerca Guida.
</td></tr>
</table>
</font>
';

$this->dati[1]['nome'] = 'Mura';
$this->dati[1]['immagine'] = 'mura.gif';
$this->dati[1]['id'] = 1;
$this->dati[1]['tipo'] = 't_r';
$this->dati[1]['livMax'] = '35';
$this->dati[1]['costo']['legno'] = '0';
$this->dati[1]['costo']['ferro'] = '200';
$this->dati[1]['costo']['pietra'] = '1000';
$this->dati[1]['costo']['argilla'] = '200';
$this->dati[1]['aumento']['difesa'] = '100';
$this->dati[1]['fattCosto'] = '1.2';
$this->dati[1]['tempo'] = '12000';
$this->dati[1]['fattTempo'] = '1.1';
$this->dati[1]['vite'] = '200000';
$this->dati[1]['molt_vite'] = '1.036';
$this->dati[1]['tipoG'] = 'a';
$this->dati[1]['descrizione'] = '
<font size="2">
<table border="0" cellpadding="6" >
<tr><td><b>Mura</b><br>
Le Mura hanno negli Avamposti hanno lo scopo di nascondere gli edifici posti al loro interno dal tiro delle Catapulte.<br>
Con delle Mura sufficientemene alte, parte dei colpi cadranno su di esse riducendo i danni subiti dal Centro Ricerche.
</td></tr>
</table>
</font>
';

$this->dati[2]['nome'] = 'Fabbro';
$this->dati[2]['immagine'] = 'fabbro.gif';
$this->dati[2]['id'] = 2;
$this->dati[2]['tipo'] = 't_r';
$this->dati[2]['tipoG'] = 'v';
$this->dati[2]['livMax'] = '10';
$this->dati[2]['costo']['legno'] = '2500';
$this->dati[2]['costo']['ferro'] = '3000';
$this->dati[2]['costo']['pietra'] = '4500';
$this->dati[2]['costo']['argilla'] = '3500';
$this->dati[2]['fattCosto'] = '1.35';
$this->dati[2]['tempo'] = '6666';
$this->dati[2]['fattTempo'] = '1.2';
$this->dati[2]['vite'] = '57500';
$this->dati[2]['molt_vite'] = '1.05';
$this->dati[2]['descrizione'] = '
<font size="2">
<table border="0" cellpadding="6" >
<tr><td><b>Fabbro</b><br>
Nel Fabbro vengono costruite le attrezzature necessarie per l\'ampliamento del Centro Ricerche.</td></tr>
</table>
</font>
';

$this->dati[3]['nome'] = 'Lab. di Alchimia';
$this->dati[3]['immagine'] = 'laboratorioalchimia.gif';
$this->dati[3]['id'] = 3;
$this->dati[3]['tipo'] = 't_r';
$this->dati[3]['tipoG'] = 'v';
$this->dati[3]['livMax'] = '20';
$this->dati[3]['costo']['legno'] = '1300';
$this->dati[3]['costo']['ferro'] = '600';
$this->dati[3]['costo']['pietra'] = '1100';
$this->dati[3]['costo']['argilla'] = '650';
$this->dati[3]['fattCosto'] = '1.27';
$this->dati[3]['tempo'] = '8000';
$this->dati[3]['fattTempo'] = '1.1';
$this->dati[3]['vite'] = '32500';
$this->dati[3]['molt_vite'] = '1.07';
$this->dati[3]['descrizione'] = '
<font size="2">
<table border="0" cellpadding="6" >
<tr><td><b>Laboratorio di Alchimia</b><br>
Nel Laboratorio di Alchimia gli scienziati provenienti dai vari villaggi possono creare i loro strumenti necessari per il Centro Ricerche.</td></tr>
</table>
</font>
';

$this->dati[4]['nome'] = 'Centro Ricerche';
$this->dati[4]['immagine'] = 'centroricerca.gif';
$this->dati[4]['id'] = 4;
$this->dati[4]['tipo'] = 't_r';
$this->dati[4]['tipoG'] = 'a';
$this->dati[4]['livMax'] = '30';
$this->dati[4]['costo']['legno'] = '5300000';
$this->dati[4]['costo']['ferro'] = '5700000';
$this->dati[4]['costo']['pietra'] = '4600000';
$this->dati[4]['costo']['argilla'] = '4400000';
$this->dati[4]['requisito']['costruzione'][2] = '10';
$this->dati[4]['requisito']['costruzione'][3] = '20';
$this->dati[4]['fattCosto'] = '1.2';
$this->dati[4]['tempo'] = '35000';
$this->dati[4]['fattTempo'] = '1.1';
$this->dati[4]['vite'] = '1500000';
$this->dati[4]['molt_vite'] = '1.01';
$this->dati[4]['produzione']['polvere'] = 3;
$this->dati[4]['descrizione'] = '
<font size="2">
<table border="0" cellpadding="6" >
<tr><td><b>Centro Ricerche</b><br>
Il Centro Ricerche &egrave; il luogo dove gli alleati mettono assieme le proprie conoscenze.<br>
Il Centro Ricerche permette di analizzare le materie fornite dai territori circostanti al fine di realizzare la polvere da sparo.</td></tr>
</table>
</font>
';

?>
