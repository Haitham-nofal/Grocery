<?php

$req = Request::create('/api/orders/history', 'GET');
$req->headers->set('Accept', 'application/json');
$res = app()->handle($req);
echo $res->getStatusCode() . PHP_EOL . $res->getContent();
