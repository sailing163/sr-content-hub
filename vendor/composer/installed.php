<?php return array(
    'root' => array(
        'name' => 'sailracer/sr-content-hub',
        'pretty_version' => 'dev-main',
        'version' => 'dev-main',
        'reference' => '83d57d4498d4772bc63515509a464d859e0a3a44',
        'type' => 'wordpress-plugin',
        'install_path' => __DIR__ . '/../../',
        'aliases' => array(),
        'dev' => true,
    ),
    'versions' => array(
        'php-stubs/wordpress-stubs' => array(
            'pretty_version' => 'v7.0.0',
            'version' => '7.0.0.0',
            'reference' => 'd74b963ed4f47303859bf73c741c80f554c83dc6',
            'type' => 'library',
            'install_path' => __DIR__ . '/../php-stubs/wordpress-stubs',
            'aliases' => array(),
            'dev_requirement' => true,
        ),
        'sailracer/sr-content-hub' => array(
            'pretty_version' => 'dev-main',
            'version' => 'dev-main',
            'reference' => '83d57d4498d4772bc63515509a464d859e0a3a44',
            'type' => 'wordpress-plugin',
            'install_path' => __DIR__ . '/../../',
            'aliases' => array(),
            'dev_requirement' => false,
        ),
    ),
);
