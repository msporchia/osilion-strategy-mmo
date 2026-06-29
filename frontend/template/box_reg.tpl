<script>
function checkForm(form)
{
  if (form.email.value == '')
  {
    alert('Inserisci un e-mail');
    return false;
  }
  if (form.password.value == '')
  {
    alert('Inserisci una password');
    return false;
  }
  if (form.password.value != form.repassword.value)
  {
    alert('Le password non coincidono');
    return false;
  }
  return true;
}
function reg_switchRegister()
{
  if ($('reg_fb').visible())
  {
    $('reg_os').show();
    $('reg_fb').hide();
  }
  else
  {
    $('reg_fb').show();
    $('reg_os').hide();
  }
}
</script>
<style>
#reg_os tit
{
  font-weight:bold;
  padding-bottom:15px;
  display:block;
  color:#C02D19;
  font-size:16px;
  text-align:center;
  width:288px;
}
#reg_os row
{
  display:block;
  border:1px;
  padding:4px;
}
#reg_os row > lab
{
  display:block;
  font-weight:bold;
}
#reg_os row > cont
{
  display:block;
}
#reg_os row > cont > input[type="text"],#reg_os row > cont > input[type="password"]
{
  height: 25px;
  font-size: 13px;
  width: 280px;
  background-image:url(/image/tpl/bg_input.jpg);
  color:#43474b;
  font-weight:normal;
}
#reg_os row > cont > input[type="submit"]
{
  width:84px;
  height:27px;
  display:block;
  margin-left:97px;
}
#reg_os row > cont > input[type="submit"]:hover { background-position:0px 27px; }

#reg_os .login { background-image:url(/image/tpl/bt_login.jpg); }
#reg_os .register { background-image:url(/image/tpl/bt_register.jpg); }

#registrazione
{
  background-image:url(/image/tpl/reg_middle.jpg);
  background-repeat:repeat-y;
  background-position:left top;
  width:658px;
  margin-left:49px;
  color:#735038;
  margin-bottom: 10px;
}
#registrazione > div
{
  background-image:url(/image/tpl/reg_foot.jpg);
  background-position:bottom left;
  background-repeat:no-repeat;
}
#registrazione > div > div
{
  background-image:url(/image/tpl/reg_head.jpg);
  background-repeat:no-repeat;
  background-position:left top;
  padding-top:20px; /* Dimensione Header + Qualche px di spaziatura */
  padding-bottom:0px; /* Dimensione Footer + Quallche px di spaziatura */
  min-height:180px; /* Dimensione header + footer + qualche px di spaziatura */
  padding-left: 25px; /* Padding sx per rientrare nei bordi */
  padding-right: 30px; /* Padding dx per rientrare nei bordi */
  width: 650px; /* Dimensione Immagine - (PaddingRight+PaddingLeft+QualchePx) */
  padding:4px;
}

#reg_os
{
  padding-bottom: 25px;
  padding-left: 20px;
  padding-right: 20px;
  padding-top: 19px;
}
#reg_fb
{
  min-height:200px;
  background-image:url(/image/tpl/reg_empty.jpg);
}

#regButton
{
	display:block;
	height:50px;
	width:165px;
	margin-left:250px;
	background-image:url(/image/tpl/reg_button.gif);
	background-position:0px 50px;
  
}
#regButton.active { background-position:0px 0px !important; }
	
#fb_row
{
  background-color: rgb(231, 235, 242);
  border: 1px solid rgb(59, 89, 152) !important;
  margin-left: 10px;
  margin-right: 10px;
  margin-bottom: 10px;
  padding-left:27px !important;
  cursor: url(/image/misc/hand.gif), pointer;
  background-image:url(/image/tpl/fb.jpg);
  background-repeat:no-repeat;
  background-position: 2px;
  color:#333333;
  padding-top:5px !important;
}
#fb_backRow
{
  display:block;
  padding:5px;
  color:#3B5998;
  cursor: url(/image/misc/hand.gif), pointer;
  background-image:url(/image/tpl/osilion.jpg);
  background-repeat:no-repeat;
  font-weight:bold;
  text-align:right;
  background-position:625px center;
  padding-right:30px;
  
}
#fb_backRow:hover
{
  color:#333333;
}
#registrazione a
{
  font-weight: bold;
}
</style>
    
<div id="registrazione"><div><div>
  <div id="reg_fb" style="display:none;">
   <div id="fb-root"></div>
    <script src="https://connect.facebook.net/it_IT/all.js#appId=528609717164922&xfbml=1"></script>
    <fb:registration 
      fields="name,email,password" 
      redirect-uri="http://test.osilion.com/register.html"
      width="650px">
    </fb:registration>
    <br>
    <row id="fb_backRow" onClick="reg_switchRegister()" >
      <cont>Clicca qui per tornare alla registrazione classica di Osilion</cont>
    </row>
            
  </div>
  <div id="reg_os">
    <table>
      <tr>
        <td style="width:287px;">						
          <tit>Effettua il login!</tit>
          <form action="/login.html" method="post">						
            <row>			
              <lab>E-Mail</lab>
              <cont><input type="text" name="email"></cont>
            </row>						
            <row style="margin-top: 15px;">
              <lab>Password</lab>
              <cont><input type="password" name="password"></cont>
            </row>				
            <row>
              <cont><input type="checkbox" name="remember"> Ricordati di me</cont>
            </row>
            <row style="margin-top: 15px;">
              <cont><input type="submit" name="submit" value="" class="login"></cont>
            </row>
            <row>
              <cont><br><br>Hai dimenticato la password? <a href="/recovery.html">Clicca qui</a>.</cont>
            </row>
          </form>
        </td>
        <td></td>
        <td style="width:287px;">
          <tit>Sei nuovo? Registrati!</tit>
          <form action="/register.html" method="post" name='registrazione' onsubmit="return checkForm(this)">
            <!--
            <row id="fb_row" onClick="reg_switchRegister()" >
              <cont>Compila i campi tramite Facebook</cont>
            </row>
            -->
            <row>
              <lab>E-Mail</lab>
              <cont><input type="text" name="email"></cont>
            </row>
            <row>
              <lab>Password</lab>
              <cont><input type="password" name="password"></cont>
            </row>
            <row>
              <lab>Ripeti la Password</lab>
              <cont><input type="password" name="repassword"></cont>
            </row>
            <row>
              <cont><input type="checkbox" name="nl_abil"> Osilion pu&ograve; informarmi via mail su notizie e informazioni relative al gioco.</cont>
            </row>
            <row>
              <cont>Cliccando su Registrazione, accetti le nostre <a href="/regolamento.html" target="_blank">Condizioni</a> e confermi di aver letto la nostra <a href="/privacy.html" target="_blank">Normativa sull'utilizzo dei dati</a>.</cont>
            </row>
            <row style="margin-top: 15px;">
              <cont><input type="submit" name="submit" value="" class="register"></cont>
            </row>
          </form>
        </td>
      </tr>
    </table>
  </div>
</div></div></div>
