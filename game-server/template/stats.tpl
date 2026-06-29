<!--{include file="header.tpl"}-->
<style>
.stats {  background-repeat:no-repeat; text-align:center; color:#3e2d21 !important; }
.stats_col_1 { background-image:url(/image/misc/stats_col1.png); }
.stats_col_2 { background-image:url(/image/misc/stats_col2.png); }
.stats_col_3 { background-image:url(/image/misc/stats_col3.png); }
.stats_col_4 { background-image:url(/image/misc/stats_col4.png); }
.stats_col_5 { background-image:url(/image/misc/stats_col5.png); }
.stats_col_6 { background-image:url(/image/misc/stats_col6.png); }

</style>
<center>
<table class="table">
	<tr>
		<th class="title">Statistiche<br><br></th>
	</tr>
	<tr>
		<td style="font-size:13px; text-align:center; font-weight:bold; border-top:1px dotted #ada48a; border-bottom:1px dotted #ada48a;">
			<a href="stats.php?mode=user">Giocatori</a> |
			<a href="stats.php?mode=villaggi">Villaggi</a> |
			<a href="stats.php?mode=ricerche">Ricerche</a> |
			<a href="stats.php?mode=esercito">Esercito</a> |
			<a href="stats.php?mode=ally">Alleanze</a> |
			<a href="stats.php?mode=att">Attaccanti</a> |
			<a href="stats.php?mode=dif">Difensori</a>
		</td>
	</tr>
	<tr>
		<td><br></td>
	</tr>
	<tr>
		<td>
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
							<td>
								<a href="messaggi.php?mode=send&username=<!--{$vill.username}-->"><img src="/image/misc/send.gif"></a>
								&nbsp;&nbsp;
								<a href="profilo.php?mode=show&idUser=<!--{$vill.idUser}-->"><!--{$vill.username}--></a>
							</td>
							<td><!--{$vill.numVillaggi}--></td>
							<td class="stats_<!--{$vill.prot}--> stats"><!--{$vill.punti|prettyNumber}--></td>
							<td><a href="alleanze.php?mode=detail&id=<!--{$vill.idAlleanza}-->"><!--{$vill.alleanza}--></a></td>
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
							<form action="stats.php" method="get">
								<input name="nome" type="text" size="20" value="<!--{$search.username}-->" autocomplete="off" class="auto_input" auto_type="username" auto_filter="" auto_field="usernameUpdate"  />
								<div id="usernameUpdate" class="auto_field"></div>
		
								<input type="hidden" name="mode" value="<!--{$mode}-->">
								<input type="submit" name="Cerca" value="Cerca">
							</form>
						</td>
					</tr>
					<tr>
						<td colspan="5">
							<br><img src="/image/misc/legenda.jpg">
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
							<td>
								<a href="messaggi.php?mode=send&username=<!--{$vill.username}-->"><img src="/image/misc/send.gif"></a>
								&nbsp;&nbsp;
								<a href="profilo.php?mode=show&idUser=<!--{$vill.idUser}-->"><!--{$vill.username}--></a>
							</td>
							<td><!--{$vill.nome}--></td>
							<td><!--{$vill.punti|prettyNumber}--></td>
							<td><a href="alleanze.php?mode=detail&id=<!--{$vill.idAlleanza}-->"><!--{$vill.alleanza}--></a></td>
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
							<form action="stats.php" method="get">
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
						<th colspan="6" class="title">Alleanze<br><br></th>
					</tr>
					<tr>
						<th width="50px">#</th>
						<th width="150px">Nome</th>
						<th>Giocatori</th>
						<th>Punteggio</th>
						<th>Media Punti</th>
						<th>Polvere</th>
					</tr>
					<tr>
				</thead>
				<tbody>
					<!--{foreach item=ally from=$stats}-->
						<!--{if (($ally.id == $user.idAlleanza) || ($ally.nome == $search.nome))}-->
						<tr class="selez">
						<!--{else}-->
						<tr>
						<!--{/if}-->
							<td><!--{$ally.posizAlly}--></td>
							<td><a href="alleanze.php?mode=detail&id=<!--{$ally.id}-->"><!--{$ally.nome}--></a></td>
							<td><!--{$ally.player}--></td>
							<td><!--{$ally.pAlly|prettyNumber}--></td>
							<td>
								<!--{if ($ally.player > 0)}-->
									<!--{$ally.pAlly/$ally.player|prettyNumber}-->
								<!--{/if}-->
							</td>
							<td>
								<!--{if ($ally.end_polvere > 0)}-->
									<!--{$ally.end_polvere|data}-->
								<!--{/if}-->
							</td>
						</tr>
					<!--{/foreach}-->
				</tbody>
				<tfoot>
					<tr>
						<td colspan="6"><br><br></td>
					</tr>
					<tr>
						<td colspan="4"><!--{$paginazione}--></td>
						<td colspan="2">
							<form action="stats.php" method="get">
								<input type="text" value="<!--{$search.nome}-->" name="nome">
								<input type="hidden" name="mode" value="<!--{$mode}-->">
								<input type="submit" name="Cerca" value="Cerca">
							</form>
						</td>
					</tr>
				</tfoot>
			</table>
			<!--{/if}-->
		</td>
	</tr>
	<!--{if ($noAlly)}-->
	<tr>
		<td>
			<br><br><br>
			<a href="alleanze.php?mode=ambasciata">Guarda i tuoi inviti in alleanza!</a>
			<br><br>
			<a href="alleanze.php?mode=create">Crea la tua alleanza!</a>
		</td>
	</tr>
	<!--{/if}-->
</table>

<!--{include file="footer.tpl"}-->
