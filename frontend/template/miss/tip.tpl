<div class="miss_tip">
	<h1><!--{$miss.nome}--></h1>
	<br>La missione richiede <strong><!--{$miss.punti}--></strong> punti missione.
	<!--{if ($miss.toUnlock)}--><br>La missione è da sbloccare<!--{/if}-->
	<!--{if ($miss.hidden)}--><br>La missione è in lavorazione e quindi non visibile.<!--{/if}-->
	<br><br>
	<!--{$miss.testo}-->
</div>