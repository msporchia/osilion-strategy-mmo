<table width="300px">
	<tr>
		<td colspan="3" style="height:19px; font-size:14px; font-weight:bold; color:white; text-align:center; background-image:url('/image/misc/backtitoli.gif');">
			<img src="<!--{$smarty.const.STATIC_IMG}-->/misc/info.gif" class="struinfo" idAllStru="<!--{$build.id}-->">
			<!--{$build.nome}-->
			liv <!--{$build.livello}-->
		</td>
	</tr>
	<tr>
		<td colspan="3" style="text-align:center; font-weight:bold;">
			<!--{if ($build.potenziamento != '')}-->
				<i>(
					1 in costruzione
					<!--{if ($build.coda > 0)}-->
						e <!--{$build.coda}--></b> in coda
					<!--{/if}-->
				)</i>
			<!--{else}-->
				<!--{if ($build.coda > 0)}-->
					<i>( <!--{$build.coda}--> in coda )</i>
				<!--{/if}-->
			<!--{/if}-->
			<!--{if ($build.livelloMax <= $build.livello)}-->
				<i>( max )</i>
			<!--{/if}-->

			<!--{if (($build.livelloMax > $build.livello) && ($build.potenziamento == '') && ($build.coda <= 0))}-->
			<br>
			<!--{/if}-->
		</td>
	</tr>
	<tr>
		<td width="20px">&nbsp;</td>
		<td width="150px">
			<br>
			<!--{if ($permessi)}-->
				<!--{if ($build.livelloMax > $build.livello)}-->
					<a href="javascript:void(0)" class="puls pcos"  onClick="accoda(<!--{$build.id}-->,<!--{$build.livello+1}-->)">Potenzia</a>
				<!--{/if}-->
			<!--{/if}-->

			<!--{if (($build.status != 100) && ($build.status != 0) && ($build.potenziamento == ''))}-->

				<!--{if ($build.repair == 0)}-->
					L'edificio &egrave; danneggiato ( <!--{$build.status}-->% )<br>
					<img src="image/misc/gibli.gif"> <!--{$build.costoRiparazione.gibli|prettyNumber}-->
					<!--{if ($permessi)}--><b><a href="avillage.php?mode=ripara&idStruttura=<!--{$build.id}-->">Ripara</a></b><!--{/if}-->
				<!--{else}-->
					In riparazione (<!--{$build.status}-->%),  terminer&agrave; il <!--{$build.repair|data}-->
				<!--{/if}-->
				<br>
			<!--{/if}-->

		</td>
		<td width="130px">
			<br>
			<img src="image/misc/argilla.gif"> <b><!--{$build.costo.argilla|prettyNumber}--></b>
			<!--{if ($build.tempoNecc.argilla == 10000000)}-->(Mai)<!--{/if}--><br>
			<img src="image/misc/pietra.gif"> <b><!--{$build.costo.pietra|prettyNumber}--></b>
			<!--{if ($build.tempoNecc.pietra == 10000000)}-->(Mai)<!--{/if}--><br>
			<img src="image/misc/ferro.gif"> <b><!--{$build.costo.ferro|prettyNumber}--></b>
			<!--{if ($build.tempoNecc.ferro == 10000000)}-->(Mai)<!--{/if}--><br>
			<img src="image/misc/legno.gif"> <b><!--{$build.costo.legno|prettyNumber}--></b>
			<!--{if ($build.tempoNecc.legno == 10000000)}-->(Mai)<!--{/if}--><br>
			<img src="image/misc/time.gif"> <b><!--{$build.tempo|prettyTime}--></b>
		</td>
	</tr>
	<!--{if ($build.req != '') }-->
	<tr>
		<td></td>
		<td colspan="2">
			<br>
				<table>
					<tr>
						<td style="width: 110px;">
							Requisiti mancanti:
						</td>
						<td style="color:#b96e6e; text-align:left; font-weight:bold;">
							<!--{$build.req}-->
						</td>
					</tr>
				</table>
		</td>
	</tr>
	<!--{/if}-->
	<tr>
		<td></td>
		<td colspan="2">
			<br>
			<!--{$build.descrizione}-->
			<br><br>
		</td>
	</tr>
</table>
