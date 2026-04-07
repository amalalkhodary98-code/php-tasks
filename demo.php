<?php

require 'SimpleCache.php';

$cache = new SimpleCache();


$cache->set("name", "Amal");

echo $cache->get("name");