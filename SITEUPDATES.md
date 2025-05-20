Drupal Site Update Workflow (Composer/DDEV)

This guide outlines the standard process for checking, updating, and validating Drupal core and contributed modules using Composer and DDEV.

📅 Update Recommendations and Strategies

Keeping your Drupal site up to date is critical for maintaining security, performance, and long-term stability. Regular updates help protect against known vulnerabilities and ensure compatibility with other packages and modules.

🔒 Security Updates

Apply all security updates (core or contributed) within 24 hours of release whenever possible.

Subscribe to Drupal security advisories and monitor project feeds to stay informed (see below.)

🔄 General Updates

Perform regular updates to core and contributed modules either:

Monthly (recommended)

Or at minimum, quarterly

Delaying updates increases the risk of compatibility issues, larger patching efforts, and potential site downtime. Sticking to a regular update schedule helps reduce technical debt and keeps deployments predictable.

✅ Step 1: Check for Available Updates

ddev composer outdated drupal/*

Lists all outdated Drupal packages (core + contrib).

Indicates whether updates are major or minor.

Note: After updating core, you may still see outdated messages for core packages if a major version update is available (e.g., Drupal 10 → 11). These can generally be ignored if you're staying on the current major version.

Note: You can also check for updates using the Drupal Update Status module by checking for "available updates" in the Drupal UI.

⬆️ Step 2: Update Minor Versions

ddev composer update drupal/* --with-all-dependencies

Updates all minor versions of core and contrib modules.

Re-run composer outdated to confirm a reduced list.

This usually updates core, but not always core-adjacent packages.

To avoid updating core, install modules individually:

ddev composer require drupal/module_name:^x.y

🔄 Step 3: Update Major Versions

Review the module's project page and issue queue before proceeding. Major version updates may have breaking changes or special steps.

Example: Upgrading Gin theme from 3.x to 4.x

ddev composer require drupal/gin:^4.0

🚨 Dependency Conflicts?

If the above fails due to dependency issues (e.g., gin_toolbar), try:

ddev composer require drupal/gin:^4.0.2 drupal/gin_toolbar:^2.0.0

Tip: Use only the first two version numbers unless you hit version constraints.

Repeat this for all remaining major updates until:

ddev composer outdated drupal/*

...only lists core.

📆 Step 4: Update Drupal Core Only

Useful for security updates without touching contrib modules:

ddev composer update "drupal/core-*" --with-all-dependencies

🔹 Step 5: Update Individual Modules Only

To update a specific module without updating others or Drupal core:

ddev composer require drupal/module_name:^x.y.z

Replace module_name with the machine name of the module.

Replace x.y.z with the desired version (you can use ^x.y to allow for patch-level updates).

You can chain multiple modules together if they have interdependencies:

ddev composer require drupal/token:^1.11 drupal/pathauto:^1.10

Tip: Always re-run composer outdated drupal/* after module updates to confirm success.

🌐 Step 6: Run Database Updates

ddev drush updb

Applies any pending database schema changes.

🗂️ Step 7: Export Configuration

ddev drush cex

Captures updated config from updated modules or core.

Add and commit config changes to Git.

ddev drush cr

🔍 Step 8: Verify and Test

Visit /admin/reports/status to confirm:

Drupal core version is correct

No outstanding update warnings

Perform QA and test your site thoroughly

🚀 Step 9: Deploy to Production

Once you've completed all updates and thoroughly tested your site locally, the final step is to deploy your changes to your production environment using your team's normal development workflow.

✅ Recommended approach:

Push changes to your Git repository

Merge to your main branch

Use your existing deployment process (e.g., GitHub Actions, Acquia Pipelines, Pantheon Deploy, etc.) to move updates to staging and eventually to production

Be sure to run any necessary config imports and database updates on all environments

Do a final round of QA on productions

Tip: Always test updates on a staging environment before deploying to production to ensure compatibility and avoid service interruptions.

🛠️ Working with Patches

Drupal projects often rely on applying patches to contributed modules or even core, especially when an official release does not yet include a needed bug fix or feature.

📥 How to Apply a Patch

Go to the issue on drupal.org.

Copy the URL to the .patch file provided in the issue queue.

Add the patch to the "extra > patches" section of your composer.json file.

✅ Example:

"extra": {
"patches": {
"drupal/core": {
"Media library won't allow media in two fields with the same name on nodes": "https://www.drupal.org/files/issues/2023-02-28/3345064.patch",
"Update module can get 'stuck' with 'no releases available'": "https://www.drupal.org/files/issues/2920285-update-status.patch"
},
"drupal/focal_point": {
"Require jquery_ui_draggable": "https://www.drupal.org/files/issues/2023-04-03/3351521-2.patch"
}
}
}

After modifying composer.json, apply the patch by running:

ddev composer install

Composer will fetch and apply the patch automatically during the install process.

Tip: Keep patch comments descriptive and link back to the issue queue when possible. This helps others understand why the patch was applied and where to check for updates or progress

📥 How to Apply a Patch

Navigate to the issue on drupal.org

Download or copy the link to the .patch file

Add it to the "extra > patches" section of your composer.json

✅ Example:

"extra": {
"patches": {
"drupal/core": {
"Media library won't allow media in two fields with the same name on nodes": "https://www.drupal.org/files/issues/2023-02-28/3345064.patch",
"Update module can get 'stuck' with 'no releases available'": "https://www.drupal.org/files/issues/2920285-update-status.patch"
},
"drupal/focal_point": {
"Require jquery_ui_draggable": "https://www.drupal.org/files/issues/2023-04-03/3351521-2.patch"
}
}
}

Tip: You can use the cweagans/composer-patches plugin, which is included by default in most modern Drupal installations, to apply and manage patches via Composer.

After modifying composer.json, run:

ddev composer install

This ensures the patch is applied during dependency resolution.

Drupal.org patches vs GitLab patches

The Drupal issues queues will often have patches available for direct download as .patch file OR as a link to merge request on git.drupalcode.org, which is Drupal's GitLab instance.

If you are reviewing or testing a GitLab Merge Request (MR), you can append .diff to the end of the merge request URL to get a raw patch file that works just like a .patch file from drupal.org. This allows you to test it using the same composer.json patching method.

✅ Example:

To test a patch from a GitLab MR:

https://git.drupalcode.org/project/modulename/-/merge_requests/123.diff

You can add this directly in your composer.json:

"patches": {
"drupal/modulename": {
"Fix issue in GitLab MR": "https://git.drupalcode.org/project/modulename/-/merge_requests/123.diff"
}
}

⚠️ Important: Avoid auto-updating from live MRs

If the patch works and you plan to use it in production, always download the .patch or .diff file locally and commit it to your repo in a /patches directory. Then update your patch reference in composer.json to use the local path instead of a live link:

"patches": {
"drupal/modulename": {
"Pinned patch for production": "patches/modulename-123.patch"
}
}

This ensures your patch will remain stable. If you continue referencing the GitLab MR URL directly, any future updates to that MR will automatically be pulled into your next composer install, possibly introducing breaking changes.

🧩 When a Patch No Longer Applies

Sometimes during a composer install or composer update, you may receive an error indicating that a patch no longer applies. This usually means the upstream module or core package has changed in a way that breaks compatibility with the patch.

✅ What to do:

Review the issue queue for the patch you're using:

Check whether the patch has been updated.

Look for alternate or newer patches attached to the issue.

Determine whether the issue has already been fixed and released.

If the issue has been resolved and the fix is now in a stable release:

Remove the patch entry from your composer.json.

Update the module to the latest stable version.

If there’s a new patch available:

Replace the URL in your composer.json with the updated .patch or .diff link.

If the patch has been merged into the dev branch but not into a stable release:

Consider switching to the dev version of the module to get the fix.

Tip: Document why a dev release or patch is being used so your team knows what to expect and can follow up when a stable version becomes available.

💡 Other Tips and Tricks

🚧 When and Why to Use a Dev Release

In some cases, the fix for a bug or a new feature you need may only be available in the development version (dev) of a contributed module.

✅ Common reasons to use a dev release:

The issue you're affected by has been fixed, but the fix hasn't been included in a stable release yet.

You're testing a new feature that’s only available in the dev branch.

A patch you rely on no longer applies to the latest stable release, but has been merged into the dev version.

📌 How to require a dev version:

ddev composer require drupal/module_name:dev-1.x

Replace 1.x with the correct branch name for the module.

🔄 When to switch back to a stable release:

Once the fix or feature you need is included in a stable release, you should:

Remove the dev version constraint from composer.json

Require the stable version instead:

ddev composer require drupal/module_name:^1.10

Test to ensure nothing breaks after the switch

Tip: Using a dev release is common and acceptable in Drupal development, but it’s important to keep track of why it was added and periodically check if a stable version is available.

🎯 Understanding Version Constraints (^x.y vs. ^x.y.z)

When using Composer, version constraints determine what updates you're allowing:

^x.y.z: Allows updates to the same major version, including patch updates only (e.g., ^1.10.1 allows 1.10.2, 1.11.0, but not 2.0.0)

^x.y: Allows both minor and patch updates within the same major version (e.g., ^1.10 allows 1.11, 1.12, etc., but not 2.0)

📌 For contrib modules:

Use ^x.y (e.g., ^1.10) to allow patch and minor updates without jumping to a new major version.

Use full ^x.y.z only when needed to satisfy specific constraints.

📌 For core:

When updating Drupal core with Composer, ^10.2 allows Composer to upgrade from 10.2.1 to 10.3, but not to 11.x.

If you pin too tightly (e.g., 10.2.1 without ^), you may block valid updates inadvertently.

Tip: You can inspect your composer.json to see how versions are currently constrained and adjust accordingly.

❓ Why Don’t My Modules (or Core) Update Correctly?

Sometimes modules or core are pinned to a specific version in your composer.json file, which prevents Composer from updating them — even if newer versions are available.

🔍 How to check:

Open composer.json

Look under the require section

Look for exact versions (e.g., "drupal/core": "10.2.1")

🔧 How to fix:

Replace the hardcoded version with a flexible constraint, such as:

"drupal/core": "^10.2"

Then run:

ddev composer update drupal/core --with-all-dependencies

This applies to modules as well — if a module is locked to an older version, it must be relaxed to allow updates. You can also remove the version line entirely and re-require it with the appropriate constraint.

📌 How to Pin a Module to a Specific Version

In some cases, you may want to intentionally pin a module to a specific version — for example, if the latest release introduces a bug or breaking change.

✅ How to do it:

In your terminal, run:

ddev composer require drupal/module_name:1.10.0

Or, edit your composer.json directly:

"drupal/module_name": "1.10.0"

Then run:

ddev composer update drupal/module_name

🧠 Why you’d want to pin:

A new version introduces a bug or regression

A release changes a behavior you depend on

You want to lock your codebase during QA or a release cycle

Caution: Pinned versions will block future updates unless you change the version constraint back to a flexible range (e.g., ^1.10). Always document why a package is pinned.

🛡️ Security and Release Release Monitoring

Keeping up with Drupal security releases is crucial for minimizing risk and ensuring your site remains secure.

✅ Best practices:

Subscribe to the Drupal Security Newsletter:
https://www.drupal.org/security

Monitor security advisories:
Follow https://www.drupal.org/security for critical updates.

Use drupal/core-recommended:
This ensures safer updates by installing only tested versions of core and dependencies.

Schedule regular updates:
Run composer outdated drupal/* weekly or monthly and apply security patches promptly.

Watch for .x-dev dependencies:
Dev versions may include unreviewed changes and can introduce security risks — audit them regularly.

🔎 Troubleshooting & References

Pinned versions? Check your composer.json. You may need to unpin or use exact versions to satisfy constraints.

Dependency conflicts? Try updating multiple related modules together.

Useful references:

Drupal.org: Updating Drupal core via Composer

Drupal.org: Updating Modules and Themes

Note: Complex dependency issues ("dependency hell") may require trial and error and combing through composer why-not results. Stick with it!

