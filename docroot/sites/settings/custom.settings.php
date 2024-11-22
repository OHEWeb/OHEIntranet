<?php

// if all the variable are set and the folder exists then set it as the temporary folder
//if (file_exists("/mnt/gfs/{$_ENV['AH_SITE_GROUP']}.{$_ENV['AH_SITE_ENVIRONMENT']}/tmp")) {
//  $settings['file_temp_path'] = "/mnt/gfs/{$_ENV['AH_SITE_GROUP']}.{$_ENV['AH_SITE_ENVIRONMENT']}/tmp";
//}
$settings['config_sync_directory'] = "$app_root/../config/default";
