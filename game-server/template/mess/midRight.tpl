<div id="msg_report">
	<!--{foreach item=box from=$boxs}-->
		<div class="box_rep">
			<div></div>
			<div>
				
				<table class="tbl_rep">
					<tr>
						<td width="250px">
							<table>
								<tr>
									<td width="100px">
										<img src="/image/mess/rep_avatar.png" class="rep_av_ally">
										<div class="rep_winner"></div>
									</td>
									<td><img src="/image/mess/rep_vivi.png"> <!--{$box.info.att.vivi|prettyNumber}--></td>
								</tr>
								<tr>
									<td><!--{$box.info.att.ally}--></td>
									<td><img src="/image/mess/rep_morti.png"> <!--{$box.info.att.morti|prettyNumber}--></td>
								</tr>
							</table>
						</td>
						<td width="40px"></td>
						<td style="text-align:right;">
							<table>
								<tr>
									<td><!--{$box.info.dif.vivi|prettyNumber}--> <img src="/image/mess/rep_vivi.png"></td>
									<td width="100px"><img src="/image/mess/rep_avatar.png" class="rep_av_ally"></td>
								</tr>
								<tr>
									<td><!--{$box.info.dif.morti|prettyNumber}--> <img src="/image/mess/rep_morti.png"></td>
									<td><!--{$box.info.dif.ally}--></td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td>
							<!--{foreach item=ut from=$box.info.att.player}-->
							<div class="rep_player_att">
								<img src="/user/<!--{$ut.avatar}-->_rep.jpg?<!--{$ut.avatar_v}-->">
								<div><!--{$ut.username}--></div>
								<!--{if ($ut.maker)}--><span class="rep_maker"></span><!--{/if}-->
							</div>
							<!--{/foreach}-->
						</th>
						<td style="text-align:center;"><a href="messaggi.php?mode=<!--{$box.mode}-->" report="<!--{$box.mode}-->" class="rep_read"></a></td>
						<td>
							<!--{foreach item=ut from=$box.info.dif.player}-->
							<div class="rep_player_dif"> 
								<img src="/user/<!--{$ut.avatar}-->_rep.jpg?<!--{$ut.avatar_v}-->">
								<div><!--{$ut.username}--></div>
								<!--{if ($ut.maker)}--><span class="rep_maker"></span><!--{/if}-->
							</div>
							<!--{/foreach}-->
						</td>
					</tr>
				</table>
			</div>
			<div></div>
		</div>
	<!--{/foreach}-->
</div>