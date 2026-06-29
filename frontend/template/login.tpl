<!--{include file="header.tpl" page=1}-->
		<!--{if ($login)}-->
			<!--{include file="box_reg.tpl"}-->
		<!--{/if}-->
		<!--{if ($recovery)}-->
		<div class="pagina"><div></div><div>
		<tit>Hai dimenticato la password?</tit>
		<cont>
			<form action="/recovery.html" method="post">
			<table>
				<tr>
					<td colspan="2">Per recuperare la tua password, inserisci la tua e-mail di registrazione</td>
				</tr>
				<tr>
					<td>E-Mail</td>
					<td><input type="text" name="email"></td>
				</tr>
				<tr>
					<td colspan="2" style="text-align: center;"><input type="submit" name="submit" value="" class="invia"></td>
				</tr>
			</table>
			</form>
		</cont>
		</div><div></div></div>
		<!--{/if}-->
		
		<!--{if ($modificaPass)}-->
		<div class="pagina"><div></div><div>
		<tit>Modifica Password</tit>
		<cont><br>
			<!--{if ($cambiato)}-->
				<table>
					<tr>
						<td>
							La tua password &egrave; stata modificata<br>
							Premi sul link seguente per effettuare il login con la tua nuova password<br><br>
							<a href="/login.html">Effettua il login</a>
						</td>
					</tr>
				</table>
			<!--{else}-->
				<form action="/modificaPass.html?confirm=<!--{$ruser.confirm}-->&idUser=<!--{$ruser.id}-->" method="post">
				<table>
					<tr>
						<td>E-Mail</td>
						<td><b><!--{$ruser.email}--></b></td>
					</tr>
					<tr>
						<td>Password</td>
						<td><input type="password" name="newPass"></td>
					</tr>
					<tr>
						<td colspan="2" style="text-align: center;"><input type="submit" name="Modifica Password" value="Modifica Password"></td>
					</tr>
				</table>
				</form>
			<!--{/if}-->
		</cont>
		</div><div></div></div>
		<!--{/if}-->
		
<!--{include file="footer.tpl" page=1}-->
