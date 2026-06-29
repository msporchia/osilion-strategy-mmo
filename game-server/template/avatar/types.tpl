<div>
<!--{foreach item=typ from=$types}-->
	<!--{if ($type == $typ.name)}-->
	<div type="<!--{$typ.name}-->" style="background-image:url(/avatar/<!--{$typ.thumb}-->.gif)" class="sel"></div>
	<!--{else}-->
	<div type="<!--{$typ.name}-->" style="background-image:url(/avatar/<!--{$typ.thumb}-->.gif)"></div>
	<!--{/if}-->
<!--{/foreach}-->	
</div>
