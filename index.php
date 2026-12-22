<?php

require_once __DIR__ . '/vendor/autoload.php';

use src\dao\UsuarioModel;
use src\dao\LeadModel;
use src\dao\ContratoModel;

$contratoModel = new ContratoModel();
print_r($contratoModel);
echo '<br>';

$leadModel = new LeadModel();
print_r($leadModel);
echo '<br>';


$usuarioModel = new UsuarioModel();
print_r($usuarioModel);
echo '<br>';
