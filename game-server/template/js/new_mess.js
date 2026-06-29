var Mess = {
	observe: function()
	{
	  this.left = $('msg_col_left');
    this.middle = $('msg_col_middle');
    this.right = $('msg_col_right');
    this.report = $('msg_col_report');
    
		if (!this.left)
		{
			consoleLog('msg_col_left missing');
			return;
		}
		if (!this.middle)
		{
			consoleLog('msg_col_middle missing');
			return;
		}
		if (!this.right)
		{
			consoleLog('msg_col_right missing');
			return;
		}
		if (!this.report)
    {
      consoleLog('msg_col_report missing');
      return;
    }
		
		
		this.scroll = {};
		this.scroll.right = null;
		this.scroll.mid = null;
		
		this.observeLeft();
		this.observeMid();
		this.observeRight();
		this.observeResize();
	},
	observeResize: function()
	{
	  Event.observe(window, "resize",this.resizeScroll.bind(this));

	},
	resizeScroll: function()
	{
	  if (this.scroll.middle != null)
	   this.scroll.middle.resetScrollbar(true);
    if (this.scroll.right != null)
     this.scroll.right.resetScrollbar(true);	   
	},
	observeLeft: function()
	{
	  this.left.select('a').each(function (link)
    {
      if (link.readAttribute('done') != null) return;
      
      var mode = link.readAttribute('mode');
      if (mode == null || mode == '')
        return;
      
      link.observe('click',this.clickLeft.bindAsEventListener(this,link,mode));
      link.writeAttribute('done',1);
    },this);
	},
	clickLeft: function(e,link,mode)
	{
	  e.stop();

    
	  // Se non sono già quello attivo, devo settarlo come attivo
	  if (!link.hasClassName('active'))
	  {
	    this.left.select('a').invoke('removeClassName','active');
	    link.addClassName('active');
	  }
	  
	  // Devo aggiornare quindi la 2°/3° colonna
	  // Prima di tutto ripulisco
	  this.middle.update('');
	  this.right.update('');
	  
	  // Richiedo di riempire la 2° colonna
		var url = '/messaggi.php?mode=ajax&t=mid&action='+mode;
		History.replaceState({}, link.readAttribute('title'), "messaggi.php?mode="+mode); 
    new Ajax.Request(url,
		{
			onSuccess: function(transport)
      {
				try
				{
					// Estraggo tramite json le informazioni che mi passa
					info = transport.responseText.evalJSON(true);
					if (info.mid != null)
					{
					  this.middle.update(info.mid);
					  $('messaggi').removeClassName('msg_2col');
					  this.right.show();
					}
					else if (info.midRight != null)
					{
					  this.middle.update(info.midRight);
					  $('messaggi').addClassName('msg_2col');
					  this.right.hide();
					}
					this.scroll.middle = null;
					this.observeMid();
				}
				catch (e)
				{
					console.log(e);
				}
			}.bind(this)
		});
	},
	observeMid: function()
  {
    if (this.scroll.middle == null)
      this.scroll.middle = new Scroller(this.middle);
    else
      this.scroll.middle.resetScrollbar();
      
    // Prima osservo i delete, visto che sono all'interno del link
    this.middle.select('.msg_delete').each(function (div)
    {
      if (div.readAttribute('done') != null) return;
      
      var link = div.parentNode.parentNode;
      var mode = link.readAttribute('mode');
      if (mode != null && mode != '')
      {
        div.observe('click',this.deleteTopic.bindAsEventListener(this,link,mode));
        div.writeAttribute('done',1);   
      }
    },this);
    
    // Dopo di che osservo il link in se
    this.middle.select('a').each(function (link)
    {
      if (link.readAttribute('done') != null) return;
      var mode = link.readAttribute('mode');
      if (mode != null && mode != '')
      {
        link.observe('click',this.clickMiddle.bindAsEventListener(this,link,mode));
        link.writeAttribute('done',1);         
      }
      var report = link.readAttribute('report');
      if (report != null && report != '')
      {
        var tbl = link.up('.tbl_rep');
        tbl.observe('click',this.clickMiddle.bindAsEventListener(this,link,report));
        link.writeAttribute('done',1);         
      }
    },this);
    
    
  },
  clickMiddle: function(e,link,mode)
  {
    e.stop();
    
    // Se non sono già quello attivo, devo settarlo come attivo
    if (!link.hasClassName('active'))
    {
      this.middle.select('a').invoke('removeClassName','active');
      link.addClassName('active');
    }
    
    // Devo aggiornare quindi la 3° colonna
    // Prima di tutto ripulisco
    this.right.update('');
    
    // Richiedo di riempire la 3° colonna
    History.replaceState({},false, "messaggi.php?mode="+mode); 
    var url = '/messaggi.php?mode=ajax&t=right&action='+mode;
    new Ajax.Request(url,
    {
      onSuccess: function(transport)
      {
        try
        {
          // Estraggo tramite json le informazioni che mi passa
          info = transport.responseText.evalJSON(true);
          if (info.report != null)
          {
            this.report.show();
            this.report.update(info.report);
            Report.observe(info.data); 
          }
          else
          {
            this.report.hide();
            this.right.update(info.right);
            // Mi assicuro che ricrei lo scroll
            this.scroll.right = null;
            this.observeRight();            
          }
        }
        catch (e)
        {
          console.log(e);
        }
      }.bind(this)
    });    
  },
  deleteTopic: function(e,link,mode)
  {
    e.stop();
    
    // Elimino il topic lato html
    link.parentNode.removeChild(link);
    
    // Richiedo l'eliminazione anche tramite ajax
    var url = '/messaggi.php?mode=ajax&t=delTopic&action='+mode;
    new Ajax.Request(url);    
  },
  observeRight: function ()
  {
    // Se richiamo questa funzione o è la prima volta e quindi devo creare la scroll bar
    // o sicuramente ho modificato il contenuto, quindi devo aggiornarla
    if (this.scroll.right == null)
    {
      // Creo lo slider solo se sto guardand i messaggi, in invia nuovo / annotazioni etc non serve e anzi è dannoso
      if (this.right.select('.msgs').length > 0)
      {
        this.scroll.right = new Scroller(this.right.down());
        // Ora che ho creato lo scroll, devo posizionarmi al primo messaggio non letto in modo che sia facilmente visibile da subito
        setTimeout(this.showFirstUnread.bind(this),50);
      }

    } 
    else
      this.scroll.right.resetScrollbar();

    this.more = this.right.select('.msg_more')[0];
    if ((this.more) && (this.more.readAttribute('done') == null))
      this.more.observe('click',this.clickMore.bindAsEventListener(this));

    var reply = this.right.select('.reply')[0];
    if (reply)
    {
      var form = reply.down('form');
      if ((form) && (form.readAttribute('done') == null))
      {
        form.writeAttribute('done',1);
        form.action = form.action.replace('mode=','mode=ajax&t=reply&action=');
        form.observe('submit',this.submitMessage.bindAsEventListener(this,form));  
      }  
    }
    else
    {
      var newMess = this.right.select('.newMess')[0];
      if (newMess)
      {
        var form = newMess.down('form');
        if ((form) && (form.readAttribute('done') == null))
        { 
          form.writeAttribute('done',1);
          form.action = form.action.replace('mode=','mode=ajax&t=new&action=');
          form.observe('submit',this.submitTopic.bindAsEventListener(this,form));  
        }  
      }
    }
  },
  submitMessage: function(e,form)
  {
    e.stop();
    form.request({
      onSuccess: function(transport)
      {
        info = transport.responseText.evalJSON(true);
        var msg = info.newMsg;
            
        var box = this.right.select('.msgs')[0];
        box.insert(msg);
        this.observeRight();
        this.scroll.right.slider.setValue(1);  
        
        this.right.select('.msg_unread').invoke('removeClassName','msg_unread');
        var textArea = form.select('textarea')[0];
        textArea.value = '';
        
      }.bind(this)
    });
  },
  submitTopic: function(e,form)
  {
    e.stop();
    form.request({
      onSuccess: function(transport)
      {
        info = transport.responseText.evalJSON(true); 

        // Aggiorno la pagina visto che mi sto spostando
        History.replaceState({},false, "messaggi.php?mode="+info.mode); 
        
        if (info.info != null)
          new ToolTip.Message(info.info);
      
        // Aggiorno la colonna di mezzo ( che ora ha sicuramente un nuovo item )
        this.middle.update(info.mid);
        this.scroll.middle = null;
        this.observeMid();
        
        // Aggiorno la colonna di destra ( visto che ho aggiunto il messaggio )
        this.right.update(info.right);
        this.scroll.right = null;
        this.observeRight();
        
      }.bind(this)
    });
  },
  clickMore: function(e)
  {
    e.stop();
    if (!this.more) return;
    if (this.more.readAttribute('done') != null) return;
    this.more.writeAttribute('done');
    
    // Lo elimino dalla lista, così che non si faccia casino
    // Viene automaticamente reinserito nel nuovo messaggio se esiste, quindi non ha senso reinserirlo ora
    
    // Devo estrarre in che modalità sono e quale è l'ultimo messaggio
    var box = this.right.select('.msgs')[0];
    var mode = box.readAttribute('mode');
    var first = box.readAttribute('first');

   
    // Eseguo la richiesta ajax per ottenere i record precedenti
    var url = '/messaggi.php?mode=ajax&t=more&action='+mode+'&first='+first;
    new Ajax.Request(url,
    {
      onSuccess: function(transport)
      {
        try
        {
          // Estraggo tramite json le informazioni che mi passa
          info = transport.responseText.evalJSON(true);
          
          // Mi segno la lunghezza della barra di scorrimento, dopo aver eliminato
          // 'more' e aver aggiunto i nuovi post, ottengo la differenza
          // data la differenza so dove posizionarmi
          // ero a 0 ad esempio, lunghezza 100, ora è lunghezza 300, vuol dire che devo posizionarmi a 200
          // visto che sono 200 gli elementi aggiunti, posizionandomi a 200 è come se mi posizionassi a 0 del punto di prima
          var maxOld = this.scroll.right.innerBox.scrollTopMax;
          
          this.more.parentNode.removeChild(this.more);    
          
          var box = this.right.select('.msgs')[0];
          box.insert({top:info.msgs});
          box.writeAttribute('first',info.first);
          var newMax = this.scroll.right.innerBox.scrollTopMax;

          this.observeRight();
          
          this.scroll.right.slider.setValue((newMax-maxOld)/newMax);
        }
        catch (e)
        {
          console.log(e);
        }
      }.bind(this)
    });    
  },
  showFirstUnread: function ()
  {
    var scrollPerc = 1;
    var unread = this.right.select('.msg_unread')[0];
    if (unread)
    {
      // Se c'è un messaggio non letto, mi posiziono sul messaggio precedente
      // così da capire a che punto ero arrivato
      var lastRead = unread.previous();
      // Se per caso non ne avessi mi posiziono sul primo messaggio
      if (!lastRead) lastRead = unread;
      
      var maxScroll = this.scroll.right.innerBox.scrollTopMax;
      var offset = lastRead.offsetTop;
      if (offset < 0) scrollPerc = 0;
      else scrollPerc = offset/maxScroll;
      if (scrollPerc > 1) scrollPerc = 1;
    }
    this.scroll.right.slider.setValue(scrollPerc);
  }
};

var Report = {
  observe: function(data)
  {
    this.options = {
      maxLine : 7,
      maxIco : 18,
      minSize: 100
    };
    
    this.data = data;
    this.report = $('msg_col_report');
    if (!this.report)
    {
      consoleLog('msg_col_report not found');
      return;
    }
    
    this.att = {};
    this.att.l1 = $('rep_att_front');
    this.att.l2 = $('rep_att_middle');
    this.att.l3 = $('rep_att_back');
    
    this.dif = {};
    this.dif.l1 = $('rep_dif_front');
    this.dif.l2 = $('rep_dif_middle');
    this.dif.l3 = $('rep_dif_back');
    
    
    this.report.select('.rep_close').each(function (link)
    {
      link.observe('click',this.close.bindAsEventListener(this,link));
    },this);
    
    
    this.compile();
    this.compileRound();
    this.deploy(this.troop.att,this.att);
    this.deploy(this.troop.dif,this.dif);
  },
  close: function(e,link)
  {
    e.stop();
    // Richiedo di riempire la 3° colonna
    History.replaceState({},false, link.href); 
    this.report.hide();
  },
  next: function()
  {
    if (this.round < this.numRound)
      this.round++;
    else
      this.round = 0;
    this.compileRound();
    this.deploy(this.troop.att,this.att);
    this.deploy(this.troop.dif,this.dif);
  },
  compile: function()
  {
    this.numRound = this.data.round.length;
    this.round = 0;
    return;
    /*
    this.troop = {};
    this.troop.att = new Array();
    this.troop.dif = new Array();
    var nAtt = Math.floor((Math.random()*5)+2);
    var nDif = Math.floor((Math.random()*4)+1);
    
    for (var i = 0; i < nAtt; i++)
    {
      var num = Math.floor((Math.random()*1000)+1);
      var type = Math.floor((Math.random()*100)+1);
      if (type < 60) type = 1;
      else if (type < 90) type = 2;
      else type = 3;
      
      var troop = {};
      troop.num = num;
      troop.type = type;
      troop.id = i;
      this.troop.att[i] = troop;
    }
    for (var i = 0; i < nDif; i++)
    {
      var num = Math.floor((Math.random()*1000)+1);
      var type = Math.floor((Math.random()*100)+1);
      if (type < 60) type = 1;
      else if (type < 90) type = 2;
      else type = 3;
      
      var troop = {};
      troop.num = num;
      troop.type = type;
      troop.id = i;
      this.troop.dif[i] = troop;
    }
    */
  },
  compileRound: function ()
  {
    // Da tutti i round estraggo il round attuale
    var round = this.data.round[this.round];

    // calcolo il totale att e il totale dif
    var tot = {};
    tot.att = 0;
    tot.dif = 0;
    
    this.player = {};
    this.player.att = new Array();
    this.player.dif = new Array();
    
    $H(round.att).each(function (round)
    {
      this.player.att.push(this.extractRoundDetail(round[0],round[1],'patt'));
    },this);
    $H(round.dif).each(function (round)
    {
      this.player.dif.push(this.extractRoundDetail(round[0],round[1],'pdif'));
    },this);
   
    // Ora che ho le truppe suddivise per player.. per fare il grafico però ho bisogno che siano suddivise per tipologia
    // quindi tutti gli spadaccini insieme, tutti i frombolieri insieme etc
    this.troop = {};
    this.troop.att = this.mergeTroop(this.player.att);
    this.troop.dif = this.mergeTroop(this.player.dif);
    
    // Calcolo il numero totale degli attaccanti e dei difensori
    for (var i = 0; i < this.player.att.length; i++)
      tot.att += this.player.att[i].tot;
    for (var i = 0; i < this.player.dif.length; i++)
      tot.dif += this.player.dif[i].tot;
      
    var maxIco = this.options.maxIco;
    // Verifico se effettivamente si meritano tutte queste icone verificando che la media di truppe per icona
    // sia almeno di minSize
    var max = tot.att;
    if (tot.dif > max) max = tot.dif;
    if ((max/maxIco) < this.options.minSize)
    {
      // Se è più piccolo ( es: porto 500 truppe, minimo 100 per iconda e son 18 icone di base)
      // faccio 500/100 e ottengo che devo fare 5 icone
      maxIco = Math.ceil(max/this.options.minSize);
    }
    
    // Dato il numero di attaccanti e difensori ricalcolo il numero di icone a disposizione per l'attaccante
    // e quelle a disposizione per il difensore
    var numAtt = maxIco;
    var numDif = maxIco;
    if (tot.dif > tot.att)
      numAtt = Math.ceil(numAtt*(tot.att/tot.dif));
    else
      numDif = Math.ceil(numDif*(tot.dif/tot.att));
 
    this.setNumIco(this.troop.att,tot.att,numAtt);
    this.setNumIco(this.troop.dif,tot.dif,numDif);
  },
  mergeTroop: function(players)
  {
    var troops = {};
    for (var i = 0; i < players.length; i++)
    {
      var troop = players[i].troop;
      for (var j = 0; j < troop.length; j++)
      {
        var tr = troop[j];
        if (troops[tr.id] == undefined)
        {
          troops[tr.id] = {};
          troops[tr.id].pre = 0;
          troops[tr.id].post = 0;
        } 
        troops[tr.id].pre += tr.pre;
        troops[tr.id].post += tr.post;
        troops[tr.id].type = tr.type;
      }
    }
    
    // Troops deve essere un oggetto per permettermi di indicizzarlo nel modo che mi viene più comodo
    // però per scorrerlo più comodamente mi serve che sia un array, dato che l'indicizzazione non mi serve più
    // non mi resta che trasformarlo in array
    return $H(troops).values();
  },
  extractRoundDetail: function(idUser,troops,pType)
  {
    var info = {};
    info.player = this.data[pType][idUser];
    info.tot = 0;
    info.troop = new Array();
    $H(troops).each(function (troop)
    {
      // Verifico di che tipo è la truppa
      var tr = {};
      tr.pre = troop[1].pre;
      tr.post = troop[1].post;
      tr.id = troop[0];
      tr.type = this.getTroopType(troop[0]);
      info.tot += tr.pre;
      info.troop.push(tr);
    },this);
    return info;
  },
  getTroopType: function(idTroop)
  {
    switch(idTroop)
    {
      case 8: return 1; // Guardia Armata
      case 1: return 1; // Spadaccino
      case 3: return 1; // Picchiere
      case 4: return 1; // Cavaliere
      case 5: return 1; // Arciere a Cavallo
      case 6: return 1; // Lanciere a Cavallo
      case 7: return 1; // Signore della Guerra
      case 11: return 1; // Paladino
      case 12: return 1; // Biga
      case 15: return 1; // Miliziano
      case 2: return 2; // Arciere
      case 9: return 2; // Fromboliere
      case 10: return 2; // Balestriere
      case 16: return 3; // Carro da Guerra
      case 17: return 3; // Catapulta
      case 100: return 3; // Padre Fondatore
    }
    return 3;
  },
  setNumIco: function(troop,tot,num)
  {
    // Il numero di icone è definito così:
    // - ogni truppa difesa ha per forza di cose un icona
    // - se ho icone per tutte le truppe vedo quante icone ha 'di diritto' questo player
    // quindi se per esempio ho diritto a 12 icone, ho solo 4 tipi di truppe, ho 8 icone extra
    // che devono essere distribuite in percentuale
    
    num -= troop.length;
    if ( num > 0)
    {
      var remaning = num;
      var perc = new Array();
      for (var i = 0; i < troop.length; i++)
      {
        var p = (troop[i].pre / tot)*num;
        perc[i] = {};
        perc[i].perc = p;
        perc[i].ico = Math.floor(p);
        perc[i].rest = p-perc[i].ico;
        remaning -= perc[i].ico;
      }

      for (var i = 0; i < remaning; i++)
      {
        var max = {};
        max.val = 0;
        max.id = 0;
        for (var j = 0; j < perc.length; j++)
        {
          if (perc[j].rest > max.val)
          {
            max.val = perc[j].rest;
            max.id = j;
          }
        }
        perc[max.id].rest = 0;
        perc[max.id].ico++;
      }

      for (var i = 0; i < troop.length; i++)
        troop[i].ico = perc[i].ico+1;
    }
    else
    {
      for (var i = 0; i < troop.length; i++)
        troop[i].ico = 1;
    }
  },
  deploy: function(troop,div)
  {
    // Pulisco i 3 div
    div.l1.update('');
    div.l2.update('');
    div.l3.update('');
     
    // Separo le truppe per tipo
    var unit = {};
    unit.l1 = new Array();
    unit.l2 = new Array();
    unit.l3 = new Array();
       
    // Categorizzo le truppe in base alla loro posizione
    for (var i = 0; i < troop.length; i++)
    {
      var tr = troop[i];
      if (tr.pre > 0)
      {
        var target = tr.type;
        for (var j = 0; j < tr.ico; j++)
        {
          // Devo verificare se ci sta o devo posizionarlo altrove
          if (target == 1)
            unit.l1.push(tr);
          else if (target == 2)
            unit.l2.push(tr);
          else
            unit.l3.push(tr);    
        }  
        
      }
    }
     
    // Se non c'è nessuno nella linea 0, scalo di 1, e così anche per la linea 2
    // in modo che le prime linee siano sempre occupate
    if (unit.l1.length <= 0)
    {
      unit.l1 = unit.l2;
      unit.l2 = unit.l3;
      unit.l3 = new Array();
    }
    // Verifico un altra volta, c'è il caso in cui era tutto nel 3, quindi dev fare un altro passaggio
    if (unit.l1.length <= 0)
    {
      unit.l1 = unit.l2;
      unit.l2 = unit.l3;
      unit.l3 = new Array();
    }
    // Potrei aver l'1 pieno e il 3 pieno, ma non il 2
    if (unit.l2.length <= 0)
    {
      unit.l2 = unit.l3;
      unit.l3 = new Array();
    }
    console.log('post unit',unit);
     
    var count = {};
    count.l1 = 0;
    count.l2 = 0;

    // Posiziono le varie truppe nelle singole linee
    for (var i = 0; i < unit.l1.length; i++)
    {
      if (count.l1 < this.options.maxLine)
      {
        this.addTroop(unit.l1[i],div.l1);
        count.l1++;
      }
      else
      {
        this.addTroop(unit.l1[i],div.l2);
        count.l2++;
      }
    }
    
    for (var i = 0; i < unit.l2.length; i++)
    {
      if (count.l2 < this.options.maxLine)
      {
        this.addTroop(unit.l2[i],div.l2);
        count.l2++;
      }
      else
        this.addTroop(unit.l2[i],div.l3);
    }
    
    for (var i = 0; i < unit.l3.length; i++)
    {
      this.addTroop(unit.l3[i],div.l3);
    }
  },
  addTroop: function(troop,container)
  {
    var div = new Element('div');
    var num = Math.floor(troop.pre / troop.ico);
    div.update(troop.id+'|'+num+'|'+troop.type);
    container.insert(div);
  },
};

function onLoadMess()
{
	Mess.observe();
}
Event.observe(window, 'load', onLoadMess);







/*
Class: Scroller
    Adds a scrollbar to a specific div. The scrollbar is implemented using a Script.aculo.us slider.
    The class reparents the original div, creates a slider and ties the reparented div to the slider,
    setting any properties necessary on the divs to make it all work. The scrollbar can be styled using
    CSS. The track of the scrollbar has class 'scroll-track', 'scroll-track-top' and 'scroll-track-bot',
    the thumb has class 'scroll-handle', 'scroll-handle-top' and 'scroll-handle-bot'.
    
properties:
    myIndex - an integer used to generate a unique ID for use in, for example, div ids.
    outerBox - the div that holds the scrollpane + scrollbar
    innerBox - the div that holds the scrollpane
    innerHeight - the height of the inner box.
    viewportHeight - the height of the view onto the scrolled div.
    track - a div that holds the script.aculo.us slider (the scrollbar)
    trackHeight - the height of the slider
    handle - the div for the 'thumb' of the scrollbar
    handleHeight - the height of the thumb
    slider - the script.aculo.us slider itself
    ieDecreaseBy - a fudge factor used when calculating the width of innerBox
    
*/
var Scroller = Class.create();

/*
property: Scroller.ids
    A cache of Scrollers indexed by the ID of the original div.
 */
Scroller.ids = new Object();

/*
property: Scroller.i
    A unique ID generator.
 */
Scroller.i = 0;


Scroller.prototype = {
    /*
    constructor: initialize 
        Wrap the passed div in a scrollpane.
    
    parameters: 
        el - the div to add a scrollbar to.
     */
  initialize: function(el) {
    this.outerBox = el;
    this.decorate();
  },
  
  /*
  function: decorate  
    create the necessary elements to implement the scrollbar and wire up events.
   */
  decorate: function() {
    $(this.outerBox).makePositioned(); // Fix IE
    
    // Seed a unique ID
    Scroller.i = Scroller.i + 1;
    this.myIndex = Scroller.i;
    
    //wrap the existing content in an intermediate inner box
    this.innerBox = document.createElement("DIV");
    this.innerBox.className="scroll-innerBox";
    $(this.innerBox).makePositioned();  // Fix IE
    this.innerBox.style.cssFloat=this.innerBox.style.styleFloat='left'; // Need the scrollbar to appear next to the scrollpane
    this.innerBox.id="scroll-innerBox-"+Scroller.i;
    this.innerBox.style.top = "0px";
    
    //Transfer the contents of Outer Box to Inner Box
    while (this.outerBox.hasChildNodes()) {
        this.innerBox.appendChild(this.outerBox.firstChild);
    }
    this.innerBox.style.overflow="hidden";
    //turn off scrolling on the outer div
    this.outerBox.style.overflow="hidden";

    // create a track
    this.track=document.createElement('div');
    this.track.className="scroll-track";
    $(this.track).makePositioned();
    this.track.style.cssFloat=this.track.style.styleFloat='left';
    this.track.id="scroll-track-"+Scroller.i;
    // Fix IE line-height bug. Sigh.
    this.track.appendChild(document.createComment(''));

    // Create the top button
    this.tracktop=document.createElement('div');
    this.tracktop.className="scroll-track-top";
    $(this.tracktop).makePositioned();
    this.tracktop.style.cssFloat=this.tracktop.style.styleFloat='left';
    this.tracktop.id="scroll-track-top-"+Scroller.i;
    // Fix IE line-height bug. Sigh.
    this.tracktop.appendChild(document.createComment(''));
    
    // Create the bottom button
    this.trackbot=document.createElement('div');
    this.trackbot.className="scroll-track-bot";
    $(this.trackbot).makePositioned();
    this.trackbot.style.cssFloat=this.trackbot.style.styleFloat='left';
    this.trackbot.id="scroll-track-bot-"+Scroller.i;
    // Fix IE line-height bug. Sigh.
    this.trackbot.appendChild(document.createComment(''));

    // Create the handle
    this.handle=document.createElement('div');
    this.handle.className="scroll-handle-container";
    this.handle.id="scroll-handle-container"+Scroller.i;

    // Create the handle middle
    this.handle_middle=document.createElement('div');
    this.handle_middle.className="scroll-handle";
    $(this.handle_middle).makePositioned();
    this.handle_middle.id="scroll-handle-"+Scroller.i;
    // Fix IE line-height bug. Sigh.
    this.handle_middle.appendChild(document.createComment(''));

    // Create the handle top cap
    this.handletop=document.createElement('div');
    this.handletop.className="scroll-handle-top";
    $(this.handletop).makePositioned();
    this.handletop.id="scroll-handle-top-"+Scroller.i;
    // Fix IE line-height bug. Sigh.
    this.handletop.appendChild(document.createComment(''));

    // Create the handle bottom cap
    this.handlebot=document.createElement('div');
    this.handlebot.className="scroll-handle-bot";
    $(this.handlebot).makePositioned();
    this.handlebot.id="scroll-handle-bot-"+Scroller.i;
    // Fix IE line-height bug. Sigh.
    this.handlebot.appendChild(document.createComment(''));

    this.track.hide();
    this.tracktop.hide();
    this.trackbot.hide();

    this.outerBox.appendChild(this.innerBox);
    this.outerBox.appendChild(this.tracktop);
    this.handle.appendChild(this.handletop);
    this.handle.appendChild(this.handle_middle);
    this.handle.appendChild(this.handlebot);
    this.track.appendChild(this.handle);
    this.outerBox.appendChild(this.track);
    this.outerBox.appendChild(this.trackbot);

    this.slider = new Control.Slider($(this.handle).id, $(this.track).id, {axis:'vertical',
                                     minimum: 0,
                                     maximum: $(this.outerBox).clientHeight});
    this.slider.options.onSlide = this.slider.options.onChange = this.onChange.bind(this);
    setTimeout(this.resetScrollbar.bind(this, false), 10);

    this.domMouseCB = this.MouseWheelEvent.bindAsEventListener(this, this.slider);
    this.mouseWheelCB = this.MouseWheelEvent.bindAsEventListener(this, this.slider);
    this.trackTopCB = this.tracktopEvent.bindAsEventListener(this, this.slider);
    this.trackBotCB = this.trackbotEvent.bindAsEventListener(this, this.slider);
    
    //Events control
    $(this.outerBox).observe('DOMMouseScroll', this.domMouseCB); // Mozilla
    $(this.outerBox).observe('mousewheel', this.mouseWheelCB);// IE/Opera
    $(this.tracktop).observe('mousedown', this.trackTopCB);
    $(this.trackbot).observe('mousedown', this.trackBotCB);
  },
  
  release: function() {
    $(this.outerBox).stopObserving('DOMMouseScroll', this.domMouseCB);
    $(this.outerBox).stopObserving('mousewheel', this.mouseWheelCB);// IE/Opera
    $(this.tracktop).stopObserving('mousedown', this.trackTopCB);
    $(this.trackbot).stopObserving('mousedown', this.trackBotCB);
  },
  
  /*
  function: resetScrollbar  
    Re-calculate the geometry of the scrollbar. Typically called from an event handler.
    
    args:   
        repeat - if true, set timer to re-calculate to fix IE bug on resize window.
   */
  resetScrollbar: function(repeat) {
        this.track.hide();
        this.tracktop.hide();
        this.trackbot.hide();
        this.enableScroll = false;
        this.innerHeight = $(this.outerBox).clientHeight;
        this.innerBox.style.height = this.innerHeight + "px";
        var newWidth = $(this.outerBox).clientWidth;

        var tth = Element.getStyle(this.tracktop,"height");
        if (tth)
           tth = tth.replace("px","");
        else
           tth = 0;
    
        var hth = Element.getStyle(this.handletop,"height");
        if (hth)
           hth = hth.replace("px","");
        else
           hth = 0;
    /*
        if (this.innerHeight < this.innerBox.scrollHeight) {
        */
            this.viewportHeight = this.innerHeight - tth*2; // Cronos fix, mi permette di shiftare di 20 sotto in modo che nn si taglia secco sul fondo
            this.slider.trackLength = this.viewportHeight;
            this.track.style.height = this.viewportHeight + "px";   
                
            this.handleHeight = Math.round(this.viewportHeight * this.innerHeight / this.innerBox.scrollHeight);    
            if(this.handleHeight < (hth*2))
                this.handleHeight = (hth*2);
            if (this.handleHeight < 10)
                 this.handleHeight = 10;
            this.handle.style.height = this.handleHeight + "px";
            this.handle_middle.style.height = this.handleHeight - hth*2 + "px";
            this.handletop.style.height = hth + "px";
            this.slider.handleLength = this.handleHeight;
            
            this.track.style.display = 'inline';
            this.tracktop.style.display = 'inline';
            this.trackbot.style.display = 'inline';
            this.ieDecreaseBy = 1;   // Firefox seems to have an off-by one error, so allow for it.
            if (this.outerBox.currentStyle) {
                var borderWidth = this.outerBox.currentStyle["borderWidth"].replace("px","");
                if(!isNaN(borderWidth)) {
                    this.ieDecreaseBy = (borderWidth) * 2;
                }
            }
            newWidth = ($(this.outerBox).clientWidth - $(this.track).clientWidth - this.ieDecreaseBy);
            this.enableScroll = true;
        // }
        //Set the width of of the scrollpane (aka innerBox).
        this.innerBox.style.width = newWidth + "px";
        //Fix IE resize event Bug 
        if(repeat) {
            setTimeout(this.resetScrollbar.bind(this, false), 10);
        }
  },
  
    //Mouse wheel code from http://adomas.org/javascript-mouse-wheel/
    MouseWheelEvent: function(event, slider) {
        var delta = 0;
        if (!event) //For IE.
            event = window.event;
        if (event.wheelDelta) { //IE/Opera.
            delta = event.wheelDelta / 120;
            /*if (window.opera) //In Opera 9, delta differs in sign as compared to IE
                delta = -delta;   But it isn't necessary with Opera v9.51*/
        } else if (event.detail) { //Mozilla case
            delta = -event.detail / 3;
        }
        if (delta)
            slider.setValueBy(-delta / 10);
        Event.stop(event);
    },

    trackbotEvent: function(event, slider) {
        if (Event.isLeftClick(event)) { 
            slider.setValueBy(0.2);
            Event.stop(event);
        }
    },

    tracktopEvent: function(event, slider) {
        if (Event.isLeftClick(event)) {
            slider.setValueBy(-0.2);
            Event.stop(event);
        }
    },

  /*
  function: onChange  
    Called when the script.aculo.us slider has changed (i.e. when it has been dragged). Scroll the inner box.
    
    args:   
        val - not used.
   */
    onChange: function(val) {
        if(this.enableScroll)
            this.innerBox.scrollTop = Math.round (val * (this.innerBox.scrollHeight-this.innerBox.offsetHeight));
    }
};

/*
function: Scroller.setAll
    Search for divs of the class 'makeScroll' and wrap them in a Scroller.
 */
Scroller.setAll = function () {
    $$('.makeScroll').each(function(item) {
        Scroller.ids[item.id] = new Scroller(item);
    });
};

/*
function: Scroller.reset
    If the passed element has class 'makeScroll', wrap it in a Scroller.
 */
Scroller.reset = function (body_id) {
    if ($(body_id).className.match(new RegExp("(^|\\s)makeScroll(\\s|$)"))) {
       if (Scroller.ids[body_id])
           Scroller.ids[body_id].release();
           
        Scroller.ids[body_id] = new Scroller($(body_id));
    }
};

/*
property: Scroller.updateAll
    Reset all of the scrollbars.
 */
Scroller.updateAll = function () {
    $H(Scroller.ids).each(function(pair) {
        Scroller.ids[pair.key].resetScrollbar(true);
    });
};