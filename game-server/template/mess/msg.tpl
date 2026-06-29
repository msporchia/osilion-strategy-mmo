<!--{if ($box.mode == 'sys')}-->
	<!--{foreach item=msg from=$box.msgs}-->
	<div <!--{if ($msg.unread)}-->class="msg_unread"<!--{/if}-->>
		<!--{if ($msg.unread)}--><img src="/image/mess/msg_unread.png" class="ico_unread"><!--{/if}-->
		<img src="/image/misc/faq_pg.png" class="msg_av">
		<h3>Osilion:</h3> 
		<!--{$msg.testo}-->
		<span class="msg_date"><!--{$msg.time|elapsed}--></span>
	</div>
	<!--{/foreach}-->
<!--{else}-->
	<!--{if ($box.more)}-->
	<div class="msg_more"/>
		<span>Leggi i messaggi precedenti</span>
	</div>
	<!--{/if}-->
	<!--{foreach item=msg from=$box.msgs}-->
	<div <!--{if ($msg.unread)}-->class="msg_unread"<!--{/if}-->>
		<!--{if ($msg.unread)}--><img src="/image/mess/msg_unread.png" class="ico_unread"><!--{/if}-->
		<img src="/user/<!--{$msg.sender.avatar}-->_thumb.jpg?<!--{$msg.sender.avatar_v}-->" class="msg_av">
		<h3><!--{$msg.sender.username}-->:</h3> 
		<!--{$msg.testo}-->
		<span class="msg_date"><!--{$msg.time|elapsed}--></span>
	</div>
	<!--{/foreach}-->
<!--{/if}--> 
