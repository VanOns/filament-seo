# Changelog

All changes to this project will be documented in this file.

## v2.4.1 - 2026-12-24

### What's changed

#### 🚀 Features

- ci(github): add triage, stale, and lock workflows #82 (by @dnwjn)

#### 🐛 Bug fixes

- fix: output the right title, canonical and image for a seoable #88 (by @JesseAlaerds)
- fix(github): stop commenting on locked pull requests #86 (by @dnwjn)
- fix(github): upgrade lock-threads to v6.0.2 #85 (by @dnwjn)
- chore: bump changelog-updater-action to v1.13.3 and add v2.4.0 to the changelog #79 (by @KianAcquoy)
- fix(seo-title): include suffix length in title character count #76 (by @dnwjn)
- chore: don't fail the analyse job on advisories during the cooldown #80 (by @KianAcquoy)

## v2.4.0 - 2026-11-27

### What's changed

- chore: update CHANGELOG.md for v2.3.0 #69 (by @[github-actions[bot]](https://github.com/apps/github-actions))

#### 🚀 Features

- chore: move the translations to lang/ #72 (by @JesseAlaerds)

#### 🐛 Bug fixes

- fix: skip closure routes when resolving the seoable #75 (by @KianAcquoy)

#### 🛠 Changes

- chore(deps): bump release-drafter/release-drafter from 7.10.0 to 7.11.0 #77 (by @[dependabot[bot]](https://github.com/apps/dependabot))
- chore(deps): bump peter-evans/create-pull-request from 8.1.2 to 8.1.3 #78 (by @[dependabot[bot]](https://github.com/apps/dependabot))
- chore(deps): bump peter-evans/create-pull-request from 8.1.1 to 8.1.2 #73 (by @[dependabot[bot]](https://github.com/apps/dependabot))

## v2.3.0 - 2026-10-13

### What's changed

- chore: update CHANGELOG.md for v2.1.0 #59 (by @[github-actions[bot]](https://github.com/apps/github-actions))
- chore: update CHANGELOG.md for v2.2.1 #63 (by @[github-actions[bot]](https://github.com/apps/github-actions))

#### 🚀 Features

- [audit-fixes] escape meta tags and harden AI and sitemaps. Also plumb things #66 (by @joshuavanderpoll)

#### 🐛 Bug fixes

- fix: allow a hyphen in the name of a sitemap #67 (by @JesseAlaerds)

#### 🛠 Changes

- chore(deps): bump actions/checkout from 4 to 7 #57 (by @[dependabot[bot]](https://github.com/apps/dependabot))
- chore(deps): bump peter-evans/create-pull-request from 7 to 8 #56 (by @[dependabot[bot]](https://github.com/apps/dependabot))

## v2.2.1 - 2026-10-08

### 🐛 Bug fixes

- fix: return 404 for invalid sitemap page numbers #62 (by @KianAcquoy)

## v2.2.0 - 2026-09-29

### What's changed

#### 🚀 Features

- feat: add option to exclude noindex instances from sitemap #60 (by @KianAcquoy)

## v2.1.0 - 2026-09-23

### What's changed

#### 🚀 Features

- feat(workflows): add PR label enforcement workflow #45 (by @dnwjn)
- feat(workflows): add label sync workflow #46 (by @dnwjn)
- feat: add indexable, canonical and sitemap analysers #51 (by @KianAcquoy)
- feat: add option to exclude instance from sitemap #50 (by @KianAcquoy)
- feat: add Laravel Boost guidelines & skills #36 (by @JesseAlaerds)
- Prepare for open source #37 (by @dnwjn)

#### 🐛 Bug fixes

- fix(dependabot): use increase versioning strategy on release branches #48 (by @dnwjn)

#### 🛠 Changes

- chore(deps): bump EndBug/label-sync from 7753e99e1e64188c24d7deede343c5a63e7c0d39 to 52074158190acb45f3077f9099fea818aa43f97a #52 (by @[dependabot[bot]](https://github.com/apps/dependabot))
- chore(deps): bump actions/cache from 5 to 6 #40 (by @[dependabot[bot]](https://github.com/apps/dependabot))
- chore(deps): bump actions/checkout from 6 to 7 #38 (by @[dependabot[bot]](https://github.com/apps/dependabot))
- chore(deps): bump release-drafter/release-drafter from 6 to 7 #32 (by @[dependabot[bot]](https://github.com/apps/dependabot))
