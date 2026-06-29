function loadTooltip()
{
	if ($('mvill')) $('mvill').childElements().each(assegnaTipGrafico);
	if ($('mris')) $('mris').childElements().each(assegnaTipGrafico);
}
function assegnaTipGrafico(map)
{
	var idEdificio = map.readAttribute('idEd');
	var idImg = 'ge_'+idEdificio;
	var idCerchio = 'gc_'+idEdificio;
	
	// Verifico che i vari elementi siano presenti
	if (!$('gi_'+idEdificio))
	{
		console.log('gi_'+idEdificio+' non esiste');
		return;
	}
	if (!$(idImg))
	{
		idImg = 'ga_'+idEdificio;
		idCerchio = 'gca_'+idEdificio;
	}
	if (!$(idImg))
	{
		console.log(idImg+' / ge_'+idEdificio+' non esiste');
		return;
	}
	if (!$(idCerchio))
	{
		console.log(idCerchio+' non esiste');
		return;
	}	
	
	// Creo il tooltip
	var tip = new ToolTip.Base(map,'gi_'+idEdificio,
		{hideAfter:100,
		 showAfter:1500,
		 hook:
		 {
			 type:'bot-rig',
			 obj:idImg,
			 left:-50,
			 top:-50
		 },
		 showOnClick:true
		});
		
	$(idCerchio).setOpacity(0.4);
	tip.addCallBack(function () { $(idCerchio).show() },'mouseIn');
	tip.addCallBack(function () { $(idCerchio).hide() },'mouseOut');
}

function onLoadVGrafico()
{
	loadTooltip();
}


Event.observe(window, 'load', function()
{
	onLoadVGrafico();
});
