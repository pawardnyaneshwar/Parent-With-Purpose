<?php
$db = \Config\Database::connect();
$fields = $db->getFieldNames('product_categories');
foreach ($fields as $field) {
    echo $field . "\n";
}
$query = $db->query('DESCRIBE product_categories');
print_r($query->getResult());
?>
