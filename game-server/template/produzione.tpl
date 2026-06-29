<!--{include file="header.tpl"}-->
<script src="/template/js/produzione.js?v=0.1a" type="text/javascript"></script>
<script>
var percLegno = <!--{$villaggio.perc_legno*100}-->;
var percFerro = <!--{$villaggio.perc_ferro*100}-->;
var percargilla = <!--{$villaggio.perc_argilla*100}-->;
var percPietra = <!--{$villaggio.perc_pietra*100}-->;
</script>
<form name="produzione" action="produzione.php" method="post">
	<center>
	<table class="table" style="width:300px;">
		<tr>
			<th colspan="3" class="title">Gestisci Operai<br><br><br><br></th>
		</tr>
		<tr>
			<td style="width:80px;"><input type="text" id="perc_argilla" name="perc_argilla" size="4" value="<!--{$villaggio.perc_argilla*100|prettyNumber:2}-->">%</td>
			<td style="width:30px;"><span id="lockArgilla" class="lock unlock"></span></td>
			<td><div id="slid_argilla"><div id="span_argilla"><div id="cur_argilla"> </div></div></div></td>
		</tr>
		<tr>
			<td colspan="3"><br><br></td>
		</tr>
		<tr>
			<td><input type="text" id="perc_pietra" name="perc_pietra" size="4" value="<!--{$villaggio.perc_pietra*100|prettyNumber:2}-->">%</td>
			<td><span id="lockPietra" class="lock unlock"></span></td>
			<td><div id="slid_pietra"><div id="span_pietra"><div id="cur_pietra"> </div></div></div></td>
		</tr>
		<tr>
			<td colspan="3"><br><br></td>
		</tr>
		<tr>
			<td><input type="text" id="perc_ferro" name="perc_ferro" size="4" value="<!--{$villaggio.perc_ferro*100|prettyNumber:2}-->">%</td>
			<td><span id="lockFerro" class="lock unlock"></span></td>
			<td><div id="slid_ferro"><div id="span_ferro"><div id="cur_ferro"> </div></div></div></td>
		</tr>
		<tr>
			<td colspan="3"><br><br></td>
		</tr>
		<tr>
			<td><input type="text" id="perc_legno" name="perc_legno" size="4" value="<!--{$villaggio.perc_legno*100|prettyNumber:2}-->">%</td>
			<td><span id="lockLegno" class="lock unlock"></span><label class="check"></td>
			<td><div id="slid_legno"><div id="span_legno"><div id="cur_legno"> </div></div></div></td>
		</tr>
		<tr>
			<td colspan="3"><br><br></td>
		</tr>
		<tr>
			<td colspan="3" style="text-align:center">
				<a href="javascript:void(0);" onClick="produzione.submit()" class="puls pcos" style="float:left;">Conferma</a>
				<a href="javascript:void(0);" onClick="riporta25(); produzione.submit()" class="puls pprop" style="float:right;">Equilibra</a>
			</td>
		</tr>
		<tr>
			<td colspan="3">
				&nbsp;<br><br><br>
				In questa pagina puoi gestire la popolazione del villaggio per distribuirla a tuo piacimento nelle miniere,
				in questo modo puoi aumentare la produzione di una risorsa a scapito delle altre.
			</td>
		</tr>
	</table>
	</center>
</form>
<!--{include file="footer.tpl"}-->
