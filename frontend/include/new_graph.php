<?php
include("chart/pChart/pData.class.php");
include("chart/pChart/pChart.class.php");

// @param StatsData $data
function graph_pie($data)
{
	
	// Dataset definition 
	$DataSet = new pData;
	$DataSet->AddPoint($data->data_x,"Serie1");
	$DataSet->AddPoint($data->data_y,"Serie2");
	$DataSet->AddAllSeries();
	$DataSet->SetAbsciseLabelSerie("Serie2");

	// Initialise the graph
	$chart = new pChart(550,250);
	$chart->drawFilledRoundedRectangle(7,7,543,243,5,240,240,240); // Rettangolo pieno contenente tutto
	$chart->createColorGradientPalette(102,204,255,0,0,72,4); // Paletta dei colori da blu ad azzurrino chiaro

	// Draw the pie chart
	$chart->setFontProperties("chart/Fonts/tahoma.ttf",8);
	$chart->AntialiasQuality = 0;
	$chart->drawPieGraph($DataSet->GetData(),$DataSet->GetDataDescription(),180,130,110,PIE_PERCENTAGE,TRUE,50,20,5);
	$chart->drawPieLegend(350,15,$DataSet->GetData(),$DataSet->GetDataDescription(),250,250,250);

	// Write the title
	if ($data->title != '')
	{
		$chart->setFontProperties("chart/Fonts/MankSans.ttf",10);
		$chart->drawTitle(10,20,$data->title,100,100,100);		
	}

	if ($_GET['deb'] == '')
		$chart->Stroke();
	else
		printr($data,'data');
}

// @param StatsData $data
function graph_line($data)
{
	
	// Dataset definition 
	$DataSet = new pData;
	$DataSet->AddPoint($data->data_x,'Serie1');
	$DataSet->AddPoint($data->data_y,'Serie2');
	$DataSet->AddAllSeries();
	$DataSet->SetAbsciseLabelSerie('Serie2');
	$DataSet->SetYAxisName($data->name_y);
	$DataSet->SetXAxisName($data->name_x);
 
	// Initialise the graph
	$chart = new pChart(550,230);
	
	$chart->setGraphArea(60,30,530,200);
	$chart->setFontProperties("chart/Fonts/tahoma.ttf",6);
	
	$chart->drawFilledRoundedRectangle(7,7,693,223,5,240,240,240);
	$chart->drawRoundedRectangle(5,5,695,225,5,230,230,230);
	$chart->drawGraphArea(255,255,255,TRUE);
	$DataSet->RemoveSerie("Serie2");
	$chart->drawScale($DataSet->GetData(),$DataSet->GetDataDescription(),SCALE_NORMAL,150,150,150,TRUE,0,2);
	$chart->drawGrid(4,TRUE,230,230,230,50);
	$chart->createColorGradientPalette(102,204,255,0,0,72,4); // Paletta dei colori da blu ad azzurrino chiaro

	// Draw the 0 line
	$chart->drawTreshold(0,143,55,72,TRUE,TRUE);
 
	// Draw the filled line graph
	$chart->drawFilledLineGraph($DataSet->GetData(),$DataSet->GetDataDescription(),50,TRUE);

	// Write the title
	if ($data->title != '')
	{
		$chart->setFontProperties("chart/Fonts/MankSans.ttf",10);
		$chart->drawTitle(10,20,$data->title,100,100,100);		
	}

	if ($_GET['deb'] == '')
		$chart->Stroke();
	else
		printr($data,'data');
}

// @param StatsData $data
function graph_bars($data)
{
	
	// Dataset definition 
	$DataSet = new pData;
	$DataSet->AddPoint($data->data_x,'Serie1');
	$DataSet->AddPoint($data->data_y,'Serie2');
	$DataSet->AddAllSeries();
	$DataSet->SetAbsciseLabelSerie('Serie2');
	$DataSet->SetYAxisName($data->name_y);
	$DataSet->SetXAxisName($data->name_x);
 
	// Initialise the graph
	$chart = new pChart(550,230);
	
	$chart->setGraphArea(60,30,530,200);
	$chart->setFontProperties("chart/Fonts/tahoma.ttf",6);
	
	$chart->drawFilledRoundedRectangle(7,7,693,223,5,240,240,240);
	$chart->drawRoundedRectangle(5,5,695,225,5,230,230,230);
	$chart->drawGraphArea(255,255,255,TRUE);
	$DataSet->RemoveSerie("Serie2");
	$chart->drawScale($DataSet->GetData(),$DataSet->GetDataDescription(),SCALE_NORMAL,150,150,150,TRUE,0,2);
	$chart->drawGrid(4,TRUE,230,230,230,50);
	$chart->createColorGradientPalette(102,204,255,0,0,72,4); // Paletta dei colori da blu ad azzurrino chiaro

	// Draw the 0 line
	$chart->drawTreshold(0,143,55,72,TRUE,TRUE);
 
	// Draw the filled line graph
	$chart->drawFilledLineGraph($DataSet->GetData(),$DataSet->GetDataDescription(),50,TRUE);

	// Write the title
	if ($data->title != '')
	{
		$chart->setFontProperties("chart/Fonts/MankSans.ttf",10);
		$chart->drawTitle(10,20,$data->title,100,100,100);		
	}

	if ($_GET['deb'] == '')
		$chart->Stroke();
	else
		printr($data,'data');
}
?>
