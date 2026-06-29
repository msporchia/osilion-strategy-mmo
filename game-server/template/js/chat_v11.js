AjaxChat = Class.create();
AjaxChat.prototype =
{
  initialize: function(username,last_id)
	{
		this.text = $('chat_text');
		this.fastUpdate = 1800;
		this.slowUpdate = 5000;
		this.updateTime = this.slowUpdate;
		this.slowTime = 10000;
		this.chat = $('chat');
		this.user = username;
		this.lastId = parseInt(last_id);
		
		if ((!this.chat) || (!this.text))
		{
			consoleLog('chat disabled due to missing div');
			return;
		}
		
		this.idAdded = [];
		this.analyze();
		this.scrollToBottom();
		this.enabled = true;
		
		this.up = $('chat_up');
		this.down = $('chat_down');
		
		if (this.up)
			this.up.observe('click',this.disable.bindAsEventListener(this));
		if (this.down)
			this.down.observe('click',this.enable.bindAsEventListener(this));
		
		Event.observe(this.text, 'keypress', this.keyPress.bindAsEventListener(this));
		
		// Verifico se è disabilitata
		if (this.chat.parentNode.hasClassName('disabled'))
		{
			this.enabled = false;
			if (this.up)	this.up.hide();
			this.lastId = this.lastId-10;
		}
		
		if (this.enabled)
		{
			this.interval = setInterval(this.update.bind(this),this.updateTime);
			this.slowInt = setInterval(this.slowChat.bind(this),this.slowTime);
		}
  },
	analyze: function()
	{
		var chat = this;
		this.chat.select(".msg").each(function (old)
		{
			chat.idAdded.push(parseInt(old.readAttribute('idMsg')));
		});
	},
	keyPress: function(event)
	{
		if (!this.enabled)
			this.enable();

		if (this.updateTime != this.fastUpdate)
		{
			this.updateTime = this.fastUpdate;
			clearInterval(this.interval);
			this.interval = setInterval(this.update.bind(this),this.updateTime);
		}
		clearInterval(this.slowInt);
		this.slowInt = setInterval(this.slowChat.bind(this),this.slowTime);
		if (event.keyCode == Event.KEY_RETURN)
		{
			Event.stop(event)
			this.send();
		}
	},
	slowChat: function()
	{
		this.updateTime = this.slowUpdate;
		clearInterval(this.interval);
		this.interval = setInterval(this.update.bind(this),this.updateTime);
	},
	send: function()
	{
		if (this.text.value.length == '')
			return;
		var url = '/ajax_chat.php?mode=add&msg='+encodeURIComponent(this.text.value);
		new Ajax.Request(url);
		this.text.value = '';
		this.update();
	},
	scrollToBottom: function()
	{
		this.chat.scrollTop = this.chat.scrollHeight;
	},
	update: function()
	{
		var url = '/ajax_chat.php?mode=get&id='+this.lastId;
		var chat = this;
		new Ajax.Request(url,
		{
			onSuccess: function(transport)
			{
				try
				{
					// Estraggo tramite json le informazioni che mi passa
					info = transport.responseText.evalJSON(true);
					var num = 0;
          
          // Verifico se sono in fondo alla pagina ( prima di inserire ovviamente! )
          var bottom = true;
          var diff = chat.chat.scrollHeight-chat.chat.scrollTop;
          if ((chat.chat.scrollHeight-chat.chat.scrollTop) > 497) bottom = false;
          
					info.each(function(msg)
					{
						msg.id = parseInt(msg.id);
						if (msg.id > chat.lastId) chat.lastId = msg.id;
						if (chat.addMsg(msg)) num++;
					});
					if ((num > 0) && (bottom)) chat.scrollToBottom();
				}
				catch (e)
				{
					console.log(e);
				}
			},asynchronous:true
		});
	},
	addMsg: function(msg)
	{
		for (var i = 0; i < this.idAdded.length; ++i)
			if (this.idAdded[i] == msg.id)
				return false;
		this.idAdded.push(parseInt(msg.id));
		var html = '<div class="msg"><span>'+msg.username+':</span>'+msg.messaggio+'</div>';
		this.chat.insert(html);
		return true;
	},
	disable: function()
	{
		var div = this.chat;
		var up = this.up;
		
		this.enabled = false;
		clearInterval(this.interval);
		clearInterval(this.slowInt);
		// segno nei cookie che ho disabilitato
		Cookie.set('chat','disabled',999999);
		
		new Effect.SlideUp(div.parentNode,
		{
			duration: 1.0,
			afterFinish : function ()
			{
				div.parentNode.addClassName('disabled');
				if (up) up.hide();
			}
		});
		
	},
	enable: function()
	{
		if (this.enabled)
		{
			redirect('/chat.php');
			return;
		}
		this.interval = setInterval(this.update.bind(this),this.updateTime);
		this.slowInt = setInterval(this.slowChat.bind(this),this.slowTime);
		this.update();
		this.enabled = true;
		var div = this.chat;
		var up = this.up;
		Cookie.unset('chat');
		div.parentNode.removeClassName('disabled');
		new Effect.SlideDown(div.parentNode,
		{
			duration: 1.0,
			afterFinish : function ()
			{
				chat.scrollToBottom();
				if (up) up.show();
			}
		});
	}
}
var chat;
function onLoadChat()
{
	chat = new AjaxChat(chat_username,chat_lastId);
}
Event.observe(window, 'load', onLoadChat);
