# MageSuite_EmailRestrictor

## Overview

- Module: `MageSuite_EmailRestrictor`
- Namespace: `MageSuite\EmailRestrictor`
- Package: `creativestyle/magesuite-email-restrictor`
- GitLab repo: `magesuite/email-restrictor`
- Project: reusable MageSuite module (MGS-5399)
- Depends on:
  - `Magento_Email`: sequenced; the plugin target `Magento\Framework\Mail\TransportInterface` comes from the framework
  - the `magesuite` admin tab is not declared here; it comes from other MageSuite modules (e.g. `magesuite-email-logger`, `magesuite-extended-sitemap`)
- Admin config: MageSuite tab, section `email_restrictor` (default scope only)
- ACL: `MageSuite_EmailRestrictor::config`
- Config reader: `Helper/Configuration.php`

## Summary

Blocks outgoing Magento emails whose recipients are not on an admin-maintained allowlist of email addresses and domains, so test and staging systems (e.g. when testing integrations) cannot send order confirmations or account emails to real customers. When enabled with an empty allowlist, all emails are sent.

## Features

### 1. Recipient allowlist (MGS-5399)

- Why: send emails only to specific recipients when testing integrations
- Entry: `Plugin/Magento/Framework/Mail/TransportInterface/RestrictEmails.php`, `aroundSendMessage` on `Magento\Framework\Mail\TransportInterface`, global `etc/di.xml`, sortOrder 10
- Config: `email_restrictor/general/is_enabled`, `email_restrictor/general/whitelist` (no `config.xml`; both empty, so disabled by default)
- Logic:
  - collects To, Cc and Bcc; if any single recipient is not allowed, the whole email is dropped (`$proceed()` not called)
  - `Model/Whitelist.php`: an entry matches the full address or the part after `@`, exact and case-sensitive; no wildcards, subdomains do not match the parent domain
  - empty allowlist = everything allowed
  - the stored value is split on line breaks and any whitespace (`Helper/Configuration.php`)
- Gotchas:
  - a blocked email fails silently: no log entry, no exception, `sendMessage()` returns normally, so callers (e.g. order email sender) mark it as sent
  - sortOrder 10 wraps the `after` plugin of `magesuite-email-logger` (sortOrder 20), so blocked emails are not logged there
  - `Model/Config/Backend/Whitelist.php` validates each line as an email or as a host that resolves in DNS (`gethostbyname()`); a domain without a DNS record cannot be saved, and saving does DNS lookups. It throws a plain `\Exception`
  - the MGS-5399 acceptance criteria mention domain wildcards such as `*creativestyle.de`; the code supports plain domains only

## Tests

- `Test/Integration/Plugin/Magento/Framework/Mail/TransportInterface/RestrictEmailsTest.php` (namespace says `Test\Unit`): allowed address, blocked address, allowed domain
- `vendor/bin/phing tests:integration -Dfolder=vendor/creativestyle/magesuite-email-restrictor/Test/Integration/` (run as in `mgs-cli`)
- Not covered: Cc/Bcc recipients, the config backend model
