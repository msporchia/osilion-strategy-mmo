<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Osilion :: <!--{$smarty.const.SERVER_VERSION}-->  :: <!--{$smarty.const.SERVER_SPEED}-->x</title>
		<link rel="icon" href="/favicon.ico" type="image/png" />
		
    <style>
    html,body
    {
      background-color:black;
      font-family: verdana;
      font-size:small;
      color: #5d342a;
      height:100%;
      margin:0;
      padding:0;
      border:none;
      margin-bottom: 18px; /* Mostro la barra di scorrimento a sinistra, così evito che continui a comparire/scomparire */
      cursor: url(/image/misc/pointer.gif), auto;
      background-repeat:no-repeat;
    }
    img{	border-width: 0px;	border-style: none; }
    table { border:0px;	width:100%; border-collapse:collapse;	}
    table tr td { vertical-align:top; }
    a {	text-decoration: none;	color: #5A4B44; }
    a:hover {	text-decoration: none; color: #85543d; text-decoration:inherit;	cursor: url(/image/misc/hand.gif), pointer; }
    input[type="button"],input[type="submit"] { cursor: url(/image/misc/hand.gif), pointer !important; }
    
    #end_head
    {
      height:556px;
      background-image:url('image/end/end_head.jpg');
      background-repeat:no-repeat;
      width:800px;
    }
    #end_head_title
    {
      position:relative;
      top: 100px;
      left: 150px;
      width: 500px;
      text-align:center;
      font-weight:bold;
      font-size:large;
      color:white;
      font-variant:small-caps;
    }
    #end_body
    {
      background-image:url('/image/end/end_body.jpg');
      background-repeat:repeat-y;
      width:800px;
    }
    #end_body_text
    {
      padding-left:40px;
      width:720px;
    }
    #end_foot
    {
      background-image:url('/image/end/end_foot.jpg');
      background-repeat:no-repeat;
      height:72px;
      width:800px;
    }
    
    .table
    {
      width:80%;
    }
    .table tr th
    {
      text-align:left;
      font-weight:bold;
      font-size:15px;
      color:#826040;
    }
    .lista tr td
    {
      border-top:1px dotted #ada48a;
      border-bottom:1px dotted #ada48a;
      color:#5A4B44;
    }
    .lista tbody tr:hover
    {
      background-color:#e4e0cf;
    }
    .nover tbody tr:hover
    {
      background-color:transparent !important;
    }
    .selez td
    {
      background-color:#e4e0cf !important;
    }
    
    .title
    {
      text-align:center !important;
      font-size:15px !important;
      color:#583016 !important;
      background-image:url(<!--{$smarty.const.STATIC_IMG}-->/misc/thead.gif);
      height: 24px;
      background-repeat:repeat-x;
    }
    
    input
    {
      background-color:#998b6e;
      background-image:url(<!--{$smarty.const.STATIC_IMG}-->/input.gif);
      border:0px;
      color:#74513b;
      font-weight:bold;
      font-family: verdana;
      font-size:x-small;
    }
    #pagina {	width:799px;	position:absolute; left:50%; margin-left:-400px; }

    </style>
  </head>
  <body>
  <div id="pagina">
    <div id="end_head">
      <div id="end_head_title">
        Ally vincitrice: <!--{$winAlly.nome}-->
      </div>
    </div>
    <div id="end_body">
      <div id="end_body_text">
        <center>
        <table class="table">
          <tr>
            <th class="title">Statistiche<br><br></th>
          </tr>
          <tr>
            <td style="font-size:13px; text-align:center; font-weight:bold; border-top:1px dotted #ada48a; border-bottom:1px dotted #ada48a;">
              <a href="end.php?mode=winner">Alleanza Vincitrice</a> |
              <a href="end.php?mode=user">Giocatori</a> |
              <a href="end.php?mode=villaggi">Villaggi</a> |
              <a href="end.php?mode=ricerche">Ricerche</a> |
              <a href="end.php?mode=esercito">Esercito</a> |
              <a href="end.php?mode=ally">Alleanze</a> |
              <a href="end.php?mode=att">Attaccanti</a> |
              <a href="end.php?mode=dif">Difensori</a>
            </td>
          </tr>
          <tr>
            <td><br></td>
          </tr>
          <tr>
            <td>
              <!--{if ($winner)}-->
              <table class="lista">
                <thead>
                  <tr>
                    <th colspan="5" class="title">Alleanza Vincitrice<br><br></th>
                  </tr>
                  <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th width="100px">Villaggi</th>
                    <th width="100px">Punti</th>
                  </tr>
                  <tr>
                </thead>
                <tbody>
                  <!--{foreach item=vill from=$stats}-->
                    <tr>
                      <td><!--{$vill.posizione}--></td>
                      <td><!--{$vill.username}--></td>
                      <td><!--{$vill.numVillaggi}--></td>
                      <td><!--{$vill.punti|prettyNumber}--></td>
                    </tr>
                  <!--{/foreach}-->
                </tbody>
              </table>
              <!--{/if}-->
              
              <!--{if ($showUser)}-->
              <table class="lista">
                <thead>
                  <tr>
                    <th colspan="5" class="title">Utenti<br><br></th>
                  </tr>
                  <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th width="100px">Villaggi</th>
                    <th width="100px">Punti</th>
                    <th width="100px">Alleanza</th>
                  </tr>
                  <tr>
                </thead>
                <tbody>
                  <!--{foreach item=vill from=$stats}-->
                    <!--{if (($vill.idUser == $user.id) || ($vill.idUser == $search.id))}-->
                    <tr class="selez">
                    <!--{else}-->
                    <tr>
                    <!--{/if}-->
                      <td><!--{$vill.posizione}--></td>
                      <td><!--{$vill.username}--></td>
                      <td><!--{$vill.numVillaggi}--></td>
                      <td><!--{$vill.punti|prettyNumber}--></td>
                      <td><!--{$vill.alleanza}--></td>
                    </tr>
                  <!--{/foreach}-->
                </tbody>
                <tfoot>
                  <tr>
                    <td colspan="5"><br><br></td>
                  </tr>
                  <tr>
                    <td colspan="3"><!--{$paginazione}--></td>
                    <td colspan="2">
                      <form action="end.php" method="get">
                        <input type="text" value="<!--{$search.username}-->" name="nome">
                        <input type="hidden" name="mode" value="<!--{$mode}-->">
                        <input type="submit" name="Cerca" value="Cerca">
                      </form>
                    </td>
                  </tr>
                </tfoot>
              </table>
              <!--{/if}-->
        
              <!--{if ($showVill)}-->
              <table class="lista">
                <thead>
                  <tr>
                    <th colspan="5" class="title">Utenti<br><br></th>
                  </tr>
                  <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th width="100px">Villaggio</th>
                    <th width="100px">Punti</th>
                    <th width="100px">Alleanza</th>
                  </tr>
                  <tr>
                </thead>
                <tbody>
                  <!--{foreach item=vill from=$stats}-->
                    <!--{if (($vill.idUser == $user.id) || ($vill.nome == $search.nome))}-->
                    <tr class="selez">
                    <!--{else}-->
                    <tr>
                    <!--{/if}-->
                      <td><!--{$vill.posizione}--></td>
                      <td><!--{$vill.username}--></td>
                      <td><!--{$vill.nome}--></td>
                      <td><!--{$vill.punti|prettyNumber}--></td>
                      <td><!--{$vill.alleanza}--></td>
                    </tr>
                  <!--{/foreach}-->
                </tbody>
                <tfoot>
                  <tr>
                    <td colspan="5"><br><br></td>
                  </tr>
                  <tr>
                    <td colspan="3"><!--{$paginazione}--></td>
                    <td colspan="2">
                      <form action="end.php" method="get">
                        <input type="text" value="<!--{$search.nome}-->" name="nome">
                        <input type="hidden" name="mode" value="<!--{$mode}-->">
                        <input type="submit" name="Cerca" value="Cerca">
                      </form>
                    </td>
                  </tr>
                </tfoot>
              </table>
              <!--{/if}-->
        
              <!--{if ($showAlly)}-->
              <table class="lista">
                <thead>
                  <tr>
                    <th colspan="5" class="title">Alleanze<br><br></th>
                  </tr>
                  <tr>
                    <th width="50px">#</th>
                    <th width="150px">Nome</th>
                    <th>Giocatori</th>
                    <th>Punteggio</th>
                    <th>Media Punti</th>
                  </tr>
                  <tr>
                </thead>
                <tbody>
                  <!--{foreach item=ally from=$alleanze}-->
                    <tr>
                      <td><!--{$ally.posizAlly}--></td>
                      <td><!--{$ally.nome}--></td>
                      <td><!--{$ally.player}--></td>
                      <td><!--{$ally.pAlly|prettyNumber}--></td>
                      <td>
                        <!--{if ($ally.player > 0)}-->
                          <!--{$ally.pAlly/$ally.player|prettyNumber}-->
                        <!--{/if}-->
                      </td>
                    </tr>
                  <!--{/foreach}-->
                </tbody>
              </table>
              <!--{/if}-->
            </td>
          </tr>
        </table>
        </center>
      </div>
    </div>
    <div id="end_foot">
    </div>
  </div>
  </body>
</html>