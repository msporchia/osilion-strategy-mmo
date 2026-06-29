<!--{include file="header.tpl" page=1}-->
<link href="/template/css/missione.css" rel="stylesheet" type="text/css" />
<script src="/template/js/missione.js" type="text/javascript"></script>
<script>
	var baseUrl = '/<!--{$ser.num}-->/missioni.html';
	var baseImg = 'http://<!--{$ser.num}-->.osilion.com/missioni/'; 
</script>
<!--{if ($mode == 'menu')}-->
	<!--{include file="miss/mod_menu.tpl"}-->
<!--{elseif ($mode == 'editMap')}-->
	<!--{include file="miss/mod_editMap.tpl"}-->
<!--{elseif ($mode == 'edit')}-->
	<!--{include file="miss/mod_edit.tpl"}-->
<!--{elseif ($mode == 'addPath')}-->
	<!--{include file="miss/mod_addPath.tpl"}-->
<!--{elseif ($mode == 'editPath')}-->
	<!--{include file="miss/mod_editPath.tpl"}-->
<!--{elseif ($mode == 'editStep')}-->
	<!--{include file="miss/mod_editStep.tpl"}-->
<!--{/if}-->

<!--{include file="footer.tpl" page=1}-->
