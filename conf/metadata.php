<?php

$meta['host'] = ['string', '_pattern' => '/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+plandalf\.dev$/iD'];
$meta['mode'] = ['multichoice', '_choices' => ['live', 'test']];
$meta['every'] = ['onoff'];
