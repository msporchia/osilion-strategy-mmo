// Quando finisce di caricare la pagina
Event.observe(window, 'load', function()
{
  $$(".read").each(function(link)
  {
		link.onclick = function()
    {
			// Verifico se è 1 messaggio o 1 report
			var url = 'messaggi.php?mode=read&id='+link.id.substr(5);
			if (link.id.indexOf('rep') >= 0) url = 'messaggi.php?mode=readReport&id='+link.id.substr(4);
			new Ajax.Request(url,
			{
				onSuccess: function(transport)
				{
					try
					{
						var text = transport.responseText;
						info = text.evalJSON();
						$('mess').update(info.html);
						if (info.json != undefined) rep = new Report(info.json);
						if (info.mess != undefined) updateMess(info.mess.mess,info.mess.rep);
					}
          catch (e)
          {
            $('mess').update(transport.responseText);
          }
				},asynchronous:true
			});
    };
  });
  $$(".unread").each(function(link)
  {
		link.onclick = function()
    {
			link.removeClassName("unread");
			link.addClassName("read");
			// Verifico se è 1 messaggio o 1 report
			var url = 'messaggi.php?mode=read&id='+link.id.substr(5);
			if (link.id.indexOf('rep') >= 0) url = 'messaggi.php?mode=readReport&id='+link.id.substr(4);
			new Ajax.Request(url,
			{
				onSuccess: function(transport)
				{
					try
					{
						var text = transport.responseText;
						info = text.evalJSON();
						$('mess').update(info.html);
						if (info.json != undefined) rep = new Report(info.json);
						if (info.mess != undefined) updateMess(info.mess.mess,info.mess.rep);
					}
          catch (e)
          {
            $('mess').update(transport.responseText);
          }
				},asynchronous:true
			});
				
    };
  });

	$$(".delete").each(function(link)
	{
		link.onclick = function()
    {
				// Verifico se è 1 messaggio o 1 report
			var url = "messaggi.php?mode=delete&id="+link.id.substr(5);
			if (link.id.indexOf('rep') >= 0)
		    url = 'messaggi.php?mode=deleteReport&id='+link.id.substr(4);

			new Ajax.Request
			(
				url,
				{
					onSuccess: function(transport)
					{						
						var tr = $($(link).parentNode);
						var prevTr = tr.previous(0);
						tr.hide();
						prevTr.hide();
						
						var text = transport.responseText;
						try
						{
							up = text.evalJSON();
							if (up.mess != undefined) updateMess(up.mess.mess,up.mess.rep);
						}
						catch (e) { console.log(e); }
					},
					asynchronous:true
				}
			);
		};
	});
});


var rep = '';

Report = Class.create();
Report.prototype =
{
  initialize: function(jsonReport)
	{
		this.idTr = [1,2,3,4,5,6,7,8,9,10,11,12,15,16,17];
		this.actRound = -1;
		this.maxRound = -1;
		this.run = false;
    this.tooBig = false;

		this.round = [];
    if (jsonReport == '')
      this.tooBig = true;
		else
      this.populateRounds(jsonReport);
		this.updateStatus();
    $('r_centr').update('Riassunto');
  },
	
	updateStatus: function()
	{
    if (this.tooBig)
    {
      $('r_ind').addClassName('dis');
      $('r_ind2').addClassName('dis');  
      $('r_av').addClassName('dis');
      $('r_av2').addClassName('dis');  
      $('r_play').addClassName('dis');
      $('r_centr').update('0 / 0');
      return;
    }
    
    // Indietro
    if (this.actRound > 0)
    {
      $('r_ind').removeClassName('dis');
      $('r_ind2').removeClassName('dis');
    }
    else
    {
      $('r_ind').addClassName('dis');
      $('r_ind2').addClassName('dis');  
    }

    // Avanti
    if (this.actRound < this.maxRound)
    {
      $('r_av').removeClassName('dis');
      $('r_av2').removeClassName('dis');
    }
    else
    {
      $('r_av').addClassName('dis');
      $('r_av2').addClassName('dis');  
    }
    
    // Play / Pause
    if (!this.run)
      $('r_play').removeClassName('dis');
    else
      $('r_play').addClassName('dis');
    
    // Update del numero di round attuali
    $('r_centr').update(this.actRound+' / '+this.maxRound);
	},

	getRoundInfo: function (info)
	{
		var ret = {};

		// Inizializzo l'array
    for (var id = 0; id < this.idTr.length; ++id)
      ret[this.idTr[id]] = 0;      


		if (info !== null)
		{
			// Estraggo i vari schieramenti
			for (nome in info)
			{
				if ((info.propertyIsEnumerable(nome) && info[nome].troop !== undefined))
				{
					// Sommo le truppe
					var troop = info[nome].troop;
					for (var id = 0; id < this.idTr.length; ++id)
					{
						var idTr = this.idTr[id];
            if ((troop[idTr] !== undefined) && (troop[idTr].num !== undefined))
              ret[idTr] += parseInt(troop[idTr].num);              
					}
				}
			}
		}

		return ret;
	},
  getRoundFisInfo: function(info)
  {
    var ret = {};

		// Inizializzo l'array
    ret[8] = 0;

		if ((info !== null) && (info.troop !== undefined) && (info.troop[8] !== undefined) && (info.troop[8].num !== undefined))
      ret[8] = parseFloat(info.troop[8].num) - parseFloat((100.0-parseFloat(info.troop[8].status))/100.0);

		return ret;
  },


	elaboraRound: function (i)
	{
		// Calcolo i morti di questo round
		var turno = this.round[i];
		var oldTurn = this.round[i-1];
		turno.mAtt = {};
		turno.mDif = {};
    turno.mFis = {};
		turno.tmAtt = {};
		turno.tmDif = {};
    turno.tmFis = {};
		turno.rAtt = {};
		turno.rDif = {};
    turno.rFis = {};

		for (var id = 0; id < this.idTr.length; ++id)
		{
			var idTr = this.idTr[id];

			if (i <= 0)
			{
				turno.tmAtt[idTr] = 0;
				turno.tmDif[idTr] = 0;
				turno.rAtt[idTr] = 0;
				turno.rDif[idTr] = 0;
			}
			else
			{
				turno.tmAtt[idTr] = oldTurn.tmAtt[idTr];
				turno.tmDif[idTr] = oldTurn.tmDif[idTr];
				turno.rAtt[idTr] = turno.iAtt[idTr]-oldTurn.eAtt[idTr];
				turno.rDif[idTr] = turno.iDif[idTr]-oldTurn.eDif[idTr];
				if (Math.abs(turno.rAtt[idTr]) <= 1)
					turno.rAtt[idTr] = 0;
				if (Math.abs(turno.rDif[idTr]) <= 1)
					turno.rDif[idTr] = 0;

			}

			turno.mAtt[idTr] = parseInt(turno.iAtt[idTr]-turno.eAtt[idTr]);
			turno.mDif[idTr] = parseInt(turno.iDif[idTr]-turno.eDif[idTr]);

			turno.tmAtt[idTr] += turno.mAtt[idTr];
			turno.tmDif[idTr] += turno.mDif[idTr];
		}
    
    if (i <= 0)
		{
			turno.tmFis[8] = 0;
			turno.rFis[8] = 0;
		}
		else
		{
			turno.tmFis[8] = oldTurn.tmFis[8];
			turno.rFis[8] = parseFloat(turno.iFis[8])-parseFloat(oldTurn.eFis[8]);
			if (Math.abs(turno.rFis[8]) <= 1)
				turno.rFis[8] = 0;
		}
		turno.mFis[8] = parseFloat(turno.iFis[8]-turno.eFis[8]);
		turno.tmFis[8] += turno.mFis[8];

		this.round[i] = turno;
	},

	populateRounds: function (info)
	{
		try
		{
			for (var i = 0; i < info.length; ++i)
			{
				var turno = {};

				// Estraggo le info dal json
				turno.iAtt = this.getRoundInfo(info[i].iAtt);
				turno.iDif = this.getRoundInfo(info[i].iDif);
				turno.iFis = this.getRoundFisInfo(info[i].iFis);

				turno.eAtt = this.getRoundInfo(info[i].eAtt);
				turno.eDif = this.getRoundInfo(info[i].eDif);
				turno.eFis = this.getRoundFisInfo(info[i].eFis);

				turno.info = info[i].info;

				// Le memorizzo
				this.round.push(turno);

				// Rielaboro
				this.elaboraRound(i);

				this.maxRound++;
			}
		}
		catch (e){ console.log(e) }
	},
  elaboraDif: function (liv,extra)
  {
    if (liv != 0)
      return extra+parseInt(liv)+' <span>('+Math.abs(parseInt((parseInt(liv)-parseFloat(liv))*100))+'%)</span>';
    else
      return '';
  },

	showRound: function (i)
	{
    if (this.tooBig) return;

		var turno = this.round[i];
		var toHide = [];
		var updatePop = [];
    if (this.anim)  this.anim.cancel();
    
		// Sistemo l'attaccante
		for (var id = 0; id < this.idTr.length; ++id)
		{
			var idTr = this.idTr[id];
      
      if (i == 0)
      {
        this.updateRep('av_'+idTr,0);
        this.updateRep('at_'+idTr,0);
        this.updateRep('ar_'+idTr,0);
        this.updateRep('am_'+idTr,0);
        this.updateRep('dv_'+idTr,0);
        this.updateRep('dt_'+idTr,0);
        this.updateRep('dr_'+idTr,0);
        this.updateRep('dm_'+idTr,0);
      }
      
			// Setto i dati base
			this.updateRep('av_'+idTr,turno.iAtt[idTr]);
			this.updateRep('dv_'+idTr,turno.iDif[idTr]);
			if (turno.info != null)
				$('rep_info').update(turno.info);
			else
				$('rep_info').update('');

			// Inserisco i valori per il countdown
			var count = {};
			count.idTr = idTr;
			count.eAtt = turno.eAtt[idTr];
			count.mAtt = turno.mAtt[idTr];
			count.tmAtt = turno.tmAtt[idTr];
			count.eDif = turno.eDif[idTr];
			count.mDif = turno.mDif[idTr];
			count.tmDif = turno.tmDif[idTr];
			updatePop.push(count);



			if (turno.mAtt[idTr] > 0)
			{
				$('am_'+idTr).update('-'+turno.mAtt[idTr]);
				toHide.push($('am_'+idTr));
			}
			else
				this.updateRep('am_'+idTr,0);

			if (turno.mDif[idTr] > 0)
			{
				$('dm_'+idTr).update('-'+turno.mDif[idTr]);
				toHide.push($('dm_'+idTr));
			}
			else
				this.updateRep('dm_'+idTr,0);


			if (turno.rAtt[idTr] != 0)
			{
				if (turno.rAtt[idTr] > 0)
					$('ar_'+idTr).update('+'+turno.rAtt[idTr]);
				else
					$('ar_'+idTr).update(turno.rAtt[idTr]);

				toHide.push($('ar_'+idTr));
			}
			else
				this.updateRep('dr_'+idTr,0);

			if (turno.rDif[idTr] != 0)
			{
				if (turno.rDif[idTr] > 0)
					$('dr_'+idTr).update('+'+turno.rDif[idTr]);
				else
					$('dr_'+idTr).update(turno.rDif[idTr]);

				toHide.push($('dr_'+idTr));
			}
			else
				this.updateRep('dr_'+idTr,0);
		}
    
    if (turno.mFis[8] > 0)
    {
      $('fm_8_1').update(this.elaboraDif(turno.mFis[8],'-'));
      $('fm_8_2').update(this.elaboraDif(turno.mFis[8],'-'));
      toHide.push($('fm_8_1'));
      toHide.push($('fm_8_2'));
    }
    else
    {
      this.updateRep('fm_8_1',0);
      this.updateRep('fm_8_2',0);
    }
      
    if (turno.rFis[8] != 0)
    {
      if (turno.rFis[8] > 0)
      {
        $('fr_8_1').update(this.elaboraDif(turno.rFis[8],'+'));
        $('fr_8_2').update(this.elaboraDif(turno.rFis[8],'+'));
      }
      else
      {
        $('fr_8_1').update(this.elaboraDif(turno.rFis[8],''));
        $('fr_8_2').update(this.elaboraDif(turno.rFis[8],''));
      }
      toHide.push($('fr_8_1'));
      toHide.push($('fr_8_2'));
    }
    else
    {
      this.updateRep('fr_8_1',0);
      this.updateRep('fr_8_2',0);
    }

		// Animazione per le unit morte
		// Ciclo una volta per tutti, in modo da ottimizzare il tempo e avere una fluidità generale
		var classe = this;
		this.anim = new Effect.Tween(null,2, 0,
			{	duration: 2.5,
				fps: 15,
        transition: Effect.Transitions.sinoidal, 
				afterFinish : function ()
				{
					// Mi assicuro che non ci siano errori di arrotondamento
					for (var id = 0; id < updatePop.length; ++id)
					{
						var troop = updatePop[id];
						classe.updateRep('av_'+troop.idTr,troop.eAtt);
						classe.updateRep('at_'+troop.idTr,troop.tmAtt);
						classe.updateRep('dv_'+troop.idTr,troop.eDif);
						classe.updateRep('dt_'+troop.idTr,troop.tmDif);
					}
          classe.updateRep('fv_8_1',classe.elaboraDif(turno.eFis[8],''));
          classe.updateRep('ft_8_1',classe.elaboraDif(turno.tmFis[8],''));
          classe.updateRep('fv_8_2',classe.elaboraDif(turno.eFis[8],''));
          classe.updateRep('ft_8_2',classe.elaboraDif(turno.tmFis[8],''));
				}
			},function(p)
			{
				for (var i = 0; i < toHide.length; ++i)
					toHide[i].setOpacity(p*0.5);

				p = p-1;
				if (p < 0)
					p = 0;
				for (var id = 0; id < updatePop.length; ++id)
				{
					var troop = updatePop[id];
					if (troop.mAtt > 0)
					{
						classe.updateRep('av_'+troop.idTr,parseInt(troop.eAtt+troop.mAtt*p));
						classe.updateRep('at_'+troop.idTr,parseInt(troop.tmAtt-troop.mAtt*p));
					}
					if (troop.mDif > 0)
					{
						classe.updateRep('dv_'+troop.idTr,parseInt(troop.eDif+troop.mDif*p));
						classe.updateRep('dt_'+troop.idTr,parseInt(troop.tmDif-troop.mDif*p));
					}
				}
        
        if (turno.eFis[8] > 0)
        {
          classe.updateRep('fv_8_1',classe.elaboraDif(turno.eFis[8]+turno.mFis[8]*p,''));
					classe.updateRep('ft_8_1',classe.elaboraDif(turno.tmFis[8]-turno.mFis[8]*p,''));
          classe.updateRep('fv_8_2',classe.elaboraDif(turno.eFis[8]+turno.mFis[8]*p,''));
					classe.updateRep('ft_8_2',classe.elaboraDif(turno.tmFis[8]-turno.mFis[8]*p,''));
        }
			}
		);

		if (this.run)
		{
			// Non richiamo direttamente 'next' in quanto nel mentre
			// potrei decidere di stoppare
			setTimeout ( 'rep.playNext()', 2600 );
		}
    
    this.updateStatus();
	},

	updateRep: function (idEl,val)
	{
		if (val == 0)
			val = '';
		$(idEl).update(val);
	},

	next: function ()
	{
		if (this.actRound < this.maxRound)
		{
			this.actRound++;
			this.showRound(this.actRound);
		}
		else
			this.stop();
	},

	prev: function ()
	{
		this.stop();
		if (this.actRound > 0)
		{
			this.actRound--;
			this.showRound(this.actRound);
		}
	},

	play: function ()
	{
		if (this.run)
		{
			this.run = false;
			this.updateStatus();
		}
		else
		{
			this.run = true;
			this.next();
		}
	},

	playNext: function ()
	{
		if (this.run)
		{
			this.next();
		}
	},

	rewind: function ()
	{
    if (this.actRound > 0)
    {
      this.actRound = 0;
      this.stop();
      this.showRound(this.actRound);     
    }
	},
  last: function ()
  {
    if (this.actRound < this.maxRound)
    {
      this.actRound = this.maxRound;
      this.stop();
      this.showRound(this.actRound);
    }    
  },

	stop: function()
	{
		this.run = false;
		this.updateStatus();
	}
}