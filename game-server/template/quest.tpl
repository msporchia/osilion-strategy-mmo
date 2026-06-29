<!--{include file="header.tpl"}-->

<!--{if ($show)}-->
<style>
#quest_top_l { background-image: url(/image/grafica/quest_top.gif); background-repeat: no-repeat;  background-position:bottom left; height:27px; }
#quest_top_r { background-image: url(/image/grafica/quest_top.gif); background-repeat: no-repeat;  background-position:bottom right;  }
#quest_mid_l { background-image: url(/image/grafica/quest_mid2_l.gif); background-repeat: no-repeat; background-position:bottom left; height:177px; width: 108px; }
#quest_mid_r { background-image: url(/image/grafica/quest_mid_r.gif); background-repeat: repeat-y; background-position:left; background-position:-1px 0px; width: 513px; }
#quest_foot_l { background-image: url(/image/grafica/quest_foot.gif); background-repeat: no-repeat;  background-position:top left; height:25px; }
#quest_foot_r { background-image: url(/image/grafica/quest_foot.gif); background-repeat: no-repeat;  background-position:top right; }
#qtable {
	padding:0px;
	border-spacing:0px;
	border:0px;
}
</style>
<div  style="width: 621px;  padding-top: 20px; padding-left: 20px; padding-right: 20px;">

	<table class="qtable">
		<tr>
			<td id="quest_top_l">&nbsp;</td>
			<td id="quest_top_r">&nbsp;</td>
		</tr>
		<tr>
			<td id="quest_mid_l">&nbsp;</td>
			<td id="quest_mid_r">
				<div style="width:476px;">
					<br />
					<br />
					<!--{$quest.descrizione}-->
					<table>
						<!--{if (sizeof($requisiti) > 0)}-->
						<tr>
							<td>Obiettivo</td>
							<td>
								<table>
								<!--{foreach item=req from=$requisiti}-->
									<tr>
										<td><!--{$req.testo}--></td>
										<td>
											<!--{if ($req.done)}-->
												Completato
											<!--{else}-->
												Da completare
											<!--{/if}-->
										</td>
									</tr>
								<!--{/foreach}-->
								</table>
							</td>
						</tr>
						<!--{/if}-->
						<!--{if (sizeof($ricompensa) > 0)}-->
						<tr>
							<td>Ricompensa</td>
							<td>
								<table>
									<!--{foreach item=ric from=$ricompensa}-->
									<tr>
										<td><!--{$ric}--></td>
									</tr>
									<!--{/foreach}-->
								</table>
							</td>
						</tr>
						<!--{/if}-->
						<!--{if ($completa)}-->
						<tr>
							<td colspan="2">
								<!--{$quest.complimenti}--><br><br>
								<table>
									<!--{foreach key=idNext item=next from=$quest.next}-->
									<tr>
										<td style="width:130px;"><a href="quest.php?mode=confirm&idNext=<!--{$idNext}-->" class="puls pprop">Completa</a></td>
										<td style="vertical-align:middle;"><!--{$next}--></td>
									</tr>
									<!--{/foreach}-->
								</table>
							</td>
						</tr>
						<!--{/if}-->
					</table>
					<br />
					<br />
					Se hai altre domande, puoi sempre pormele premendo su <a href="/faq.php">Guida al gioco</a> che trovi sul fondo della pagina
					<br />
					<br />
				</div>
			</td>
		</tr>
		<tr>
			<td id="quest_foot_l">&nbsp;</td>
			<td id="quest_foot_r">&nbsp;</td>
		</tr>
	</table>

</div>
<!--{/if}-->

<!--{include file="footer.tpl"}-->
