# SFTP deployment

The `Deploy themes and custom plugins via SFTP` workflow uploads tracked `themes/`, `plugins/mntec-modules/`, `plugins/mntec-resources/`, and `plugins/mnt-ec-programs/` files to staging on pushes
to `main` that change themes, any allowlisted custom plugin, or deployment code. It also supports manual runs
from GitHub's **Actions** tab (select `main`). PHP syntax is checked first.

## GitHub setup

1. Open this repository's **Settings → Secrets and variables → Actions**.
2. Use **New repository secret** to add the following staging server settings.
   No GitHub environment is required. If you already added environment secrets,
   recreate them as repository secrets so this workflow can access them.

   | Secret | Value |
   | --- | --- |
   | `SFTP_HOST` | Hostname only, such as `sftp.example.com` |
   | `SFTP_PORT` | Optional; defaults to `22` |
   | `SFTP_USERNAME` | Hosting account's SFTP username |
   | `SFTP_PASSWORD` | Hosting account's SFTP password |
   | `SFTP_REMOTE_PATH` | Existing absolute path to **wp-content**, as visible in SFTP, such as `/public_html/wp-content` |
   | `SFTP_KNOWN_HOSTS` | Verified OpenSSH known_hosts entry for the server (see below) |

3. Commit and push the workflow, deployment script, and desired theme and custom plugin changes
   to `main`. This starts deployment automatically. To retry after configuring
   secrets, use **Actions → Deploy themes and custom plugins via SFTP → Run workflow**.

The mapping is `themes/wp-bootstrap-starter/...` →
`SFTP_REMOTE_PATH/themes/wp-bootstrap-starter/...`. Do not set the remote path
to the theme directory itself. For jailed SFTP accounts, use the path shown by
your SFTP client, which may differ from the hosting control panel's path.

## Server host key

Ask the host for its SSH host key or verify a scanned key's fingerprint against
the fingerprint supplied by the host through its control panel or support.
For example, on your own computer:

```sh
ssh-keyscan -p 22 sftp.example.com > sftp-known-hosts
ssh-keygen -lf sftp-known-hosts
```

After verifying the fingerprint, copy the contents of `sftp-known-hosts` into
`SFTP_KNOWN_HOSTS`. Use the actual host and port; nonstandard ports use
`[hostname]:port` in known_hosts entries. The workflow rejects unknown or changed
host keys. Never commit the password to the repository.

## Deployment behavior

- Uploads all tracked theme and allowlisted custom plugin files each time and overwrites matching remote files.
- Does not delete remote files. Remove obsolete files manually when necessary.
- Does not upload third-party plugins, media uploads, WordPress core, database content, or secrets.
- Serializes deployments so uploads do not overlap.
- Uploads files in place; a deployment is not atomic and a failed run may have
  uploaded some files. Fix the reported error and rerun to finish the upload.
- Requires SFTP access only, with write access to the destination; no remote
  shell access is required. Hosting firewalls must allow the GitHub runner.

Reference: [GitHub Actions secrets](https://docs.github.com/en/actions/how-tos/write-workflows/use-secrets).

## Resource rollout

1. Back up the staging database and export CPT UI's post-type and taxonomy settings.
2. Include both custom plugin directories in the commit (they were previously ignored).
   Push only when ready for the existing automatic staging deployment.
3. Activate **MNT-EC Resources** in WordPress. Keep **MNT-EC Beaver Builder Modules** active.
   ACF Pro and Beaver Builder remain separately managed dependencies.
4. The new plugin owns `resource`, `audience`, `resource_type`, `grade_level`,
   `resource_category`, `resource_access`, and `resource_language`. Remove only the
   migrated registration definitions from CPT UI after verifying them on staging.
   Do not delete terms or posts, and leave CPT UI active for other registrations.
   The plugin registers at init priority 20 to allow a temporary CPT UI overlap.
5. Activation creates the starter Access and Language terms if missing and refreshes
   permalink rules. Existing resources are not automatically assigned new terms.
   If the host caches rewrite rules, save **Settings → Permalinks** once.
6. The supplied ACF groups are versioned in `plugins/mntec-resources/fields/resource-fields.json`
   with their original field keys. Local definitions take precedence; existing field values
   remain in the database. Edit these definitions in code for future field changes.
7. Replace desired Posts modules manually with **MNTEC → Resources** in Beaver Builder.
   Set permanent scope terms, individual visitor filter switches, and page size (default 12).
   Existing Posts modules are not automatically converted. The legacy Resources page
   template now uses the new listing too.
8. Assign Access and Language to existing resources. Both support multiple terms and
   parent/child terms. Category edit screens now include an optional Font Awesome 5
   class field; its front-end rendering is intentionally deferred.
9. Verify resource singles, every taxonomy archive, mixed Audience content, curated
   audience links, multiple modules on one page, filtering, pagination, and mobile layout.
   Test an empty resource, multiple files, and resources sharing/no shared audience.
   Clear WordPress/Beaver Builder/CDN caches after rollout.

Filtering uses shareable GET URLs and works without JavaScript. Within a taxonomy,
selected terms match ANY; configured taxonomy groups combine with AND. Visitor
filters add restrictions to the permanent editor scope, including when the scope and
visitor filters use the same taxonomy. Parent terms include descendants. Reset clears
only that module's visitor selections and page. Related resources match any assigned
audience (including descendants), exclude the current post, and show up to four newest
modified resources. Audience archives show all public, queryable associated post types.

SFTP uploads files only: plugin activation, CPT UI changes, content tagging, and Beaver
Builder page edits are WordPress administration steps. The workflow does not perform them.
For rollback, restore the former CPT UI definitions before deactivating MNT-EC Resources,
restore the previous theme/module files, refresh permalinks, and clear caches. No content
is removed by this plugin. SFTP does not delete new template files on rollback; remove the
six new `taxonomy-*.php` files manually if reverting to the previous archive templates.

## Resource integration checks

`scripts/test-resources.php` runs 32 behavioral checks against real WordPress queries,
ACF fields, and the registered Beaver Builder module. Use a disposable WordPress
installation with ACF Pro, Beaver Builder, and both custom plugins activated. Define
`MNTEC_RESOURCE_TEST` as `true` in that installation's `wp-config.php`, then run:

```sh
MNTEC_TEST_WP_ROOT=/path/to/disposable/wordpress php scripts/test-resources.php
```

The script creates and removes its own fixtures. Do not run it against production.
Development verification used a temporary WordPress installation with SQLite; staging
remains the check for WPX's database, third-party integrations, and desktop/mobile visuals.

## Programs: Community of Practice

`mnt-ec-programs` is now tracked and included in the same SFTP deployment. Version
1.1.2 supports the hierarchical `community-of-practice` taxonomy with a native WordPress
color picker on the add/edit term screens; it does not require ACF for term colors.

After deployment, open **MNT EC Programs → Community of Practice** and ensure a term
with the exact slug `cop-member` exists. Choose its label background color and assign
it directly to member program/industry listings. Only this term produces a CoP pill,
placed before the program/industry label; other communities and child-only assignments
do not produce a membership badge. Uncolored membership terms use gray, with automatic
black or white text for contrast.

The **CoP Member** checkbox replaces the community dropdown and filters both map
markers and listings to direct `cop-member` assignments. Unchecking it shows both
members and nonmembers. Program Type and Hide Industry still combine with AND, location
search remains available, and listings sort by title A–Z. The dropdown and location
input are capped at 200px. Old community dropdown query parameters are ignored.

The next WordPress admin request refreshes taxonomy rewrite rules once, including
when the plugin was already active before SFTP upload. Existing shortcodes remain
`[MNT_EC_MAPS]` and `[MNT_EC_Programs]`; no page replacement is needed.

The plugin no longer enables WordPress's global database repair mode. The new filter
also handles empty listing results without triggering the list-search JavaScript error.

With the same disposable WordPress setup described above and this plugin active:

```sh
MNTEC_TEST_WP_ROOT=/path/to/disposable/wordpress php scripts/test-programs.php
```

The 25 integration checks cover direct membership, combined map/list filtering, checkbox
state, color permissions/validation, contrast, badge visibility, and empty results. Live Google
Maps behavior and desktop/mobile visuals should be checked on staging.
