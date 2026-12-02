<?php
require 'init.php';
echo '<pre>';
echo "Enfants de Aliment :\n";
print_r(sousCategories($pdo, 'Aliment'));
echo "Descendants de Aliment :\n";
print_r(descendants($pdo, 'Aliment'));
echo '</pre>';