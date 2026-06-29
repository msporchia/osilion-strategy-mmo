<!--{if ($box.type == 'new')}-->
	<div class="mess_new">
		<!--{if ($msg_info != '')}-->
			<br>Info: <!--{$msg_info}-->
		<!--{/if}-->
		<div class="blueBox newMess">
			<div></div>
			<div>
				<form action="messaggi.php?mode=<!--{$box.mode}-->&id=new" method="post">
					<!--{if ($box.mode == 'privati')}-->
						Destinatario 
						<input name="username" type="text" value="<!--{$destinatario}-->" autocomplete="off" size="30" class="auto_input" auto_type="username" auto_filter="" auto_field="usernameUpdate"  />
						<div id="usernameUpdate" class="auto_field"></div>
					<!--{/if}-->
					Titolo
					<input type="text" name="titolo">
					Testo
					<div class="sendText">
						<textarea name="testo" style="height:300px;"></textarea>
						<input type="submit" name="Invia" value="Invia">
					</div>
				</form>
			</div>
			<div></div>
		</div>
	</div>
<!--{elseif ($box.type == 'edit')}-->
	<div class="mess_new">
		<!--{if ($msg_info != '')}-->
			<br>Info: <!--{$msg_info}-->
		<!--{/if}-->
		<div class="blueBox newMess">
			<div></div>
			<div>
				<form action="messaggi.php?mode=<!--{$box.mode}-->&id=<!--{$box.msg.id}-->" method="post">
					Titolo
					<input type="text" name="titolo" value="<!--{$box.msg.titolo}-->">
					Testo
					<div class="sendText">
						<textarea name="testo" style="height:300px;"><!--{$box.msg.testo}--></textarea>
						<input type="submit" name="Invia" value="Invia">
					</div>
				</form>
			</div>
			<div></div>
		</div>
	</div>
<!--{elseif ($box.type == 'msg')}-->
	<div id="msgs_container">
		<div class="msgs" mode="<!--{$box.mode}-->&id=<!--{$box.id}-->" first="<!--{$box.first}-->">
			<!--{include file="mess/msg.tpl" box=$box}-->
		</div>
	</div>
	<!--{if ($box.canWrite)}-->
	<div class="reply">
		<form action="messaggi.php?mode=<!--{$box.mode}-->&id=<!--{$box.id}-->" method="post"/>
			<textarea name="testo" class="enlarge"></textarea>
			<div><input type="submit" name="Invia" value="Invia"></div>
		</form>
	</div>
	<!--{/if}-->
<!--{elseif ($box.type == 'missing')}-->
	Il messaggio che cerchi non esiste.
<!--{elseif ($box.type == 'player')}-->
	<div class="mess_new">
		<!--{if ($msg_info != '')}-->
			<br>Info: <!--{$msg_info}-->
		<!--{/if}-->
		<div class="blueBox newMess">
			<div></div>
			<div>
				<form action="messaggi.php?mode=<!--{$box.mode}-->&id=player" method="post">
					Destinatario - Messaggio da parte di Osilion!
					<input name="username" type="text" value="<!--{$destinatario}-->" autocomplete="off" size="30" class="auto_input" auto_type="username" auto_filter="" auto_field="usernameUpdate"  />
					<div id="usernameUpdate" class="auto_field"></div>
					Titolo
					<input type="text" name="titolo">
					Testo
					<div class="sendText">
						<textarea name="testo" style="height:300px;"></textarea>
						<input type="submit" name="Invia" value="Invia">
					</div>
				</form>
			</div>
			<div></div>
		</div>
	</div>
<!--{elseif ($box.type == 'server')}-->
	<div class="mess_new">
		<!--{if ($msg_info != '')}-->
			<br>Info: <!--{$msg_info}-->
		<!--{/if}-->
		<div class="blueBox newMess">
			<div></div>
			<div>
				<form action="messaggi.php?mode=<!--{$box.mode}-->&id=server" method="post">
					Invio messaggio all'intero server
					<div id="usernameUpdate" class="auto_field"></div>
					Titolo
					<input type="text" name="titolo">
					Testo
					<div class="sendText">
						<textarea name="testo" style="height:300px;"></textarea>
						<input type="submit" name="Invia" value="Invia">
					</div>
				</form>
			</div>
			<div></div>
		</div>
	</div>
<!--{/if}-->
