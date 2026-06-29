<!--{include file="header.tpl" page=1}-->
<div class="pagina">
    <div>&nbsp;</div>
    <div>
        <tit>Gestisci i tuoi Diamanti</tit>
        <img src="/image/diamanti_big.png" style="float:right; padding-top:20px;">
        <br><br>
        <table class="lista">
          <tr>
            <td colspan="4" style="text-align:center; vertical-align:middle; padding-bottom:15px; padding-top:15px; font-size:15px;">
              Attualmente Possiedi <strong><img src="/image/diamanti_small.png"><!--{$numGold}--></strong><br>
            </td>
          </tr>
          <!--{foreach item=gold from=$listaGold}-->
          <tr>
            <td width="40px" style=" vertical-align:middle;">&euro; <strong><!--{$gold.prezzo}--></strong></td>
            <td width="60px" style="text-align:center; vertical-align:middle;"><img src="/image/diamanti_small.png"><strong><!--{$gold.quantita}--></strong></td>
            <td style="text-align:center; vertical-align:middle; color:#557a44;">
                <!--{if ($gold.omaggio > 0)}-->Di cui <strong><!--{$gold.omaggio}--></strong> GRATIS!<!--{/if}-->
            </td>
            <td width="10px"><a href="pagamento.php?mode=pay&type=<!--{$gold.id}-->" class="acquista"></a></td>
          </tr>
          <!--{/foreach}-->
        </table>
     </div>
    <div>&nbsp;</div>
</div>
<!--
<br><br>
<div class="pagina">
    <div>&nbsp;</div>
    <div>
        QUI la lista bla blalbal
    </div>
    <div>&nbsp;</div>
</div>
-->
<!--{include file="footer.tpl" page=1}-->
