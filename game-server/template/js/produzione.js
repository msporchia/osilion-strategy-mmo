var slidLegno;
var slidFerro;
var slidArgilla;
var slidFerro;

function roundN(value,num)
{
	return Math.round(value*Math.pow(10,num))/Math.pow(10,num);
}

function riporta25()
{
	slidLegno.setValue(25);
	slidFerro.setValue(25);
	slidArgilla.setValue(25);
	slidPietra.setValue(25);
	setLock('lockLegno',false);
	setLock('lockFerro',false);
	setLock('lockPietra',false);
	setLock('lockArgilla',false);
}

function aggiorna(risorsa)
{
	var ris = new Array();
	// Estraggo le risorse
	ris[0] = slidLegno.value/100;
	ris[1] = slidFerro.value/100;
	ris[2] = slidPietra.value/100;
	ris[3] = slidArgilla.value/100;

	// Estraggo i lock
	var lock = new Array();
	lock[0] = getLock('lockLegno');
	lock[1] = getLock('lockFerro');
	lock[2] = getLock('lockPietra');
	lock[3] = getLock('lockArgilla');

	// Tolgo dal totale i lock, che nn vanno riequilibrati
	var totLock = 0
	for (var i =0; i < 4; i++)
		if (lock[i] == true)
			totLock += ris[i];

	// Calcolo il totale
	var tot = 0;
	for (var i = 0; i < 4; i++)
		if (lock[i] == false)
			tot += ris[i];

	if (tot != (1-totLock))
	{
		// Riequilibrazione risorse a 100
		for (var i = 0; i < 4;i++)
			if (lock[i] == false)
				ris[i] = (ris[i]/tot)*(1-totLock);
	}


	// Controllo che nn ce ne sia nessuna sotto il 15
	for (var ciclo = 0; ciclo < 10; ciclo++)
	{
		tot = 1-totLock;
		var oldTot = tot;
		for (var i = 0; i < 4; i++)
			if (ris[i] < 0.15)
			{
				oldTot -= ris[i];
				tot -= 0.15;
				ris[i] = 0.15;
			}

		// Se ho dovuto spostare qualcosa, so che devo riproporzionare gli altri
		if (tot != (1-totLock))
		{
			for (var i = 0; i < 4; i++)
				if ((ris[i] != 0.15) && (lock[i] == false))
					ris[i] = ris[i]*(tot/oldTot);
		}
		else
			break;
	}
	slidLegno.setValue(ris[0]*100);
	slidFerro.setValue(ris[1]*100);
	slidPietra.setValue(ris[2]*100);
	slidArgilla.setValue(ris[3]*100);
}

function setLock(id,check)
{
	if (check) $(id).removeClassName('unlock');
	else $(id).addClassName('unlock');
}
function getLock(id)
{
	if ($(id).hasClassName('unlock'))	return false;
	else return true;
}

function onLoadProduzione()
{
	slidLegno = new Control.Slider('cur_legno','slid_legno',
	{
		sliderValue:percLegno,
		range:$R(0,100),
		startSpan: 'span_legno',
		onSlide:function(value)
		{
			setLock('lockLegno',false);
			aggiorna();
			$('perc_legno').value=roundN(slidLegno.value,2);
		},
		onChange:function(value)
		{
			$('perc_legno').value=roundN(value,2);
		},
	});

	slidFerro = new Control.Slider('cur_ferro','slid_ferro',
	{
		sliderValue:percFerro,
		range:$R(0,100),
		startSpan: 'span_ferro',
		onSlide:function(value)
		{
			setLock('lockFerro',false);
			aggiorna();
			$('perc_ferro').value=roundN(slidFerro.value,2);
		},
		onChange:function(value)
		{
			$('perc_ferro').value=roundN(value,2);
		},
	});

	slidArgilla = new Control.Slider('cur_argilla','slid_argilla',
	{
		sliderValue:percargilla,
		range:$R(0,100),
		startSpan: 'span_argilla',
		onSlide:function(value)
		{
			setLock('lockArgilla',false);
			aggiorna();
			$('perc_argilla').value=roundN(slidArgilla.value,2);
		},
		onChange:function(value)
		{
			$('perc_argilla').value=roundN(value,2);
		},
	});

	slidPietra = new Control.Slider('cur_pietra','slid_pietra',
	{
		sliderValue:percPietra,
		range:$R(0,100),
		startSpan: 'span_pietra',
		onSlide:function(value)
		{
			setLock('lockPietra',false);
			aggiorna();
			$('perc_pietra').value=roundN(slidPietra.value,2)
		},
		onChange:function(value)
		{
			$('perc_pietra').value=roundN(value,2);
		},
	});
	
   $$('.lock').each(function (lock)
	 {
			lock.observe("click", function()
			{
				setLock(this,!getLock(this));
			}.bind(lock));
	 });
}

Event.observe(window, 'load', onLoadProduzione);
