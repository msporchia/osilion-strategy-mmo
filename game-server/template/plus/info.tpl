<img src="/image/plus/b/info.png" class="plus_header">
<p>
	<table>
		<tr>
			<td>
				<table class="plusl lista">
					<tr>
						<td width="150">Diamanti Acquistati</td>
						<td>
							<!--{if ($smarty.const.ABIL_GLOBAL_GOLD == 0)}--> Non utilizzabili su questo server
							<!--{else}--><img src="/image/plus/diamanti.png"><strong><!--{$player.gold}--></strong>
							<!--{/if}-->
						</td>
					</tr>
					<tr>
						<td>Diamanti Omaggio</td>
						<td><img src="/image/plus/diamanti.png"><strong><!--{$user.gold}--></strong></td>
					</tr>
					<!--{if ($smarty.const.ABIL_GLOBAL_GOLD == 1)}-->
					<tr>
						<td>Totale Diamanti</td>
						<td><img src="/image/plus/diamanti.png"><strong><!--{$user.gold+$player.gold}--></strong></td>
					</tr>
					<!--{/if}-->
					<tr>
						<td>Riscuoti Coupon</td>
						<td>
							<form action="plus.php?mode=coupon" method="post">
								<input type="text" name="coupon" style="width:60px;"> <input type="submit" name="Invia" value="Riscuoti">
							</form>
						</td>
					</tr>
					<!--{if ($smarty.const.ABIL_GLOBAL_GOLD == 1)}-->
					<tr>
						<td colspan="2" style="text-align:center;"><a href="http://it.osilion.com/acquista.html" target="_new">Acquista Diamanti</a></td>
					</tr>
					<!--{/if}-->
				</table>
			</td>
		</tr>
		<tr>
			<td><br><br></td>
		</tr>
		<tr>
			<td>
				<table class="plusl lista">
					<tr>
						<td width="150">Ingegnere</td>
						<td>
							<a href="#ingegnere" onClick="updateHash('ingegnere')">
							<!--{foreach item=att from=$ing_att}-->
							<img src="image/plus/s/<!--{$att.ico}-->.gif"> 
							<!--{/foreach}-->
							<!--{foreach item=att from=$ing_piu}-->
							<img src="image/plus/s/<!--{$att.ico}-->.gif"> 
							<!--{/foreach}-->
							</a>
						</td>
					</tr>
					<tr>
						<td>Ricercatore</td>
						<td>
							<a href="#ricerca" onClick="updateHash('ricerca')">
							<!--{foreach item=att from=$ric_att}-->
							<img src="image/plus/s/<!--{$att.ico}-->.gif"> 
							<!--{/foreach}-->
							<!--{foreach item=att from=$ric_piu}-->
							<img src="image/plus/s/<!--{$att.ico}-->.gif"> 
							<!--{/foreach}-->
						</td>
					</tr>
					<tr>
						<td>Addestratore</td>
						<td>
							<a href="#cavaliere" onClick="updateHash('cavaliere')">
							<!--{foreach item=att from=$add_att}-->
							<img src="image/plus/s/<!--{$att.ico}-->.gif"> 
							<!--{/foreach}-->
							<!--{foreach item=att from=$add_piu}-->
							<img src="image/plus/s/<!--{$att.ico}-->.gif"> 
							<!--{/foreach}-->
						</td>
					</tr>
					<tr>
						<td>Produzione</td>
						<td><a href="#produzione" onClick="updateHash('produzione')"><img src="image/plus/s/<!--{$ris_sca.ico}-->.gif"></a></td>
					</tr>
					<tr>
						<td>Popolazione</td>
						<td><a href="#popolazione" onClick="updateHash('popolazione')"><img src="image/plus/s/<!--{$pop_sca.ico}-->.gif"></a></td>
					</tr>
					<tr>
						<td>Mercato</td>
						<td><a href="#mercante" onClick="updateHash('mercante')"><img src="image/plus/s/<!--{$mer_sca.ico}-->.gif"></a></td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td><br><br></td>
		</tr>
		<tr>
			<th>Coupon</th>
		</tr>
		<tr>
			<td>
				Puoi trovare Coupon per ottenere diamanti gratis ovunque: forum, facebook, wiki, altro...<br>
				partecipa alle nostre iniziative e potrai ottenerne altri!<br>
				Se ne hai ottenuto un Coupon, inserisci il codice qui sopra e ottieni il tuo premio!<br>
				
			</td>
		</tr>
	</table>
</p>
