<!--{include file="header.tpl"}-->
<!--{* Parte centrale dinamica *}-->
<script src="template/js/mercato.js?v=0.1a" type="text/javascript"></script>
<script>
var vLegno = <!--{$tasso.v_legno}-->;
var vFerro = <!--{$tasso.v_ferro}-->;
var vArgilla = <!--{$tasso.v_argilla}-->;
var vPietra = <!--{$tasso.v_pietra}-->;

var aLegno = <!--{$tasso.a_legno}-->;
var aFerro = <!--{$tasso.a_ferro}-->;
var aArgilla = <!--{$tasso.a_argilla}-->;
var aPietra = <!--{$tasso.a_pietra}-->;
</script>
<center>
<!--{if ($info != '')}-->
<div class="alert"><!--{$info}--></div>
<br><br>
<!--{/if}-->
<table class="table">
	<tr>
		<td width="50%">
			<table width="80%">
				<form name="vendi" action="mercato.php" method="post" onsubmit="return mer_checkVendi()">
				<tr>
					<th colspan="7" class="title">Compra Ghibli con le risorse</th>
				</tr>
				<tr>
					<td colspan="7"><br></td>
				</tr>
				<tr>
					<td width="30px"></td>
					<td width="25px"><a href="javascript:void(0)" onClick="vendiMax('vArgilla')"><img src="/image/misc/max.gif"></a></td>
					<td width="45px"><input type="text" name="argilla" size="4" id="vArgilla" onKeyUp="aggiornaVendita()"></td>
					<td width="20px"><img src="image/misc/argilla.gif"></td>
					<td width="55px;" style="text-align:center;"> x <!--{$tasso.v_argilla/1000|string_format:"%.2f"}--> = </td>
					<td width="20px"><img src="image/misc/gibli.gif"></td>
					<td><span id="renditaargilla">0</span></td>
				</tr>
				<tr>
					<td></td>
					<td><a href="javascript:void(0)" onClick="vendiMax('vPietra')"><img src="/image/misc/max.gif"></a></td>
					<td><input type="text" name="pietra" id="vPietra" size="4" onKeyUp="aggiornaVendita()"></td>
					<td><img src="image/misc/pietra.gif"></td>
					<td style="text-align:center;"> x <!--{$tasso.v_pietra/1000|string_format:"%.2f"}--> = </td>
					<td><img src="image/misc/gibli.gif"></td>
					<td><span id="renditaPietra">0</span></td>
				</tr>
				<tr>
					<td></td>
					<td><a href="javascript:void(0)" onClick="vendiMax('vFerro')"><img src="/image/misc/max.gif"></a></td>
					<td><input type="text" name="ferro" size="4" id="vFerro" onKeyUp="aggiornaVendita()"></td>
					<td><img src="image/misc/ferro.gif"></td>
					<td style="text-align:center;"> x <!--{$tasso.v_ferro/1000|string_format:"%.2f"}--> = </td>
					<td><img src="image/misc/gibli.gif"></td>
					<td><span id="renditaFerro">0</span></td>
				</tr>
				<tr>
					<td></td>
					<td><a href="javascript:void(0)" onClick="vendiMax('vLegno')"><img src="/image/misc/max.gif"></a></td>
					<td><input type="text" name="legno" size="4" id="vLegno" onKeyUp="aggiornaVendita()"></td>
					<td><img src="image/misc/legno.gif"></td>
					<td style="text-align:center;"> x <!--{$tasso.v_legno/1000|string_format:"%.2f"}--> = </td>
					<td><img src="image/misc/gibli.gif"></td>
					<td><span id="renditaLegno">0</span></td>
				</tr>
				<tr>
					<td colspan="7">&nbsp;</td>
				</tr>
				<tr>
					<td>
					<td colspan="4" style="text-align:center;"><input type="submit" name="vendi" value="vendi"></td>
					<td><img src="image/misc/sum.gif"></td>
					<td><span id="renditaTotale">0</span></td>
				</tr>
				</form>
			</table>
		</td>
		<td>
			<table width="80%">
				<form name="compra" action="mercato.php" method="post" onsubmit="return mer_checkAcquista()">
				<tr>
					<th colspan="7" class="title">Compra le risorse con i Ghibli</th>
				</tr>
				<tr>
					<td colspan="7"><br></td>
				</tr>
				<tr>
					<td width="30px"></td>
					<td width="25px"><a href="javascript:void(0)" onClick="compraMax('aArgilla')"><img src="/image/misc/max.gif"></a></td>
					<td width="45px"><input type="text" name="argilla" id="aArgilla" size="4" onKeyUp="aggiornaAcquisto()"></td>
					<td width="20px"><img src="image/misc/argilla.gif"></td>
					<td width="55px;" style="text-align:center;"> x <!--{$tasso.a_argilla/1000|string_format:"%.2f"}--> = </td>
					<td width="20px"><img src="image/misc/gibli.gif"></td>
					<td><span id="costoargilla">0</span></td>
				</tr>
				<tr>
					<td></td>
					<td><a href="javascript:void(0)" onClick="compraMax('aPietra')"><img src="/image/misc/max.gif"></a></td>
					<td><input type="text" name="pietra" id="aPietra" size="4" onKeyUp="aggiornaAcquisto()"></td>
					<td><img src="image/misc/pietra.gif"></td>
					<td style="text-align:center;"> x <!--{$tasso.a_pietra/1000|string_format:"%.2f"}--> =</td>
					<td><img src="image/misc/gibli.gif"></td>
					<td><span id="costoPietra">0</span></td>
				</tr>
				<tr>
					<td></td>
					<td><a href="javascript:void(0)" onClick="compraMax('aFerro')"><img src="/image/misc/max.gif"></a></td>
					<td><input type="text" name="ferro" id="aFerro" size="4" onKeyUp="aggiornaAcquisto()"></td>
					<td><img src="image/misc/ferro.gif"></td>
					<td style="text-align:center;"> x <!--{$tasso.a_ferro/1000|string_format:"%.2f"}--> = </td>
					<td><img src="image/misc/gibli.gif"></td>
					<td><span id="costoFerro">0</span></td>
				</tr>
				<tr>
					<td></td>
					<td><a href="javascript:void(0)" onClick="compraMax('aLegno')"><img src="/image/misc/max.gif"></a></td>
					<td><input type="text" name="legno" id="aLegno" size="4" onKeyUp="aggiornaAcquisto()"></td>
					<td><img src="image/misc/legno.gif"></td>
					<td style="text-align:center;"> x <!--{$tasso.a_legno/1000|string_format:"%.2f"}--> = </td>
					<td><img src="image/misc/gibli.gif"></td>
					<td><span id="costoLegno">0</span></td>
				</tr>
				<tr>
					<td colspan="7">&nbsp;</td>
				</tr>
				<tr>
					<td></td>
					<td colspan="4" style="text-align:center;"><input type="submit" name="compra" value="compra"></td>
					<td><img src="image/misc/sum.gif"></td>
					<td><span id="costoTotale">0</span></td>
				</tr>
				</form>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="2">&nbsp;</td>
	</tr>
	<tr>
		<td colspan="2">
			<!--{if ($user.plus_mercato)}-->
				I tassi sono gi&agrave; calcolati con il mercato migliorato
			<!--{else}-->
				Con la funzionalit&agrave; Plus <a href="plus.php">"Mercato migliorato"</a> puoi avere il tasso di scambio migliorato del 2.7%
			<!--{/if}-->
		</td>
	</tr>
	<tr>
		<td colspan="2">&nbsp;</td>
	</tr>
	<tr>
		<th colspan="2" class="title">Compra Talenti</th>
	</tr>
	<tr>
		<td colspan="2"><br></td>
	</tr>
	<tr>
		<td>
			<table class="lista">
				<thead>
					<tr>
						<th colspan="2">Costo di un talento</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td width="25px"><img src="image/misc/argilla.gif"></td>
						<td><b><!--{$talenti.argilla}--></b></td>
					</tr>
					<tr>
						<td><img src="image/misc/pietra.gif"></td>
						<td><b><!--{$talenti.pietra}--></b></td>
					</tr>
					<tr>
						<td><img src="image/misc/ferro.gif"></td>
						<td><b><!--{$talenti.ferro}--></b></td>
					</tr>
					<tr>
						<td><img src="image/misc/legno.gif"></td>
						<td><b><!--{$talenti.legno}--></b></td>
					</tr>
					<tr>
						<td colspan="2">
							<a href="mercato.php?mode=proporziona" class="puls pprop" style="margin:auto;">Proporziona</a>
						</td>
					</tr>
				</tbody>
			</table>
		</td>
		<td>
			<table class="lista">
				<thead>
					<tr>
						<th colspan="2">Talenti</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>Posseduti</td>
						<td><img src="image/misc/sum.gif"></td>
						<td><b><!--{$user.talenti}--></b></td>
					</tr>
					<tr>
						<td>Necessari per un nuovo villaggio</td>
						<td><img src="image/misc/sum.gif"></td>
						<td><b><!--{$costoVillaggio}--></b></td>
					</tr>
					<tr>
						<td>Necessari per una nuova colonia</td>
						<td><img src="image/misc/sum.gif"></td>
						<td><b><!--{$costoColonia}--></b></td>
					</tr>
					<tr>
						<td>Necessari per una conquista</td>
						<td><img src="image/misc/sum.gif"></td>
						<td><b><!--{$costoConquista}--></b></td>
					</tr>
					<tr>
						<td colspan="3" style="text-align:center;">
							<form action="mercato.php?talenti=compra" method="post">
								<table class="nolist">
									<tr>
										<td style="width: 65px; height: 32px;">&nbsp;</td>
										<td><a onClick="util.maxRes(<!--{$talenti.argilla}-->,<!--{$talenti.pietra}-->,<!--{$talenti.ferro}-->,<!--{$talenti.legno}-->,'numTalenti');"><img src="/image/misc/max.gif"></a></td>
										<td><input type="text" size="2" name="numTalenti" id="numTalenti" value="1"></td>
										<td><input type="submit" name="Compra" value="Compra"></td>
										<td style="width:65px;">&nbsp;</td>
									</tr>
								</table>
							</form>
						</td>
					</tr>
				</tbody>
			</table>
		</td>
	</tr>
	<!--{if ($canConvert)}-->
	<tr>
		<td colspan="2">&nbsp;</td>
	</tr>
	<tr>
		<td colspan="2">
			Complimenti! Hai riconquistato il tuo villaggio, i tuoi sudditi ti sono fedeli<br>
			Vorrebbero che il villaggio potesse tornare al suo vecchio splendore, mentre ora &egrave; declassato a semplice conquista<br>
			<br>
			Per farlo devi investire <!--{$costoConversione}--> talenti.<br>
			<br>
			<a href="mercato.php?mode=riportaVillaggio" class="puls pcos" style="margin:auto;">Converti</a>
			<br><br><br>
			<i>Le strutture torneranno al loro livello pre-conquista, salvo il caso in cui le catapulte non le abbiano abbattute</i>
		</td>
	</tr>
	<!--{/if}-->
	<tr>
		<td colspan="2">&nbsp;</td>
	</tr>
	<tr>
		<td colspan="2">
			&nbsp;<br><br><br>
			Per fondare un nuovo villaggio o una nuova colonia dovrai avere oltre ai talenti anche dei padri fondatori da inviare dalla caserma (500 per un villaggio e 250 per una colonia).<br>
			Per conquistare un villaggio o una colonia di un avversario non sono necessari padri fondatori ma solo talenti, &egrave; necessario per&ograve; effettuare un assedio nei confronti del villaggio bersaglio.<br>
			I padri fondatori possono essere addestrati come normali truppe.
		</td>
	</tr>
</table>
</center>
<!--{include file="footer.tpl"}-->
