<?php

$dir = __DIR__ . '/database/migrations/';
$files = scandir($dir);

foreach ($files as $file) {
    if ($file == '.' || $file == '..') continue;
    $path = $dir . $file;
    $content = file_get_contents($path);

    if (strpos($file, 'create_users_table') !== false) {
        $newSchema = '$table->id();' . "\n" .
                     '            $table->string(\'name\');' . "\n" .
                     '            $table->string(\'email\')->unique();' . "\n" .
                     '            $table->timestamp(\'email_verified_at\')->nullable();' . "\n" .
                     '            $table->string(\'password\');' . "\n" .
                     '            $table->string(\'role\')->default(\'Staff\');' . "\n" .
                     '            $table->rememberToken();' . "\n" .
                     '            $table->timestamps();';
        $content = preg_replace('/\$table->id\(\);.*\$table->timestamps\(\);/s', $newSchema, $content);
        file_put_contents($path, $content);
    }
    
    if (strpos($file, 'create_categories_table') !== false) {
        $newSchema = '$table->id();' . "\n" .
                     '            $table->string(\'name\');' . "\n" .
                     '            $table->text(\'description\')->nullable();' . "\n" .
                     '            $table->timestamps();';
        $content = preg_replace('/\$table->id\(\);.*\$table->timestamps\(\);/s', $newSchema, $content);
        file_put_contents($path, $content);
    }
    
    if (strpos($file, 'create_suppliers_table') !== false) {
        $newSchema = '$table->id();' . "\n" .
                     '            $table->string(\'name\');' . "\n" .
                     '            $table->string(\'contact_info\')->nullable();' . "\n" .
                     '            $table->text(\'address\')->nullable();' . "\n" .
                     '            $table->timestamps();';
        $content = preg_replace('/\$table->id\(\);.*\$table->timestamps\(\);/s', $newSchema, $content);
        file_put_contents($path, $content);
    }
    
    if (strpos($file, 'create_products_table') !== false) {
        $newSchema = '$table->id();' . "\n" .
                     '            $table->foreignId(\'category_id\')->constrained()->onDelete(\'cascade\');' . "\n" .
                     '            $table->foreignId(\'supplier_id\')->nullable()->constrained()->onDelete(\'set null\');' . "\n" .
                     '            $table->string(\'name\');' . "\n" .
                     '            $table->string(\'sku\')->unique();' . "\n" .
                     '            $table->decimal(\'price\', 10, 2);' . "\n" .
                     '            $table->integer(\'quantity\')->default(0);' . "\n" .
                     '            $table->string(\'image\')->nullable();' . "\n" .
                     '            $table->timestamps();';
        $content = preg_replace('/\$table->id\(\);.*\$table->timestamps\(\);/s', $newSchema, $content);
        file_put_contents($path, $content);
    }
    
    if (strpos($file, 'create_stock_logs_table') !== false) {
        $newSchema = '$table->id();' . "\n" .
                     '            $table->foreignId(\'product_id\')->constrained()->onDelete(\'cascade\');' . "\n" .
                     '            $table->enum(\'type\', [\'in\', \'out\']);' . "\n" .
                     '            $table->integer(\'quantity\');' . "\n" .
                     '            $table->text(\'notes\')->nullable();' . "\n" .
                     '            $table->timestamps();';
        $content = preg_replace('/\$table->id\(\);.*\$table->timestamps\(\);/s', $newSchema, $content);
        file_put_contents($path, $content);
    }
}
echo "Migrations updated successfully!\n";
