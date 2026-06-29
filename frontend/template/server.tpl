<!--{include file="header.tpl" bg=$ser.num}-->
	<div class="ser_tit"><!--{$ser.nome}--></div>
	<div class="ser_desc">
		<info><!--{$ser.descrizione}--></info>
		<detail>
			<table>
				<tr>
					<td width="100px">Data Inizio:</td>
					<td><!--{$ser.start|date_format:"%d-%m-%Y"}--></td>
				</tr>
				<!--{if ($smarty.now < $ser.start)}-->
				<tr>
					<td>Mancano:</td>
					<td><span class="decrementaFast" ajaxUpdate="1"><!--{$ser.start-$smarty.now|prettyTime}--></span></td>
				</tr>
				<!--{else}-->
				<tr>
					<td>Iscritti:</td>
					<td>280</td>
				</tr>
				<!--{/if}-->
				<tr>
					<td>Velocit&agrave;:</td>
					<td>1x</td>
				</tr>
			</table>
		</detail>
		
	</div>

	<!--{if (!$logged)}-->
		<br><br><br>
		<!--{include file="box_reg.tpl"}-->
		<br><br>
		<div id="box_screen">
			<a class="freccia_left disab" onClick="scrollImg(-1,'prev');" id="prev_left"></a>
			<div id="prev_scroll">
				<a class="prev"><img src="/image/prev/t_prev1.gif"></a>
				<a class="prev"><img src="/image/prev/t_prev2.gif"></a>
				<a class="prev"><img src="/image/prev/t_prev3.gif"></a>
				<a class="prev"><img src="/image/prev/t_prev4.gif"></a>
				<a class="prev"><img src="/image/prev/t_prev5.gif"></a>
				<a class="prev"><img src="/image/prev/t_conc1.gif"></a>
				<a class="prev"><img src="/image/prev/t_conc2.gif"></a>
				<a class="prev"><img src="/image/prev/t_conc3.gif"></a>
				<a class="prev"><img src="/image/prev/t_conc4.gif"></a>
				<a class="prev"><img src="/image/prev/t_conc5.gif"></a>
				<a class="prev"><img src="/image/prev/t_conc6.gif"></a>
			</div>
			<a class="freccia_right" onClick="scrollImg(1,'prev');" id="prev_right"></a>
		</div>
	<!--{else}-->							
		<div class="box">
			<!--{foreach item=ut from=$ser.utenti}-->
				<!--{if (!$ut.isSitter)}-->
					<!--{include file="box_ut_normal.tpl"}-->
				<!--{else}-->
					<!--{include file="box_ut_sitter.tpl"}-->
				<!--{/if}-->
			<!--{/foreach}-->
								
			<!--{if ($ser.canChoose)}-->
				<!--{include file="box_tester.tpl"}-->
			<!--{/if}-->
								
			<!--{if ((sizeof($ser.utenti) <= 0) || ($ser.canRegister))}-->
				<!--{include file="box_ut_new.tpl"}-->
			<!--{/if}-->
								
			<!--{if ($user.admin > 0)}-->
				<div>
					<tit>Funzioni Admin</tit>
					<a href="/<!--{$ser.num}-->/user.html">Gestione Account</a><br>
					<a href="/<!--{$ser.num}-->/coupon.html">Gestione Gold / Coupon</a><br>
					<a href="/<!--{$ser.num}-->/cron.html">Gestione Cron</a><br>
					<a href="/<!--{$ser.num}-->/logs.html">Gestione Log</a><br>
					<a href="/<!--{$ser.num}-->/faq.html">Gestione FAQ</a><br>
					<a href="/<!--{$ser.num}-->/ip.html">Ricerca IP</a><br>
					<a href="/<!--{$ser.num}-->/missioni.html">Gestione Missioni</a><br>
				</div>
			<!--{/if}-->
		</div>
	<!--{/if}-->							
<!--{include file="footer.tpl"}-->
