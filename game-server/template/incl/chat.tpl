	<style>
	#chat_box
	{
		height:241px;
		width:166px;
		position:relative;
		left:-12px;
		padding-top: 8px;
	}
	#chat
	{
		overflow:hidden;
		width: 140px;
		padding-left: 20px;
		height: 172px;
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
		height: 17px;
		bottom: 17px;
		margin-left: 25px;
		width: 120px;
	}
	#chat_head
	{
		background-image:url(/image/chat/chat_head.png);
		background-repeat:no-repeat;
		height: 36px;
		width: 178px;
	}
	#chat_foot
	{
		background-image:url(/image/chat/chat_foot.png);
		background-repeat:no-repeat;
		height: 45px;
		width: 178px;
		position: absolute;
		background-position: 4px 0px;
	}
	#chat_middle
	{
		background-image:url(/image/chat/chat_middle.png);
		background-repeat:no-repeat;
		background-position: 3px 0px;
		width: 172px;
	}
	#chat_up
	{
		background-image: url(/image/chat/chat_up.png);
		background-repeat:no-repeat;
		width: 8px;
		height: 13px;
		position: absolute;
		left: 15px;
		top: 10px;
		cursor: pointer;
	}
	#chat_down
	{
		background-image: url(/image/chat/chat_down.png);
		background-repeat:no-repeat;
		width: 8px;
		height: 13px;
		position: absolute;
		right: 20px;
		top: 10px;
		cursor: pointer;
	}
	#chat_middle.disabled
	{
		height: 0px !important;
	}
	</style>
	<script>
	var chat_username = '<!--{$user.username}-->';
	var chat_lastId = '<!--{$chat_lastId}-->';
	</script>
	<div id="chat_box">
		<div id="chat_head"></div>
		<!--{if ($disabilChat)}-->
		<div id="chat_middle" class="disabled">
			<div id="chat">
			</div>
		</div>
		<!--{else}-->
		<div id="chat_middle">
			<div id="chat">
				<!--{foreach item=cha from=$chat}-->
				<div class="msg" idMsg="<!--{$cha.id}-->"><span><!--{$cha.username}-->:</span><!--{$cha.messaggio}--></div>	
				<!--{/foreach}-->
			</div>
		</div>
		<!--{/if}-->
		<div id="chat_foot">
			<div id="chat_up"></div>
			<div id="chat_down"></div>
			<input type="text" id="chat_text">
		</div>
	</div>
	<a href="/chat.php" id="chat_expand">&nbsp;</a>

	