<?php
// Polvere da sparo
define('MAX_POLVERE',150000);

// Fattore di riempimento mappa
define('FATT_RIEMPIMENTO',0.1);
define('FATT_RIEMPIMENTO_SPOST',0.6);

// Minimi nel gioco
define('MIN_POPOLAZIONE',100); // Sotto questo limite non si possono creare soldati e non si possono trasferire
define('MIN_PERC_PRODUZIONE',0.4); // Produzione quando non ho i magazzini nei campi pieni
define('MIN_TRUPPE_PER_ATT',50); // Minimo truppe per qualsiasi missione ( a parte il rinforzo su proprio villaggio )

// Limiti nelle code ( senza gold )
define('LIMITE_CODA_RICERCHE',1); // Oltre le 3, blocco l'inserimento di nuove ricerche in coda
define('LIMITE_CODA_STRUTTURE',3);
define('LIMITE_CODA_RICERCHE_ALLY',2);
define('LIMITE_CODA_STRUTTURE_ALLY',4);
define('LIMITE_CODA_ADDESTRATORI',2);

// Coda strutture
define('PLUS_CODA_NUM',2); // 2 edifici in + per ogni plus coda
define('PLUS_CODA_PAY',10); // Costo in diamanti

// Coda ricerche
define('PLUS_CODAR_NUM',1); // 1 ricerca in + per ogni plus coda ricerche
define('PLUS_CODAR_PAY',10); // Costo in diamanti

// Coda addestratori
define('PLUS_CODAA_NUM',2); // 2 addestratori in + per ogni plus coda addestratori
define('PLUS_CODAA_PAY',10); // Costo in diamanti

// Risorse migliorate
define('PLUS_RISORSE_MOLT',1.2); // Moltiplicatore per il plus risorse : produzione*1.2 -> 20% in pi�
define('PLUS_RISORSE_PAY',20); // Crescita risorse aumentata

// Costo in diamanti dei vari plus aggiuntivi
define('PLUS_CAMBIOUSERNAME_PAY',60); // Cambio username
define('PLUS_MERCATO_PAY',10); // Mercato migliorato
define('PLUS_POPOLAZIONE_PAY',20); // Crescita popolazione aumentata

// Durata dei vari plus
define('PLUS_DAY',7);

// Capienza magazzini
define('CAPIENZA_MIN_LEGNO',850);
define('CAPIENZA_MIN_FERRO',850);
define('CAPIENZA_MIN_PIETRA',850);
define('CAPIENZA_MIN_ARGILLA',850);
define('CAPIENZA_MIN_POPOLAZIONE',60);

// Capienza magazzini nei campi
define('PERC_MAG_LEGNO',0.5); // Produzione*MaxPopolazione*Percentuale
define('PERC_MAG_FERRO',0.5);
define('PERC_MAG_PIETRA',0.5);
define('PERC_MAG_ARGILLA',0.5);

// Crescita popolazione
define('BASE_POPOLAZIONE',500);
define('BASE_COLONIA',250);
define('CAP_POPOLAZIONE',0.8);
define('COEFF_PROD_FATTORIA',0.04); // Coefficiente produzione fattoria
define('COEFF_PROD_CASTELLO',0.12); // Coefficiente produzione castello
define('COEFF_PROD_GLOB',3.0);        // Coefficiente moltiplicatore globale produzione popolazione


// Talenti
define('TALENTI_COSTO_LEGNO',6500); // Costo per ogni talento
define('TALENTI_COSTO_FERRO',6000);
define('TALENTI_COSTO_ARGILLA',4500);
define('TALENTI_COSTO_PIETRA',3000);
define('TALENTI_COS_BASE_CONQUISTA',0.6);
define('TALENTI_ESP_BASE_CONQUISTA',4);
define('TALENTI_COS_VAR_CONQUISTA',5);
define('TALENTI_ESP_VAR_CONQUISTA',3.5);
define('TALENTI_ANZ_SERV_CONQUISTA',0.01);
define('TALENTI_COS_BASE_COLONIA',0.6);
define('TALENTI_ESP_BASE_COLONIA',4);
define('TALENTI_COS_VAR_COLONIA',10);
define('TALENTI_ESP_VAR_COLONIA',3.5);
define('TALENTI_ANZ_SERV_COLONIA',0.01);
define('TALENTI_COS_BASE_VILLAGGIO',1.2);
define('TALENTI_ESP_BASE_VILLAGGIO',4);
define('TALENTI_COS_VAR_VILLAGGIO',15);
define('TALENTI_ESP_VAR_VILLAGGIO',3.5);
define('TALENTI_ANZ_SERV_VILLAGGIO',0.01);


// Limiti mappa
define('MAPPA_DIMX',200);
define('MAPPA_DIMY',200);

// Punti per spostarti
define('PUNTI_PER_SPOSTARSI',500);
define('DIFF_MAX_PUNTI',0.5); // Differenza massima punti in percentuale, pi� piccolo di 0.5*punti e non pi� grande di (1/0.5)*punti


// Definizione di 'notte'
// Posso inserire 'da 23 a 7' o anche 'da 1 a 8', il sistema capisce lo stesso cosa fare
define('NIGHT_FROM',23); // Da che ora inizia la notte
define('NIGHT_TO',8); // Fino a che ora � notte

// Tempi di viaggio
define('TEMPO_RAID',300);
define('TEMPO_ATTACCO',600);
define('TEMPO_ASSEDIO',1800);
define('TEMPO_TRA_ATTACCHI',1500);
define('TEMPO_TRA_ATTACCHI_NOTTE',3600);
define('TEMPO_FONDA',0);
define('TEMPO_COLONIZZA',0);

// Assedio
define('ASS_LIMITATORE_ATT',0.05); // moltiplicatore di arcieri che tirano a mura alte ( numArcieri * danno * ASS_LIMITATORE_ATT -> danno effettivo )
define('ASS_LIMITATORE_DIF',0.2); // moltiplicatore di arcieri difensori che tirano a mura alte ( numArcieri * danno * ASS_LIMITATORE_DIF -> danno effettivo )

// Limitatore catapulte
define('LIMITE_CAT_ASSEDIO',9000); // Limite di catapulte attive per la demolizione delle mura
define('LIMITE_CAT_DEMOLIZ',9000); // Limite di catapulte attive per ogni giro di demolizione
define('NUM_COLPI_CAT_DEMOLIZ',7); // Numero di sassi per le cata in demolizione
define('NUM_COLPI_CAT_ASSEDIO',3); // Numero di sassi per le cata in assedio
define('RIDUZIONE_FORTIFICA',0.005); // Percentuale di riduzione dei danni grazie al fortifica edifici

// Raid
define('LIMITATORE_RAID',0.2);	// moltiplicatore per i raid

// Combattimento contro torri
define('PESO_DIFESEFISSE',10);

// Demolizione
define('FAKE_TARGET',5); // Numero di fake target per le catapulte
define('FAKE_TARGET_ALLY',5); // Numero di fake target, per le catapulte negli attacchi ai villi alleanza
define('CATA_PER_BERSAGLIO',100); // Ogni 50 cata un nuovo bersaglio
define('MURA_TARGET',1); // Numero di target 'mura' aggiuntivi per le catapulte ( = bonus + lvlMura )
define('MURA_TARGET_ALLY',5); // Numero di target 'mura' aggiuntivi per le catapulte negli attacchi ai villi alleanza ( = bonus + lvlMura )

// Conquista
define('CONQ_ARGILLA_I',100); // Argilla iniziale
define('CONQ_FERRO_I',100); // Ferro iniziale
define('CONQ_LEGNO_I',100); // Legno iniziale
define('CONQ_PIETRA_I',100); // Pietra iniziale

// Punti
define('DIVISORE_PUNTI',1000); // Ogni DIVISORE_PUNTI risorse viene accreditato 1 punto
define('DIVISORE_PUNTI_GHIBLI',1000);

// Tempi di avvicinamento ( in secondi )
define('TEMPO_AVVICINAMENTO_BASE',1800); // Anticipo = BASE+(RIC8*lvlRic8)+(RIC6*lvlRic6)-(RIC7*lvlRic7Nemica)
define('TEMPO_AVV_RIC8',300);
define('TEMPO_AVV_RIC6',300);
define('TEMPO_AVV_RIC7',300);
define('PERC_AVVICINAMENTO_QUANTITA',0.5); // Tempo per vedere solo la quantit� = Anticipo*PERC
define('PERC_AVVICINAMENTO_DETT',0.1); // Tempo per vedere solo la quantit� = Anticipo*PERC

// Mercato
define('TASSA_BASE',0.30); // BASE-(lvlRicerca*RICERCA)
define('TASSA_RICERCA',0.02);

// Produzione
define('PROD_PERC_MINIMA',0.15); // Sotto prod_perc_minima non si pu� andare

// Riparazione
define('REPAIR_TIME',60); // Secondi ogni 1% di riparazione

// Limite turni
define('TURNI_ATTACCO',50); // Se arrivo a 50 turni � x� qualcosa non funziona, magari qualche approssimazione
define('TURNI_RAIDA',3); // Dopo TURNI_RAIDA turni la battaglia si conclude e tornano a casa felici e contenti
define('TURNI_ASSEDIO',80);
define('TURNI_OGNI_ASSEDIO',1);
define('TURNI_CATAPULTE',80);
define('TURNI_OGNI_CATAPULTA',1);

// Ricerca per aumentare i posti alleanza
define('ALL_POSTI_BASE',10); // Posti base per l'alleanza, con ricerca a 0
define('ALL_POSTI_PER_LIVELLO',1); // Posti aggiuntivi per ogni livello di ricerca

// Ricerca trappole per villaggio alleanza
define('ALL_LIV_RICERCA_TRAPPOLE',1); // Livello ricerca per le trappole nei villaggi alleanza

// Tempo massimo messaggi in chat
define('CHAT_MAX_TIME',180); // Minuti per i quali i messaggi rimangono in chat


// Trappole
define('TRAP_CONST_DIF',100);
define('TRAP_CONST_ATT',100);
define('TRAP_CONST_RAND',10);

// Recupero punti missione
define('MISS_POINT_PER_ORA',100);
define('MISS_MAX_POINT',3000);

?>
