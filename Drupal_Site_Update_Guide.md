# Drupal Site Update Workflow (Composer/DDEV)

This guide outlines the standard process for checking, updating, and validating Drupal core and contributed modules using Composer and DDEV.

---

## Update Recommendations and Strategies

Keeping your Drupal site up to date is critical for maintaining security, performance, and long-term stability. Regular updates help protect against known vulnerabilities and ensure compatibility with other packages and modules.

### Security Updates

- Apply all **security updates** (core or contributed) within **24 hours** of release whenever possible.
- Subscribe to Drupal security advisories and monitor project feeds to stay informed (see below.)

### General Updates

- Perform regular updates to core and contributed modules either:
  - **Monthly** (recommended)
  - Or at minimum, **quarterly**

Delaying updates increases the risk of compatibility issues, larger patching efforts, and potential site downtime. Sticking to a regular update schedule helps reduce technical debt and keeps deployments predictable.

---

## Step 1: Check for Available Updates

```bash
ddev composer outdated drupal/*
```

- Lists all outdated Drupal packages (core + contrib).
- Indicates whether updates are **major** or **minor**.
- Note: After updating core, you may still see outdated messages for core packages if a **major version update** is available (e.g., Drupal 10 → 11). These can generally be ignored if you're staying on the current major version.

Note: You can also check for updates using the Drupal Update Status module by checking for "available updates" in the Drupal UI.

## Step 2: Update Minor Versions

```bash
ddev composer update drupal/* --with-all-dependencies
```

- Updates all minor versions of core and contrib modules.
- Re-run `composer outdated` to confirm a reduced list.
- This **usually updates core**, but not always **core-adjacent packages**.
- To avoid updating core, install modules individually:

```bash
ddev composer require drupal/module_name:^x.y
```

## Step 3: Update Major Versions

> Review the module's project page and issue queue before proceeding. Major version updates may have breaking changes or special steps.

**Example: Upgrading Gin theme from 3.x to 4.x**

```bash
ddev composer require drupal/gin:^4.0
```

### Dependency Conflicts?

If the above fails due to dependency issues (e.g., `gin_toolbar`), try:

```bash
ddev composer require drupal/gin:^4.0 drupal/gin_toolbar:^2.0
```

> Tip: Use **only the first two version numbers** unless you hit version constraints.

In some cases, you may need to get more specific, e.g.:

```bash
ddev composer require drupal/gin:^4.0.2 drupal/gin_toolbar:^2.0.0
```

Repeat this for all remaining major updates until:

```bash
ddev composer outdated drupal/*
```

...only lists core.

## Step 4: Update Drupal Core Only

Useful for security updates without touching contrib modules:

```bash
ddev composer update "drupal/core-*" --with-all-dependencies
```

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

## Step 7: Export Configuration

```bash
ddev drush cex
```

- Captures updated config from updated modules or core.
- Add and commit config changes to Git.

```bash
ddev drush cr
```

## Step 8: Verify and Test

- Visit `/admin/reports/status` to confirm:
  - Drupal core version is correct
  - No outstanding update warnings
- Perform QA and test your site thoroughly

## Step 9: Deploy to Production

Once you've completed all updates and thoroughly tested your site locally, the final step is to deploy your changes to your production environment using your team's normal development workflow.

**Recommended approach:**

- Push changes to your Git repository
- Merge to your main branch
- Use your existing deployment process (e.g., GitHub Actions, Acquia Pipelines, Pantheon Deploy, etc.) to move updates to staging and eventually to production
- Be sure to run any necessary config imports and database updates on all environments
- Do a final round of QA on production

> Tip: Always test updates on a staging environment before deploying to production to ensure compatibility and avoid service interruptions.
