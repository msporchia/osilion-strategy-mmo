<!--{if ($mappa)}-->
	<!--{if ($big)}-->
		<!--{foreach name=ciloEst key=xKey item=yMap from=$map}-->
			<!--{foreach key=yKey item=vill from=$yMap}-->
				<img src="image/map/<!--{$vill.img}-->.jpg" style="position:absolute; top:<!--{$vill.yPos*10+20}-->px; left:<!--{$vill.xPos*10+20}-->px"
				xPos="<!--{$xKey}-->"	yPos="<!--{$yKey}-->"
				<!--{if ($vill.villaggio != '')}-->
				vill="<!--{$vill.villaggio}-->"	prop="<!--{$vill.username}-->" punti="<!--{$vill.punti|string_format:"%d"|prettyNumber}-->"
				<!--{/if}-->
				class="map">
			<!--{/foreach}-->
		<!--{/foreach}-->
	<!--{else}-->
		<!--{foreach name=ciloEst key=xKey item=yMap from=$map}-->
			<!--{foreach key=yKey item=vill from=$yMap}-->
				<img src="image/map/<!--{$vill.img}-->.jpg" style="position:absolute; top:<!--{$vill.yPos*35+18}-->px; left:<!--{$vill.xPos*35+18}-->px"
				xPos="<!--{$xKey}-->"	yPos="<!--{$yKey}-->"
				<!--{if ($vill.villaggio != '')}-->
				vill="<!--{$vill.villaggio}-->"	prop="<!--{$vill.username}-->" punti="<!--{$vill.punti|string_format:"%d"|prettyNumber}-->"
				<!--{/if}-->
				class="map <!--{$vill.class}-->">
			<!--{/foreach}-->
		<!--{/foreach}-->
	<!--{/if}-->
<!--{/if}-->


<!--{if ($showReport)}-->
	<!--{include file="rep.tpl"}-->
<!--{/if}-->


<!--{if ($messaggio)}-->
<form action="messaggi.php" method="post">
<table>
	<!--{if ($idSender != 0)}-->
	<tr>
		<td colspan="3">
			<textarea name="mess" style="width:400px; height:200px;"></textarea>
		</td>
		<td></td>
	</tr>
	<tr>
		<td colspan="3" style="text-align:center;">
			<input type="hidden" name="idTopic" value="<!--{$idTopic}-->">
			<input type="hidden" name="idForum" value="<!--{$idForum}-->">
			<input type="submit" name="Rispondi" value="Rispondi">
		</td>
		<td>
	</tr>
	<!--{/if}-->
	<!--{foreach name="topic" item=mess from=$messaggi}-->
		<tr>
			<td width="20px;"><!--{if ($mess.new)}-->[NUOVO]<!--{/if}--></td>
			<td width="120px;"><b><!--{$mess.mittente}--></b></td>
			<td width="100px;"><!--{$mess.time|data}--></td>
			<td></td>
		</tr>
		<!--{if ($smarty.foreach.topic.iteration%2 == 0)}-->
		<tr class="odd">
		<!--{else}-->
		<tr class="even">
		<!--{/if}-->
			<td colspan="4">
				<!--{$mess.testo}-->
			</td>
		</tr>
	<!--{/foreach}-->
</table>
</form>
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
