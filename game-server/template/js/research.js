function cambiaTab(nuovoTab)
{
	if (nuovoTab == '')
		nuovoTab = Cookie.get('tab_r');

	var tabs = new Array("r_am","r_in","r_ev","r_ec","r_rf","r_rc","r_af","r_ac","r_df","r_dc","t_gr","t_gv");
	var def = "r_am";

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

	Cookie.set('tab_r',nuovoTab);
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

Event.observe(window, 'load', function()
{
	// Aggiungo gli effetti al click dei vari tab
	addClickTab();

	// Riapro l'ultimo tab aperto
	cambiaTab(tab);
});

function accoda(idStruttura)
{
	var source = 'research.php?mode=accoda&type=ajax&idRicerca='+idStruttura+'&actualMode='+actualMode;;
	new Ajax.Request(source,
	{
		onSuccess: util.updateFields,
		asynchronous:true
	});
}
function deaccoda(idCoda)
{
	var source = 'research.php?mode=deaccoda&type=ajax&id='+idCoda+'&actualMode='+actualMode;
	new Ajax.Request(source,
	{
		onSuccess: util.updateFields,
		asynchronous:true
	});
}
function ottimizza(idRicerca,livello)
{
	var source = 'research.php?mode=ottimizza&type=ajax&idRicerca='+idRicerca+'&livello='+livello+'&actualMode='+actualMode;;
	new Ajax.Request(source,
	{
		onSuccess: util.updateFields,
		asynchronous:true
	});
}
function proporziona(idRicerca,livello)
{
	var source = 'research.php?mode=proporziona&type=ajax&idRicerca='+idRicerca+'&livello='+livello+'&actualMode='+actualMode;
	new Ajax.Request(source,
	{
		onSuccess: util.updateFields,
		asynchronous:true
	});
}
