<!--{include file="header.tpl"}-->
<link href="template/css/new_mess.css" rel="stylesheet" type="text/css" />
<script src="template/js/new_mess.js" type="text/javascript"></script>
<div id="messaggi" <!--{if ($mode == 'report')}-->class="msg_2col"<!--{/if}-->>
	<div id="msg_left">
		<div id="msg_middle">
			<div id="msg_right">
				<div id="msg_col_left">
					<!--{include file="mess/left.tpl" boxs=$boxLeft}-->
				</div>
				<!--{if ($mode == 'report')}-->
					<div id="msg_col_middle">
						<!--{include file="mess/midRight.tpl" boxs=$boxMid}--> 
					</div>
					<div id="msg_col_right" style="display:none;"></div>
				<!--{else}-->
					<div id="msg_col_middle">
						<!--{include file="mess/mid.tpl" boxs=$boxMid}-->
					</div>
					<div id="msg_col_right"> 
						<!--{include file="mess/right.tpl" box=$boxRight}-->
					</div>
				<!--{/if}-->
			</div>
		</div>
	</div>
</div>
<div id="msg_col_report" style="display:none;"></div>
<!--{include file="footer.tpl"}-->
