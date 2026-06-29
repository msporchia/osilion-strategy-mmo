<!--{include file="header.tpl" page=1}-->
  <div class="pagina">
    <div></div><div>
    <!--{if ($pagina == 'notelegali')}-->
      <!--{include file="page_notelegali.tpl"}-->		
    <!--{elseif ($pagina == 'privacy')}-->
      <!--{include file="page_privacy.tpl"}-->		
    <!--{elseif ($pagina == 'regolamento')}-->
      <!--{include file="page_regolamento.tpl"}-->		
    <!--{else}-->
      Pagina non trovata.
    <!--{/if}-->
    </div><div></div>
  </div>
<!--{include file="footer.tpl" page=1}-->
