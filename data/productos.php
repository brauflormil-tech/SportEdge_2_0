<?php
$productos=[
['id'=>1,'nombre'=>'Under Armour','precio'=>499,'imagen'=>'assets/img/playera.jpg','categoria'=>'Playeras','etiqueta'=>'Nuevo','stock'=>25,'descripcion'=>'Playera ligera de secado rápido para entrenamiento diario.'],
['id'=>2,'nombre'=>'Short Running Flex','precio'=>399,'imagen'=>'assets/img/short.jpg','categoria'=>'Shorts','etiqueta'=>'Oferta','stock'=>18,'descripcion'=>'Short cómodo, fresco y flexible para correr.'],
['id'=>3,'nombre'=>'Tenis Nike','precio'=>1999,'imagen'=>'assets/img/tenis.jpg','categoria'=>'Tenis','etiqueta'=>'Nuevo','stock'=>12,'descripcion'=>'Tenis deportivos con amortiguación y diseño moderno.'],
['id'=>4,'nombre'=>'Sudadera Nike Elite Black','precio'=>899,'imagen'=>'assets/img/sudadera.jpg','categoria'=>'Sudaderas','etiqueta'=>'Oferta','stock'=>16,'descripcion'=>'Sudadera premium para entrenar o vestir casual.'],
['id'=>5,'nombre'=>'Leggings Fit Motion','precio'=>699,'imagen'=>'assets/img/leggins.jpg','categoria'=>'Leggings','etiqueta'=>'Nuevo','stock'=>22,'descripcion'=>'Leggings elásticos, resistentes y cómodos.'],
['id'=>6,'nombre'=>'Gorra Under Armour','precio'=>299,'imagen'=>'assets/img/gorra.jpg','categoria'=>'Accesorios','etiqueta'=>'Oferta','stock'=>30,'descripcion'=>'Gorra deportiva ligera para entrenamiento.']
];
function buscarProducto($id,$productos){foreach($productos as $p){if($p['id']==$id)return $p;}return null;}
?>