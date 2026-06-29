var timer;
var percent;
var res;
var infotip;
var util;

function onLoad()
{
	try
	{
		infotip = new InfoTipManager();
		timer = new Timer();
		res = new Resources();
		percent = new Percentuale('barra','avanzamento','build_status');
		util = new Util();
	}
	catch(e){consoleLog(e);}
}

onLoad();
