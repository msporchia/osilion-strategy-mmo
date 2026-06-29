<!--{foreach item=box from=$boxs}-->
	<a href="messaggi.php?mode=<!--{$box.mode}-->" mode="<!--{$box.mode}-->" class="<!--{if $box.selected}-->active<!--{/if}-->" title="<!--{$box.title}-->">
		<!--{if ($box.new >= 0)}-->
		<div <!--{if $box.new > 0}-->class="newmess"<!--{/if}-->">
			<!--{if ($box.num > 99)}-->**
			<!--{else}--><!--{$box.num}-->
			<!--{/if}-->
		</div>
		<!--{/if}-->
		<!--{$box.nome}-->
	</a>
<!--{/foreach}-->