<?php
if (PHP_SAPI !== 'cli') exit(1);

// Bitrix can render an error page and exit with status 0 even in CLI mode.
try {
    require __DIR__.'/prepare.php';
    require __DIR__.'/services.php';
    require __DIR__.'/blog.php';
    require __DIR__.'/hierarchy.php';
    require __DIR__.'/growth.php';
    require __DIR__.'/growth-products.php';
    require __DIR__.'/growth-editorial.php';
    apixGrowthDirections();
    apixGrowthProducts();
    apixGrowthEditorial();
    require __DIR__.'/seo.php';
    if (\Bitrix\Main\Config\Option::get('main','apix_storefront_v1') !== 'Y'
        || !(int)\Bitrix\Main\Config\Option::get('main','apix_plans_id')) {
        throw new RuntimeException('Storefront setup incomplete');
    }
    echo PHP_EOL."APIX setup complete".PHP_EOL;
} catch (Throwable $failure) {
    // Report locations only. SQL, argument values and exception text may contain private data.
    fwrite(STDERR, get_class($failure).' at '.basename($failure->getFile()).':'.$failure->getLine().PHP_EOL);
    foreach ($failure->getTrace() as $frame) {
        if (dirname($frame['file'] ?? '') === __DIR__) {
            fwrite(STDERR, basename($frame['file']).':'.$frame['line'].' '.$frame['function'].PHP_EOL);
        }
    }
    exit(1);
}
