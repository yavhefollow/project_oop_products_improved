<?php      


require_once __DIR__ . '/../src/models/product.class.php';

use App\Models\Product;

$producto_nuevo=new Product(23,'Conos de Papas Fritas',5000);

//echo $producto_nuevo;               //     examen https://www.php.net/manual/es/function.number-format.php
echo "Id del product:".$producto_nuevo->getId();
echo "descripcion:" .$producto_nuevo->getDescription();
echo "precio:".$producto_nuevo->getPrice();

//$producto_nuevo->getId();       //https://getcomposer.org/ //cmd composer -v
//$producto_nuevo->getDescription();