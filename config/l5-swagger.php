<?php

return [
    'default' => 'default',

    'documentations' => [
        'default' => [
            'api' => [
                'title' => 'MarocExplore API',
                'description' => 'Interactive API documentation for MarocExplore - Morocco Travel Planning API',
                'version' => '1.0.0',
            ],
            'routes' => [
                'api' => 'api/documentation',
            ],
            'paths' => [
                'use_absolute_path' => env('L5_SWAGGER_USE_ABSOLUTE_PATH', true),
                'docs_json' => 'api-docs.json',
                'docs_yaml' => 'api-docs.yaml',
                'format_to_use_for_docs' => env('L5_FORMAT_TO_USE_FOR_DOCS', 'json'),
                'docs_route' => '/documentation',
                'api_route' => '/documentation/api.json',
                'swagger_ui_assets_path' => public_path('vendor/swagger-ui/'),
                'annotations' => [
                    base_path('app/Http/Controllers/Api'),
                ],
                'docs_path' => storage_path('api-docs'),
            ],
        ],
    ],

    'defaults' => [
        'routes' => [
            'docs' => 'docs',
            'oauth2_callback' => 'api/oauth2-callback',
            'middleware' => [
                'api' => [],
                'asset' => [],
                'docs' => [],
                'oauth2_callback' => [],
            ],
            'group_options' => [],
        ],

        'paths' => [
            'docs' => storage_path('api-docs'),
            'views' => resource_path('views/vendor/l5-swagger'),
            'annotations' => [
                base_path('app/Http/Controllers/Api'),
            ],
            'docs_json' => 'api-docs.json',
            'docs_yaml' => 'api-docs.yaml',
            'format_to_use_for_docs' => env('L5_FORMAT_TO_USE_FOR_DOCS', 'json'),
            'docs_route' => '/documentation',
            'api_route' => '/api-docs.json',
            'use_absolute_path' => env('L5_SWAGGER_USE_ABSOLUTE_PATH', true),
            'excludes' => [],
            'base' => base_path(),
        ],

        'scanOptions' => [
            'analyser' => null,
            // Provide an Analysis instance if needed. Set to null to use defaults.
            'analysis' => null,
            // 'processors' should be an array of processor class names (strings).
            // Keep it empty unless you need to register custom processor classes.
            'processors' => [],
            'pattern' => null,
        ],
        
        'documentation_path' => storage_path('api-docs/api-docs.json'),
        'generate_always' => true,
        'generate_yaml_copy' => false,
        'proxy' => false,
        'additional_config_url' => null,
        'operations_sort' => env('L5_SWAGGER_OPERATIONS_SORT', null),
        'validator_url' => null,
        'constants' => [
            'L5_SWAGGER_CONST_HOST' => env('L5_SWAGGER_CONST_HOST', 'http://localhost:8000'),
        ],
    ],
];
?>

