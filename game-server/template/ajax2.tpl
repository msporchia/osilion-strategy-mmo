<!--{if ($showReport)}-->
<style>
.cell
{
	width:60px;
	text-align:center;
}
.vivi
{
	color:#5e493f;
	font-weight:bold;
}
.morti
{
	color:#af2a19;
}
</style>
<table>
	<!--{foreach name=turni item=turn from=$report}-->
		<tr>
			<th style="background-image:url(/image/misc/barraturni.gif);" class="vivi">Turno <!--{$smarty.foreach.turni.index+1}--></th>
		</tr>
		<tr>
			<td>
				<table>
					<tr>
						<th colspan="<!--{$turn.attaccante.num+1}-->">Attaccante<br></th>
					</tr>
					<tr>
						<td class="cell"></td>
						<!--{foreach item=att from=$turn.attaccante.troop}-->
							<td class="cell"><img src="image/units/<!--{$att.immagine}-->" width="40" height="40"></td>
						<!--{/foreach}-->
							<td></td>
					</tr>
					<tr>
						<td>Vivi</td>
						<!--{foreach key=id item=att from=$turn.attaccante.troop}-->
						<td class="cell">
								<span class="vivi"><!--{$att.num}--></span>
						</td>
						<!--{/foreach}-->
						<td></td>
					</tr>
					<tr>
						<td>Morti</td>
						<!--{foreach key=id item=att from=$turn.attaccante.troop}-->
						<td class="cell">
							<span class="morti"><!--{$att.num-$turn.oldAttaccante.troop[$id].num}--></span>
						</td>
						<!--{/foreach}-->
						<td></td>
					</tr>
				</table>
			</td>
		</tr>

		<!--{if ($turn.difensore.num != '')}-->
		<tr>
			<td>
				<table>
					<tr>
						<th colspan="<!--{$turn.difensore.num+1}-->"><br><br>Difensore<br></th>
					</tr>
					<tr>
						<td class="cell"></td>
						<!--{foreach item=dif from=$turn.difensore.troop}-->
							<td class="cell"><img src="image/units/<!--{$dif.immagine}-->" width="40" height="40"></td>
						<!--{/foreach}-->
						<td></td>
					</tr>
					<tr>
						<td>Vivi</td>
						<!--{foreach key=id item=dif from=$turn.difensore.troop}-->
							<td class="cell">
								<span class="vivi"><!--{$dif.num}--></span>
							</td>
						<!--{/foreach}-->
						<td></td>
					</tr>
					<tr>
						<td>Morti</td>
						<!--{foreach key=id item=dif from=$turn.difensore.troop}-->
							<td class="cell">
								<span class="morti"><!--{$dif.num-$turn.oldDifensore.troop[$id].num}--></span>
							</td>
						<!--{/foreach}-->
						<td></td>
					</tr>
				</table>
			</td>
		</tr>
		<!--{/if}-->

		<!--{if ($turn.info != '')}-->
		<tr>
			<td>
				<table>
					<tr>
						<td><!--{$turn.info}--></td>
					</tr>
				</table>
			</td>
		</tr>
		<!--{/if}-->
	<!--{/foreach}-->
</table>
<!--{/if}-->
<!--{if ($messaggio)}-->
	<table>
		<tr>
			<th><!--{$mess.title}--></th>
		</tr>
		<tr>
			<td><!--{$mess.mess}--></td>
		</tr>
	</table>
<!--{/if}-->
<!--{if ($info != '')}-->
	<table>
		<tr>
			<th>Informazioni</th>
		</tr>
		<tr>
			<td><!--{$info}--></td>
		</tr>
	</table>
<!--{else}-->
	<!--{if ($frame)}-->
	<script>
	var sURL = unescape(window.parent.window.location.pathname);
  window.parent.window.location.href = sURL;
	window.parent.myLytebox.end();
	</script>
	<!--{/if}-->
<!--{/if}-->
