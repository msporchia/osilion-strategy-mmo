<!--{include file="header.tpl"}-->
<script>
rep = '';
var info = '<!--{$json|addslashes}-->';
Event.observe(window,'load',function ()
{
	rep = new Report(info.evalJSON());
});
</script>
<script src="template/js/messaggi.js?v=0.2d" type="text/javascript"></script>
<div style="padding-left:120px;">
<!--{$report}-->
</div>

<!--{include file="footer.tpl"}-->
