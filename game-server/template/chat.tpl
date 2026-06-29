<!--{include file="header.tpl"}-->
<!--{* Parte centrale dinamica *}-->
<style>
#chat_box
{
	background-image:url(/image/chat/chat_big.gif);
	background-repeat:no-repeat;
	height:570px;
	width:651px;
	position:relative;
	padding-top: 8px;
	margin-left:15px;
	margin-top: 8px;
}
#chat
{
	overflow:auto;
	padding-left: 0px;
	margin-left: 33px;
	padding-top: 0px;
	margin-top: 20px;
	width: 600px;
	height: 495px;
}
#chat div
{
	clear:both;
	color:#472c19;
}
#chat div span
{
	padding-right:3px;
	color:#2f0b0b;
	font-weight:bold;
}
#chat_text
{
	position:absolute;
	background-color:transparent;
	border:none;
	background-image:none;
	color:#472c19;
	font-size:12px;
	font-weight:normal;
	bottom: 21px;
	height: 16px;
	width: 590px;
	margin-left: 30px;
}
</style>
<script>
var chat_username = '<!--{$user.username}-->';
var chat_lastId = '<!--{$chat_lastId}-->';
</script>
<div id="chat_box">
	<div id="chat">
		<!--{foreach item=cha from=$chat}-->
		<div class="msg" idMsg="<!--{$cha.id}-->"><span><!--{$cha.username}-->:</span><!--{$cha.messaggio}--></div>	
		<!--{/foreach}-->
	</div>
	<input type="text" id="chat_text">
</div>

<!--{include file="footer.tpl"}-->
