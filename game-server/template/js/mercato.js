function aggiornaVendita()
{
	clegno = 0;
	cferro = 0;
	cargilla = 0;
	cpietra = 0;

	if (parseInt(document.vendi.legno.getValue()))
		clegno = document.vendi.legno.getValue()*vLegno/1000;
	if (parseInt(document.vendi.ferro.getValue()))
		cferro = document.vendi.ferro.getValue()*vFerro/1000;
	if (parseInt(document.vendi.argilla.getValue()))
		cargilla = document.vendi.argilla.getValue()*vArgilla/1000;
	if (parseInt(document.vendi.pietra.getValue()))
		cpietra = document.vendi.pietra.getValue()*vPietra/1000;

	$('renditaLegno').textContent = numberFormat(Math.floor(clegno));
	$('renditaFerro').textContent = numberFormat(Math.floor(cferro));
	$('renditaargilla').textContent = numberFormat(Math.floor(cargilla));
	$('renditaPietra').textContent = numberFormat(Math.floor(cpietra));
	$('renditaTotale').textContent = numberFormat(Math.floor(clegno+cferro+cargilla+cpietra));
}

function aggiornaAcquisto()
{
	clegno = 0;
	cferro = 0;
	cargilla = 0;
	cpietra = 0;

	if (parseInt(document.compra.legno.getValue()))
		clegno = document.compra.legno.getValue()*aLegno/1000;
	if (parseInt(document.compra.ferro.getValue()))
		cferro = document.compra.ferro.getValue()*aFerro/1000;
	if (parseInt(document.compra.argilla.getValue()))
		cargilla = document.compra.argilla.getValue()*aArgilla/1000;
	if (parseInt(document.compra.pietra.getValue()))
		cpietra = document.compra.pietra.getValue()*aPietra/1000;

	$('costoLegno').textContent = numberFormat(Math.floor(clegno));
	$('costoFerro').textContent = numberFormat(Math.floor(cferro));
	$('costoargilla').textContent = numberFormat(Math.floor(cargilla));
	$('costoPietra').textContent = numberFormat(Math.floor(cpietra));
	$('costoTotale').textContent = numberFormat(Math.floor(clegno+cferro+cargilla+cpietra));

}

function vendiMax(risorsa)
{
	var max = 0;
	if (risorsa == 'vFerro')
		max = ferro.stato;
	else if (risorsa == 'vLegno')
		max = legno.stato;
	else if (risorsa == 'vArgilla')
		max = argilla.stato;
	else if (risorsa == 'vPietra')
		max = pietra.stato;
	else
		console.log('VendiMax: risorsa non trovata '+risorsa);
		
	max = max-1;
	if (max < 0) max = 0;

	$(risorsa).value =  Math.floor(max);
	aggiornaVendita();
}

function compraMax(risorsa)
{
	var max = 0;
	var costoGibli = 0;
	if (risorsa == 'aFerro')
	{
		max = ferro.max-ferro.stato;
		costoGibli = max*aFerro/1000;
	}
	else if (risorsa == 'aLegno')
	{
		max = legno.max-legno.stato;
		costoGibli = max*aLegno/1000;
	}
	else if (risorsa == 'aArgilla')
	{
		max = argilla.max-argilla.stato;
		costoGibli = max*aArgilla/1000;
	}
	else if (risorsa == 'aPietra')
	{
		max = pietra.max-pietra.stato;
		costoGibli = max*aPietra/1000;
	}
	else
		console.log('CompraMax: risorsa non trovata '+risorsa);

	var totGibli = gibli;

	if (parseInt(document.compra.legno.getValue()) && risorsa != 'aLegno')
		totGibli -= document.compra.legno.getValue()*aLegno/1000;
	if (parseInt(document.compra.ferro.getValue()) && risorsa != 'aFerro')
    totGibli -= document.compra.ferro.getValue()*aFerro/1000;
	if (parseInt(document.compra.argilla.getValue()) && risorsa != 'aArgilla')
		totGibli -= document.compra.argilla.getValue()*aArgilla/1000;
	if (parseInt(document.compra.pietra.getValue()) && risorsa != 'aPietra')
		totGibli -= document.compra.pietra.getValue()*aPietra/1000;

	// Devo proporzionare in base ai gibli che ho
	if (costoGibli > totGibli)
		max = max*(totGibli/costoGibli);

	if (max < 0)
		max = 0;

	$(risorsa).value =  Math.floor(max);
	aggiornaAcquisto();
}

function mer_checkAcquista()
{
  // Verifico se ho abbastanza ghibli
  var tot = 0;
  tot += Math.floor($('aArgilla').value)*aArgilla/1000;
  tot += Math.floor($('aPietra').value)*aPietra/1000;
  tot += Math.floor($('aFerro').value)*aFerro/1000;
  tot += Math.floor($('aLegno').value)*aLegno/1000;

  var okGhibli = (tot < gibli);
  if (!okGhibli) okGhibli = confirm('Non hai abbastanza ghibli per acquistare le risorse, vuoi proseguire ugualmente?');
  if (!okGhibli) return false;

  // Verifico se ho posto per queste risorse
  var okRisorse = true;
  if (argilla.stato+Math.floor($('aArgilla').value) > argilla.max) okRisorse = false;
  if (pietra.stato+Math.floor($('aPietra').value) > pietra.max) okRisorse = false;
  if (ferro.stato+Math.floor($('aFerro').value) > ferro.max) okRisorse = false;
  if (legno.stato+Math.floor($('aLegno').value) > legno.max) okRisorse = false;
  
  if (!okRisorse)  okRisorse = confirm('Non hai abbastanza spazio per tutte queste risorse, vuoi proseguire ugualmente?');
  return okRisorse;
}

function mer_checkVendi()
{
  // Verifico se ho abbastanza risorse da vendere
  var okRisorse = true;
  if (Math.floor($('vArgilla').value) > argilla.stato) okRisorse = false;
  if (Math.floor($('vPietra').value) > pietra.stato) okRisorse = false;
  if (Math.floor($('vFerro').value) > ferro.stato) okRisorse = false;
  if (Math.floor($('vLegno').value) > legno.stato) okRisorse = false;
  
  if (!okRisorse) return confirm('Non hai abbastanza spazio per contenere tutte queste risorse, vuoi proseguire ugualmente?');
  return true;
}
