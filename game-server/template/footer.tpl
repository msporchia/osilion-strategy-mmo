</div>
						</div>

						<div id="ttRight">
							<div id="tttRight">
								<!--{include file="right.tpl"}-->
							</div>
						</div>

					</div>
				</div>
			</div>
			<div id="tFooter">
				<div id="ttFooter">
					<div>
						<div class="box1">
							<a href="/profilo.php">Modifica il Profilo</a><br>
							<!--{if (!$sitter)}--><a href="opzioni.php">Opzioni Account</a><!--{/if}-->
						</div>
						<div class="box2">
							<a href="/truppe.php">Dettaglio Truppe</a><br>
							<a href="/simulatore.php">Simula Scontro</a>
						</div>
						<div class="box3">
							<a href="http://it.osilion.com/ticket.html" target="_blank">Chiedi Aiuto</a><br>
							<a href="/chat.php">Chat Estesa</a>
						</div>
						<div class="box4">
							<a href="http://it.osilion.com/forum/" target="_blank">Entra nel Forum</a><br>
							<a href="http://wiki.osilion.com" target="_blank">Guida al gioco</a>		
						</div>
						<div class="box5">
							<a href="http://it.osilion.com/server_<!--{$smarty.const.SERVERNAME}-->.html">Cambia Account</a><br>
							<a href="http://it.osilion.com/logout.html">LogOut Utente</a>
						</div>	
					</div>
					
					<br><br><br><br><br>
					<!--{if ($elaborationTime != '')}-->
					<br>Tempo di Elaborazione: <!--{$elaborationTime}-->, Query eseguite: <!--{$numQuery}-->
					<!--{/if}-->
					<br>
					&copy; Osilion<br>
					<br>
					La riproduzione, la pubblicazione e la distribuzione, totale o parziale, di tutto il materiale originale contenuto in questo sito<br>
					(tra cui, a titolo esemplificativo e non esaustivo, i testi, le immagini, il codice sorgente)<br>
					sono espressamente vietate in assenza di autorizzazione scritta.
				</div>
			</div>
		</div>

		<script src="/template/js/utils.js?v=0.3c" type="text/javascript"></script>
	</body>
</html>
