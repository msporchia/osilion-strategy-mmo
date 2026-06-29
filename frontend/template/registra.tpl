<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
	<head>
		<title>Osilion :: Login Page</title>
		<link href="/template/css/home.css" rel="stylesheet" type="text/css" />
		<link rel="icon" href="/favicon.ico" type="image/png" />
		<script src="/template/js/protaculous-min.js" type="text/javascript"></script>
		<script src="/template/js/scroller.js" type="text/javascript"></script>
		<script src="/template/js/tooltip.js" type="text/javascript"></script>
		<script src="/template/js/timer.js" type="text/javascript"></script>
	</head>
	<body>
		<style>
		html,body
		{
			background-image:none !important;
			background-color:black !important;
		}
		#bg
		{
			width: 100%;
			background-image:url(/image/reg/bg.jpg);
			background-position: center top;
			margin: 0 auto;
		}
		#home
		{
			width:800px;
			height:750px;
			position: relative;
			margin: 0 auto;
		}

		#head
		{
			background-image:url(/image/reg/head.gif);
			width:221px;
			height:124px;
			position:relative;
			left:288px;
		}
		#form
		{
			position:absolute;
		}
		.inp
		{
			font-size:15px;
			position:absolute;
			background-image:none;
			background-color: transparent;
			border: none;
			height:16px;
			width:320px;
			left:10px;
		}
		#form_email{top:26px;}
		#form_password{top:70px;}
		#form_repassword{top:112px;}
		#form_username{top:105px;}
		#form_registrati_1,#form_registrati_2
		{
			position:absolute;
			background-image:url(/image/reg/button.gif);
			height:50px;
			width:158px;
			left:88px;
			top:136px;
			border: none;
		}
		#server_num
		{
			font-size:18px;
			position:absolute;
			color:yellow;
			top:40px;
			left:118px;
			font-weight:bold;
		}
		#st_1,#st_2
		{
			width:339px;
			height:135px;
			position:absolute;
			top:208px;
			left:230px;
		}
		#st_1{background-image:url(/image/reg/st_1.jpg);}
		#st_2{background-image:url(/image/reg/st_2.jpg);}
		.ok_form
		{
			display:block;
			position:absolute;
			left:317px;
			height:16px;
			font-weight:bold;
			color:red;
		}
		#ok_email	{	top:27px;	}
		#ok_password{top:71px;}
		#ok_repassword{top:113px;}
		#ok_username{top:106px;}
		#popup
		{
			background-image:url(/image/reg/popup.jpg);
			width:262px;
			height:156px;
			position: relative;
			top:100px;
			left:250px;
			padding-top:20px;
			padding-left:20px;
			padding-right:20px;
			padding-bottom:20px;
		}
		</style>
		<script>
		var server = '<!--{$num}-->';
		// Quando finisce di caricare la pagina
		Event.observe(window, 'load', function()
		{
			Event.observe('form_registrati_1', 'click', reg_st_1);
			Event.observe('form_registrati_2', 'click', reg_st_2);
			$$('.inp').each(function (inp)
			{
				Event.observe(inp, "keyup", reg_check_field);
			});
		});
		function reg_st_1()
		{
			var source = '/ajax.php?mode=reg&num='+server;
			source += '&email='+$('form_email').value;
			source += '&username='+$('form_username').value;
			new Ajax.Request(source,{asynchronous:true,onSuccess: function(transport)
			{
        var reply = transport.responseText;
        try
        {
          info = reply.evalJSON();
					if ((info.email == true)
					   && ($('form_password').value.length > 3)
						&& ($('form_password').value == $('form_repassword').value))
					{
						new Effect.Fade('st_1', {afterFinish:function(){new Effect.Appear('st_2')}});
					}
					else
					{
						alert('Compila correttamente tutti i campi');
					}
        }
        catch (e) { if (console) console.log(e); }
			}});			
		}
		function reg_st_2()
		{
			var source = '/ajax.php?mode=reg&num='+server;
			source += '&email='+$('form_email').value;
			source += '&username='+$('form_username').value;
			new Ajax.Request(source,{asynchronous:true,onSuccess: function(transport)
			{
        var reply = transport.responseText;
        try
        {
          info = reply.evalJSON();
					if (info.username == true)
						reg_do();
					else
					{
						alert(info.username);
					}
        }
        catch (e) { if (console) console.log(e); }
			}});
		}

		function reg_check_field()
		{			
			var source = '/ajax.php?mode=reg&num='+server;
			source += '&email='+$('form_email').value;
			source += '&username='+$('form_username').value;
			new Ajax.Request(source,{asynchronous:true,onSuccess: function(transport)
			{
        var reply = transport.responseText;
        try
        {
          info = reply.evalJSON();
					reg_update_ok('ok_email',info.email);
					reg_update_ok('ok_username',info.username);
        }
        catch (e) { if (console) console.log(e); }
			}});
			
			reg_update_ok('ok_password',($('form_password').value.length > 3));
			reg_update_ok('ok_repassword',(($('form_repassword').value.length > 3) && ($('form_password').value == $('form_repassword').value)));
			
		}
		function reg_update_ok(id,val)
		{
			if (val == true)
				$(id).update('<img src="/image/reg/v.png">');
			else
				$(id).update('<img src="/image/reg/x.png">');
		}
		function reg_do()
		{
			new Ajax.Request('/ajax.php?mode=reg_do&num='+server, {
				method: 'post',
				parameters:
					{
						email: $('form_email').value,
						username: $('form_username').value,
						password: $('form_password').value
					},
				asynchronous:true,
				onSuccess: function(transport)
				{
					var reply = transport.responseText;
					try
					{
						info = reply.evalJSON();
						if (info.reg == true)
						{
							// Registrazione avvenuta
							document.location.href = info.redirect;
						}
						else
						{
							var msg = 'Registrazione non avvenuta';
							if (info.email != true)	msg += "\n"+info.email;
							if (info.username != true)	msg += "\n"+info.username;
							if (info.password != true)	msg += "\n"+info.password;
							alert(msg)
						}
						console.log(info);
					}
					catch (e) { if (console) console.log(e); }
				}	
			});
		}
		</script>
		<div id="bg">
			<div id="home">
				<div id="head"></div>
				<div id="form">
					<div id="st_1">
						<input class="inp" type="text" name="email" id="form_email">
						<input class="inp" type="password" name="password" id="form_password">
						<input class="inp" type="password" name="repassword" id="form_repassword">
						<input type="button" name="Registrati" value=" " id="form_registrati_1">
						<span class="ok_form" id="ok_email"></span>
						<span class="ok_form" id="ok_password"></span>
						<span class="ok_form" id="ok_repassword"></span>
					</div>
					<div id="st_2" style="display:none;">
						<span id="server_num">Server: <!--{$num|upper}--></span>
						<input class="inp" type="text" name="username" id="form_username">
						<span class="ok_form" id="ok_username">X</span>
						<input type="submit" name="Registrati" value=" " id="form_registrati_2">
					</div>
					<div id="popup" style="display:none;">
						prova testo<br>
						prova testo<br>
						prova testo<br>
						prova testo<br>
					</div>
				</div>
			</div>
		</div>
	</body>
</html>