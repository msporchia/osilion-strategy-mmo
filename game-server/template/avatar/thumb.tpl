<!--{foreach item=it from=$thumb}-->
	<!--{if ($it.sex != '')}-->
	<div sex="<!--{$it.sex}-->" style="background-image:url(/avatar/<!--{$it.thumb}-->.gif)"><sel></sel></div>
	<!--{else}-->
	<div item="<!--{$it.name}-->" style="background-image:url(/avatar/<!--{$it.thumb}-->.gif)"><sel></sel></div>
	<!--{/if}-->
<!--{/foreach}-->