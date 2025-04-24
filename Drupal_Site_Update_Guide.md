# Drupal Updates (with Composer/DDEV)

This guide outlines the standard process for checking, updating, and validating Drupal core and contributed modules using Composer and DDEV.

It includes detailed instructions on:

* Check for available updates

* Update minor versions, then major versions (including core-only & individual module updates)
*Run database updates and export configuration
* Verify and test your site post-update
*Deploy changes through your normal workflow
* Apply and manage patches with composer-patches
* Test GitLab MRs as .diff, and handle patches that no longer apply
* Understand version constraints & pin modules when needed
* Use dev releases temporarily for unmerged fixes
* Monitor Drupal security releases
* Troubleshooting tips & further references


---

## Update Recommendations and Strategies

Keeping your Drupal site up to date is critical for maintaining security, performance, and long-term stability.

### Security Updates

- Apply **security updates** (core or contributed) within **24 hours** of release whenever possible.
- Subscribe to Drupal security advisories and monitor project feeds to stay informed (see below.)

### General Updates

- Perform regular updates to core and contributed modules either:
  - **Monthly** (recommended)
  - Or at minimum, **quarterly**

Delaying updates increases the risk of compatibility issues and larger patching efforts. Sticking to a regular update schedule helps reduce technical debt and keeps deployments predictable.

---
## Basic update steps

### Step 1: Check for Available Updates

```bash
ddev composer outdated drupal/*
```
- Lists all outdated Drupal packages (core + contrib).
- Indicates whether updates are **major** or **minor**.

Note: You can also check for updates using the Drupal Update Status module by checking for "available updates" in the Drupal UI.

### Step 2: Update Minor Versions

```bash
ddev composer update drupal/* --with-all-dependencies
```

- Updates all minor versions of core and contrib modules.
- To update core without updating modules:

```bash
ddev composer update drupal/core-* --with-all-dependencies
```
This is useful for core security releases that you need to apply quickly without worrying about modules.

- To avoid updating core, you can update modules individually:

```bash
ddev composer update drupal/module_name:^x.y
```
This is useful when you want to update a specific module without affecting core or other modules.

### Step 3: Update Major Versions

> Review the module's project page and issue queue before proceeding. Major version updates may have breaking changes or special steps.

**Example: Upgrading Gin from 3.x to 4.x**

```bash
ddev composer require drupal/gin:^4.0
```

#### Dependency Conflicts?

If the above fails due to dependency issues (e.g., `gin_toolbar`), try:

```bash
ddev composer require drupal/gin:^4.0 drupal/gin_toolbar:^2.0
```

> Tip: Use **only the first two version numbers** unless you hit version constraints.

Repeat this for all remaining major updates until:

```bash
ddev composer outdated drupal/*
```
shows that all of your desired updates are complete.

---

## Step 4: Update Drupal Core Only

---

## Step 5: Update Individual Modules Only

To update a specific module without updating others or Drupal core:

```bash
ddev composer require drupal/module_name:^x.y.z
```

- Replace `module_name` with the machine name of the module.
- Replace `x.y.z` with the desired version (you can use `^x.y` to allow for patch-level updates).
- You can chain multiple modules together if they have interdependencies:

```bash
ddev composer require drupal/token:^1.11 drupal/pathauto:^1.10
```

> Tip: Always re-run `composer outdated drupal/*` after module updates to confirm success.

---

## Step 6: Run Database Updates

```bash
ddev drush updb
```

- Applies any pending database schema changes.

---

## Step 7: Export Configuration

```bash
ddev drush cex
```

- Captures updated config from updated modules or core.
- Add and commit config changes to Git.

```bash
ddev drush cr
```

---

## Step 8: Verify and Test

- Visit `/admin/reports/status` to confirm:
  - Drupal core version is correct
  - No outstanding update warnings
- Perform QA and test your site thoroughly

---

## Step 9: Deploy to Production

Once you've completed all updates and thoroughly tested your site locally, the final step is to deploy your changes to your production environment using your team's normal development workflow.

**Recommended approach:**

- Push changes to your Git repository and submit a pull request
- Merge to your main branch
- Use your existing deployment process (e.g., GitHub Actions, Acquia Pipelines, Pantheon Deploy, etc.) to move updates to staging and eventually to production
- Be sure to run any necessary config imports and database updates on all environments
- Do a final round of QA on production

> Tip: Always test updates on a staging environment before deploying to production to ensure compatibility and avoid service interruptions.

---

## Working with Patches

Drupal projects often rely on applying patches to contributed modules or even core, especially when an official release does not yet include a needed bug fix or feature. The standard way to apply patches in modern Drupal workflows is by using the [cweagans/composer-patches](https://www.drupal.org/project/composer_patches) Composer plugin, which is included by default in most Drupal installations.

### How to Apply a Patch

1. Go to the issue on drupal.org.
2. Copy the URL to the `.patch` file provided in the issue queue.
3. Add the patch to the `"extra > patches"` section of your `composer.json` file.

### Example

```json
"extra": {
  "patches": {
    "drupal/core": {
      "Media library fix": "https://www.drupal.org/files/issues/2023-02-28/3345064.patch"
    },
    "drupal/focal_point": {
      "Require jquery_ui_draggable": "https://www.drupal.org/files/issues/2023-04-03/3351521-2.patch"
    }
  }
}
```

Apply patches by running:

```bash
ddev composer install
```

---

## Drupal.org patches vs GitLab patches

You can find downloadable patch files both in the issue queues on [drupal.org](https://www.drupal.org/project/issues) and on [git.drupalcode.org](https://git.drupalcode.org/), which is Drupal's GitLab instance.

If you are reviewing or testing a **GitLab Merge Request (MR)**, you can append `.diff` to the end of the merge request URL to get a raw patch file that works just like a `.patch` file from drupal.org. This allows you to test it using the same `composer.json` patching method.

### Example:

To test a patch from a GitLab MR:

```
https://git.drupalcode.org/project/modulename/-/merge_requests/123.diff
```

You can add this directly in your `composer.json`:

```json
"patches": {
  "drupal/modulename": {
    "Fix issue in GitLab MR": "https://git.drupalcode.org/project/modulename/-/merge_requests/123.diff"
  }
}
```

### Important: Avoid auto-updating from live MRs

If the patch works and you plan to use it in production, always download the `.patch` or `.diff` file locally and commit it to your repo in a `/patches` directory. Then update your patch reference in `composer.json` to use the local path instead of a live link.

---

## When a Patch No Longer Applies

Sometimes during a `composer install` or `composer update`, you may receive an error indicating that a patch no longer applies. This usually means the upstream module or core package has changed in a way that breaks compatibility with the patch.

### What to do:

1. **Review the issue queue** for the patch you're using.
2. **If the issue is fixed**, remove the patch and update the module.
3. **If there’s a new patch**, update the URL in `composer.json`.
4. **If merged into dev branch only**, consider using the `dev` version of the module temporarily.

---

## Other Tips and Tricks

### Understanding Version Constraints (`^x.y` vs. `^x.y.z`)

When using Composer, version constraints determine what updates you're allowing:

- `^x.y.z`: Allows updates to the same major version, including patch updates only (e.g., `^1.10.1` allows `1.10.2`, `1.11.0`, but not `2.0.0`)

- `^x.y`: Allows both minor and patch updates within the same major version (e.g., `^1.10` allows `1.11`, `1.12`, etc., but not `2.0`)

📌 For contrib modules:

- Use `^x.y` (e.g., `^1.10`) to allow patch and minor updates without jumping to a new major version.

- Use full `^x.y.z` only when needed to satisfy specific constraints.

📌 For core:

- When updating Drupal core with Composer, `^10.2` allows Composer to upgrade from `10.2.1` to `10.3`, but not to `11.x`.

- If you pin too tightly (e.g., `10.2.1` without `^`), you may block valid updates inadvertently.

Tip: You can inspect your `composer.json` to see how versions are currently constrained and adjust accordingly.

### Why Don’t My Modules (or Core) Update Correctly?

Sometimes modules or core are pinned to a specific version in your composer.json file, which prevents Composer from updating them — even if newer versions are available.

🔍 How to check:

- Open `composer.json`
- Look under the `require` section
- Look for exact versions (e.g., `"drupal/core": "10.2.1"`)

🔧 How to fix:

1. Replace the hardcoded version with a flexible constraint, such as:

   ```json
   "drupal/core": "^10.2"
   ```

2. Then run:

   ```bash
   ddev composer update drupal/core --with-all-dependencies
   ```

This applies to modules as well — if a module is locked to an older version, it must be relaxed to allow updates. You can also remove the version line entirely and re-require it with the appropriate constraint.

### How to Pin a Module to a Specific Version

In some cases, you may want to intentionally pin a module to a specific version — for example, if the latest release introduces a bug or breaking change.

✅ How to do it:

- In your terminal, run:

  ```bash
  ddev composer require drupal/module_name:1.10.0
  ```

- Or edit your `composer.json` directly:

  ```json
  "drupal/module_name": "1.10.0"
  ```

- Then run:

  ```bash
  ddev composer update drupal/module_name
  ```

🧠 Why you’d want to pin:

- A new version introduces a bug or regression
- A release changes a behavior you depend on
- You want to lock your codebase during QA or a release cycle

Caution: Pinned versions will block future updates unless you change the version constraint back to a flexible range (e.g., `^1.10`). Always document why a package is pinned.

**How to require a dev version:**

```bash
ddev composer require drupal/modulename:dev-1.x
```

**When to switch back to a stable release:**

Once the fix has been included in a stable release, remove the dev constraint and require the stable version again.

**Why modules (or core) don’t update correctly:**

They might be pinned in your `composer.json`. Look for version constraints and loosen them or use `composer require` with the intended version.

### When and Why to Use a Dev Release

In some cases, the fix for a bug or a new feature you need may only be available in the development version (dev) of a contributed module.

✅ Common reasons to use a dev release:

- The issue you're affected by has been fixed, but the fix hasn't been included in a stable release yet.
- You're testing a new feature that’s only available in the dev branch.
- A patch you rely on no longer applies to the latest stable release, but has been merged into the dev version.

📌 How to require a dev version:

```bash
ddev composer require drupal/module_name:dev-1.x
```

- Replace `1.x` with the correct branch name for the module.

🔄 When to switch back to a stable release:

1. Remove the dev version constraint from `composer.json`.
2. Require the stable version instead:

   ```bash
   ddev composer require drupal/module_name:^1.10
   ```
3. Test to ensure nothing breaks after the switch.

Tip: Using a dev release is common and acceptable in Drupal development, but it’s important to keep track of why it was added and periodically check if a stable version is available.


## Security Release Monitoring

Keeping up with Drupal security releases is crucial for minimizing risk and ensuring your site remains secure.

### Best practices:

- **Subscribe to the Drupal Security Newsletter:** [https://www.drupal.org/security](https://www.drupal.org/security)
- **Monitor security advisories** for critical updates.
- **Use `drupal/core-recommended`** to lock core to safe versions.
- **Schedule regular updates** and audits of your `composer.lock` file.
- **Audit dev releases** regularly to avoid unexpected changes.

---

## Troubleshooting & References

- [Updating Drupal core via Composer](https://www.drupal.org/docs/updating-drupal/updating-drupal-core-via-composer)
- [Composer documentation](https://getcomposer.org/doc/)
- [Drupal Composer Best Practices](https://www.drupal.org/docs/develop/using-composer/using-composer-to-install-drupal-and-manage-dependencies)
