Mappa = Class.create();
Mappa.prototype =
{
  initialize: function(x,y,dimMax)
	{
		// Dimensione totale della mappa
		this.step = 13;
		this.imgDim = 35;
		this.scroll = 3;
    
    this.halfStep = parseInt(this.step/2);
		
		// Cache dati della mappa
		this.map = {};
		this.quad = {};

		x = parseInt(x);
		y = parseInt(y);

		// Posizione attuale
		this.x = x;
		this.y = y;

		// Vecchia posizione
		this.oldX = x;
		this.oldY = y;

		// Origine del piano cartesiano shiftato
		this.sX = x-this.halfStep;
		this.sY = y-this.halfStep;
    
    this.dimMax = dimMax-this.halfStep;

		// Setto che ho i dati per questo quadrante
		this.quad[1000] = {};
		this.quad[1000][1000] = 1;

		// Predispongo un tooltip
		this.tip = null;


		var html = '';
		html += '<div style="width:110px">';
		html += '<a onClick="map.move(#{x},#{y});" href="#">Centra</a>';
		html += '<br>';
		html += '<br><a href="generale.php?mode=show&action=raida&x=#{x}&y=#{y}">Razia</a>';
		html += '<br><a href="generale.php?mode=show&action=attacca&x=#{x}&y=#{y}">Attacca</a>';
		html += '<br><a href="generale.php?mode=show&action=rinforza&x=#{x}&y=#{y}">Rinforza</a>';
		html += '<br><a href="generale.php?mode=show&action=assedio&x=#{x}&y=#{y}">Assedia</a>';
		html += '<br><a href="generale.php?mode=show&action=catapulta&x=#{x}&y=#{y}">Demolisci</a>';
		html += '<br>';
		html += '<br><a href="spionaggio.php?x=#{x}&y=#{y}">Spia</a>';
		html += '<br>';
		html += '<br><a href="messaggi.php?mode=send&username=#{username}">Invia Messaggio</a>';
		html += '<br><a href="profilo.php?mode=show&idUser=#{idUser}">Profilo</a>';
		html += '</div>';
		this.tplVillaggio = new Template(html);

		var html = '';
		html += '<div style="width:110px">';
		html += '<a onClick="map.move(#{x},#{y});" href="#">Centra</a>';
		html += '<br>';
		html += '<br><a href="generale.php?mode=show&action=fonda&x=#{x}&y=#{y}">Fonda</a>';
		html += '<br><a href="generale.php?mode=show&action=colonizza&x=#{x}&y=#{y}">Colonizza</a>';
		html += '</div>';
		this.tplInabitato = new Template(html);
		
		var html = '';
		html += '<div style="width:110px">';
		html += '<a onClick="map.move(#{x},#{y});" href="#">Centra</a>';
		html += '<br>';
		html += '<br><a href="generale.php?mode=show&action=catapulta&x=#{x}&y=#{y}">Demolisci</a>';
		html += '<br><a href="spionaggio.php?x=#{x}&y=#{y}">Spia</a>';
		html += '<br>';
		html += '<br><a href="alleanze.php?mode=detail&id=#{idVAlly}">Alleanza</a>';
		html += '</div>';
		this.tplAlleanza = new Template(html);
    
    // Event.observe(document, 'keydown', this.keyPress.bindAsEventListener(this));
  },
  
  keyPress: function(event)
  {
    if (event.keyCode == 103)
      this.shift('-','-');
    else if ((event.keyCode == 38) || (event.keyCode == 104))
      this.shift('=','-');
    else if (event.keyCode == 105)
      this.shift('+','-');
    else if ((event.keyCode == 37) || (event.keyCode == 100))
      this.shift('-','=');
    else if ((event.keyCode == 39) || (event.keyCode == 102))
      this.shift('+','=');
    else if (event.keyCode == 97)
      this.shift('-','+');
    else if ((event.keyCode == 40) || (event.keyCode == 98))
      this.shift('=','+');
    else if (event.keyCode == 99)
      this.shift('+','+');
    return true;
  },

	compileMap: function(infoJson,xQuad,yQuad)
	{
		var map = this;
		try
		{
			var quad = $('q'+xQuad+'_'+yQuad);

			// Verifico se esiste già il quadrante
			var create = false;
			if (quad.innerHTML == '')
				create = true;

			var html = '';

			info = infoJson.evalJSON();
			var xCoords = Object.keys(info);
			xCoords.each(function (xCoord)
			{
				var yCoords = Object.keys(info[xCoord]);
				yCoords.each (function (yCoord)
				{
					if (map.map[xCoord] === undefined)
						map.map[xCoord] = {};
					if (map.map[xCoord][yCoord] === undefined)
						map.map[xCoord][yCoord] = {};
					var cInfo = info[xCoord][yCoord];
					map.map[xCoord][yCoord] = cInfo;
					// Creo i vari div
					if (create)
					{
						html += '<div class="'+info[xCoord][yCoord]['class']+'" ';
						html += " onClick=map.clickInfo(event,'"+xCoord+"','"+yCoord+"')";
						html += " onMouseOver=map.showInfo('"+xCoord+"','"+yCoord+"')";
						html += " onMouseOut=map.clearInfo()";
						html += ' style="top:'+cInfo.yPos*map.imgDim+'px; left:'+cInfo.xPos*map.imgDim+'px">&nbsp;</div>';
					}
				});
			});
			if (create)
				quad.insert(html);
		}
		catch (e){ }
	},

	showInfo: function(x,y)
	{
		// Verifico che ho i dati
		if ((this.map[x] === undefined) || (this.map[x][y] === undefined))
			return;
		// Estraggo i dati dalla cache
		var info = this.map[x][y];
		$('info_x').innerHTML = x;
		$('info_y').innerHTML = y;
		if (info.villaggio === undefined)
		{
			$('info_villaggio').innerHTML = 'disabitato';
			$('info_username').innerHTML = '-';
			$('info_alleanza').innerHTML = '-';
			$('info_punti').innerHTML = '-';
			$('info_posiz').innerHTML = '-';
			$('info_numVillaggi').innerHTML = '-';
		
		}
		else if (info.username == undefined)
		{
			$('info_villaggio').innerHTML = info.villaggio;
			$('info_username').innerHTML = '-';
			$('info_alleanza').innerHTML = info.alleanza;
			$('info_punti').innerHTML = '-';
			$('info_posiz').innerHTML = '-';
			$('info_numVillaggi').innerHTML = '-';
		}
		else
		{
			$('info_villaggio').innerHTML = info.villaggio;
			$('info_username').innerHTML = info.username;
			$('info_alleanza').innerHTML = info.alleanza;
			$('info_punti').innerHTML = info.punti;
			$('info_posiz').innerHTML = info.posiz;
			$('info_numVillaggi').innerHTML = info.numVillaggi;
		}
	},

	clearInfo: function()
	{
		$('info_x').innerHTML = '-';
		$('info_y').innerHTML = '-';
		$('info_villaggio').innerHTML = '-';
		$('info_username').innerHTML = '-';
		$('info_alleanza').innerHTML = '-';
		$('info_punti').innerHTML = '-';
		$('info_posiz').innerHTML = '-';
		$('info_numVillaggi').innerHTML = '-';
	},

	clickInfo: function(e,x,y)
	{
		// Verifico che ho i dati
		if ((this.map[x] === undefined) || (this.map[x][y] === undefined))
			return;
		// Estraggo i dati dalla cache
		var info = this.map[x][y];
		info.x = x;
		info.y = y;
		// Genero un tooltip
		var content = '';
		if (info.villaggio === undefined)
			content = this.tplInabitato.evaluate(info);
		else if (info.username == undefined)
			content = this.tplAlleanza.evaluate(info);
		else
			content = this.tplVillaggio.evaluate(info);
		

		try
		{
			if (this.tip == null)
			{
				// Non l'ho mai creato, creiamo
				this.tip = new ToolTip.Persistent(null,content,{incapsula:false});
				this.tip.showTooltip(e);
			}
			else
			{
				// E' solo questione di aggiornarlo e riaprirlo
				this.tip.updateContent(content);
				this.tip.showTooltip(e);
			}
		}
		catch (e){ consoleLog(e); }
		return false;
	},

	getInfo: function(x,y)
	{
    
    
		// Devo verificare se ho già in cache queste info
		// Calcolo il quadrante shiftato
		var xQuad = parseInt(1000+(x-this.sX)/this.step);
		var yQuad = parseInt(1000+(y-this.sY)/this.step);
		// console.log('getInfo ('+x+'|'+y+') - ('+xQuad+'|'+yQuad+')');
		// Verifico se il quadrante è già stato estratto
		if (this.quad[xQuad] === undefined)
			this.quad[xQuad] = {};
		if (this.quad[xQuad][yQuad] === undefined)
		{
			// Setto che è come se lo avessi già ottenuto
			// Questo perchè altre richieste che punterebbero allo stesso quadrante ( esempio: sto salendo verticale )
			// Non riottengano lo stesso dato.. inutilmente
			this.quad[xQuad][yQuad] = 1;


			// Calcolo quindi il centro del quadrante
			// (nQuad*dimQuad)+shift, ottengo l'origine del nuovo quadrante
			// ci sommo la metà della dimensione del quadrante per riottenere il centro
			var xGet = parseInt((xQuad-1000)*this.step+this.sX+this.halfStep);
			var yGet = parseInt((yQuad-1000)*this.step+this.sY+this.halfStep);
			var map = this;
			var url = '/mappa.php?mode=json&x='+xGet+'&y='+yGet;
      //consoleLog('getInfo: '+x+'|'+y+' -> get '+xGet+'|'+yGet);

			// Devo calcolare dove 'sarebbe andato' il quadrante
			// Se lo avessi già avuto, questo perchè mi serve la sua posizione
			// "Originale" per lo spostamento, altrimenti se si carica mentre mi sposto
			// Si ritrova in una posizione sbagliata o cmq fa un pessimo effetto
			var xDist = this.oldX-parseInt((xQuad-1000)*this.step+this.sX)-this.halfStep;
			var yDist = this.oldY-parseInt((yQuad-1000)*this.step+this.sY)-this.halfStep;

			var quad = new Element('div', { id:'q'+xQuad+'_'+yQuad });
			$('mappa').appendChild(quad);
			quad.style.left = (xDist*this.imgDim*-1)+'px';
			quad.style.top = (yDist*this.imgDim*-1)+'px';

			new Ajax.Request(url,
			{
				onSuccess: function(transport)
				{
					map.compileMap(transport.responseText,xQuad,yQuad);
				},asynchronous:true
			});
		}

	},

	checkInfo: function (x,y)
	{
		// Le ottengo tutte, è abbastanza ottimizzata come cosa e in questo modo sono sicuro
		// che non ci siano pezzi non verificati, ovviamente prima fa il check nella cache
		// per evitare richieste inutili
		var xStart = x-this.halfStep;
		var yStart = y-this.halfStep;
		var xEnd = xStart+this.step-1;
		var yEnd = yStart+this.step-1;

		this.getInfo(xStart,yStart);
		this.getInfo(xStart,yEnd);
		this.getInfo(xEnd,yStart);
		this.getInfo(xEnd,yEnd);
	},

	move: function (x,y)
	{
		// Mi segno la vecchia posizione
		this.oldX = this.x;
		this.oldY = this.y;

		// Aggiorno la posizione corrente
		this.x = parseInt(x);
		this.y = parseInt(y);
    
    // Mi assicuro che nn esca dai bordi della mappa
    if (this.x > this.dimMax) this.x = this.dimMax;
    if (this.y > this.dimMax) this.y = this.dimMax;
    if (this.x < this.halfStep) this.x = this.halfStep;
    if (this.y < this.halfStep) this.y = this.halfStep;
    
		this.render();
	},

	shift: function(x,y)
	{
		// Mi segno la vecchia posizione
		this.oldX = this.x;
		this.oldY = this.y;

		// Mi sposto
		if (x == '+')
			this.x += this.scroll;
		else if (x == '-')
			this.x -= this.scroll;

		if (y == '+')
			this.y += this.scroll;
		else if (y == '-')
			this.y -= this.scroll;

    // Mi assicuro che nn esca dai bordi della mappa
    if (this.x > this.dimMax) this.x = this.dimMax;
    if (this.y > this.dimMax) this.y = this.dimMax;
    if (this.x < this.halfStep) this.x = this.halfStep;
    if (this.y < this.halfStep) this.y = this.halfStep;

		// Ottengo le nuove info ( in maniera ottimizzata verificando nelal cache )
		this.render();
	},

	render: function()
	{
		// Creo i quadranti se già nn ci sono e li popolo
		this.checkInfo(this.x,this.y);

		$('x_c').value = this.x;
		$('y_c').value = this.y;

		// Calcolo il quadrante attuale
		var xQatt = parseInt(1000+(this.x-this.sX)/this.step)-1000;
		var yQatt = parseInt(1000+(this.y-this.sY)/this.step)-1000;
		var map = this;
		var dimMez = parseInt(this.step/2);

		var moves = [];
		var xQuads = Object.keys(map.quad);
		// Calcolo da dove a dove deve muoversi ogni quadrante
		xQuads.each(function (xQuad)
		{
			var yQuads = Object.keys(map.quad[xQuad]);
			yQuads.each (function (yQuad)
			{
				var quad = $('q'+xQuad+'_'+yQuad);
				if (quad)
				{
					var mov = {};
					mov.quad = quad;
					// Calcolo dove è posizionato il quadrante rispetto alla coordinata attuale
					mov.dX = ((-map.x+parseInt((xQuad-1000)*map.step+map.sX)+dimMez)*map.imgDim);
					mov.dY = ((-map.y+parseInt((yQuad-1000)*map.step+map.sY)+dimMez)*map.imgDim);
					var sX = parseFloat(quad.getStyle('left') || '0');
					var sY = parseFloat(quad.getStyle('top') || '0');
					if (
							((mov.dX > -480) && (mov.dX < 480) && (mov.dY > -480) && (mov.dY < 480))
							|| ((sX > -480) && (sX < 480) && (sY > -480) && (sX < 480))
						 )
					{
						// Calcolo la distanza ( per ottimizzare i tempi dell'effect.tween )
						// tra la posizione attuale e quella di destinazione
						mov.diffX = mov.dX-sX;
						mov.diffY = mov.dY-sY;
						moves.push(mov);
					}
					else
					{
						// Movimento diretto, in modo da evitare di sprecare cpu
						quad.style.left = mov.dX+'px';
						quad.style.top = mov.dY+'px';
					};
				}
			});
		});

		// Ciclo una volta per tutti, in modo da ottimizzare il tempo e avere una fluidità generale
		if (this.effect != null)	this.effect.cancel()
		this.effect = new Effect.Tween(null,1, 0,{ duration: 1.0, fps: 10 },function(p)
		{
			for (var i = 0; i < moves.length; ++i)
			{
				var mov = moves[i];
				mov.quad.style.left = (mov.dX-mov.diffX*p)+'px';
				mov.quad.style.top = (mov.dY-mov.diffY*p)+'px';
			}
		});
	}
}
//Event.observe($('mapCont'), 'keydown', Mappa.keyPress);