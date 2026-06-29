var Miss = 
{
	observe: function()
	{
	  this.map = $('miss_map');
	  this.pg = $$('.miss_pg')[0];
	  this.pg.hide();
	  this.target = $$('.miss_target')[0];
	  this.target.hide();
    if (this.map)
	  {
	    this.observePoint();
	  }
	},
	observePoint: function()
	{
	  this.map.select('.mpoint').each(function (point)
	  {
	    var idMiss = point.readAttribute('idMiss');
	    var url = '/missione.php?mode=ajax&target=missione&id='+idMiss; 
	    new ToolTip.Text(point,'',{ajaxUrl:url});
	    point.observe('click',this.clickMiss.bindAsEventListener(this,point,idMiss));
	  },this);
	},
	clickMiss: function(e,point,idMiss)
	{
	  // Fermo il click, lo gestisco io
	  e.stop();

    this.pg.show();
    this.target.show();
    this.moveTarget(point);
    Path.setSource(this.pg);
    Path.setDest(this.target);
    
    Path.start(10);
    Path.onFinish(function ()
      {
        console.log('finish');
        Miss.target.hide();
        Miss.pg.hide();
      }); 
    
    // Richiedo di riempire la 2° colonna
    var url = '/missione.php?mode=ajax&target=start&id='+idMiss;
    new Ajax.Request(url,
    {
      onSuccess: function(transport)
      {
        try
        {
          // Estraggo tramite json le informazioni che mi passa
          info = transport.responseText.evalJSON(true);
          console.log(info);
        }
        catch (e) {console.log(e);}
      }.bind(this)
    });
	},
	moveTarget:function(point)
	{
    var dim = this.target.getDimensions();
    var x = point.offsetLeft-30;
    var y = point.offsetTop-102;
        
    this.target.setStyle({
      left: x+'px',
      top: y+'px'
    });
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
    this.dest = {};
    this.dest.x = dest.offsetLeft;
    this.dest.y = dest.offsetTop;
  },
  onFinish: function(funct)
  {
    this.fOnFinish = funct;
  },
  start:function(time)
  {
    this.dist = {};
    this.dist.x = this.dest.x - this.source.x;
    this.dist.y = this.dest.y - this.source.y;
    
    new Effect.Morph(this.source, {
      style: {top:(this.dest.y+100)+'px',left:(this.dest.x-20)+'px'},
      transition: Effect.Transitions.linear,
      duration: 2,
      fps:50,
      queue: {position:'end',scope:'pg_move'}
    });
    new Effect.Morph(this.source, {
      style: {top:(this.dest.y+50)+'px',left:(this.dest.x+50)+'px'},
      transition: Effect.Transitions.linear,
      duration: 2,
      fps:50,
      queue: {position:'end',scope:'pg_move'}
    }); 
    new Effect.Morph(this.source, {
      style: {top:this.dest.y+'px',left:this.dest.x+'px'},
      transition: Effect.Transitions.linear,
      duration: 2,
      fps:50,
      queue: {position:'end',scope:'pg_move'}, 
      afterFinish: this.fOnFinish 
    });
  },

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
Event.observe(window, 'load', onLoadMiss);
