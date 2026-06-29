<!--{if (($sel == 'Nulla') || ($sel == ''))}-->
	-
<!--{elseif ($sel == 'Risorse')}-->
	Argilla <input type="text" name="premio[<!--{$id}-->][ris][argilla]" style="width:50px;"><br>
	Ferro <input type="text" name="premio[<!--{$id}-->][ris][ferro]" style="width:50px;"><br>
	Legno <input type="text" name="premio[<!--{$id}-->][ris][legno]" style="width:50px;"><br>
	Pietra <input type="text" name="premio[<!--{$id}-->][ris][pietra]" style="width:50px;">
<!--{elseif ($sel == 'Diamanti')}-->
	Num. <input type="text" name="premio[<!--{$id}-->][ris][diamanti]" style="width:50px;"><br>
<!--{elseif ($sel == 'Popolani')}-->
	Num. <input type="text" name="premio[<!--{$id}-->][ris][popolani]" style="width:50px;"><br>
<!--{elseif ($sel == 'Missione')}-->
	- qui select con la missione -
<!--{else}-->
	????????
<!--{/if}-->

