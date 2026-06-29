function updateDest()
{
	// Ottengo i dati tramite ajax
	var param = '';
	$$('.calc').each(function (inp)
	{
		if ((inp.name != 's_x') && (inp.name != 's_y') && (inp.name != 'd_x') && (inp.name != 'd_y'))
		{
			if (inp.value > 0)
				param += '&'+inp.name+'=1';
			else
				param += '&'+inp.name+'=0';
		}
		else
			param += '&'+inp.name+'='+inp.value;
	});
	// Guardo che missione è
	param += '&missione='+getSelected('radio','missione');
	Cache.fetch('generale.php?mode=ajax'+param,'info');
}
function changeDesc()
{
	var value = getSelected('radio','missione');
	var desc = '';
	if (value == 'raida')
		desc = 'Razia il villaggio nemico per rubare le risorse in viaggio dalle miniere al villaggio.';
	else if (value == 'attacca')
		desc = 'Attacca il villaggio nemico per annientare tutte le difese, che si trovano fuori dalle mura a protezione delle risorse.';
	else if (value == 'catapulta')
		desc = 'Assedia il villaggio nemico allo scopo di demolire le strutture con le tue catapulte.';
	else if (value == 'rinforza')
		desc = 'Rinforza il villaggio selezionato.';
	else if (value == 'fonda')
		desc = 'Fonda un nuovo villaggio nelle coordinate selezionate.';
	else if (value == 'colonizza')
		desc = 'Fonda una nuova colonia nelle coordinate selezionate.';
	else if (value == 'converti')
		desc = 'Le truppe selezionate abbandonano le armi e tornano a lavorare nei campi per raccogliere risorse.';
	else if (value == 'assedio')
		desc = 'Assedia il villaggio nemico e abbatti le mura allo scopo di conquistarlo.';

	$('infoMissione').update(desc);
}

function setDest()
{
	var coord = this.innerHTML;
	coord = coord.replace("(","");
	coord = coord.replace(")","");
	var xy = coord.split("|");
	$('d_x').value = xy[0];
	$('d_y').value = xy[1];
	$$('input:[type="radio"][name="missione"]').each(function (inp)
	{
		 inp.checked= false;
		 if (inp.value == 'rinforza')
			inp.checked=true;
	});
	updateDest();
}
// onKeyUp
function onLoadGenerale()
{
	$$('.calc').each(function (inp)
	{
		Event.observe(inp, "keyup", updateDest);
	});
	$$('input[type="radio"][name="missione"]').each( function (radio)
	{
		Event.observe(radio, "click", updateDest);
		Event.observe(radio, "click", changeDesc);
	});
	$$('.coord').each(function (span)
	{
		Event.observe(span, "click", setDest);
		Element.setStyle(span,{ cursor: 'url(/image/misc/hand.gif), pointer'});
	})
}
Event.observe(window, 'load',onLoadGenerale);

function setTruppe(id,quantita)
{
	var id = 'troop_'+id;
	if ($(id).value == '')
		$(id).value = quantita;
	else
		$(id).value = '';
	updateDest();
}

function confermaSubmit()
{
	var miss = getSelected('radio','missione');
	if (miss == 'converti')
	{
		var tot = 0;
		var miliziani = true;
		// verifico se ho altro oltre ai miliziani
		$$('.truppa').each(function (inp){
			var val = inp.value*1.0;
			tot += val;
			if (val > 0)
			{
				if (inp.id != 'troop_15')
					miliziani = false;
			}
		});

		if (!miliziani)
			return confirm('Convertendo in popolani perderai tutte le risorse spese nel loro addestramento, ne sei sicuro?');
		else
		{
			// verifico se supero la pop massima
			if ((popolazione.stato*1.0+tot) > popolazione.max*1.0)
				return confirm('Stai convertendo piu\' popolazione di quella che puo\' contenere il villaggio, sei sicuro?');
		}
	}
	return true;
}
