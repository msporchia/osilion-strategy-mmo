function truppeMax(id,tipo)
{
	var truppa = truppe[id];
	// Calcolo in base alle risorse quanti ne potrei addestrare
	var min = parseInt(truppa.maxAdd);
	var minAtt = 0;
	if (tipo == 'max')
	{
		$('truppa_'+id).value = min;
		return;
	}
	
	truppa.argilla = parseInt(truppa.argilla);
	truppa.ferro = parseInt(truppa.ferro);
	truppa.legno = parseInt(truppa.legno);
	truppa.pietra = parseInt(truppa.pietra);

	if (truppa.argilla > 0)
	{
		minAtt = Math.floor(argilla.stato/truppa.argilla);
		if (minAtt < min)
			min = minAtt;
	}


	if (truppa.ferro > 0)
	{
		minAtt = Math.floor(ferro.stato/truppa.ferro);
		if (minAtt < min)
			min = minAtt;
	}

	if (truppa.legno > 0)
	{
		minAtt = Math.floor(legno.stato/truppa.legno);
		if (minAtt < min)
			min = minAtt;
	}

	if (truppa.pietra > 0)
	{
		minAtt = Math.floor(pietra.stato/truppa.pietra);
		if (minAtt < min)
			min = minAtt;
	}

	$('truppa_'+id).value = min;
}
function addestraTruppe(id)
{
	var quantita = $('truppa_'+id).value;
	var source = 'caserma.php?mode=addestra&idTruppa='+id+'&quantita='+quantita+'&actualMode='+actualMode;;
	new Ajax.Request(source,
	{
		onSuccess: util.updateFields,
		asynchronous:true
	});
	$('truppa_'+id).value = '';
}
function deaccodaTruppe(id)
{
	var source = 'caserma.php?mode=deaccoda&id='+id+'&actualMode='+actualMode;;
	new Ajax.Request(source,
	{
		onSuccess: util.updateFields,
		asynchronous:true
	});
}
