<div class="miss_tip">
	<h1><!--{$miss.nome}--></h1>
	<br>La missione richiede <strong><!--{$miss.punti}--></strong> punti missione.
	<!--{if ($miss.toUnlock)}-->
		<!--{if ($miss.sbloccata)}--><br> Hai sbloccato questa missione!
		<!--{else}--><br> Devi ancora sbloccare questa missione.
		<!--{/if}-->
	<!--{/if}-->
	<!--{if (!$miss.okPunti)}-->
	<br>Non hai abbastanza punti per eseguire questa missione.
	<!--{/if}-->
	<br><br>
	<!--{$miss.testo}-->
</div>