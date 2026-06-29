<!--{include file="header.tpl"}-->
<script src="template/js/avatar.js" type="text/javascript"></script>
<link href="template/css/avatar.css" rel="stylesheet" type="text/css" />
<script>
	var item = '<!--{$items}-->';
	var setting = '<!--{$setting}-->';
</script>
<div id="editor">
	<div id="box_sx">
		<div id="avatar"></div>
		<div id="itemPack"></div>
		<a id="av_save" onClick="Avatar.save()" href="javascript:void(0);" class="puls psave"></a> 
	</div>
	<div id="box_dx">
		<div id="av_types">
			<!--{include file="avatar/types.tpl"}-->
		</div>
		<div class="boxes">
			<!--{include file="avatar/thumb.tpl"}-->
		</div>
	</div>
</div>
<!--{include file="footer.tpl"}-->
