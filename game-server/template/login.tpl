<!--{include file="header_login.tpl"}-->
	<!--{if ($errore != '')}-->
		<div class="alert"><!--{$errore}--></div><br>
	<!--{else}-->
		<!--{if ($smarty.now < $smarty.const.SERVER_START)}-->
		<div class="alert" style="font-size:18px;">Il gioco inizier&agrave; tra <b><span class="decrementaFast" ajaxUpdate="1"><!--{$smarty.const.SERVER_START-$smarty.now|prettyTime}--></span></b></div>
		<!--{/if}-->
	<!--{/if}-->
	<div style="display:none; position:absolute; top:160px; left:100px;	padding:3px; background-image:url(/image/misc/tooltip.gif); border: 2px solid #c8aa92; color:#5e493f; text-align:left;" id="ie7warn">
		Stai utilizzando una versione obsoleta di IE ( Internet Explorer 7 )<br>
		Osilion non supporta questa versione per via delle carenze di IE7<br><br>
		Aggiorna il tuo browser ad una nuova versione, otterrai dei benefici su moltissimi siti ( facebook, gmail .. )<br>
		L'aggiornamento &egrave; consigliato anche da Microsoft per una questione di sicurezza!<br><br><br>
		Osilion consiglia <b><a href="http://www.mozilla-europe.org/it/">FireFox 3.0</a></b><br>
		Ma supporta attivamente anche <b><a href="http://www.google.com/chrome/">Chrome</a></b>, il browser di google<br>
		E l'ultima versione di <b><a href="http://www.microsoft.com/windows/Internet-explorer/">Internet Explorer 8.0</a></b><br><br>
	</div>
	<div id="boxcent">
	<!--{if $register}-->
		<script>
		function checkForm(form)
		{
			if (form.username.value == '')
			{
				alert('Inserisci l\'username');
				return false;
			}
			if (form.password.value == '')
			{
				alert('Inserisci una password');
				return false;
			}
			if (form.password.value != form.repassword.value)
			{
				alert('Le password non coincidono');
				return false;
			}
			if (form.email.value == '')
			{
				alert('Inserisci un e-mail');
				return false;
			}
			return true;
		}
		</script>
		<form action="index.php" method="post" name='registrazione' onsubmit="return checkForm(this)">
			<table>
				<tr>
					<td colspan="2">
						Crea un nuovo account ed entra nel mondo di osilion!
						<br><br>
					</td>
				</tr>
				<tr>
					<td>Username</td>
					<td><input type="text" name="username">
				</tr>
				<tr>
					<td>Password</td>
					<td><input type="password" name="password">
				</tr>
				<tr>
					<td>Ripeti la Password</td>
					<td><input type="password" name="repassword">
				</tr>
				<tr>
					<td>E-Mail*</td>
					<td><input type="text" name="email"></td>
				</tr>
				<tr>
					<td colspan="2" style="text-align:center;">
						<input type="submit" name="submit" value="Registrati">
						<input type="hidden" name="mode" value="register">
					</td>
				</tr>
				<tr>
					<td colspan="2">
						<br><br>
						<br>* L'e-mail deve essere <b>VALIDA</b> e <b>FUNZIONANTE</b>, in caso contrario non potrai:
						<br> - <b>Recuperare la password in caso la smarrisci</b>
						<br> - Provare che l'account &egrave; tuo
						<br> - Inviare messaggi agli altri utenti
					</td>
				</tr>
			</table>
		</form>
		<!--{/if}-->

		<!--{if ($login)}-->
			<table>
				<tr>
					<td>
						Una grande carestia ha decimato l'antico regno isolando per lungo tempo
						i pochi sopravvissuti in piccole trib&ugrave; sempre contrapposte ed ostili tra loro.<br>
						Lunghe battaglie precederanno	l'unificazione di un popolo che nel passato
						ha condiviso lunghi anni di gloria.<br>
						<br>
						Sei un capo carismatico e determinato? Pensi di poter competere con una strategia degna
						di un leader? <br>
						E' giunto il momento di prendere per mano il destino del tuo popolo.<br>
						<br>
						<br>
						Osilion &egrave; un browser game - non sono richiesti download n&egrave; alcuna installazione.
						<br><br>
					</td>
				</tr>
				<tr>
					<td>
						<a href="index.php?mode=register" class="puls pcos" style="margin: auto;">Gioca Subito</a>
					</td>
				</tr>
			</table>
		<!--{/if}-->

		<!--{if ($recovery)}-->
		<form accept="index.php?mode=recovery" method="post">
			<table>
				<tr>
					<td>Inserisci l'e-mail di registrazione</td>
				</tr>
				<tr>
					<td><input type="text" name="email"></td>
				</tr>
				<tr>
					<td><input type="submit" name="Recupera" value="Recupera"></td>
				</tr>
			</table>
		</form>
		<!--{/if}-->


		<!--{if ($modificaPass)}-->
			<!--{if ($cambiato)}-->
				<table>
					<tr>
						<td>
							La tua password &egrave; stata modificata<br>
							Premi sul link seguente per effettuare il login con la tua nuova password<br><br>
							<a href="<!--{$smarty.const.SERVERPATH}-->/?mode=login">Effettua il login</a>
						</td>
					</tr>
				</table>
			<!--{else}-->
				<form action="<!--{$smarty.const.SERVERPATH}-->/?mode=modificaPass&confirm=<!--{$user.confirm}-->&idUser=<!--{$user.id}-->" method="post">
				<table>
					<tr>
						<td>Username</td>
						<td><b><!--{$user.username}--></b></td>
					</tr>
					<tr>
						<td>Password</td>
						<td><input type="password" name="newPass"></td>
					</tr>
					<tr>
						<td colspan="2"><input type="submit" name="Modifica Password" value="Modifica Password"></td>
					</tr>
				</table>
				</form>
			<!--{/if}-->
		<!--{/if}-->

		<!--{if $confirm}-->
			Complimenti, login riuscito.
			<br>benvenuto <!--{$user.username}-->
			<br><a href="?mode=logout">LogOut</a>
		<!--{/if}-->

		<!--{if ($logged)}-->
			<center><a href="village.php">Vai al gioco</a></center>
		<!--{/if}-->
	</div>

	<div id="box1left">
		<table>
			<tr>
				<td valign="middle">
					<a class="freccia_left disab" onClick="scrollImg(-1,'prev');" id="prev_left"></a>
				</td>
				<td>
					<div id="prev_scroll">
						<a class="prev"><img src="/image/prev/t_prev1.gif"></a>
						<a class="prev"><img src="/image/prev/t_prev2.gif"></a>
						<a class="prev"><img src="/image/prev/t_prev3.gif"></a>
						<a class="prev"><img src="/image/prev/t_prev4.gif"></a>
						<a class="prev"><img src="/image/prev/t_prev5.gif"></a>
					</div>
				</td>
				<td valign="middle">
					<a class="freccia_right" onClick="scrollImg(1,'prev');" id="prev_right"></a>
				</td>
			</tr>
		</table>
		<div id="prev_scroller"></div>
	</div>

	<div id="box2left">
		<table>
			<tr>
				<td valign="middle">
					<a class="freccia_left disab" onClick="scrollImg(-1,'conc');" id="conc_left"></a>
				</td>
				<td>
					<div id="conc_scroll">
						<a class="prev"><img src="/image/prev/t_conc1.gif"></a>
						<a class="prev"><img src="/image/prev/t_conc2.gif"></a>
						<a class="prev"><img src="/image/prev/t_conc3.gif"></a>
						<a class="prev"><img src="/image/prev/t_conc4.gif"></a>
						<a class="prev"><img src="/image/prev/t_conc5.gif"></a>
						<a class="prev"><img src="/image/prev/t_conc6.gif"></a>
					</div>
				</td>
				<td valign="middle">
					<a class="freccia_right" onClick="scrollImg(1,'conc');" id="conc_right"></a>
				</td>
			</tr>
		</table>
	</div>

	<div id="box2right" style="text-align:left;">
		<!--{if ($smarty.now > $smarty.const.SERVER_START)}-->
		Giocatori iscritti: <b><!--{$stats.player}--></b><br>
		Giocatori online: <b><!--{$stats.online}--></b><br>
		<br>
		<a href="http://forum.osilion.com/" target="_new">Forum</a><br><br>
		<a href="http://forum.osilion.com/index.php/topic,270.0.html" target="_new">F.A.Q.</a><br><br>
		<!--{else}-->
		Il gioco inizier&agrave; il <b><!--{$smarty.const.SERVER_START|date_format:"%d-%m alle %H"}--></b><br><br>
		Con la pre-registrazione otterrai <b>50</b> risorse per tipo gratis all'inizio!<br><br>
		Vuoi iniziare a conoscere il gioco?<br>
		Dai uno sguardo al <a href="http://wiki.osilion.com/" target="_new"><b>Wiki</b></a> oppure utilizza il <a href="http://forum.osilion.com/" target="_new"><b>Forum</b></a>		
		<!--{/if}-->
	</div>

	<div id="box1right">
		<form action="<!--{$smarty.const.SERVERPATH}-->/?mode=login" method="post">
			<table>
				<tr>
					<th style="text-align:center;" colspan="2">Login</th>
				</tr>
				<tr>
					<td colspan="2"><br></td>
				</tr>
				<tr>
					<td width="100px">Username</td>
					<td><input type="text" name="username" style="width:100px;">
				</tr>
				<tr>
					<td>Password</td>
					<td><input type="password" name="password" style="width:100px;">
				</tr>
				<tr>
					<td colspan="2" style="text-align:center;">
						<input type="submit" name="submit" value="Login"><br>
					</td>
				</tr>
				<tr>
					<td colspan="2" style="text-align:center;">
						<br>
						<a href="?mode=register">Registrati</a><br>
						<a href="?mode=recovery">Password Dimenticata?</a>
					</td>
				</tr>
			</table>
		</form>
		<br>

	</div>
<!--{include file="footer_login.tpl"}-->
