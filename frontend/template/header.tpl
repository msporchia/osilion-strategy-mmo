<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
	<head>
		<title>Osilion :: Login Page</title>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
		<link rel="icon" href="/favicon.ico" type="image/png" />
		<link href="/template/css/style.css" rel="stylesheet" type="text/css" />
    <script src="/template/js/protaculous-min.js" type="text/javascript"></script>
		<script src="/template/js/scroller.js" type="text/javascript"></script>
		<script src="/template/js/tooltip.js" type="text/javascript"></script>
		<script src="/template/js/login.js" type="text/javascript"></script>
		<script src="/template/js/timer.js" type="text/javascript"></script>
		<script>
			document.createElement('open');
			document.createElement('closed');
			document.createElement('cont');
			document.createElement('tit');
			document.createElement('info');
			document.createElement('row');
			document.createElement('lab');
		</script>
	</head>
	<body>
    <div id="page_1">
      <div id="page_2">
        <div id="page_3">
          <!--{if ($bg != '')}-->
          <div id="page_4" class="bg_<!--{$bg}-->">
          <!--{elseif ($bg != 'none')}-->
					<div id="page_4" class="bg_def">
          <!--{else}-->
          <div id="page_4">
          <!--{/if}-->
						<div id="head_button">
							<a id="b_1" href="/" class="active"></a>
							<a id="b_2" href="/acquista.html"></a>
							<a id="b_3" href="/opzioni.html"></a>
							<a id="b_4" href="http://it.osilion.com/forum/" target="_forum"></a>
							<a id="b_5" href="http://wiki.osilion.com/" target="_wiki"></a>
							<a id="b_6" href="/ticket.html"></a>
						</div>
						<div id="server">
            <!--{foreach item=serv from=$server}--> 
							<div class="s_<!--{$serv.num}-->">
								<tit><!--{$serv.nome}--></tit>
                <open>
									<table>
										<tr>
											<td width="140px">
												Velocit&agrave;: <strong>1x</strong>
												<!--{if ($smarty.now >= $serv.start)}-->
                          <br>Iniziato il: <strong><!--{$serv.start|date_format:"%d-%m-%Y"}--></strong>
                          <br>Iscritti: <strong><!--{$serv.utenti}--></strong>
                          <br>Online: <strong><!--{$serv.online}--></strong>
                        <!--{else}-->
                          <br>Inizier&agrave; il: <strong><!--{$serv.start|date_format:"%d-%m-%Y alle %H"}--></strong>
                          <br>Mancano: <span class="decrementaFast" ajaxUpdate="1"><!--{$serv.start-$smarty.now|prettyTime}--></span></b>
                          <br>Iscritti: <strong><!--{$serv.utenti}--></strong>
                        <!--{/if}-->
											</td>
											<td>
                        <!--{if (($serv.public_test > 0) || ($serv.test > 0))}-->
                          <strong>SERVER DI TEST</strong>
                          <br>Account: <strong><!--{$serv.utente.username}--></strong>
                        <!--{elseif ($serv.utente.username != '')}-->
                          Account: <strong><!--{$serv.utente.username}--></strong>
                          <br>Villaggi: <strong><!--{$serv.utente.numVillaggi}--></strong>
                          <br>Alleanza: <strong><!--{$serv.utente.alleanza}--></strong>
                        <!--{else}-->
                          Non sei iscritto a questo server
                          <br>Premi su ENTRA per accedere!
                        <!--{/if}-->
											</td>
										</tr>
									</table>
								</open>
								<closed>
									Iscritti: <strong><!--{$serv.utenti}--></strong>
                  <!--{if (($serv.public_test > 0) || ($serv.test > 0))}-->
                    <br><strong>SERVER DI TEST</strong>
                  <!--{elseif ($serv.utente.username != '')}-->
                    <br>Account: <strong><!--{$serv.utente.username}--></strong>
                  <!--{else}-->
                    <br>Non sei iscritto qui
                  <!--{/if}-->
								</closed>
                
								<a href="/server_<!--{$serv.num}-->.html">&nbsp;</a>
                <a href="/server_<!--{$serv.num}-->.html" class="detail">&nbsp;</a>
                <!--{if (($serv.test > 0) || ($serv.utente.username != ''))}-->
								<a href="/server_<!--{$serv.num}-->.html?mode=loginServ" class="enter"></a>
                <!--{else}-->
                <a href="/server_<!--{$serv.num}-->.html?reg=1" class="enter"></a>
                <!--{/if}-->
                
							</div>
						<!--{/foreach}-->
						</div>
          
						<!--{if ($tick_unread > 0)}-->
            <a id="new_ticket" href="/ticket.html"><!--{$tick_unread}--></a>
						<!--{/if}-->
						
            <!--{if ($logged)}-->
            <div id="b_login" class="active">
              <strong><!--{$user.email}--></strong><br>
              Effettua il <a href="/logout.html">Log Out</a>
            </div>
            <!--{else}-->
            <div id="b_login">
							Effettua il <a href="/login.html">Login</a><br>
							Non Sei registrato? <a href="/register.html">Registrati</a>
						</div>
            <!--{/if}-->
            <!--{if (!$logged)}-->
						<div id="f_login">
							<form action="/login.html" method="post">
                <table>
								<tr>
									<td><input type="text" name="email" style="width:130px;"></td>
									<td><input type="password" name="password" style="width:100px;"></td>
									<td><input type="submit" name="submit" value="Login" style="width:100px;"></td>
								</tr>
								<tr>
									<td>E-Mail</td>
									<td>Password</td>
									<td><input type="checkbox" name="remember"> Ricordami</td>
								</tr>
							</table>
              </form>
						</div>
            <!--{/if}-->
            <div id="b_centr">
            
            <!--{if ($errore != '')}-->
              <div class="pagina">
                <div>&nbsp;</div>
                <div>
                  <tit>Errore</tit>
                  <cont>
                    <!--{$errore}-->
                  </cont>
                </div>
                <div>&nbsp;</div>
              </div>
            <!--{/if}-->
            <!--{if ($info != '')}-->
              <div class="pagina">
                <div>&nbsp;</div>
                <div>
                  <tit>Informazioni</tit>
                  <cont>
                    <br>
                    <!--{$info}-->
                  </cont>
                </div>
                <div>&nbsp;</div>
              </div>
            <!--{/if}-->