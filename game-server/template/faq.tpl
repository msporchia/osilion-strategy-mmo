<!--{include file="header.tpl"}-->

<style>
.box_ut {
    margin-left: 90px;
    width: 500px;
}
.box_ut > div {
    background-image: url("/image/misc/faq_ut_top.png");
    background-position: left top;
    background-repeat: no-repeat;
    height: 8px;
    text-align :left;
		width: 412px;
		padding-left: 10px;
		padding-right: 10px;
    
}
.box_ut > div + div {
    background-image: url("/image/misc/faq_ut_middle.png");
    background-repeat: repeat-y;
    height: auto;
}
.box_ut > div + div + div {
    background-image: url("/image/misc/faq_ut_foot.png");
    background-repeat: no-repeat;
		height: 8px;
		margin-bottom: 10px;
}

.box_pg {
    margin-left: 120px;
    width: 500px;
}

.ut_avatar
{
	background-image: url("/image/misc/faq_pg.png");
	width: 65px;
	height: 65px;
	float: left;
	margin-left: 20px;
}
.pg_avatar
{
	background-image: url("/image/misc/faq_pg.png");
	width: 65px;
	height: 65px;
	float: right;
	margin-right: 55px;
}
.box_pg > div {
    background-image: url("/image/misc/faq_pg_top.png");
    background-position: left top;
    background-repeat: no-repeat;
    height: 8px;
    text-align :left;
		width: 412px;
		padding-left: 10px;
		padding-right: 10px;
    
}
.box_pg > div+div {
    background-image: url("/image/misc/faq_pg_middle.png");
    background-repeat: repeat-y;
    height: auto;
}
.box_pg > div+div+div {
    background-image: url("/image/misc/faq_pg_foot.png");
    background-repeat: no-repeat;
		height: 8px;
		margin-bottom: 10px;
}
.ask div
{
	font-weight: bold;
}
.ask:hover > div
{
  background-image: url("/image/misc/faq_ask_top.png") !important;
}
.ask:hover > div+div
{
  background-image: url("/image/misc/faq_ask_middle.png") !important;
}
.ask:hover > div+div+div
{
  background-image: url("/image/misc/faq_ask_foot.png") !important;
}
</style>
<div>
	<!--{if ($old.idPadre > 0)}-->	
	<div>
		<div class="ut_avatar"></div>
		<div class="box_ut">
			<div></div>
			<div><!--{$old.domanda}--></div>
			<div></div>
		</div>		
	</div>
	<div>
		<div class="pg_avatar"></div>
		<div class="box_pg">
			<div></div>
			<div><!--{$old.risposta|nl2br}--></div>
			<div></div>
		</div>		
	</div>
	<!--{/if}-->

	<div>
		<div class="ut_avatar"></div>
		<div class="box_ut">
			<div></div>
			<div><!--{$att.domanda}--></div>
			<div></div>
		</div>
	</div>
	
	<div>
		<div class="pg_avatar"></div>
		<div class="box_pg">
			<div></div>
			<div><!--{$att.risposta|nl2br}--></div>
			<div></div>
		</div>		
	</div>

	<div>
		<div class="ut_avatar"></div>
		<!--{foreach item=dom from=$child}-->
		<div class="box_ut ask">
			<div></div>
			<div>
				<a href="/faq.php?idQuest=<!--{$dom.id}-->"><!--{$dom.domanda}--></a><br />
			</div>
			<div></div>
		</div>
		<!--{/foreach}-->
		<!--{foreach item=dom from=$padri}-->
		<div class="box_ut ask">
			<div></div>
			<div>
				<a href="/faq.php?idQuest=<!--{$dom.id}-->"><!--{$dom.domanda}--></a><br />
			</div>
			<div></div>
		</div>
		<!--{/foreach}-->
	</div>

</div>
<div style="clear: both;"></div>

<!--{include file="footer.tpl"}-->
