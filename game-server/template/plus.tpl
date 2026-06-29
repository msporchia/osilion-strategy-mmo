<!--{include file="header.tpl"}-->

<!--{if ($info != '')}-->
<div class="alert"><!--{$info}--></div>
<br><br>
<!--{/if}-->
<center>
	<div class="plus_div">
		<div class="plus_head">
			<div class="plus_foot">
				<table>
					<tr>
						<td id="plus_ico">
							<div style="background-image:url(/image/plus/t/info.gif);" id="plus_p_info" class="on" idMenu="info"></div>
							<div style="background-image:url(/image/plus/t/ingegnere.gif);" id="plus_p_ingegnere" idMenu="ingegnere"></div>
							<div style="background-image:url(/image/plus/t/ricerca.gif);" id="plus_p_ricerca" idMenu="ricerca"></div>
							<div style="background-image:url(/image/plus/t/cavaliere.gif);" id="plus_p_cavaliere" idMenu="cavaliere"></div>
							<div style="background-image:url(/image/plus/t/produzione.gif);" id="plus_p_produzione" idMenu="produzione"></div>
							<div style="background-image:url(/image/plus/t/medico.gif);" id="plus_p_popolazione" idMenu="popolazione"></div>
							<div style="background-image:url(/image/plus/t/mercante.gif);" id="plus_p_mercante" idMenu="mercante"></div>
							<div style="background-image:url(/image/plus/t/generic.gif);" id="plus_p_generic" idMenu="generic"></div>
						</td>
						<td>
							<div  id="plus_cont">
								<div class="plus_info" id="plus_m_info">
									<!--{include file="plus/info.tpl"}-->
								</div>
								<div class="plus_info" id="plus_m_ingegnere" style="display:none;">
									<!--{include file="plus/ingegnere.tpl"}-->
								</div>
								<div class="plus_info" id="plus_m_mercante" style="display:none;">
									<!--{include file="plus/mercante.tpl"}-->
								</div>
								<div class="plus_info" id="plus_m_popolazione" style="display:none;">
									<!--{include file="plus/medico.tpl"}-->
								</div>
								<div class="plus_info" id="plus_m_produzione" style="display:none;">
									<!--{include file="plus/risorse.tpl"}-->
								</div>
								<div class="plus_info" id="plus_m_ricerca" style="display:none;">
									<!--{include file="plus/ricerche.tpl"}-->
								</div>
								<div class="plus_info" id="plus_m_cavaliere" style="display:none;">
									<!--{include file="plus/addestratore.tpl"}-->
								</div>
								<div class="plus_info" id="plus_m_generic" style="display:none;">
									<!--{include file="plus/generic.tpl"}-->
								</div>
							</div>
						</td>
					</tr>
				</table>
			</div>
		</div>
	</div>
	<script>
	function plus_updateMenu(e,div)
	{
		$$("#plus_ico div").invoke('removeClassName','on');
		$$(".plus_info").invoke('hide');
		div.addClassName('on');
		var idMenu = div.readAttribute('idMenu');
		$('plus_m_'+idMenu).show();
		window.location.hash = idMenu;
		
	}
	function getHash()
	{
		var hash = window.location.hash;
		return hash.substring(1); // remove #
	}
	function updateHash(info)
	{
		if (info != '')
		{
			var div = $('plus_p_'+info);
			if (div) plus_updateMenu('',div);
		}
	}
	var hash = getHash();
	$$("#plus_ico div").each(function (div)
	{
		Event.observe(div, 'click', plus_updateMenu.bindAsEventListener('',div));
	});
	updateHash(getHash());
	
	</script>
</center>
<!--{include file="footer.tpl"}-->
