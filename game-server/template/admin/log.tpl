<a href="log.php?empty=true">Svuota</a>
<table>
{foreach item=logI from=$log}
   <tr>
     <td>{$logI.testo}</td>
   </tr>
{/foreach}
</table>