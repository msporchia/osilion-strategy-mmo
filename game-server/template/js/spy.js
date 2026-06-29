Spy = Class.create();
Spy.prototype =
{
  initialize: function() {},

	nuovaSpia:function (x,y)
	{
		var url = '/spionaggio.php?mode=nuovaSpia&x='+x+'&y='+y;
		new Ajax.Request(url,
		{
			onSuccess: function(transport)
			{
				var reply = transport.responseText;
				try
				{
					info = reply.evalJSON();
					if (info.data !== undefined)
					{
						if ($('sVill_'+x+'_'+y))
							$('sVill_'+x+'_'+y).update(info.data);
						if ($('pVill_'+x+'_'+y))
							$('pVill_'+x+'_'+y).update('');
					}
					else if (info.info !== undefined)
					{
						new ToolTip.Message(info.info);
						return;
					}
				}
				catch (e) {}
			},asynchronous:true
		});
	},

	nuovaMissione: function (x,y)
	{
		var miss = $('mVill_'+x+'_'+y).value;
		var url = '/spionaggio.php?mode=nuovaMissione&x='+x+'&y='+y+'&miss='+miss;
		new Ajax.Request(url,
		{
			onSuccess: function(transport)
			{
				var reply = transport.responseText;
				try
				{
					info = reply.evalJSON();
					if (info.data !== undefined)
					{
						if ($('sVill_'+x+'_'+y))
							$('sVill_'+x+'_'+y).update(info.data);
						if ($('pVill_'+x+'_'+y))
							$('pVill_'+x+'_'+y).update('');
					}
					else if (info.info !== undefined)
					{
						new ToolTip.Message(info.info);
						return;
					}
				}
				catch (e) {}
			},asynchronous:true
		});
	},

	hideShow:function (tipo,id)
	{
		if (tipo == 'a')
		{
			// Hide-Show ally
			if ($('tAlly_'+id).visible())
			{
				$('tAlly_'+id).hide();
				$('hAlly_'+id).hide();
				$('sAlly_'+id).show();
			}
			else
			{
				$('sAlly_'+id).hide();
				$('tAlly_'+id).show();
				$('hAlly_'+id).show();
			}
		}
		else if (tipo == 'p')
		{
			// Hide-Show player
			if ($('tPla_'+id).visible())
			{
				$('tPla_'+id).hide();
				$('hPla_'+id).hide();
				$('sPla_'+id).show();
			}
			else
			{
				$('sPla_'+id).hide();
				$('hPla_'+id).show();
				$('tPla_'+id).show();
				if ($('cPla_'+id).innerHTML == '')
				{
					// Se è vuoto.. metto il mio loader e carico i dati
					$('cPla_'+id).innerHTML = 'Loading..';
					var source = '/spionaggio.php?mode=infoUser&id='+id;
					new Ajax.Updater($('cPla_'+id),source);
				}
			}
		}
		else
		{
			console.log('Spy: unknown type '+tipo);
		}
	}
}

spy = new Spy();
