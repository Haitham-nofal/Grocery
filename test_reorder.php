<?php

$req = Request::create('/api/orders/1/reorder', 'POST');
$req->headers->set('Accept', 'application/json');
$res = app()->handle($req);
echo $res->getStatusCode() . PHP_EOL . $res->getContent();