<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
	<head>
		<title>Osilion :: <!--{$smarty.const.SERVER_VERSION}-->  :: <!--{$smarty.const.SERVER_SPEED}-->x</title>
		<link href="./template/css/stru.css" rel="stylesheet" type="text/css" />
		<link href="./template/css/style.css" rel="stylesheet" type="text/css" />
		<link href="./template/css/pos.css" rel="stylesheet" type="text/css" />
		<link rel="icon" href="http://alpha2.osilion.org/favicon.ico" type="image/png" />
		<script src="/template/js/prototype.min.js" type="text/javascript"></script>
		<script src="/template/js/lib.js" type="text/javascript"></script>
		<script src="/template/js/tooltip.js" type="text/javascript"></script>
	</head>
	<body>
		<script>
		var argilla = {stato:<!--{$res.argilla|string_format:"%d"}-->, produzione:<!--{$res.prod_argilla}-->, max:<!--{$res.max_argilla}--> , mag :<!--{$res.mag_argilla|string_format:"%d"}--> , max_mag : <!--{$res.max_mag_argilla}--> , pieno:<!--{$res.t_argilla}-->};
		var ferro = {stato:<!--{$res.ferro|string_format:"%d"}-->, produzione:<!--{$res.prod_ferro}-->, max:<!--{$res.max_ferro}--> , mag :<!--{$res.mag_ferro|string_format:"%d"}--> , max_mag : <!--{$res.max_mag_ferro}-->  , pieno:<!--{$res.t_ferro}-->};
		var legno = {stato:<!--{$res.legno|string_format:"%d"}-->, produzione:<!--{$res.prod_legno}-->, max:<!--{$res.max_legno}--> , mag :<!--{$res.mag_legno|string_format:"%d"}--> , max_mag : <!--{$res.max_mag_legno}-->  , pieno:<!--{$res.t_legno}-->};
		var pietra = {stato:<!--{$res.pietra|string_format:"%d"}-->, produzione:<!--{$res.prod_pietra}-->, max:<!--{$res.max_pietra}--> , mag :<!--{$res.mag_pietra|string_format:"%d"}--> , max_mag : <!--{$res.max_mag_pietra}-->  , pieno:<!--{$res.t_pietra}-->};
		var popolazione = {stato:<!--{$res.popolazione|string_format:"%d"}-->,produzione:<!--{$res.prod_popolazione}-->, max:<!--{$res.max_popolazione|string_format:"%d"}-->};
		var gibli = <!--{$res.gibli|string_format:"%d"}-->;
		var actualMode = 'novill';
		</script>

		<!--{if ($showVill)}-->
		<div id="gi">
			<!--{foreach name=a key=tipo item=tipologia from=$strutture}-->
				<!--{foreach name=strut item=build from=$strutture[$tipo]}-->
					<div id="gi_<!--{$build.id}-->" style="display:none;">
						<!--{include file="incl/gbuild.tpl"}-->
					</div>
				<!--{/foreach}-->
			<!--{/foreach}-->
		</div>
		<!--{/if}-->

		<div id="pagina">
			<div id="header"><span id="logo"><!--{$smarty.const.SERVER_VERSION}-->  -  Velocit&agrave; <!--{$smarty.const.SERVER_SPEED}-->x</span></div>
			<div id="tLeft">
				<div id="tMiddle">
					<div id="tRight">

						<div id="ttLeft">
							<div id="r_1" class="lris"><!--{$res.popolazione|string_format:"%d"|prettyNumber}--></div>
							<div id="r_2" class="lris"><span id="r_2_r"><!--{$res.argilla|string_format:"%d"|prettyNumber}--><br><!--{$res.t_pieno|prettyTime}--></span></div>
							<div id="r_3" class="lris"><span id="r_3_r"><!--{$res.pietra|string_format:"%d"|prettyNumber}--><br><!--{$res.t_pieno|prettyTime}--></span></div>
							<div id="r_4" class="lris"><span id="r_4_r"><!--{$res.ferro|string_format:"%d"|prettyNumber}--><br><!--{$res.t_pieno|prettyTime}--></span></div>
							<div id="r_5" class="lris"><span id="r_5_r"><!--{$res.legno|string_format:"%d"|prettyNumber}--><br><!--{$res.t_pieno|prettyTime}--></span></div>
							<div id="r_6" class="lris"><!--{$res.gibli|string_format:"%d"|prettyNumber}--></div>
							<div id="l_1">
								<a href="village.php?tab=t_gr">Risorse</a><br/>
								<a href="village.php?tab=t_gv">Edifici</a>
							</div>
							<!--{if ($user.menuSx)}-->
							<div id="l_2">
								<a href="caserma.php">Addestra</a><br/>
								<a href="generale.php">Caserma</a><br/>
								<a href="spionaggio.php">Spionaggio</a>
							</div>
							<div id="l_3">
								<a href="mercato.php">Mercato</a><br/>
								<a href="produzione.php">Produzione</a><br/>
								<a href="research.php">Ricerche</a><br/>
							</div>
							<!--{/if}-->
							<div id="l_4">
								<a href="mappa.php">Mappa</a><br/>
								<!--{if ($user.newMess > 0)}-->
								<a href="messaggi.php?mode=ricevuti">Messaggi <b><!--{$user.newMess}--></b></a><br/>
								<!--{else}-->
									<a href="messaggi.php?mode=ricevuti">Messaggi</a><br/>
								<!--{/if}-->
								<!--{if ($user.menuSx)}-->
									<!--{if ($user.newReport > 0)}-->
									<a href="messaggi.php?mode=report">Report <b><!--{$user.newReport}--></b></a><br/>
									<!--{else}-->
									<a href="messaggi.php?mode=report">Report</a><br/>
									<!--{/if}-->
								<!--{/if}-->
							</div>
						</div>

						<div id="ttMiddle">
							<div id="tttMiddle">
								Lorem ipsum dolor sit amet, <b>consetetur sadipscing elitr, sed diam nonumy eirmod</b><br><br>
								tempor invidunt ut labore et dolore magna <i>aliquyam erat, sed diam voluptua.</i> At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet.
Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum dolore eu feugiat nulla facilisis at vero eros et accumsan et iusto odio dignissim qui blandit praesent luptatum zzril delenit augue duis dolore te feugait nulla facilisi. Lorem ipsum dolor sit amet, consectetuer adipiscing ...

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
					<a href="stats.php">Classifica</a> |
					<a href="opzioni.php">Opzioni</a> |
					<a href="profilo.php?mode=edit">Profilo</a> |
					<a href="truppe.php">Truppe</a> |
					<a href="simulatore.php">Simulatore</a> |
					<a href="alleanze.php">Alleanza</a> |
					<a href="http://forum.osilion.com" target="_blank">Forum</a> |
					<a href="plus.php">Plus</a> |
					<a href="http://wiki.osilion.com" target="_blank">Guida al gioco</a> |
					<a href="index.php?mode=logout">LogOut</a>
					<br><br><br><br><br>
					<br>Orario server: <!--{$smarty.now|date_format:"%d %H:%M:%S"}-->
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

		<script src="/template/js/utils.js?v=0.3a" type="text/javascript"></script>
	</body>
</html>
