<?php

namespace Drupal\citizen_migrate\Services;

use Drupal\Core\Database\Database;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\TempStore\PrivateTempStoreFactory;
use Drupal\migrate\MigrateException;
use Drush\Drush;

/**
 * Provides tools for migration tasks.
 */
class CitizenMigrateTools {

  /**
   * The database connection.
   *
   * @var \Drupal\Core\Database\Database
   */
  protected $database;

  /**
   * The file handler.
   *
   * @var \Drupal\Core\File\FileSystemInterface
   */
  protected $fileSystem;

  /**
   * The logger channel factory.
   *
   * @var \Drupal\Core\Logger\LoggerChannelFactoryInterface
   */
  protected $logger;

  /**
   * The private tempstore service.
   *
   * @var \Drupal\Core\TempStore\PrivateTempStoreFactory
   */
  protected $tempStore;

  /**
   * Constructs a CitizenMigrateTools object.
   *
   * @param \Drupal\Core\File\FileSystemInterface $file_system
   *   The file handler.
   * @param \Drupal\Core\Logger\LoggerChannelFactoryInterface $logger
   *   The logger channel factory.
   * @param \Drupal\Core\TempStore\PrivateTempStoreFactory $temp_store
   *   The private tempstore service.
//   * @param \Drupal\Core\Database\Database $database
//   *   The database connection.
   */
  public function __construct(
    FileSystemInterface $file_system,
    LoggerChannelFactoryInterface $logger,
    PrivateTempStoreFactory $temp_store
//    Database $database,
  ) {
//    $this->database = $database;
    $this->fileSystem = $file_system;
    $this->logger = $logger;
    $this->tempStore = $temp_store;
  }

  /**
   * Print variables and messages to the console.
   *
   * @param mixed $var
   *   The variable to output.
   *
   * @return mixed
   *   The value printed to the console.
   */
  public function logToConsole($var) {
    if (gettype($var) != 'string') {
      return Drush::output()->writeln(print_r($var, TRUE));
    }
    else {
      return Drush::output()->writeln($var);
    }
  }

  /**
   * Log data to a CSV file.
   *
   * @param string $filepath
   *   The file path to the CSV file.
   * @param array $data
   *   The data to log.
   */
  public function logToCsv($filepath, array $data) {
    $fs = \Drupal::service('file_system');

    $file_path = 'public://' . $filepath;

    // Ensure the path exists, create it if not.
    $logfile = $fs->getDestinationFilename($file_path, 1);

    // Try opening the file. Suppress errors until after attempting prepareDirectory.
    $filestream = @fopen($logfile, 'a');

    if (!$filestream) {
      // Ensure there is a writable directory.
      $dir = $fs->dirname($file_path);
      if (!$fs->prepareDirectory($dir, FileSystemInterface::CREATE_DIRECTORY | FileSystemInterface::MODIFY_PERMISSIONS)) {
        throw new MigrateException("Could not create or write to the directory '$dir'");
      }
      // Try again to open the file.
      $filestream = @fopen($logfile, 'a');
      if (!$filestream) {
        throw new MigrateException("Could not write to file '$file_path'");
      }
    }

    // Log the date of this row.
    $data['date'] = date("Y-m-d H:i:s");

    $logFile = fopen($file_path, 'a');

    // If the file has no rows, set the headers row with the array keys.
    $f = new \SplFileObject($file_path, 'r');
    $f->seek(PHP_INT_MAX);
    if ($f->key() <= 0) {
      $headers = array_keys($data);
      fputcsv($logFile, $headers);
    }

    fputcsv($logFile, $data);
    fclose($logFile);

    // Log to the console for verification.
    if (!empty($message)) {
      $this->logToConsole($message);
    }
  }

  /**
   * Get the temporary storage service.
   *
   * @param string $storage_name
   *   The storage name key.
   *
   * @return \Drupal\Core\TempStore\PrivateTempStore|null
   *   The private tempstore object or null if not found.
   */
  public function getStorage(string $storage_name = 'citizen_migrate') {
    return $this->tempStore->get($storage_name);
  }

  /**
   * Pings the server and returns the response code.
   *
   * @param string $path
   *   The path on the source website.
   * @param string|null $domain
   *   The domain of the source website.
   *
   * @return mixed
   *   Returns 200 integer on success; response_code and url array on failure.
   */
  public function validateUrl(string $path, ?string $domain = NULL) {
    if (preg_match('/^\//', $path) && !$domain) {
      throw new MigrateException('$domain needs to be set because $path is not a URL.');
    }

    // Encode spaces only.
    $no_space_path = str_replace(' ', '%20', $path);
    $url = !preg_match('/^https?/', $path) ? "https://$domain/$no_space_path" : $no_space_path;

    $headers = get_headers($url);
    if (!$headers) {
      return [
        'response_code' => -1,
        'url' => $url,
      ];
    }

    $response_codes = [];
    foreach ($headers as $header) {
      preg_match('/HTTP\/1.1 (\d+)/', $header, $http_response_header);
      if (isset($http_response_header[1])) {
        $response_codes[] = $http_response_header[1];
      }
    }

    if (in_array('404', $response_codes)) {
      return [
        'response_code' => 404,
        'url' => $url,
      ];
    }

    return 200;
  }

  /**
   * Returns a connection to the legacy database for querying.
   *
   * @return \Drupal\Core\Database\Connection
   *   The connection to the legacy/source database.
   */
  public function getLegacyDatabase() {
    return $this->database->getConnection('default', 'migrate');
  }

}
