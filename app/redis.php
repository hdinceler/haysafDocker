<?php

$redis = new Redis();
$redis->connect(getenv('REDIS_HOST'), 6379);
return $redis;
