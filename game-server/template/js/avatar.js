var Avatar = {
	observe: function()
	{
		this.box = $('avatar');
		this.itemPack = $('itemPack');
		this.types = $('av_types');
		this.forceRefresh = true;
		this.equip = {};
		this.items = item.evalJSON(true);
		
		var sett = setting.evalJSON(true);
		this.sex = sett.sex;
		this.type = sett.type;
		if (sett.item != undefined)
		  this.restoreEquip(sett.item);
		else
      this.setBaseEquip();
		this.update();
		this.observeItem();
		this.observeTypes();
	},
	setSex: function(sex)
	{
		if (this.sex != sex)
		{
			this.sex = sex;
			this.equip = {};
			this.setBaseEquip();
			this.box.update('');
			this.update();
			this.updateTypes();
		}
	},
	restoreEquip: function(items)
	{
	  this.equipItem('box');
    this.equipItem('Pg');
    $H(items).each(function (item)
    {
      this.equipItem(item[0]);
    },this);
	},
	setBaseEquip: function()
	{
		this.equipItem('box');
    this.equipItem('Pg');
    this.equipItem('SfondoBlu');
		if (this.sex == 'male')
		{
			this.equipItem('Lui_Maglia_corta_marrone');
			this.equipItem('Lui_pantaloni_integri_verdastri');
			this.equipItem('Lui_lancia');
      this.equipItem('Lui_capelli_corti_neri');
		}
		else
		{
      this.equipItem('Lei_Maglia_integra_lilla');
      this.equipItem('Lei_gonna_integra_marroncina');
      this.equipItem('Lei_coltello');
      this.equipItem('Lei_Capelli_corti_castani');
		}
	},
	equipItem: function(name)
	{
		var item = this.items[this.sex][name];
		if (!item)
		{
			consoleLog('equip - Item - '+this.sex+' - '+name+' not exist');
			return;
		}
		// Quante voltre dovrei indossare lo stesso item?
		if (this.equip[item.name] != null)
		  return;
		  		  
		// Prima di equipparlo, devo assicurarmi che nn ce ne siano gi� alcuni che vanno in conflitto ( in caso li elimino )
		var coll = this.getCollision(item);
		// Se ha collisioni le elimino
		this.removeCollision(coll);
		// Aggiungo l'oggetto
		this.equip[item.name] = item;
	},
	removeCollision: function(collision)
	{
    for (var i = 0; i < collision.length; i++)
			this.unequipItem(collision[i]);
	},
	getCollision: function(name)
	{
	  if (name == 'none') return [];
	  
		var collision = [];
		var posItem = [];
		if (!item)	return collision;
		if (typeof name == 'string')
			item = this.items[this.sex][name];
		else
			item = name;
		if (!item)
		{
			consoleLog('collision - Item - '+this.sex+' - '+name+' not exist');
			return collision;
		}
		$A(item.pos).each(function (pos) { posItem.push(pos);});
		$H(this.equip).each(function (old)
		{
			$A(old[1].pos).each(function (pos)
			{
				for (var i = 0; i < posItem.length; i++)
				{
					if ((pos == posItem[i]) && (pos != ''))
						collision.push(old[0]);
				}
			});
		});
		return collision;
	},
	unequipItem: function(name)
	{
		delete this.equip[name];
	},
	update: function()
	{
		// Pulisco l'item pack, cos� li inserisco tutti da 0
		this.itemPack.update('');

		// Verifico cosa ha equippato attualmente, levo quello che non deve esserci e aggiungo
		// quello che voglio che ci sia
    var present = {};
		this.toRemove = [];
		this.toLoad = [];
		this.box.select('img').each(function (img)
		{
			var item = img.readAttribute('item');
			if ((item == null) || (!this.equip[item]))
				this.toRemove.push(img);
			else
				present[item] = true;
		},this);

		for (idItem in this.equip)
		{
			if ((idItem != 'Pg') && (idItem != 'box'))
			{
				var boxItem = new Element('div');
				var item = this.items[this.sex][idItem];
				boxItem.setStyle('background-image:url(/avatar/'+item.thumb+'.gif)');
				boxItem.writeAttribute('item',idItem);
				if (item.unequip)
				{
				  boxItem.update('<sel></sel><coll></coll><unequip></unequip>');
				  boxItem.select('unequip')[0].observe('click',this.unrequipClick.bindAsEventListener(this,idItem));
				}
          
        else
          boxItem.update('<sel></sel><coll></coll>');
        boxItem.observe('click',this.typeClick.bindAsEventListener(this,item.type));
				this.itemPack.appendChild(boxItem);
			}

			if (present[idItem]) continue;
			// Se non � gi� presente, devo aggiungere 1 immagine ( o pi� in base all'item )
			// all'interno di avatar, ogni immagine avr� il suo z-index cos� siamo sicuri che abbiano la sovrapposizione corretta
			item = this.equip[idItem];
			$A(item.img).each(function (img)
			{
				var layer = new Element('img',{src:'/avatar/'+img.path+'.png'});
				layer.setStyle({zIndex:img.lvl});
				layer.writeAttribute('item',idItem);
				this.box.appendChild(layer);
				layer.hide();
				this.toLoad.push(layer);
				layer.observe('load',this.imgLoaded.bindAsEventListener(this,layer));
			},this);
		}
		this.box.appendChild(this.getLoader());

		this.checkLoaded();
	},
	unrequipClick:function(e,idItem)
	{
	  this.unequipItem(idItem);
	  this.update();
	},
	getLoader: function()
	{
		var loader = new Element('img',{src:'/avatar/editor/loader.png',id:'avatar_loader'});
		loader.setStyle({zIndex:9999});
		return loader;
	},
	imgLoaded: function(e,img)
	{
		for (var i = 0; i < this.toLoad.length; i++)
			if (this.toLoad[i] == img)
			{
				this.toLoad.splice(i,1);
				break;
			}

		this.checkLoaded();
	},
	checkLoaded: function()
	{
		if (this.toLoad.length > 0)
			return;

		// Elimino i vestiti da togliere
    if (this.toRemove.length > 0)
		{
			for (var i = 0; i < this.toRemove.length; i++)
				this.box.removeChild(this.toRemove[i]);
		}

		this.box.select('img').invoke('show');

		// Elimino il loader
		var loader = $('avatar_loader');
		this.box.removeChild(loader);

		this.toRemove = [];
	},
  observeItem: function()
	{
		$$('.boxes div').each(function (div)
		{
			var item = div.readAttribute('item');
			if (item != null)
			{
				div.observe('click',this.itemClick.bindAsEventListener(this,div,item));
				div.observe('mouseenter',this.itemEnter.bindAsEventListener(this,div,item));
				div.observe('mouseleave',this.itemLeave.bindAsEventListener(this,div,item));
			}
			var sex = div.readAttribute('sex');
			if (sex != null)
			{
			  div.observe('click',this.sexClick.bindAsEventListener(this,sex));
			}
		},this);
	},
	itemClick: function(e,div,item)
	{
	  this.equipItem(item);
		this.update();
	},
	sexClick:function (e,sex)
	{
	  this.setSex(sex);
	},
	itemEnter: function(e,div,item)
	{
		this.activeItem = item;
		this.updateCollisionMask();
	},
	itemLeave: function(e,div,item)
	{
		if (this.activeItem == item)
		{
			this.activeItem = null;
			this.updateCollisionMask();
		}
	},
	updateCollisionMask: function()
	{
		// Pulisco le collisioni attuali
		$$('.collision').invoke('removeClassName','collision');

		// Se non c'� un item attivo posso uscire
		if (this.activeItem == null)
			return;

		// Verifico se ci sono collisioni solo se c'� un oggetto attivo ovviamente
		var coll = this.getCollision(this.activeItem);
		// Se non ci sono collisioni nn c'� nulla da fare
		if (coll.length <= 0)
			return;

		// Dal momento che ci sono collisioni, procedo a gestirle
		for (var i = 0; i < coll.length; i++)
		{
			var collision = coll[i];
			this.itemPack.select('div').each(function (div)
			{
				var item = div.readAttribute('item');
				if (item == collision)
					div.addClassName('collision');
			},this);
		}
	},
	updateTypes: function()
	{
	  var url = '/avatar.php?mode=ajax&target=type&type='+this.type+'&sex='+this.sex;
    History.replaceState({}, '', "avatar.php?sex="+this.sex+'&type='+this.type); 
    new Ajax.Request(url,
    {
      onSuccess: function(transport)
      {
        try
        {
          // Estraggo tramite json le informazioni che mi passa
          info = transport.responseText.evalJSON(true);
          this.types.update(info.types);
          var box = $$('.boxes')[0];
          box.update(info.box);
          this.observeTypes();
          this.observeItem();
        }
        catch (e)
        {
          console.log(e);
        }
      }.bind(this)
    });
	},
	observeTypes: function()
	{
	  this.types.select('div > div').each(function (div)
	  {
	    var type = div.readAttribute('type');
	    div.observe('click',this.typeClick.bindAsEventListener(this,type));
	  },this);
	},
	typeClick:function (e,type)
	{
	  this.type = type;
    this.types.select('div').each(function (div)
	  {
	    var type = div.readAttribute('type');
	    if (type == this.type)
	      div.addClassName('sel');
	    else
	      div.removeClassName('sel');
	  },this);

	  var box = $$('.boxes')[0];
	  var url = '/avatar.php?mode=ajax&target=thumb&type='+this.type+'&sex='+this.sex;
	  History.replaceState({}, '', "avatar.php?sex="+this.sex+'&type='+this.type); 
    new Ajax.Request(url,
    {
      onSuccess: function(transport)
      {
        try
        {
          // Estraggo tramite json le informazioni che mi passa
          info = transport.responseText.evalJSON(true);
          box.update(info.box);
          this.observeItem();
        }
        catch (e)
        {
          console.log(e);
        }
      }.bind(this)
    });
    
	},
	save: function()
  {
    var data = {};
    data.sex = this.sex;
    data.item = {};
    $H(this.equip).each(function (item)
    {
      if (item[0] != 'box')
        data.item[item[0]] = 1;
    });

    data = Object.toJSON(data);
    var url = '/avatar.php?mode=ajax&target=save';
    new Ajax.Request(url, 
    {
      method: 'post',
      parameters: {'data':data},
      onSuccess: function(transport)
      {
        try
        {
          // Estraggo tramite json le informazioni che mi passa
          info = transport.responseText.evalJSON(true);
          if (info.info != null)
            new ToolTip.Message(info.info);
        }
        catch (e)
        {
          console.log(e);
        }
      }.bind(this)
    });


  }
};
function onLoadAvatar()
{
	Avatar.observe();
}
Event.observe(window, 'load', onLoadAvatar);
