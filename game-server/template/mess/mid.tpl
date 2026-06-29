<div id="msg_topic">
	<!--{foreach item=box from=$boxs}-->
	<a href="messaggi.php?mode=<!--{$box.mode}-->" mode="<!--{$box.mode}-->" class="<!--{if $box.selected}-->active<!--{/if}-->" title="<!--{$box.title}-->">
		<!--{if ($box.type == $smarty.const.MESS_TYPE_SYS)}-->
			<!--{if ($box.num >= 0)}-->
				<div>
					<div class="msg_topic_num <!--{if ($box.new > 0)}-->newmess<!--{/if}-->"> 
						<!--{if ($box.num > 99)}-->**
						<!--{else}--><!--{$box.num}-->
						<!--{/if}-->
					</div>
					<!--{if ($box.canDelete)}-->
					<div class="msg_delete"></div>
					<!--{/if}-->
				</div>
				<div class="msg_topic">
					<div>
						<span><!--{$box.titolo}--></span>
						<!--{$box.lastMess|elapsed}--> 
					</div>
				</div>
				<div></div>
			<!--{else}-->
				<div>
					<!--{if ($box.canDelete)}-->
					<div class="msg_delete"></div>
					<!--{/if}-->
				</div>
				<div class="msg_topic">
					<div><span><!--{$box.titolo}--></span></div>
				</div>
				<div></div>
			<!--{/if}-->
		<!--{else}-->
			<!--{if ($box.num >= 0)}-->
				<div>
					<div class="msg_topic_num <!--{if ($box.new > 0)}-->newmess<!--{/if}-->"> 
						<!--{if ($box.num > 99)}-->**
						<!--{else}--><!--{$box.num}-->
						<!--{/if}-->
					</div>
					<!--{if ($box.canDelete)}-->
					<div class="msg_delete"></div>
					<!--{/if}-->
				</div>
				<div class="msg_topic">
					<div>
						<img src="/user/<!--{$box.sender.avatar}-->_thumb.jpg?<!--{$box.sender.avatar_v}-->"> <span><!--{$box.sender.username}--></span><br>
						<!--{$box.titolo}-->
					</div>
					<div>
						<img src="/user/<!--{$box.lastUser.avatar}-->_thumb.jpg?<!--{$box.lastUser.avatar_v}-->"> <span><!--{$box.lastUser.username}--></span><br>
						<!--{$box.lastMess|elapsed}--> 
					</div>
				</div>
				<div></div>
			<!--{else}-->
				<div>
					<!--{if ($box.canDelete)}-->
					<div class="msg_delete"></div>
					<!--{/if}-->
				</div>
				<div class="msg_topic">
					<div><span><!--{$box.titolo}--></span></div>
				</div>
				<div></div>
			<!--{/if}-->
		<!--{/if}-->
	</a>
	<!--{/foreach}-->
</div>