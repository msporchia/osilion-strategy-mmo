<!--{if (sizeof($movimenti) > 0)}-->
	<div class="sel">Movimenti</div>
	<!--{foreach item=mov from=$movimenti}-->
	<div>
		<table>
			<tr>
				<td width="1px">
					<a class="tt">
						<img src="image/misc/<!--{$mov.img}-->">
						<em>
							<!--{if (sizeof($mov.coord) > 0)}-->
								Coordinato: <b><!--{$mov.missione}--></b><br>
								<br>In Arrivo alle: <b><!--{$mov.end|data}--></b>
								<br>Al villaggio: <b>(<!--{$mov.d_x}-->|<!--{$mov.d_y}-->)</b> <!--{$mov.d_villaggio}-->
								<!--{if ($coo.d_username != '')}-->(<!--{$coo.d_username}-->)<!--{/if}-->
								<br>Partecipanti:<br><br>
								<!--{foreach item=coo from=$mov.coord}-->
								Da <b>(<!--{$coo.s_x}-->|<!--{$coo.s_y}-->)</b> <!--{$coo.s_villaggio}--> (<!--{$coo.s_username}-->)<br>
								<!--{if ($coo.truppe != '')}--><br><!--{$coo.truppe}--><!--{/if}-->
								<br><br>
								<!--{/foreach}-->
							<!--{else}-->
								Missione: <b><!--{$mov.missione}--></b><br><br>
								Da <b>(<!--{$mov.s_x}-->|<!--{$mov.s_y}-->)</b> <!--{$mov.s_villaggio}--> (<!--{$mov.s_username}-->)<br>
								A <b>(<!--{$mov.d_x}-->|<!--{$mov.d_y}-->)</b> <!--{$mov.d_villaggio}-->
								<!--{if ($mov.d_username != '')}-->(<!--{$mov.d_username}-->)<!--{/if}--><br>
								<!--{if ($mov.truppe != '')}--><br><br><!--{$mov.truppe}--><!--{/if}-->
							<!--{/if}-->
						</em>
					</a>
				</td>
				<td class="mov">
					<!--{if ($mov.d_villaggio != '')}-->
						<!--{$mov.d_villaggio}-->
					<!--{else}-->
						(<!--{$mov.d_x}-->|<!--{$mov.d_y}-->)
					<!--{/if}-->
					<br>
					<span class="decrementaFast" ajaxUpdate="1"><!--{$mov.end-$smarty.now|prettyTime}--></span>
				</td>
			</tr>
		</table>
	</div>
	<!--{/foreach}-->
<!--{/if}-->
