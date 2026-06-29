<!--{include file="header.tpl"}-->
<!--{* Parte centrale dinamica *}-->

<!--{if ($info != '')}-->
<div class="alert"><!--{$info}--></div><br>
<!--{/if}-->

<!--{if ($edit)}-->
<form action="profilo.php?mode=edit" method="post">
<center>
<table class="table">
	<tr>
		<th class="title">Profilo di <!--{$profilo.username}--></th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td style="text-align:center;"><textarea name="profilo" style="width:500px; height:300px;"><!--{$profilo.profilo}--></textarea></td>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td>Avatar</td>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td><img src="/user/<!--{$profilo.avatar}-->.jpg?<!--{$profilo.avatar_v}-->"></td>
	</tr>
	<tr>
		<td><a href="avatar.php">Modifica il tuo avatar</a></td>
	</tr>
	<tr>
		<th class="title">Villaggi</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td>
			<table class="lista">
				<thead>
					<tr>
						<th style="width:50px;">Num</th>
						<th style="width:100px; text-align:center;" colspan="3">Coordinate</th>
						<th>Nome Villaggio</th>
					</tr>
				</thead>
				<tbody>
					<!--{foreach item=vill from=$villaggiUtente}-->
					<tr>
						<td><input type="text" name="ordine[<!--{$vill.id}-->]" value="<!--{$vill.ordine}-->" size="2" value="<!--{$vill.ordine}-->"></td>
						<td style="text-align:right; width:45px;"><!--{$vill.x}--></td>
						<td style="text-align:center; width:10px;">|</td>
						<td style="width:45px;"><!--{$vill.y}--></td>
						<td><input type="text" name="villaggio[<!--{$vill.id}-->]" value="<!--{$vill.nome}-->"></td>
					</tr>
					<!--{/foreach}-->
				</tbody>
			</table>
		</td>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td style="text-align:center;"><input type="submit" name="Salva" value="Salva"></td>
	</tr>
</table>
</center>
</form>
<!--{else}-->
<center>
<table class="table">
	<tr>
		<th class="title">
			Profilo di <!--{$profilo.username}-->
			<a href="messaggi.php?mode=send&username=<!--{$profilo.username}-->"><img src="/image/misc/send.gif"></a>
		</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td style="text-align:center;"><div style="width:500px; height:300px; overflow:auto; text-align:left;"><!--{$profilo.profilo}--></dov></td>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<th class="title">Informazioni generali</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td>
			<table class="lista">
				<tbody>
					<tr>
						<td style="width:100px;"><b>Punti</b></td>
						<td><!--{$profilo.punti|prettyNumber}--></td>
					</tr>
					<tr>
						<td><b>Classifica</b></td>
						<td><!--{$profilo.posiz|prettyNumber}--></td>
					</tr>
					<tr>
						<td><b>Numero Villaggi</b></td>
						<td><!--{$profilo.numVillaggi}--></td>
					</tr>
					<tr>
						<td><b>Alleanza</b></td>
						<td><a href="alleanze.php?mode=detail&id=<!--{$profilo.idAlleanza}-->"><!--{$profilo.alleanza}--></a></td>
					</tr>
				</tbody>
			</table>
		</td>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<th class="title">Villaggi</th>
	</tr>
	<tr>
		<td><br><br></td>
	</tr>
	<tr>
		<td>
			<table class="lista">
				<thead>
					<tr>
						<th style="text-align:center; width:161px;">Coordinate</th>
						<th>Nome Villaggio</th>
					</tr>
				</thead>
				<tbody>
					<!--{foreach item=vill from=$villaggiUtente}-->
					<tr>
						<td style="text-align:center;">
							<a href="mappa.php?x=<!--{$vill.x}-->&y=<!--{$vill.y}-->">
								<span style="text-align:right; width:75px; display:block; float:left;"><!--{$vill.x}--></span>
								<span style="text-align:center; width:10px; display:block; float:left;"> | </span>
								<span style="text-align:left; width:75px; display:block; float:left;"><!--{$vill.y}--></span>
							</a>
						</td>
						<td><a href="generale.php?mode=show&action=raida&x=<!--{$vill.x}-->&y=<!--{$vill.y}-->"><!--{$vill.nome}--></a></td>
					</tr>
					<!--{/foreach}-->
				</tbody>
			</table>
		</td>
	</tr>
</table>
</center>
<!--{/if}-->


<!--{include file="footer.tpl"}-->
