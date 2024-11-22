<?php

use Acquia\Drupal\RecommendedSettings\Helpers\EnvironmentDetector;

# Docksal DB connection settings.
$databases['default']['default'] = array (
  'database' => 'default',
  'username' => 'user',
  'password' => 'user',
  'host' => 'db',
  'driver' => 'mysql',
  'init_commands' => [
    'isolation_level' => 'SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED',
  ],
);

$databases['migrate']['default'] = [
  'database' => 'DrupalMost;Encrypt=false',
  'username' => 'sa',
  'password' => 'P@ssword',
  'host' => '192.168.64.100',
  'port' => '1433',
  'namespace' => 'Drupal\\sqlsrv\\Driver\\Database\\sqlsrv',
  'autoload' => 'modules/contrib/sqlsrv/src/Driver/Database/sqlsrv',
  'prefix' => '',
  'driver' => 'sqlsrv',
];

$settings['hash_salt'] = 'I wish i were a boy in France.';

// Site Specific URL
$base_url = "http://drupal-most.docksal.site";
$settings['trusted_host_patterns'] = array('^drupal-most\.docksal\.site');

// Use development service parameters.
$settings['container_yamls'][] = EnvironmentDetector::getRepoRoot() . '/docroot/sites/development.services.yml';

// Allow access to update.php.
$settings['update_free_access'] = TRUE;

/**
 * Assertions.
 *
 * The Drupal project primarily uses runtime assertions to enforce the
 * expectations of the API by failing when incorrect calls are made by code
 * under development.
 *
 * @see http://php.net/assert
 * @see https://www.drupal.org/node/2492225
 *
 * If you are using PHP 7.0 it is strongly recommended that you set
 * zend.assertions=1 in the PHP.ini file (It cannot be changed from .htaccess
 * or runtime) on development machines and to 0 in production.
 *
 * @see https://wiki.php.net/rfc/expectations
 */
/*
 * If you are using php 8.3 and above assertions options
 * usage is deprecated.
 * @see https://www.drupal.org/node/3391611
 *
 * If you are using php 8.3 and less
 * Drupal\Component\Assertion\Handle is deprecated.
 * @see https://www.drupal.org/node/3105918
 */
if (phpversion() >= 8.3) {
  @ini_set('zend.assertions', 1);
}
else {
  // phpcs:disable
  assert_options(ASSERT_ACTIVE, TRUE);
  assert_options(ASSERT_EXCEPTION, TRUE);
  // phpcs:enable
}

$config['system.logging']['error_level'] = 'verbose';

/**
 * Disable CSS and JS aggregation.
 */
$config['system.performance']['css']['preprocess'] = FALSE;
$config['system.performance']['js']['preprocess'] = FALSE;


$settings['rebuild_access'] = TRUE;

$settings['skip_permissions_hardening'] = TRUE;

$settings['file_temporary_path'] = '/tmp';
$settings['file_public_path'] = EnvironmentDetector::getRepoRoot() . '/docroot/sites/default/files';
$settings['file_private_path'] = EnvironmentDetector::getRepoRoot() . '/docroot/sites/default/files/private';
