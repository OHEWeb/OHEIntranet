OHE Local Development
=============================
Created by Broeker, 2024-11-26

# Project Details
- **NAME:** ohe
- **URL:** http://ohewebsitedev.prod.acquia-sites.com/
- **LOCAL URL:** http://ohe.ddev.site
- **BRANCH:** main
- **HOSTING:** [Aqcuia Cloud Next](http://ohewebsitedev.prod.acquia-sites.com/)
- **Acquia Pipelines:** [Jobs](https://cloud.acquia.com/a/applications/727c66a7-c787-421b-9f08-dc518e37079c/pipelines)

## Requirements and platform docs
- This project relies on [DDEV](https://ddev.readthedocs.io/en/stable/) for local development

## Drush

Drush is a CLI utility that plays a key role in the overall development process. Our documentation uses shortcut aliases (e.g. `drush cim` instead of `drush config:import`.) To learn more, you should review the [official Drush documentation](https://www.drush.org) for a list of all commands/aliases and an overview of what Drush can provide.

# Initial Local Development Setup

Follow these steps to set up a local development environment with DDEV.

`git clone git@github.com:electriccitizen/ohe.git `

```
cd ohe
ddev start
ddev auth ssh
ddev composer install
```

## Download and import the database

`ddev drush @ohewebsite.stage sql-dump > stage.sql      <!-- You can use dev/stage/prod aliases`

`ddev import-db --file=stage.sql`

`ddev drush cr`

## Import local configuration

`ddev drush cim`

## Log into website as admin

`ddev drush uli`

Open the generated login URL and you should be set to go.

# Refreshing your local environment

Whenever you start a new task, you'll want to refresh your local environment to pull in the latest changes from other developers.

```
git checkout main
git pull origin main
ddev composer install      <-- this ensures you pick up any patches or new modules
ddev drush updb            <-- this ensures any required DB updates
```
You may also want to refresh your database to get the latest content:

```
ddev drush @ohewebsite.stage sql-dump > stage.sql
ddev import-db --file=stage.sql`
```

Now, clear the cache and import the latest configuration:

`ddev drush cr`

`ddev drush cim`

`ddev drush uli`

# Typical workflow

When you have a new ticket or feature to work on, this is the typical process. Once your local development environment is up-to-date:

**Checkout a new feature branch e.g.**

`git checkout -b OHE-123`

**Make your changes and export config**

Make your necessary code or configuration changes, and export your configuration when ready:

`ddev drush cex`

**Commit and push your changes**

Add any new files to git, and commit e.g.:

`git add` (if any new file files)

`git commit -am "OHE-123: A short description of my changes."`

`git push origin OHE-123`

**Submit a GitHub Pull Request**

Using the GitHub UI, submit a new PR against your branch. This will trigger an Acquia Pipelines build and will spin up an on-demand server in your Acquia Dashboard.

**Merge PR Request** (when tested and ready)

Merge the PR in to the `main` branch via the GitHub UI. This will trigger another Pipelines build that will deploy your code to the `dev` server and the `pipelines-build-main` branch.

**Test your deploy**

Verify that your config has imported correctly, and that any necessary database updates are run.

`ddev drush @ohewebsite.dev cim`

`ddev drush @ohewebsite.dev updb`

`ddev drush @ohewebsite.dev cr`

**Deploy to Stage and Prod**

To move code from `dev` to `stage` and `prod` drag the "Code" from the `dev` server to the Stage server.

This will create a new tagged release from the `pipelines-build-main` branch to the new environment.

Repeat the steps above to import your configuration:

`ddev drush @ohewebsite.stage cim`

`ddev drush @ohewebsite.stage updb`

`ddev drush @ohewebsite.stage cr`

Do the same for the `prod` environment (once it exists.)

# Deploying to Acquia

** Some of this is out-of-date and needs review (as does the currently Pipelines process)

This section contains more details about the Acquia Pipelines process.

* You can push a branch to GitHub and it will NOT trigger a pipelines job or create a new CDE -- Pipelines and CDE creation is only triggered when you create a Pull Request
* When you create a PR for the your branch, an Acquia pipelines job runs which creates a new CDE named `pipelines-build-pr-[PR#]`, and copies the Dev/Stg or Prod db depending on the pipelines config in the Acquia UI.
  * Note: the standard post-deploy drush commands, like updb, cr, and cim are run automatically after pipelines on Dev and CDEs by Acquia Cloud Hooks. They currently do not run automatically on Stage or Prod, although that could be added later
  * Note: fin drush cim fails on CDEs whether run by CLoud Hooks or manually. Root cause is still being investigated.
* When the PR is merged in GitHub, two more pipelines jobs are run.
  * The first behaves differently depending upon whether or not the `pipelines-build-main` branch is currently deployed to Dev (and it should be, since we are treating it as the default branch of the Acquia repo for pipelines deploys).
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

If you push directly to the `main` branch in GitHub this will trigger a new Pipelines build that deploys your code directly to the `pipelines-build-main` branch and deploy the Acquia Dev server with no CDE creation.

This effectively subverts the PR process so be sure that you are not introducing breaking changes.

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

# Enabling Xdebug

Enable xdebug by running `ddev xdebug`. It will remain enabled for the entirety of your session and you can re-enable when needed. This should remain off in the DDEV config.

Auto Configuration for PHPStorm:

1. Turn on the listener in PHPStorm
2. Add a breakpoint at the top of web/index.php
3. Visit a page on the
4. This should prompt a dialog that sets up your server
5. The defaults should work

For other platforms and documentation see:

[DDEV DOCS](https://ddev.readthedocs.io/en/stable/users/debugging-profiling/step-debugging/)

# Backstop Testing (Optional)

Refer to [EC-BACKSTOP.md](/tests/backstop/EC-BACKSTOP.md) for complete instructions for Visual Regression Testing using Backstop JS.
