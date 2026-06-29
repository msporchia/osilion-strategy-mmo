<a href="debug.php?empty=true">Svuota</a>
<table>
{foreach item=debugI from=$debug}
   <tr>
     <td>{$debugI.testo}</td>
   </tr>
{/foreach}
</table>