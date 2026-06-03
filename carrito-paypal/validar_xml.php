<?php

libxml_use_internal_errors(true);

$xml = new DOMDocument();
$xml->load("productos.xml");

if ($xml->validate()) {
    echo "<h3 style='color:green'>XML válido según DTD</h3>";
} else {
    echo "<h3 style='color:red'>XML inválido</h3>";

    foreach(libxml_get_errors() as $error){
        echo $error->message . "<br>";
    }
}
?>