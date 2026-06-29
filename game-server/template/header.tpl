<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Osilion :: Server <!--{$smarty.const.SERVERNAME}--> :: <!--{$smarty.const.SERVER_VERSION}-->  :: <!--{$smarty.const.SERVER_SPEED}-->x</title>
		<link href="<!--{$smarty.const.STATIC_CSS}-->/stru_v12.css" rel="stylesheet" type="text/css" />
		<link href="<!--{$smarty.const.STATIC_CSS}-->/pos.css" rel="stylesheet" type="text/css" />
		<link href="<!--{$smarty.const.STATIC_CSS}-->/style.css" rel="stylesheet" type="text/css" />
		<link rel="icon" href="/favicon.ico" type="image/png" />
		<script src="<!--{$smarty.const.STATIC_JS}-->/protaculous-min.js" type="text/javascript"></script>
		<script src="<!--{$smarty.const.STATIC_JS}-->/lib_v16.js" type="text/javascript"></script>
		<script src="<!--{$smarty.const.STATIC_JS}-->/tooltip.js" type="text/javascript"></script>
		<script src="<!--{$smarty.const.STATIC_JS}-->/history.js" type="text/javascript"></script>
		<!--{if ($smarty.const.ABIL_CHAT)}--><script src="<!--{$smarty.const.STATIC_JS}-->/chat_v11.js" type="text/javascript"></script><!--{/if}-->
		<meta name="viewport" content="width=999">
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
		<!--{if ($showAVill)}-->
		<div id="gi">
			<!--{foreach name=a key=tipo item=tipologia from=$strutture}-->
				<!--{foreach name=strut item=build from=$strutture[$tipo]}-->
					<div id="gi_<!--{$build.id}-->" style="display:none;">
						<!--{include file="incl/agbuild.tpl"}-->
					</div>
				<!--{/foreach}-->
			<!--{/foreach}-->
		</div>
		<!--{/if}-->
		<div id="pagina">
			<div id="header">
				<span id="logo"><!--{$smarty.const.SERVER_VERSION}-->  -  Velocit&agrave; <!--{$smarty.const.SERVER_SPEED}-->x</span>
				<div id="notifiche">
					<div id="orario" data="<!--{$smarty.now}-->"><!--{$smarty.now|date_format:"%d %H:%M:%S"}--></div>
					<div><a href="messaggi.php?mode=importanti" id="newMess" <!--{if ($user.mess_important > 0)}-->class="new"<!--{/if}-->><!--{$user.mess_important}--></a></div>
					<div><a href="messaggi.php?mode=report" id="newRep" <!--{if ($user.mess_report > 0)}-->class="new"<!--{/if}-->><!--{$user.mess_report}--></a></div>
				</div>
			</div>
			<div id="tLeft">
				<div id="tMiddle">
					<div id="tRight">

						<!--{if (!$user.menuSx)}-->
						<div id="ttLeft_q">
						<!--{elseif (!$villAlleanza)}-->
						<div id="ttLeft">
						<!--{else}-->
						<div id="ttLeft_a">
						<!--{/if}-->
							<div id="r_1" class="lris"><!--{$res.popolazione|string_format:"%d"|prettyNumber}--></div>
							<div id="r_2" class="lris"><span id="r_2_r"><!--{$res.argilla|string_format:"%d"|prettyNumber}--><br><!--{$res.t_pieno|prettyTime}--></span></div>
							<div id="r_3" class="lris"><span id="r_3_r"><!--{$res.pietra|string_format:"%d"|prettyNumber}--><br><!--{$res.t_pieno|prettyTime}--></span></div>
							<div id="r_4" class="lris"><span id="r_4_r"><!--{$res.ferro|string_format:"%d"|prettyNumber}--><br><!--{$res.t_pieno|prettyTime}--></span></div>
							<div id="r_5" class="lris"><span id="r_5_r"><!--{$res.legno|string_format:"%d"|prettyNumber}--><br><!--{$res.t_pieno|prettyTime}--></span></div>
							<div id="r_6" class="lris"><!--{$res.gibli|string_format:"%d"|prettyNumber}--></div>
							<!--{if (!$villAlleanza)}-->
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
							<!--{else}-->
								<div id="l_1">
									<a href="village.php?tab=t_gv">Edifici</a><br/>
									<a href="generale.php">Caserma</a>
								</div>
							<!--{/if}-->
							<div id="l_4">
								<a href="mappa.php">Mappa</a><br/>
								<a href="messaggi.php?mode=messaggi">Messaggi</a><br/>
								<!--{if ($user.menuSx)}-->
									<a href="messaggi.php?mode=report">Report</a><br/>
								<!--{/if}-->
							</div>
							<div id="l_5">
								<a href="alleanze.php">Alleanza</a><br/>
								<a href="alleanze.php?mode=reportAlly">Report All.</a><br/>
								<a href="stats.php">Classifica</a>
							</div>
							<div id="l_6">
								<a href="plus.php">Plus</a>
							</div>
						</div>
						<div id="ttMiddle">
							<div id="tttMiddle">
