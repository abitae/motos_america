
<?php
        $data = [
            'token_contribuyente' => 'IGZSLKCX32GEZVAN8GYJ51051PK0L7477LX8K', // Token del contribuyente
            'id' => 228455, //
        ];

$ruta = 'https://mycompany.pe/facturacionv9/api/get_producto';
$data_json = json_encode($data);
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $ruta);
curl_setopt(
    $ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer IGZSLKCX32GEZVAN8GYJ51051PK0L7477LX8K',
        'Content-Type: application/json',
        'cache-control: no-cache',
    ]
);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$respuesta = curl_exec($ch);
if (curl_error($ch)) {
    $error_msg = curl_error($ch);
}
curl_close($ch);
if (isset($error_msg)) {
    $resp['respuesta'] = 'error';
    $resp['titulo'] = 'Error';
    $resp['data'] = '';
    $resp['encontrado'] = false;
    $resp['mensaje'] = 'Error en Api de Búsqueda';
    $resp['errores_curl'] = $error_msg;
    echo json_encode($resp);
    exit();
}

echo $respuesta;
exit();
?> 
    