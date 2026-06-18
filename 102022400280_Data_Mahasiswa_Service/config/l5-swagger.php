'paths' => [
    'annotations' => base_path('app'),

    'docs' => storage_path('api-docs'),

    'docs_json' => 'api-docs.json',
    'docs_yaml' => 'api-docs.yaml',

    'format_to_use_for_docs' => env('L5_FORMAT_TO_USE_FOR_DOCS', 'json'),

    'views' => base_path('resources/views/vendor/l5-swagger'),

    'base' => env('L5_SWAGGER_BASE_PATH', null),

    'excludes' => [],
],