<!--{if ($static)}-->

  <a href="/graph.html?<!--{$param}-->">Debug</a><br><br>
  <img src="/graph.jpg?<!--{$param}-->">
<!--{elseif ($graf.type == 'table')}-->
<table>
  <!--{foreach item=val from=$graf.values name=iter}-->
  <tr>
  <!--{if ($smarty.foreach.iter.first)}-->
    <!--{foreach item=it key=nome from=$val}-->
    <th><!--{$nome}--></th>
    <!--{/foreach}-->
  </tr>
  <tr>
  <!--{/if}-->
    <!--{foreach item=it key=nome from=$val}-->
    <td><!--{$it}--></td>
    <!--{/foreach}-->
  </tr>
  <!--{/foreach}-->
</table>
<!--{else}-->
    <!--Load the AJAX API-->
    <a href="/graph.html?<!--{$param}-->">Debug</a><br><br>
    <script type="text/javascript" src="https://www.google.com/jsapi"></script>
    <script type="text/javascript">

      // Load the Visualization API and the piechart package.
      google.load('visualization', '1.0', {'packages':['corechart','table']});

      // Set a callback to run when the Google Visualization API is loaded.
      google.setOnLoadCallback(drawChart);
      function drawChart()
      {
        var data = google.visualization.arrayToDataTable([
        <!--{if ($graf.type == 'line')}-->
          ['<!--{$graf.nome_col}-->', '<!--{$graf.nomi[0]}-->'],
          <!--{foreach item=val from=$graf.values name=iter}-->
            <!--{if (!$smarty.foreach.iter.last)}-->
            ['<!--{$val.nome}-->', <!--{$val.val}-->],
            <!--{else}-->
            ['<!--{$val.nome}-->', <!--{$val.val}-->]
            <!--{/if}-->
          <!--{/foreach}-->
        <!--{elseif ($graf.type == 'bars')}-->
          ['<!--{$graf.nome_col}-->', '<!--{$graf.nomi[0]}-->', '<!--{$graf.nomi[1]}-->'],
          <!--{foreach item=val from=$graf.values name=iter}-->
            <!--{if (!$smarty.foreach.iter.last)}-->
            ['<!--{$val.nome}-->', <!--{$val.val}-->, <!--{$val.val2}-->],
            <!--{else}-->
            ['<!--{$val.nome}-->', <!--{$val.val}-->, <!--{$val.val2}-->]
            <!--{/if}-->
          <!--{/foreach}-->
        <!--{/if}-->
        ]);

        var options = {
          title: '<!--{$graf.title}-->'
        };
        <!--{if ($graf.type == 'line')}-->
        var chart = new google.visualization.LineChart(document.getElementById('chart_div'));
        <!--{elseif ($graf.type == 'bars')}-->
        var chart = new google.visualization.ColumnChart(document.getElementById('chart_div'));
        <!--{/if}-->
        chart.draw(data, options);
        
        var table = new google.visualization.Table(document.getElementById('table_div'));
        table.draw(data, {showRowNumber: true});

      }
    </script>
  <div id="chart_div" style="width: 700px; height: 200px;"></div>
  <div id="table_div" style="width: 500px; height: 1000px; left:150px; top:50px; position:relative"></div>
<!--{/if}-->