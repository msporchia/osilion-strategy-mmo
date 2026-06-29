function cambiaTab(nuovoTab)
{
	var nCookie = 'tab';
	var tabs = new Array("t_a","t_p", "t_f","t_l","t_r","t_c","t_m","t_d","t_gr","t_gv");
	var def = "t_gr";

	if ((actualMode == 'agrafico') || (actualMode == 'anormale'))
	{
		nCookie = 'tab_a';
		tabs = new Array("t_r","t_gv");
		def = "t_gv";
	}

	if (nuovoTab == '')
		nuovoTab = Cookie.get(nCookie);

	// Cambio di modalità
	if ((actualMode == 'grafico') || (actualMode == 'agrafico'))
	{
		if ((nuovoTab == 't_a') || (nuovoTab == 't_p') ||
				(nuovoTab == 't_f') || (nuovoTab == 't_l') ||
				(nuovoTab == 't_r') || (nuovoTab == 't_c') ||
				(nuovoTab == 't_m') || (nuovoTab == 't_d'))
		{
			Cookie.set(nCookie,nuovoTab);
			redirect('?tab='+nuovoTab);
			return;
		}
	}
	else
	{
		if ((nuovoTab == 't_gr') || (nuovoTab == 't_gv'))
		{
			Cookie.set(nCookie,nuovoTab);
			redirect('?tab='+nuovoTab);
			return;
		}
	}

	if (!$(nuovoTab))
		nuovoTab = def;

	for (var i = 0; i < tabs.length; i++)
	{
		if (tabs[i] == nuovoTab)
		{
			if ($(tabs[i]))
				$(tabs[i]).show();
			if ($('t'+tabs[i]))
				$('t'+tabs[i]).addClassName('sel');
		}
		else
		{
			if ($(tabs[i]))
				$(tabs[i]).hide();
			if ($('t'+tabs[i]))
				$('t'+tabs[i]).removeClassName('sel');
		}
	}

	Cookie.set(nCookie,nuovoTab);
}


function addClickTab()
{

	// Aggiungo i tab
	if ($('tabMenu'))
		$('tabMenu').childElements().each(
			function(li)
			{
				li.onclick = function()	{	cambiaTab(li.id.substr(1));	};
			}
		);
}

function accoda(idStruttura)
{
	var source = '?mode=accoda&type=ajax&idStruttura='+idStruttura+'&actualMode='+actualMode;;
	new Ajax.Request(source,
	{
		onSuccess: util.updateFields,
		asynchronous:true
	});
}
function deaccoda(idCoda)
{
	var source = '?mode=deaccoda&type=ajax&id='+idCoda+'&actualMode='+actualMode;
	new Ajax.Request(source,
	{
		onSuccess: util.updateFields,
		asynchronous:true
	});
}
function ottimizza(idStruttura,livello)
{
	var source = '?mode=ottimizza&type=ajax&idStruttura='+idStruttura+'&livello='+livello+'&actualMode='+actualMode;;
	new Ajax.Request(source,
	{
		onSuccess: util.updateFields,
		asynchronous:true
	});
}
function proporziona(idStruttura,livello)
{
	var source = '?mode=proporziona&type=ajax&idStruttura='+idStruttura+'&livello='+livello+'&actualMode='+actualMode;
	new Ajax.Request(source,
	{
		onSuccess: util.updateFields,
		asynchronous:true
	});
}

// Aggiungo gli effetti al click dei vari tab
addClickTab();
// Riapro l'ultimo tab aperto
cambiaTab(tab);
