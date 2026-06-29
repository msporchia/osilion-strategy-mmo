	<div id="villaggi">
		<table>
		<!--{foreach item=vill from=$villaggi}-->
		<tr <!--{if ($villaggio.id == $vill.id)}-->class="sel"<!--{/if}-->>
			<td width="1px">
				<a href="?idVillaggio=<!--{$vill.id}-->">
				<!--{if (($villaggio.id == $vill.id) && ($vill.tipo == 'F'))}-->
					<img src="image/misc/villsel.gif">
				<!--{elseif (($villaggio.id != $vill.id) && ($vill.tipo == 'F'))}-->
					<img src="image/misc/vill.gif">
				<!--{elseif (($villaggio.id == $vill.id) && (($vill.tipo == 'C') || ($vill.tipo == 'O')))}-->
					<img src="image/misc/coloniasel.gif">
				<!--{elseif (($villaggio.id != $vill.id) && (($vill.tipo == 'C') || ($vill.tipo == 'O')))}-->
					<img src="image/misc/colonia.gif">
				<!--{/if}-->
				</a>
			</td>
			<td class="mov">
				<a href="?idVillaggio=<!--{$vill.id}-->"><!--{$vill.nome}--></a><br>
				<span class="coord">(<!--{$vill.x}-->|<!--{$vill.y}-->)</span><br>
			</td>
		</tr>
		<!--{/foreach}-->
		</table>
		<!--{if (sizeof($aVillaggi) > 0)}-->
		<br><br>
		<table>
		<!--{foreach item=vill from=$aVillaggi}-->
		<tr <!--{if ($villaggio.id == $vill.id)}-->class="sel"<!--{/if}-->>
			<td width="1px">
				<a href="avillage.php?idVillaggio=<!--{$vill.id}-->">
				<!--{if ($villaggio.id == $vill.id)}-->
					<img src="image/misc/avillsel.gif">
				<!--{else}-->
					<img src="image/misc/avill.gif">
				<!--{/if}-->
				</a>
			</td>
			<td class="mov">
				<a href="avillage.php?idVillaggio=<!--{$vill.id}-->"><!--{$vill.nome}--></a><br>
				<span class="coord">(<!--{$vill.x}-->|<!--{$vill.y}-->)</span><br>
			</td>
		</tr>
		<!--{/foreach}-->
		</table>
		<!--{/if}-->
	</div>

	<div id="movimenti">
		<!--{include file="incl/mov.tpl"}-->
	</div>
	
	
	<!--{if ((!$chat_page) && ($smarty.const.ABIL_CHAT))}-->
	<!--{include file="incl/chat.tpl"}-->
	<!--{/if}-->

	<!--{if ($user.quest != 0)}-->
	<div id="quest">
		<!--{include file="incl/quest.tpl"}-->
	</div>
	<!--{/if}-->

	<!--{if ($warn.testo != '')}-->
	<div id="warn">
		<!--{$warn.testo}-->
	</div>
	<!--{/if}-->