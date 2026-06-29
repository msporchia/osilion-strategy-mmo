<table>
	<tr class="build">
		<td colspan="3" style="text-align:left; font-weight:bold;">
			<img src="<!--{$smarty.const.STATIC_IMG}-->/misc/info.gif" class="struinfo" idStru="<!--{$build.id}-->">
			<span style="color:#6F5142; font-size:13px;"><!--{$build.nome}--></span>
				&nbsp;
			<span style="color:#711d00; font-size:13px;">Liv. <!--{$build.livello}--></span>
				&nbsp;
				<!--{if ($build.potenziamento != '')}-->
					<i>(
						1 in costruzione
						<!--{if ($build.coda > 0)}-->
							e <!--{$build.coda}--> in coda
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
		</td>
	</tr>
	<tr>
		<td style="text-align:center; width:130px;">
			<a class="tt">
				<img src="image/buildings/<!--{$build.immagine}-->" id="build<!--{$build.id}-->">
				<em><!--{$build.descrizione}--></em>
			</a>
		</td>
		<td style="text-align:left; width:135px;">
			<!--{if ((($user.incoda) || ($build.req == '')) && ($build.livelloMax > $build.livello))}-->
				<a href="javascript:void(0)" class="puls pcos"  onClick="accoda(<!--{$build.id}-->,<!--{$build.livello+1}-->)">Potenzia</a>
			<!--{else}-->
				<a href="javascript:void(0)" class="pdis pcos">Potenzia</a>
			<!--{/if}-->

			<!--{if (($user.proporziona) && ($build.livelloMax > $build.livello))}-->
				<!--{if ($build.potenziamento == '')}-->
					<a href="javascript:void(0)" class="puls pott" onClick="ottimizza(<!--{$build.id}-->,<!--{$build.livello+1}-->)">Ottimizza</a>
					<a href="javascript:void(0)" class="puls pprop" onClick="proporziona(<!--{$build.id}-->,<!--{$build.livello+1}-->)">Proporziona</a>
				<!--{else}-->
					<a href="javascript:void(0)" class="puls pott" onClick="ottimizza(<!--{$build.id}-->,<!--{$build.livello+2}-->)">Ottimizza</a>
					<a href="javascript:void(0)" class="puls pprop" onClick="proporziona(<!--{$build.id}-->,<!--{$build.livello+2}-->)">Proporziona</a>
				<!--{/if}-->
			<!--{else}-->
				<!--{if ($user.proporziona)}-->
					<a href="javascript:void(0)" class="pdis pott">Ottimizza</a>
					<a href="javascript:void(0)" class="pdis pprop">Proporziona</a>
				<!--{/if}-->
			<!--{/if}-->
		</td>
		<td>
			<img src="image/misc/argilla.gif"> <b><!--{$build.costo.argilla|prettyNumber}--></b>
			<!--{if ($build.tempoNecc.argilla != '0') }-->
				<!--{if ($build.tempoNecc.argilla == 10000000)}-->
					(Mai)
				<!--{else}-->
					in <span class="decrementa"><!--{$build.tempoNecc.argilla|prettyTime}--></span>
				<!--{/if}-->
			<!--{/if}-->
			<br>
			<img src="image/misc/pietra.gif"> <b><!--{$build.costo.pietra|prettyNumber}--></b>
			<!--{if ($build.tempoNecc.pietra != '0') }-->
				<!--{if ($build.tempoNecc.pietra == 10000000)}-->
					(Mai)
				<!--{else}-->
					in <span class="decrementa"><!--{$build.tempoNecc.pietra|prettyTime}--></span>
				<!--{/if}-->
			<!--{/if}-->
			<br>
			<img src="image/misc/ferro.gif"> <b><!--{$build.costo.ferro|prettyNumber}--></b>
			<!--{if ($build.tempoNecc.ferro != '0') }-->
				<!--{if ($build.tempoNecc.ferro == 10000000)}-->
					(Mai)
				<!--{else}-->
					in <span class="decrementa"><!--{$build.tempoNecc.ferro|prettyTime}--></span>
				<!--{/if}-->
			<!--{/if}--><br>
			<img src="image/misc/legno.gif"> <b><!--{$build.costo.legno|prettyNumber}--></b>
			<!--{if ($build.tempoNecc.legno != '0') }-->
				<!--{if ($build.tempoNecc.legno == 10000000)}-->
					(Mai)
				<!--{else}-->
					in <span class="decrementa"><!--{$build.tempoNecc.legno|prettyTime}--></span>
				<!--{/if}-->
			<!--{/if}-->
			<br>
			<img src="image/misc/time.gif"> <b><!--{$build.tempo|prettyTime}--></b>
		</td>
	</tr>
	<tr>
		<td colspan="3" style="padding-left: 10px;">
			<!--{if (($build.status != 100) && ($build.status != 0) && ($build.potenziamento == ''))}-->

				<!--{if ($build.repair == 0)}-->
					L'edificio &egrave; danneggiato ( <!--{$build.status}-->% )<br>
					<img src="image/misc/gibli.gif"> <!--{$build.costoRiparazione.gibli|prettyNumber}--> <b><a href="village.php?mode=ripara&idStruttura=<!--{$build.id}-->">Ripara</a></b>
				<!--{else}-->
					In riparazione (<!--{$build.status}-->%),  terminer&agrave; il <!--{$build.repair|data}-->
				<!--{/if}-->
				<br>
			<!--{/if}-->

			<!--{if ($build.req != '') }-->
				<table>
					<tr>
						<td style="width: 110px;">
							Requisiti mancanti:
						</td>
						<td style="color:#b96e6e; text-align:left;">
							<!--{$build.req}-->
						</td>
					</tr>
				</table>
				<br>
			<!--{/if}-->
			<br>
		</td>
	</tr>
</table>
