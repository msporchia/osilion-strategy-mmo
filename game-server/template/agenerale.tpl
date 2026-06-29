<!--{include file="header.tpl"}-->
<script src="template/js/attack.js?v=0.1b" type="text/javascript"></script>
<!--{if ($info != '')}-->
<span class="alert" style="display:block;"><!--{$info}--></span>
<!--{/if}-->

<!--{if ($show)}-->
	<!--{if ($opzioni != '')}-->
	<table class="lista nover">
		<form name="Salva" action="generale.php" method="post">
		<tr>
			<th colspan="2" class="title">Ordini alle truppe</th>
		</tr>
		<tr>
			<td widht="10%" valign="top">In caso di raid</td>
			<td>
				<input type="radio" name="imp_raid" value="1" <!--{if ($villaggio.imp_raid)}--> checked="checked" <!--{/if}-->> Difendi le risorse<br>
				<input type="radio" name="imp_raid" value="0" <!--{if (!$villaggio.imp_raid)}--> checked="checked" <!--{/if}-->> Non difendere, utilizza solo le trappole e i torrioni
			</td>
		</tr>
		<tr>
			<td colspan="2" style="text-align:center;"><input type="submit" name="Salva" value="Salva"></td>
		</tr>
		</form>
	</table>
	<!--{/if}-->

	<br><br>

	<!--{if (sizeof($alleati) > 0)}-->
	<br><br>
	<table class="lista nover">
		<tr>
			<th colspan="3" class="title">
				Truppe Alleate nel Villaggio
				<!--{if ($permessi)}-->
				<i>(<a href="agenerale.php?mode=rimandaTutto&idVill=<!--{$villaggio.id}-->">rimanda tutti</a>)</i>
				<!--{/if}-->
			</th>
		</tr>
		<!--{foreach item=rinfo from=$alleati}-->
		<tr>
			<td width="200">
				<a href="messaggi.php?mode=send&username=<!--{$rinfo.username}-->"><img src="/image/misc/send.gif"></a>
					&nbsp;&nbsp;
				<a href="profilo.php?mode=show&idUser=<!--{$rinfo.idUser}-->"><!--{$rinfo.username}--></a>
			</td>
			<td>
				<table>
			  <!--{html_table_custom loop=$rinfo.truppe cols=3 name=tru}-->
				<td><img src="image/units/<!--{$tru.immagine}-->" style="width:40px; height:40px"> <!--{$tru.quantita}--> </td>
				<!--{/html_table_custom}-->
				</table>
			</td>
			<td>
				<!--{if ($permessi)}-->
				<a href="agenerale.php?mode=rimanda&idRinforzo=<!--{$rinfo.id}-->">Rimanda</a>
				<!--{/if}-->
			</td>
		<!--{/foreach}-->
	</table>
	<!--{/if}-->

<!--{/if}-->

<!--{include file="footer.tpl"}-->
