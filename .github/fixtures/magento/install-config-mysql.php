<?php

$defaults = require __DIR__ . '/install-config-mysql.php.dist';

return array_replace($defaults, [
    'db-host' => '127.0.0.1:' . (getenv('MAGENTO_TEST_DB_PORT') ?: '3306'),
    'db-user' => 'magento',
    'db-password' => 'magento-test',
    'opensearch-host' => '127.0.0.1',
    'opensearch-port' => (int) (getenv('MAGENTO_TEST_SEARCH_PORT') ?: '9200'),
    'amqp-host' => '127.0.0.1',
    'amqp-port' => getenv('MAGENTO_TEST_AMQP_PORT') ?: '5672',
    'amqp-user' => 'magento',
    'amqp-password' => 'magento-test',
]);
