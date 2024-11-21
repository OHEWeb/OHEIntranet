OHE Local Development
=============================
Created by Broeker, 2024-11-20

# Project Details
- **NAME:** ohe
- **URL:** http://ohewebsitedev.prod.acquia-sites.com/
- **LOCAL URL:** http://ohe.docksal.site
- **BRANCH:** maain
- **HOSTING:** [Aqcuia Cloud Next](http://ohewebsitedev.prod.acquia-sites.com/)
- **Acquia Pipelines:** [Jobs](https://cloud.acquia.com/a/applications/727c66a7-c787-421b-9f08-dc518e37079c/pipelines)

## Requirements and platform docs

- [EC: Local development requirements](https://docs.google.com/document/d/1_yeISu5bW5637TCeXByi82LUUfD1jeeSDHh5IeiPz4o/edit?usp=sharing)
- [TBD Acquia platform doc]

# Local Development Setup

Follow these steps to install a local development environment.

`cd ~/Projects`

`git clonegit@github.com:electriccitizen/ohe.git`

`cd ohe`

`fin start`

`fin composer install`

NOTE: If you have issues with your containers not reaching a healthy state, try running `fin init` instead.

`fin hosts add`

## Download and import the database

Note: the extra options on the sql-dump command are to avoid SQL syntax error in dump file:

https://acquia.my.site.com/s/article/1500002909602-Drush-throws-an-Access-denied-you-need-at-least-one-of-the-PROCESS-privilege-s-error-message

`fin drush @ohe.dev sql-dump --extra-dump="--set-gtid-purged=off --column-statistics=0 --no-tablespaces" > database.sql`

`fin db import database.sql`

`fin drush cr`

## Import local configuration

`fin drush cim`

## Log into website as admin

`fin drush uli`

Open the generated login URL and you should be set to go.

# Refreshing your local environment
Whenever you start a new task, you'll want to refresh your local environment to pull in the latest changes from other developers.

`cd ~/Projects/ohe`

`git checkout main`

`git pull`

`fin restart`

`fin composer install`

DB Pull - Optional

See note above about the extra sql-dump options

`fin drush @ohewebsite.dev sql-dump --extra-dump="--set-gtid-purged=off --column-statistics=0 --no-tablespaces" > database.sql`

`fin db import database.sql`

End DB Pull

`fin drush cr`

`fin drush cim`

`fin drush uli`

Open the generated login URL and you should be set to go.

# Deploying to Acquia

* You can push a branch to GitHub and it will NOT trigger a pipelines job or create a new CDE -- Pipelines and CDE creation is only triggered when you create a Pull Request
* When you create a PR for the your branch, an Acquia pipelines job runs which creates a new CDE named `pipelines-build-pr-[PR#]`, and copies the Dev/Stg or Prod db depending on the pipelines config in the Acquia UI.
  * Note: the standard post-deploy drush commands, like updb, cr, and cim are run automatically after pipelines on Dev and CDEs by Acquia Cloud Hooks. They currently do not run automatically on Stage or Prod, although that could be added later
  * Note: fin drush cim fails on CDEs whether run by CLoud Hooks or manually. Root cause is still being investigated.
* When the PR is merged in GitHub, two more pipelines jobs are run.
  * The first behaves differently depending upon whether or not the `pipelines-build-maain` branch is currently deployed to Dev (and it should be, since we are treating it as the default branch of the Acquia repo for pipelines deploys).
    * If it is, then after the PR is merged (into `main` on GitHub, and into the Acquia repo's `pipelines-build-main` branch), it will deploy the latest commit of `pipelines-build-master` branch to Dev. From there it can be tagged and deployed to Stg and/or Prod, using the Acquia Cloud Next UI.
      * In the logs for this job, you may see an error similar to:
        `SyncDbs error: Unexpected HTTP Status 409: Failed to sync databases for app 3a99bc58-c5f8-41cb-8122-81dce6bd0a9d: Error message: A database cannot be copied from an environment to itself.`
        * If so, you can ignore it. That is just pipelines saying that you can't copy the db from Dev to Dev
      * Note: Post-deploy drush commands updb, cr, and cim will be run on Dev after an Acquia Pipelines deploy, via Acquia Cloud hooks. You will not see the output from these commands in the pipelines logs, but can see it the Task Log in the Acquia UI
      * If a `pipelines-build-master` CDE exists, that will also be updated (it shouldn't, and we should delete these as they get created due to the extremely limited number of CDEs we can create - currently 3).
    * If the `pipelines-build-master` branch is not deployed to Dev, then a CDE called `pipelines-build-master` will be created (if it doesn't already exist) using the latest commit of the `pipelines-build-master` branch and with db synced from Dev, Stg, or Prod.
  * The second pipelines job kicked of by merging the PR deletes the previously created `pipelines-build-pr[PR#]` CDE.
* After the PR is merged, and all pipelines jobs are finished, please remove any CDEs which were not removed automatically by Acquia pipelines. This will include the `pipelines-build-[branch name]` CDE, as well as, possibly, the `pipelines-build-master` CDE.

## Deploying directly to main branch/DEV

If for some reason you need to push directly to the main branch/DEV server without a PR you will need to manually trigger the Pipelines build.

* From the Acquia Dashboard application page go to Pipelines
* Click the "Start Job" from the top toolbar
* Select the 'main' branch
* Click Start to trigger the deploy

This will run a pipelines job that deploys your code from `main` branch to the Acquia Dev server.

# Code Standards
This project will automatically check any committed code to ensure that it
aligns with [Drupal Coding Standards](https://www.drupal.org/docs/develop/standards/php/php-coding-standards)
and will reject any commit that does not follow these standards.

There are many ways to configure your IDE to hint, format, and detect errors in
your Drupal code:

* [VSCode](https://marketplace.visualstudio.com/items?itemName=Stanislav.vscode-drupal)
* [PHPStorm](https://www.jetbrains.com/help/phpstorm/drupal-support.html)
* [Sublime Text](https://github.com/enzolutions/sublime-drupal)

To manually check from the command line, run the following command:

`composer run code-sniff`

# Theming
The active theme for this project is **citizen_dart**:
`~/Projects/ohe/docroot/themes/custom/citizen_dart`

See the THEME-INSTALL.md file inside of the theme root for install instructions.
[THEME-INSTALL.md](/docroot/themes/custom/citizen_dart/THEME-INSTALL.md)

# Drush aliases

To interact with Acquia via drush, you can use the Drush aliases that are auto-generated for each environment. For example:

**DEV, STAGE, PROD**

These aliases are always available via:

```
@ohewebsite.dev
@ohewebsite.test
@ohewebsite.prod'
```
Note that not all projects will have all environments enabled.

**ODE[NN]** (CDEs -- Acquia's version of Multidevs)

Whenever you create a Github pull request, a new Acquia CDE is created in the format `ODENN`  (e.g. ODE20).

To interact with these CDEs using drush aliases, you need to edit you local copy of this file:
`~/Projects/ohe/drush/sites/ohe.site.yml`

There should be at least one entry in the alias file for an alias 'odeNN'. Likely there is at least one that points to a a CDE that no longer exists. Either edit this to update all occurrences of the old name 'odeXX' to the new name 'odeYY'. Otherwise, create a new entry by copy and pasting one of the other ode NN aliases and updating the name. Another option is to download the alias file from the Acquia Cloud UI. IN any case, you only need to make sure that the alias is available locally, no need for another push.

Once you have updated the local alias file, you can interact with this environment via (substituting the correct 'odeNN' alias):

```
@ohewebsite.ode20
```

# Project Legend

## Docksal Images
- CLI - docksal/cli:php8.2-3.8

See `~/Projects/ohe/.docksal/docksal.env`

## settings.docksal.php
- database connection
- hash_salt
- base_url
- development services
- error level
- CSS/JS aggregation
- rebuild_access
- permissions_hardening
- trusted_host_pattern
- file paths

# Enabling Xdebug [ignore this for now, may be obsolete]

Copy the `.docksal/docksal-local.yml.default` file to the .docksal folder as `docksal-local.yml` and ensure that `XDEBUG_ENABLED=1`

Open `.docksal/etc/php/php.ini` and uncomment the three lines of code directly under [xdebug]:

```
[xdebug]
xdebug.mode=debug
xdebug.discover_client_host=1
xdebug.client_host=192.168.64.100
```

Run `fin restart` to restart the Docksal project.

# Backstop Testing

Refer to [EC-BACKSTOP.md](/tests/backstop/EC-BACKSTOP.md) for complete instructions for Visual Regression Testing using Backstop JS.

