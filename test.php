<?php
$data = '[{"codigo":"abc", "marca":"test"}]';
$ch = curl_init('http://localhost/inventario/api/upload_excel.php');
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);
curl_close($ch);
echo "OUTPUT:\n" . $result;
?>
