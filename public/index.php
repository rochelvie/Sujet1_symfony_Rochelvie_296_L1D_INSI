<?php

use Symfony\Component\HttpFoundation\Request;

$_SERVER['APP_RUNTIME'] ??= 'Symfony\\Component\\Runtime\\SymfonyRuntime';

require_once dirname(__DIR__).'/vendor/autoload_runtime.php';
require_once dirname(__DIR__).'/src/Kernel.php';

return function (array $context) {
    $kernel = new \Kernel($context['APP_ENV'], (bool) $context['APP_DEBUG']);
    $request = Request::createFromGlobals();
    $response = $kernel->handle($request);
    $response->send();
    $kernel->terminate($request, $response);
};
