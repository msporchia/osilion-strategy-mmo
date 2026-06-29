<?php
session_start();
if ($_GET['prova'] != '') $_SESSION['prova'] = $_GET['prova'];
$json = array();
$json['testo'] = utf8_encode('testo di prova');
$json['test'] = $_GET['test'];
$json['char'] = utf8_encode('Chiocciola: @ , apice \' , doppia virgoletta " , c diglia: ç');
$json['post'] = $_POST['post'];
$json['prova'] = $_SESSION['prova'];
echo json_encode($json);
?>
