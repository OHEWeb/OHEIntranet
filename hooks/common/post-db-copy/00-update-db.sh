#!/bin/sh
#
# This sample Cloud Hook script just echos "Hello, Cloud!" to standard
# output. It will work in any hook directory.

echo "Begin post deploy script 00-update-db.sh"

site="$1"
target_env="$2"
db_name="$3"
source_env="$4"

echo "$site.$target_env: Received copy of database $db_name from $source_env."

if [ "$target_env" != 'dev' ] && [ "$target_env" != 'test' ] && [ "$target_env" != 'prod' ]; then
  echo "This is a CDE environment, so run post-deploy drush commands"
  echo "$site.$target_env: The $source_branch branch has been updated on $target_env."
  echo "Updating database, if necessary"
  drush @$site.$target_env updb -y
  echo "Importing configuration"
  drush @$site.$target_env cim -y
  echo "Rebuilding cache"
  drush @$site.$target_env cr -y
fi

echo "End post deploy script 00-update-db.sh"


