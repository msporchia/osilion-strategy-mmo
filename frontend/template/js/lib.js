var Cookie = {
	set: function(name,value,seconds){
		if(seconds){
			var d = new Date();
			d.setTime(d.getTime() + (seconds * 1000));
			var expiry = '; expires=' + d.toGMTString();
		}else
			var expiry = '';
		document.cookie = name + "=" + value + expiry + "; path=/";
	},
	get: function(name){
		var nameEQ = name + "=";
		var ca = document.cookie.split(';');
		for(var i = 0; i < ca.length; i++){
			var c = ca[i];
			while(c.charAt(0) == ' ')
				c = c.substring(1,c.length);
			if(c.indexOf(nameEQ) == 0)
				return c.substring(nameEQ.length,c.length);
		}
		return null;
	},
	unset: function(name){
		Cookie.set(name,'',-1);
	}
};

Cache = {
	cache : $H(),
	fetch: function(url,funct,addFunct)
	{
		var output = Cache.cache.get(url);
		if (output)
		{
			if (Object.isFunction(funct))
				funct(output,true);
			else if ($(funct))
				$(funct).innerHTML = output;
			else
				console.log('CACHE: '+funct+' non esiste..');
			if (Object.isFunction(addFunct))
				addFunct(output);
		}
		else
		{
			new Ajax.Request(url,
			{
				onSuccess: function(transport)
				{
					var output = transport.responseText;
					Cache.cache.set(url,output);
					if (Object.isFunction(funct))
						funct(output,false);
					else if ($(funct))
						$(funct).innerHTML = output;
					else
						console.log('CACHE: '+funct+' non esiste..');

					if (Object.isFunction(addFunct))
						addFunct(output);
				},asynchronous:true
			});
		}
	},
	invalidate: function(url)
	{
		Cache.cache.unset(url)
	}
}

Timer = Class.create();
Timer.prototype =
{
  initialize: function(options)
	{
    var options = Object.extend(
		{
			ajaxUpdate : true,
			updateTime: 1000,
			slowTime : 5,
			fastClass: 'decrementaFast',
			slowClass: 'decrementa',
			ajaxUpdateAttr: 'ajaxUpdate',
			updateFunction: updateAll
		}, options || {});
		this.options = options;

    this.interval = '';
		this.checkStatus();
  },

	checkStatus: function()
	{
		this.fastTimer = [];
		this.slowTimer = [];
		this.slowCount = 0;
		var classe = this;
		this.slowTimerNum = 0;
		this.fastTimerNum = 0;

		// Calcolo l'orario attuale
		var date = new Date();
		var now = Math.floor(date.getTime()/1000);

		// Estraggo tutti i timer "fast"
		$$("."+this.options.fastClass).each(function(span)
		{
			// Verifico se c'è già l'end timer assegnato
			var endTime = span.readAttribute('endTime');
			// Se non c'è mi baso sul tempo che c'è scritto
			if (endTime == null)
			{
				// Il timer finirà tra "x tempo" + orario attuale
				endTime = Number(now)+Number(fromTimeFormat(span.innerHTML));
				// Me lo segno, così se devo fare 1 update non devo ricalcolarlo ( introducendo errori )
				span.writeAttribute('endTime',endTime);
			}
			// Aggiungo il timer all'array
			var timer = {};
			timer.elem = span;
			timer.endTime = endTime;
			timer.end = false;

			// Verifico se su questo timer, alla sua fine, devo fare 1 update
			var ajaxUpdate = span.readAttribute(classe.options.ajaxUpdateAttr);
			if (ajaxUpdate != null)
				timer.ajaxUpdate = true;
			else
				timer.ajaxUpdate = false;

			classe.fastTimer.push(timer);
		});

		// Estraggo tutti i timer "slow"
		$$("."+this.options.slowClass).each(function(span)
		{
			// Verifico se c'è già l'end timer assegnato
			var endTime = span.readAttribute('endTime');
			// Se non c'è mi baso sul tempo che c'è scritto
			if (endTime == null)
			{
				// Il timer finirà tra "x tempo" + orario attuale
				endTime = Number(now)+Number(fromTimeFormat(span.innerHTML));
				// Me lo segno, così se devo fare 1 update non devo ricalcolarlo ( introducendo errori )
				span.writeAttribute('endTime',endTime);
			}
			// Aggiungo il timer all'array
			var timer = {};
			timer.elem = span;
			timer.endTime = endTime;
			timer.end = false;

			// Verifico se su questo timer, alla sua fine, devo fare 1 update
			var ajaxUpdate = span.readAttribute(classe.options.ajaxUpdateAttr);
			if (ajaxUpdate != null)
				timer.ajaxUpdate = true;
			else
				timer.ajaxUpdate = false;

			classe.slowTimer.push(timer);
		});

		this.slowTimerNum = this.slowTimer.length;
		this.fastTimerNum = this.fastTimer.length;

		// Quando ho finito, do lo start
		this.start();
	},

	stop: function()
	{
		clearInterval(this.interval);
	},

	start: function()
	{
		this.interval = setInterval(this.update.bind(this),this.options.updateTime);
	},

	updateAjax: function()
	{
		this.options.updateFunction();
	},

	update: function()
	{
		var slowTime = false;
		var ajaxUpdate = false;
		var date = new Date();
		var diffTime = 0;

		// Calcolo l'orario attuale ( tanto mi serve.. non è che costi molto )
		// potenzialmente si potrebbe fare un controllo che se ho solo slow e non sono
		// nella fase slow non lo faccio.. ma probabilmente costa di più nel caso medio
		var now = Math.floor(date.getTime()/1000);

		// Verifico se è tempo di aggiornare i timer slow
		if ((this.slowCount+1) == this.options.slowTime)
			slowTime = true;

		if (this.fastTimerNum > 0)
			for (var i = 0; i < this.fastTimer.length; i++)
			{
				// Verifico che non sia finito
				if (!this.fastTimer[i].end)
				{
					// Se ho ancora da fare, aggiorno, altrimenti concludo e decremento
					// il numero di timer fast
					diffTime = this.fastTimer[i].endTime-now;
					if (diffTime >= -1)
					{
						if (diffTime > 0)
							this.fastTimer[i].elem.textContent = toTimeFormat(diffTime);
						else
							this.fastTimer[i].elem.textContent = '';
					}
					else
					{
						// Questo timer è concluso
						this.fastTimer[i].elem.textContent = '';
						this.fastTimer[i].end = true;
						this.fastTimerNum--;

						// Se alla sua fine dovevo aggiornare con ajax, procedo
						if (this.fastTimer[i].ajaxUpdate)
							ajaxUpdate = true;
					}
				}
			}

		// Se è tempo di aggiornarli ( e ho almeno qualcosa da aggiornare )
		if ((slowTime) && (this.slowTimerNum > 0))
			for (var i = 0; i < this.slowTimer.length; i++)
			{
				// Verifico che non sia finito
				if (!this.slowTimer[i].end)
				{
					// Se ho ancora da fare, aggiorno, altrimenti concludo e decremento
					// il numero di timer slow
					diffTime = this.slowTimer[i].endTime-now;
					if (diffTime > 0)
						this.slowTimer[i].elem.textContent = toTimeFormat(diffTime);
					else
					{
						this.slowTimer[i].elem.textContent = '';
						this.slowTimer[i].end = true;
						this.slowTimerNum--;

						// Se alla sua fine dovevo aggiornare con ajax, procedo
						if (this.slowTimer[i].ajaxUpdate)
							ajaxUpdate = true;
					}
				}
			}

		// Incremento il contatore ( in modulo ) che mi dirà quando è il caso di aggiornare
		// i timer slow
		this.slowCount = (this.slowCount+1)%(this.options.slowTime);

		// Se non devo più aggiornare nulla.. mi fermo
		if ((this.slowTimerNum == 0) && (this.fastTimerNum == 0))
			this.stop();

		// Verifico se devo fare 1 update ajax
		if (ajaxUpdate)
			this.updateAjax();
	}
}

Resources = Class.create();
Resources.prototype =
{
  initialize: function(options)
	{
    var options = Object.extend(
		{
			updateTime : 300
		}, options || {});
		this.options = options;

		var date = new Date();
		var now = Math.floor(date.getTime()/1000);
		this.startTime = now;
		this.countActiveRes = 4;

    this.interval = '';
		this.res = [];
		this.res[0] = this.compileRes(argilla,'r_2_r');
		this.res[1] = this.compileRes(pietra,'r_3_r');
		this.res[2] = this.compileRes(ferro,'r_4_r');
		this.res[3] = this.compileRes(legno,'r_5_r');

		this.start();
  },

	compileRes: function(res,update)
	{
		var risorsa = {};

		res.iniziali = Number(res.stato);
		res.mag_iniziale = Number(res.mag);
		res.pieno_iniziale = Number(res.pieno);

		risorsa.update = $(update);
		risorsa.res = res;

		// Verifico che produca qualcosa, altrimenti non ha senso aggiornarla
		// Faccio il controllo qui perchè è molto raro che succeda ed è superfluo farlo ad ogni ciclo
		if (res.produzione > 0)
			risorsa.stop = false;
		else
		{
			this.countActiveRes--;
			risorsa.stop = true;
		}
		return risorsa;
	},

	checkStatus: function(res)
	{
		// Segno che tutti i calcoli devono partire da ora
		var date = new Date();
		var now = Math.floor(date.getTime()/1000);
		this.startTime = now;
		this.countActiveRes = 4;

		// Aggiorno le nuove risorse con quello che mi hanno passato
		argilla.stato = Number(res.argilla);
		argilla.iniziali = Number(res.argilla);
		argilla.produzione = Number(res.prod_argilla);
		argilla.max = Number(res.max_argilla);
		argilla.mag = Number(res.mag_argilla);
		argilla.max_mag = Number(res.max_mag_argilla);
		argilla.mag_iniziale = Number(res.mag_argilla);
		argilla.tempo = Number(res.t_argilla);
		argilla.pieno_iniziale = Number(res.t_argilla);

		ferro.stato = Number(res.ferro);
		ferro.iniziali = Number(res.ferro);
		ferro.produzione = Number(res.prod_ferro);
		ferro.max = Number(res.max_ferro);
		ferro.mag = Number(res.mag_ferro);
		ferro.max_mag = Number(res.max_mag_ferro);
		ferro.mag_iniziale = Number(res.mag_ferro);
		ferro.pieno = Number(res.t_ferro);
		ferro.pieno_iniziale = Number(res.t_ferro);

		legno.stato = Number(res.legno);
		legno.iniziali = Number(res.legno);
		legno.produzione = Number(res.prod_legno);
		legno.max = Number(res.max_legno);
		legno.mag = Number(res.mag_legno);
		legno.max_mag = Number(res.max_mag_legno);
		legno.mag_iniziale = Number(res.mag_legno);
		legno.tempo = Number(res.t_legno);
		legno.pieno_iniziale = Number(res.t_legno);

		pietra.stato = Number(res.pietra);
		pietra.iniziali = Number(res.pietra);
		pietra.produzione = Number(res.prod_pietra);
		pietra.max = Number(res.max_pietra);
		pietra.mag = Number(res.mag_pietra);
		pietra.max_mag = Number(res.max_mag_pietra);
		pietra.mag_iniziale = Number(res.mag_pietra);
		pietra.tempo = Number(res.t_pietra);
		pietra.pieno_iniziale = Number(res.t_pietra);

		// Verifico che produca qualcosa, altrimenti non ha senso aggiornarla
		// Faccio il controllo qui perchè è molto raro che succeda ed è superfluo farlo ad ogni ciclo
		for (var i = 0; i < 4; i++)
		{
			if (this.res[i].res.produzione > 0)
				this.res[i].stop = false;
			else
			{
				this.res[i].stop = true;
				this.countActiveRes--;
			}
			this.updateResource(this.res[i].update,this.res[i].res.stato,this.res[i].res.max);
		}

		// Riparto, mi sono fermato se ho visto che i magazzini erano pieni
		this.start();
	},

	stop: function()
	{
		clearInterval(this.interval);
	},

	start: function()
	{
		this.interval = setInterval(this.update.bind(this),this.options.updateTime);
	},


	update: function()
	{
		// Calcolo lo stato attuale
		var date = new Date();
		var now = Math.floor(date.getTime()/1000)-1;

		for (var i = 0; i < 4; i++)
		{
			if (!this.res[i].stop)
			{
				var ris = this.res[i].res;

				// Data la differenza e la produzione, do una stima delle risorse prodotte
				var prodotte = (ris.produzione*(now-this.startTime))/3600;
				if (prodotte < 0)
					prodotte = 0;

				var salvo = prodotte*0.4;
				prodotte -= salvo;

				if (ris.mag_iniziale < ris.max_mag)
				{
					if (prodotte > (ris.max_mag-ris.mag_iniziale))
					{
						prodotte -= (ris.max_mag-ris.mag_iniziale);
						ris.mag = ris.max_mag;
					}
					else
					{
						ris.mag = ris.mag_iniziale + parseFloat(prodotte);
						prodotte = 0;
					}
				}
				ris.stato = ris.iniziali + parseFloat(parseFloat(salvo) + parseFloat(prodotte));
				// Se supero il limite limito
				if (ris.stato > ris.max)
				{
					// Mi fermo con questa risorsa ( è già al limite.. dove vuoi che vada.. )
					this.res[i].stop = true;
					// this.countActiveRes--;
					ris.stato = ris.max;
				}

				if (ris.mag > ris.max_mag)
					ris.mag = ris.max_mag;

				ris.pieno = ris.pieno_iniziale-(now-this.startTime);
				if (ris.pieno < 0)
					ris.pieno = 0;

				// Aggiorno i dati
				this.updateResource(this.res[i].update,ris.stato,ris.pieno);
			}
		}

		// Se tutte le risorse sono arrivate alla fine, mi fermo
		if (this.countActiveRes == 0)
			this.stop();
	},

	updateResource: function(update,risorse,pieno)
	{
		if (pieno < 3600) 	// 1 ora, rosso
			update.innerHTML = '<font color="#ff2e2e">'+numberFormat(risorse,0)+'</font>';
		else if (pieno < 14400)	// 4 ore, arancio
			update.innerHTML = '<font color="#ffab3e">'+numberFormat(risorse,0)+'</font>';
		else if (pieno < 28800)	// 8 ore, giallo
			update.innerHTML = '<font color="#f0ed4c">'+numberFormat(risorse,0)+'</font>';
		else
			update.innerHTML = numberFormat(risorse,0);
		update.innerHTML += '<br>'+toTimeFormat(pieno);
	}

}

Percentuale = Class.create();
Percentuale.prototype =
{
  initialize: function(container,barra,percent, options)
	{
    var options = Object.extend(
		{
			ajaxUpdate : true,
			updateTime : 1000,
			updateFunction: updateAll
		}, options || {});
		this.options = options;

    this.interval = '';
		this.containerName = container;
		this.barraName = barra;
		this.percName = percent;

		this.checkStatus();
  },

	checkStatus: function()
	{
		this.container = $(this.containerName);
		this.barra = $(this.barraName);
		this.perc = $(this.percName);
		var date = new Date();
		var now = Math.floor(date.getTime()/1000);
		// Se manca qualcosa, esco
		if (!this.barra || !this.perc || !this.container)
			return;

		this.totWidth = this.container.getWidth();
		this.oldVal = 0;
		this.end = 0;
		this.total = 0;

		// Estraggo i dati dal contenitore
		this.total = this.container.readAttribute('totalTime');
		this.end = now+(Number(this.container.readAttribute('endTime')));
		// Quando ho finito, do lo start
		this.start();
	},

	stop: function()
	{
		clearInterval(this.interval);
	},

	start: function()
	{
		this.interval = setInterval(this.update.bind(this),this.options.updateTime);
	},

	updateAjax: function()
	{
		this.options.updateFunction();
	},

	update: function()
	{
		// Calcolo la percentuale
		var date = new Date();
		var now = Math.floor(date.getTime()/1000);
		// ServerTime è definito in header.tpl
		var perc = Math.floor((1-((this.end-now)/this.total))*1000)/10;
		if (perc > 100)
		{
			// Se ho finito stoppo

			this.stop();
			// Se devo aggiornare dopo che ho finito la costruzione, aggiorno
			if (this.options.ajaxUpdate)
				this.updateAjax();
			perc = 100;
		}

		// Aggiorno lo stato della percentuale nel campo numerico
		if (perc < 100)
			this.perc.update(numberFormat(perc,1)+'%');
		else
			this.perc.update('100%');


		// Calcolo quanto deve divenir larga la barra
		var larghezza = (this.totWidth*perc/100);
		// Aggiorno la larghezza della barra
		this.barra.style.width = larghezza+'px';
	}
}

ProtoCheck = Class.create({
   initialize: function(options) {
      this.options = {
         checkClass:             'check',
         radioClass:             'radio',
         checkOnClass:           'pc_checked',
         checkOffClass:          'pc_unchecked',
         radioOnClass:           'pc_radio_checked',
         radioOffClass:          'pc_radio_unchecked',
         checkOnDisabledClass:   'pc_check_checked_disabled',
         checkOffDisabledClass:  'pc_check_unchecked_disabled',
         radioOnDisabledClass:   'pc_radio_checked_disabled',
         radioOffDisabledClass:  'pc_radio_unchecked_disabled',
         focusClass:             'pc_focus'
      };
      Object.extend(this.options, options || { });
      this.classez               = [];
      this.disClassez            = [];
      this.classez.checkbox      = {"on": this.options.checkOnClass, "off": this.options.checkOffClass};
      this.disClassez.checkbox   = {"on": this.options.checkOnDisabledClass, "off": this.options.checkOffDisabledClass};
      this.classez.radio         = {"on": this.options.radioOnClass, "off": this.options.radioOffClass};
      this.disClassez.radio      = {"on": this.options.radioOnDisabledClass, "off": this.options.radioOffDisabledClass};
      var elements = $$("label."+this.options.checkClass).concat($$("label."+this.options.radioClass));
      elements.each(function(label) {
         var element = label.down();
         element.setStyle({position:'absolute',left:'-9999px'});
         if (element.checked) {
            this.check(element, label);
         } else {
            this.uncheck(element, label);
         }
         if (!element.disabled) {
            element.observe("click", function(ev) {
               this.click(ev);
            }.bind(this));
            element.observe("focus", function(ev) {
               this.focus(ev);
            }.bind(this));
            element.observe("blur", function(ev) {
               this.blur(ev);
            }.bind(this));
            if (this.fixIE) {
               label.observe("click", function(ev) {
                  this.clickIE6(ev);
               }.bind(this));
            }
         }
      }.bind(this));
   },
   fixIE: (function(agent){
      var version = new RegExp('MSIE ([\\d.]+)').exec(agent);
      return version ? (parseFloat(version[1]) <= 6) : false;
   })(navigator.userAgent),
   check: function(element, label) {
      var css = element.disabled ? this.disClassez[element.type] : this.classez[element.type];
      label.addClassName(css.on).removeClassName(css.off);
   },
   uncheck: function(element, label) {
      var css = element.disabled ? this.disClassez[element.type] : this.classez[element.type];
      label.addClassName(css.off).removeClassName(css.on);
   },
   focus: function(ev) {
      var label = ev.element().up();
      label.addClassName(this.options.focusClass);
   },
   blur: function(ev) {
      var label = ev.element().up();
      label.removeClassName(this.options.focusClass);
   },
   click: function(ev) {
      var element = ev.element();
      var label = element.up();
      this.update(ev, element, label);
   },
   clickIE6: function(ev) {
      var label = ev.element();
      if (label.nodeName == "LABEL") {
         var element = label.down();
         element.click();
      }
   },
   update: function(ev, element, label) {
      if (label.hasClassName(this.options.checkClass)) {
         if (element.checked) {
            this.check(element, label);
         } else {
            this.uncheck(element, label);
         }
      }
      if (label.hasClassName(this.options.radioClass)) {
         $$("input[name="+element.name+"]").each(function(but) {
            if (element != but) {
               this.uncheck(but, but.up());
            }
         }.bind(this));
         this.check(element, label);
      }
      element.focus();
   }
});

function numberFormat(number,decimali)
{
	number *= 1;
  number = number.toFixed(decimali)
	number += '';
	x = number.split('.');
	x1 = x[0];
	x2 = x.length > 1 ? ',' + x[1] : '';
	var rgx = /(\d+)(\d{3})/;
	while (rgx.test(x1)) {
		x1 = x1.replace(rgx, '$1' + '.' + '$2');
	}
	return x1 + x2;
}

function toTimeFormat(sec)
{
	var day = Math.floor(sec / (24*3600));
	var hs = Math.floor(sec / 3600 % 24);
	var min = Math.floor(sec  / 60 % 60);
	var seg = Math.floor(sec / 1 % 60);

	time = '';
	if(day != 0){ time += day+'g ';}
	if (min < 10)
		min = '0'+min;
	if (seg < 10)
		seg = '0'+seg;
	time += hs+':'+min+':'+seg;
	return time;

	if(hs != 0){ time += hs+'h ';}
	if(min != 0){ time += min+'m ';}
	time += seg+'s';

	return time;
}

function fromTimeFormat(time)
{
	if (time.indexOf('g') >= 0)
	{
		var daySep = time.split(" ");
		var day = daySep[0];
		var time = daySep[1];
		var numDay = day.replace('g','');
		var timeSep = time.split(":");
		return numDay*24*3600 + timeSep[0]*3600 + timeSep[1]*60 + Number(timeSep[2]);
	}
	else
	{
		var timeSep = time.split(":");
		return timeSep[0]*3600 + timeSep[1]*60 + Number(timeSep[2]);
	}
}

// Redirect  ( semplice alias )
function redirect(url)
{
	document.location.href = url;
}
// Refresh della pagina ( semplice alias )
function refresh()
{
	document.location.reload();
}

function getSelected(type,name)
{
  return $$('input:checked[type="'+type+'"][name="'+name+'"]').pluck('value');
}

function consoleLog(t)
{
	if (console)
		console.log(t);
}

function updateAll()
{
	var source = 'village.php?mode=update&actualMode='+actualMode;
	if ((actualMode == 'anormale') || (actualMode == 'agrafico'))
		var source = 'avillage.php?mode=update&actualMode='+actualMode;

	new Ajax.Request(source,
	{
		onSuccess: updateFields,
		asynchronous:true
	});
}

function updateFields(transport)
{
	try
	{
		// Estraggo tramite json le informazioni che mi passa
		up = transport.responseText.evalJSON(true);

		// Se mi da qualche info c'è stato qualche errore, lo mostro
		if (up.info != undefined)
		{
			new ToolTip.Message(up.info);
			return;
		}

		// Li fermo, in modo che durante l'update non cerchino di puntare ad elementi
		// che non esistono o similare
		percent.stop();
		timer.stop();
		infotip.destroy();


		// Coda grafica
		if ((up.gtail != undefined) && ($('gtail')))
			$('gtail').update(up.gtail);
		// Coda non grafica
		if ((up.tail != undefined) && ($('tail')))
			$('tail').update(up.tail);
		// Coda ricerche
		if ((up.rtail != undefined) && ($('rtail')))
			$('rtail').update(up.rtail);
		// Coda caserma
		if ((up.caserma != undefined) && ($('caserma')))
			$('caserma').update(up.caserma);

		// Edifici grafici
		if ((up.gi != undefined) && ($('gi')))
		{
			var ids = up.ids.split(",");
			ids.each(function (id)
			{
				if ($('gi_'+id))
					$('gi_'+id).update(up.gi[id]);
				if ($('gl_'+id))
					$('gl_'+id).update(up.lev[id]);
			});
			var idsImg = up.idsImg.split(",");
			idsImg.each(function (id)
			{
				if ($('ge_'+id))
					$('ge_'+id).update(up.img[id]);
			});
		}

		// Edifici non grafici
		if (up.build != undefined)
		{
			var ids = up.ids.split(",");
			ids.each(function (id)
			{
				if ($('gi_'+id))
					$('gi_'+id).update(up.build[id]);
			});
		}

		// Ricerche
		if (up.research != undefined)
		{
			var ids = up.ids.split(",");
			ids.each(function (id)
			{
				if ($('gr_'+id))
					$('gr_'+id).update(up.research[id]);
			});
		}

		// Truppe in arrivo
		if ((up.mov != undefined) && ($('movimenti')))
			$('movimenti').update(up.mov);

		// Stato delle risorse
		if (up.res != undefined)
			res.checkStatus(up.res);

		// Aggiorno la quest
		if (up.quest != undefined)
			$('quest').update(up.quest);

		// Truppe presenti
		if ((up.truppe != undefined) && (up.idTruppe != undefined))
		{
			var idsTruppe = up.idTruppe.split(",");
			idsTruppe.each(function (id)
			{
				if ($('tru_'+id))
					$('tru_'+id).update(up.truppe[id]);
			});
		}

		// Faccio ripartire la percentuale di avanzamento
		percent.checkStatus();
		// Faccio ripartire i timer
		timer.checkStatus();
		// Ricreo i tooltip
		infotip.create();
	}
	catch (e)
	{
		console.log(e);
	}
}

function checkAll(master,name)
{
	var value = $(master).checked;
  $$('input:[type="checkbox"][name^="'+name+'"]').each( function(input){input.checked=value;});
}


function maxRes(rArgilla,rPietra,rFerro,rLegno,idCampo)
{
	// Calcolo in base alle risorse quanti ne potrei addestrare
	var min = 999999;
	var minAtt = 0;
	rArgilla = parseInt(rArgilla);
	rPietra = parseInt(rPietra);
	rFerro = parseInt(rFerro);
	rLegno = parseInt(rLegno);

	if (rArgilla > 0)
	{
		minAtt = Math.floor(argilla.stato/rArgilla);
		if (minAtt < min)
			min = minAtt;
	}


	if (rFerro > 0)
	{
		minAtt = Math.floor(ferro.stato/rFerro);
		if (minAtt < min)
			min = minAtt;
	}

	if (rLegno > 0)
	{
		minAtt = Math.floor(legno.stato/rLegno);
		if (minAtt < min)
			min = minAtt;
	}

	if (rPietra > 0)
	{
		minAtt = Math.floor(pietra.stato/rPietra);
		if (minAtt < min)
			min = minAtt;
	}

	if (min == 999999)
		min = 0;

	if (idCampo)
	{
		if ($(idCampo))
			$(idCampo).value = min;
	}
	else
		return min;
}

InfoTipManager = Class.create();
InfoTipManager.prototype =
{
  initialize: function()
	{
		this.tips = $A([]);
		this.create();
	},

	create: function()
	{
		// Elimino se per caso ho già dei tip creati
		this.destroy();

		// Creo tutti i tip
		var classe = this;
		$$('.tt').each(function (link)
		{
			var info = '';
			$A(link.getElementsByTagName('em')).each(function(em){info += em.innerHTML});
			var tip = new ToolTip.Text(link,info);
			classe.tips.push(tip);
		});
		$$(".struinfo").each(function (info)
		{
			var path = '';
			var idStru = $(info).readAttribute('idStru');
			var idRic = $(info).readAttribute('idRic');
			if (idStru !== null)
				path = '/info.php?idStru='+idStru;
			else if (idRic !== null)
				path = '/info.php?idRic='+idRic;
			else
			{
				idStru = $(info).readAttribute('idAllStru');
				idRic = $(info).readAttribute('idAllRic');
				if (idStru !== null)
				  path = '/info.php?idAllStru='+idStru;
			  else
				  path = '/info.php?idAllRic='+idRic;
			}
			var tip = new ToolTip.Alert(info,'',{ajaxUrl:path});
			classe.tips.push(tip);
		})
	},

	destroy: function()
	{
		this.tips.each(function (tip)
		{
			tip.destroy();
		});
		this.tips = $A([]);
	}
}

function aggiornaTooltipRisorse(e,tip,ris,templ)
{
	// Clono l'oggetto in modo da non modificare quello originale
	var risEdit = Object.clone(ris);
	// Sistemo i numeri in formato leggibile
	risEdit.stato = numberFormat(risEdit.stato);
	risEdit.mag = numberFormat(risEdit.mag);
	risEdit.max_mag = numberFormat(risEdit.max_mag);
	risEdit.max = numberFormat(risEdit.max);
	risEdit.produzione = numberFormat(risEdit.produzione);
	risEdit.tPieno = toTimeFormat(risEdit.pieno);
	// Applico il template e aggiorno il tooltip
	tip.updateContent(templ.evaluate(risEdit));
}

function creaTooltipRisorse(ris,idRisorsa,templ)
{
	var tip = new ToolTip.Text(idRisorsa,'..Caricamento..');
	if ($(idRisorsa))
		Event.observe($(idRisorsa), 'mouseover', aggiornaTooltipRisorse.bindAsEventListener('',tip,ris,templ));
}

function addTooltipRisorse()
{
	var html = '';
	html += '<div style="width:300px;" class="tiprisorse">'
	html += '<table>';
	html += '<tr><td width="200px">Diponibile in magazzino</td><th>#{stato}</th>';
	html += '<tr><td>Capacit&agrave; massima magazzino</td><th>#{max}</th></tr>';
	html += '<tr><td>Risorse in viaggio (Raziabili)</td><th>#{mag}</th></tr>';
	html += '<tr><td>Massimo in viaggio (Raziabili)</td><th>#{max_mag}</th></tr>';
	html += '<tr><td>Produzione Oraria</td><th>#{produzione}</th></tr>';
	html += '<tr><td>Pieno tra </td><th>#{tPieno}</td></tr>'
	html += '</table>';
	html += '</div>';

	var templ = new Template(html);

	// Aggiungo i tooltip che compaiono quando si passa sopra alle varie risorse
	creaTooltipRisorse(legno,'r_5',templ);
	creaTooltipRisorse(argilla,'r_2',templ);
	creaTooltipRisorse(ferro,'r_4',templ);
	creaTooltipRisorse(pietra,'r_3',templ);

	// Aggiungo anche il tooltip per la popolazione
	var html = '';
	html += '<div style="width:250px;" class="tiprisorse">'
	html += '<table>';
	html += '<tr><td width="200px">Popolazione Attuale</td><th>'+numberFormat(popolazione.stato)+'</th></tr>';
	html += '<tr><td>Popolazione Massima</td><th>'+numberFormat(popolazione.max)+'</th></tr>';
	html += '<tr><td>Crescita Giornaliera</td><th>'+numberFormat((popolazione.produzione)*24)+'</th></tr>';
	html += '</table>';
	html += '</div>';
	var tip = new ToolTip.Text('r_1',html);

}
