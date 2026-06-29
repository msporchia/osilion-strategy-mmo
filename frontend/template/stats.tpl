<!--{include file="header_adm.tpl"}-->
<table>
  <tr>
    <td><img src="/graph.png?mode=click_banner"></td>
    <td><img src="/graph.png?mode=iscr_banner"></td>
  </tr>
  <tr>
    <td><img src="/graph.png?mode=punti_banner&point=2&serv=it1"></td>
    <td><img src="/graph.png?mode=punti_banner&point=6&serv=it1"></td>
  </tr>
  <tr>
    <td><img src="/graph.png?mode=punti_banner&point=10&serv=it1"></td>
    <td><img src="/graph.png?mode=punti_banner&point=50&serv=it1"></td>    
  </tr>
  <tr>
    <td><img src="/graph.png?mode=online_ora&serv=it1"></td>
    <td><img src="/graph.png?mode=online_day&serv=it1"></td>    
  </tr>
  <tr>
    <td><img src="/graph.png?mode=online_day&day=30&point=30&serv=it1"></td>
    <td></td>    
  </tr>
</table>
<!--{*
<div>
  <table>
    <tr>
      <td>
        <a class="gd" param="accessi" serv="b1">Accessi ogni giorno</a><br>
        <a class="gd" param="reg&point=15">Registrazioni a Osilion</a><br>
        <a class="gd" param="0day&point=15" serv="b1">Dati abbandono primo giorno</a><br>
      </td>
      <td>
        <a href="stats.php?mode=update&s=b1&t=user" target="_new">Aggiorna statistiche utenti</a><br>
        <table>
          <tr>
            <td>Referal (vuoto = tutti)</td>
            <td><input name="ref" type="text" id="inp_ref" size="5"> <input type="button" name="Grafico abbandono" value="Grafico abbandono" onClick="keep_graph()"></td>
          </tr>
        </table>
        </td>
      </td>
    </tr>
  </table>
</div>
<div style="text-align:center;">
  <iframe frameborder="0" scrolling="no" id="graph" src="" width="900" height="5000">
  </iframe>
</div>
<script>
function keep_graph()
{
  var ref = $('inp_ref').value;
  showGraph('','t=keep&s=b1&ref='+ref,true);
}
function onLoad()
{
  $$('.gr').each(function (a)
  {
    var param = 't='+a.readAttribute('param');
    var serv = a.readAttribute('serv');
    if (serv) param += '&s='+serv;
    Event.observe(a, 'click', showGraph.bindAsEventListener('',param,false));
  });
  $$('.gd').each(function (a)
  {
    var param = 't='+a.readAttribute('param');
    var serv = a.readAttribute('serv');
    if (serv) param += '&s='+serv;
    Event.observe(a, 'click', showGraph.bindAsEventListener('',param,true));
  });
}
function showGraph(e,param,dynamic)
{
  var url = '/stats.php?mode=ajax&'+param;
  if (dynamic) url += '&type=dynamic';
  $('graph').src = url;
  //new Ajax.Updater($('graph'),url,{asynchronous:true});
}
onLoad();
</script>
*}-->
<!--{include file="footer_adm.tpl"}-->