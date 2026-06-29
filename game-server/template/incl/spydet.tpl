<table>
	<!--{foreach item=vill from=$villaggi}-->
	<tr>
		<td>( <!--{$vill.xVill}-->|<!--{$vill.yVill}--> )</td>
		<td><!--{$vill.villaggio}--></td>
		<!--{if (!$vill.presente)}-->
		<td id="sVill_<!--{$vill.xVill}-->_<!--{$vill.yVill}-->">Nessuna spia su questo villaggio</td>
		<td id="pVill_<!--{$vill.xVill}-->_<!--{$vill.yVill}-->"><input type="submit" name="Invia" value="Invia" onClick="spy.nuovaSpia('<!--{$vill.xVill}-->','<!--{$vill.yVill}-->')"></td>
		<!--{/if}-->
		<!--{if (($vill.presente) && (!$vill.inViaggio))}-->
		<td id="sVill_<!--{$vill.xVill}-->_<!--{$vill.yVill}-->">
			<select id="mVill_<!--{$vill.xVill}-->_<!--{$vill.yVill}-->"><!--{html_options options=$missioni}--></select>
			<span class="sPerc"><!--{$pres.perc*100|string_format:"%.2f"}-->%</span>
		</td>
		<td id="pVill_<!--{$vill.xVill}-->_<!--{$vill.yVill}-->"><input type="submit" name="Invia" value="Invia" onClick="spy.nuovaMissione('<!--{$vill.xVill}-->','<!--{$vill.yVill}-->')"></td>
		<!--{/if}-->
		<!--{if (($vill.presente) && ($vill.inViaggio))}-->
		<td>
			Missione: <!--{$vill.miss.missione}-->, in arrivo il <!--{$vill.miss.end|date_format:"%d %H:%M:%S"}-->
		</td>
		<td></td>
		<!--{/if}-->
	</tr>
	</form>
	<!--{/foreach}-->
</table>
