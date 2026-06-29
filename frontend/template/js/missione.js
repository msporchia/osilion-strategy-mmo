var Miss = 
{
  observe: function()
  {
    this.map = $('miss_map');
    if (!this.map) return;
    this.pSel = $('p_sel');
    this.observeClick();
    this.mode = this.map.readAttribute('mode');
  },
  
  observeClick: function()
  {
    this.map.observe('click',this.clickMap.bindAsEventListener(this,this.map));
    this.map.select('.mpoint').each(function (point)
    {
      var idMiss = point.readAttribute('idMiss');
      if (idMiss != null)
      {
        if (this.mode != 'path')
        {
          var url = baseUrl+'?mode=ajax&target=missione&id='+idMiss; 
          new ToolTip.Text(point,'',{ajaxUrl:url});
        }
        point.observe('click',this.clickMiss.bindAsEventListener(this,point,idMiss));        
      }
    },this);  
  },
  clickMap: function(e,point,idMiss)
  {
    // Fermo il click, lo gestisco io
    e.stop();
    var coord = this.getRelativeCoord(e,this.map);
    if (this.mode == 'path')
      Path.add(coord);
    else
    {
      this.setPos(this.pSel,coord);
      this.clickCoord(coord);      
    }
  },
  clickMiss: function(e,point,idMiss)
  {
    e.stop();
    if (this.mode == 'step') return false;
    console.log(this.mode);
    return;
    location.href = 'http://www.osilion.com'+baseUrl+'?mode=edit&id='+idMiss;
  },
  clickCoord: function(coord)
  {
    var imp_x = $('miss_x');
    var imp_y = $('miss_y');
    if (imp_x && imp_y)
    {
      // Centro un oggetto di 21x21 
      imp_x.value = (coord.x-10).toFixed();
      imp_y.value = (coord.y-10).toFixed();
    }
    
    var base_x = $('base_x');
    var base_y = $('base_y');
    if (base_x && base_y)
    {
      // Centro un oggetto 71x51
      base_x.value = (coord.x-35).toFixed();
      base_y.value = (coord.y-25).toFixed();
    }
  },
  getRelativeCoord: function(ev,div)
  {
    // Estraggo la posizione del mouse
    var mouse = {};
    mouse.x = ev.pageX;
    mouse.y = ev.pageY;
    
    // Estraggo la posizione dell'elemento
    var pos = div.cumulativeOffset();
    var elem = {};
    elem.x = pos.left;
    elem.y = pos.top;
    
    // Genero la posizione relativa
    var rel = {};
    rel.x = mouse.x - elem.x;
    rel.y = mouse.y - elem.y;
    
    return rel;
  }, 
  setPos: function(div,pos)
  {
    var dim = div.getDimensions();
    pos.x -= dim.width/2;
    pos.y -= dim.height/2;
    div.setStyle({top:pos.y+'px',left:pos.x+'px'});
    div.show();
    return pos;
  }
};

var Path = 
{
  setSource: function(source)
  {
    this.source = source;
  },
  setDest: function(dest)
  { 
    this.dest = dest;
  },
  setPg: function(pg)
  {
    this.pg = pg;
  },
  onFinish: function(funct)
  {
    this.fOnFinish = funct;
  },
  setTotalTime: function(time)
  {
    this.totalTime = time;
  },
  start:function(time)
  {
    var source = this.translatePos(this.source,this.pg);
    this.setPos(this.pg,source);
    // Calcolo lo spostamento totale da effettuare
    var old = source;
    var totDist = 0;
    for (var i = 0; i < this.steps.length; i++)
    {
      var c = this.translatePos(this.steps[i],this.pg);
      c.dist = this.getDist(old,c);
      totDist += c.dist;
      this.steps[i] = old = c;
    }
 
    var dest = this.translatePos(this.dest,this.pg);
    var lastDist = this.getDist(old,dest);
    totDist += lastDist;

    for (var i = 0; i < this.steps.length; i++)
    {
      var c = this.steps[i];
      
      new Effect.Morph(this.pg, {
        style: {top:c.y+'px',left:c.x+'px'},
        transition: Effect.Transitions.linear,
        duration: this.totalTime*(c.dist/totDist),
        fps:50,
        queue: {position:'end',scope:'pg_move'}
      });
    }
    new Effect.Morph(this.pg, {
        style: {top:dest.y+'px',left:dest.x+'px'},
        transition: Effect.Transitions.linear,
        duration: this.totalTime*(lastDist/totDist),
        fps:50,
        queue: {position:'end',scope:'pg_move'}
      });
  },
  getDist: function(from,to)
  {
    return Math.pow((from.x-to.x)*(from.x-to.x)+(from.y-to.y)*(from.y-to.y),0.5);
  },
  test: function()
  {
    Path.compile($('steps').value);
    // Verifico quale è la destinazione suggerita
    var idDest = $('idTo').value;
    var idFrom = $('idFrom').value;
    var sCoord = {};
    var dCoord = {};
    
    if (idFrom > 0)
    {
      var source = $$('.psel')[0];
      var sCoord = Path.getCoord(source);
    }
    else
    {
      // Devo arrivare alla missione attuale partendo dalla base
      var source = $$('.base_pos')[0];
      var sCoord = Path.getCoord(source);
    }
    
    if (idDest > 0)
    {
      var dest = $$('.pgreen')[0];
      var dCoord = Path.getCoord(dest);
    }
    else
    {
      var dest = $$('.base_pos')[0];
      var dCoord = Path.getCoord(dest);
    }
    
    
    // Estraggo il pg
    pg = $$('.miss_pg')[0];
    Path.setPos(pg,sCoord);
    // Mostro a video il pg
    pg.show();
    Path.setSource(sCoord);
    // Setto la destinazione
    Path.setDest(dCoord);
    // Setto il pg
    Path.setPg(pg);
    // Faccio partire l'animazione
    Path.setTotalTime(5);
    Path.start();
  },
  getCoord: function(div)
  {
    var coord = {};
    var pos = div.positionedOffset();
    var dim = div.getDimensions();
    coord.x = pos.left + dim.width/2;
    coord.y = pos.top + dim.height/2;
    return coord;
  },
  recompile: function()
  {
    this.compile($('steps').value);
    var oldStep = this.steps;
    this.clear();
    for (var i = 0; i < oldStep.length; i++)
      this.add(oldStep[i]);
  },
  compile: function(steps)
  {
    this.steps = new Array();
    if (steps.trim() == '') return;
    
    var coords = steps.split(';');
    for (var i = 0; i < coords.length; i++)
    {
      var coo = coords[i].split('|');
   
      var c = { x:coo[0], y:coo[1]};
      this.steps.push(c);
    }
  },
  setPos: function(div,pos)
  {
    /*
    var dim = div.getDimensions();
    pos.x -= dim.width/2;
    pos.y -= dim.height/2;
    */
    div.setStyle({top:pos.y+'px',left:pos.x+'px'});
    div.show();
    return pos;
  },
  translatePos: function(pos,pg)
  {
    var dim = pg.getDimensions();
    pos.x -= dim.width/2;
    pos.y -= dim.height;
    return pos;
  },
  dots:new Array(),
  steps:new Array(),
  add:function (coord)
  {
    var dot = {};
    dot.coord = coord.x+'|'+coord.y;
    dot.img = new Element('div');
    dot.img.addClassName('dot');
    dot.img.setStyle({top:(coord.y-1)+'px',left:(coord.x-1)+'px'});
    $('miss_map').appendChild(dot.img);
    Path.dots.push(dot);
    Path.update();
  },
  clear: function ()
  {
    for (var i = 0; i < Path.dots.length ; i++)
    {
      var dot = Path.dots[i];
      var img = dot.img;
      if (img) img.parentNode.removeChild(img);
    }
    Path.dots = new Array();
    this.update();
  },
  update: function ()
  {
    var step = $('steps');
    step.value = '';
    for (var i = 0; i < Path.dots.length ; i++)
    {
      var dot = Path.dots[i];
      var coord = dot.coord;
      if (step.value == '')
        step.value += dot.coord;
      else
        step.value += ';'+dot.coord;
    }
  },
  changeMiss: function()
  {
    var idFrom = $('idFrom').value;
    var idTo = $('idTo').value;
    $('miss_map').select('.mpoint').invoke('removeClassName','psel');
    $('miss_map').select('.mpoint').invoke('removeClassName','pgreen');
    $('miss_map').select('.mpoint').each(function (point)
    {
      var idMiss = point.readAttribute('idMiss');
      if (idMiss != null)
      {
        if (idMiss == idTo)
        {
          point.show();
          point.addClassName('pgreen');
        }
        else if (idMiss == idFrom)
        {
          point.show();
          point.addClassName('psel');
        }
        else
          point.hide();
      }
    },this);  
    Path.clear();
  }
};

Map = {
  change: function(val)
  {
    if (val != '-1')
      $('miss_map').setStyle({backgroundImage:'url('+baseImg+'/map/'+val+')'});
    else
      $('miss_map').setStyle({backgroundImage:''});
  }
};

Step = {
  numPremio:-100,
  numScelta:-100,
  bg: function(val)
  {
    if (val != '-1')
      $('step_map').setStyle({backgroundImage:'url('+baseImg+'/bg/'+val+')'});
    else
      $('step_map').setStyle({backgroundImage:''});
  },
  self: function(val)
  {
    if (val)
      $('step_self').setStyle({backgroundImage:'url('+baseImg+'/tpl/self.jpg)'});
    else
      $('step_self').setStyle({backgroundImage:''});
  },
  pg: function(val)
  {
    if (val != '-1')
      $('step_pg').setStyle({backgroundImage:'url('+baseImg+'/pg/'+val+')'});
    else
      $('step_pg').setStyle({backgroundImage:''});
  },
  addPremio: function()
  {
    this.numPremio++;
    var url = baseUrl+'?mode=ajax&target=addPremio&id='+this.numPremio;
    new Ajax.Request(url,{onSuccess: function(transport)
    {
      var html = transport.responseText;
      $('tab_premi').insert(html);
    }});
  },
  setPremio: function(id,val)
  {
    var url = baseUrl+'?mode=ajax&target=setPremio&id='+id+'&sel='+val;
    new Ajax.Request(url,{onSuccess: function(transport)
    {
      var html = transport.responseText;
      $('premio_'+id).update(html);
    }});
  }
};

function muovi()
{
  var source = $$('.miss_pg')[0];
  var tar = $$('.miss_target')[0];
  Path.setSource(source);
  Path.setDest(tar);
  Path.start(10);
}
function onLoadMiss()
{
  Miss.observe();
}

function sure()
{
  return confirm('Sei sicuro?');
}

Event.observe(window, 'load', onLoadMiss);