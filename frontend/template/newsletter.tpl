<!--{include file="header.tpl" page=1}-->
<!--{if ($compile)}-->
<form action="newsletter.php" method="post">
<table>
  <tr>
    <th>Invio Newsletter</th>
  </tr>
  <tr>
    <td>
      Titolo: <input type="text" name="titolo"><br><br>
    </td>
  </tr>
  <tr>
    <td>
      <textarea name="testo"></textarea>
    </td>
  </tr>
  <tr>
    <td colspan="2"><input type="submit" name="Invia" value="Invia"></td>
  </tr>
</table>
</form>
<!--{/if}-->
<!--{include file="footer.tpl" page=1}-->
