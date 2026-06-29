var numPrev = 4;
var attPrev = 0;
function scrollImg(dir,tipo)
{
	if ((dir > 0) && (attPrev < numPrev))
	{
		$(tipo+'_left').removeClassName('disab');
		attPrev++;
		if (attPrev == numPrev)
			$(tipo+'_right').addClassName('disab');
		prev_scroller.right();
	}
	if ((dir < 0) && (attPrev > 0))
	{
		$(tipo+'_right').removeClassName('disab');
		attPrev--;
		if (attPrev == 0)
			$(tipo+'_left').addClassName('disab');
		prev_scroller.left();
	}
}

var prev_scroller;
var timer;

var date = new Date();
var startTime = Math.floor(date.getTime()/1000)-1;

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

// Refresh della pagina ( semplice alias )
function updateAll()
{
	document.location.reload();
}

var prev_scroller;
function onLoad()
{
  if ($('prev_scroll'))
  {
    prev_scroller = new Scroller('prev_scroll',{interval: 0.03,step:10});
    prev_scroller.setProgress(0);
    prev_scroller.maxWidth = 367;
    prev_scroller.scrollStep = 92;
  }

	$$('.prev').each(function (link)
	{
		var img = link.down();
		var path = img.src;
		path = path.replace('t_','');
		path = path.replace('.gif','.jpg');
		new ToolTip.ImageLoader(link,path,{delta_x:25});
	});
  
  $$('.del_sit').each(function (link)
  {
    var tip = new ToolTip.Text(link,'Premi per eliminare il player dalla tua lista sitter');
  });
  $$('.del_sit2').each(function (link)
  {
    var tip = new ToolTip.Text(link,'Premi per eliminare il player dai tuoi sitter');
  });
  $$('.add_sit').each(function (link)
  {
    var tip = new ToolTip.Text(link,'Inserisci l\'username poi premi per aggiungerlo ai tuoi sitter');
  });
   
	timer = new Timer();
  
  $$('.ut_p').each(function (utp)
  {
    Event.observe(utp, 'click', switchAccount.bindAsEventListener(utp));
  });
}

function switchAccount()
{
  var idUt = this.readAttribute('idUtente');
  // Mostro tutti i +, tranne quello che ho appena aperto
  /*
  $$('.ut_p_l').each(function(ut)
  {
    console.log(' show ? - '+ut.readAttribute('idUtente'));

  });
  */
  $$('.ut_p').each(function (utp)
  {
    if (utp.readAttribute('idUtente') == idUt)
      utp.addClassName('sel');
    else
      utp.removeClassName('sel');
  });
    
  // Nascondo tutti i profili, tranne quello selezionato
  $$('.ut').each(function (ut)
  {
    if (ut.readAttribute('idUtente') == idUt)
    {
      if (ut.style.display == "none")
        new Effect.BlindDown(ut,{duration:0.6});
      else
        ut.show();
    }
    else
    {
      if (ut.style.display != "none")
        new Effect.BlindUp(ut,{duration:0.6});   
    }
  });
}

Event.observe(window, 'load',onLoad);
