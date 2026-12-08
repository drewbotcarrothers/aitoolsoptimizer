# Hostinger Reach Newsletter Setup

The site's newsletter forms post to `/subscribe.php` ([public/subscribe.php](../public/subscribe.php)), which submits subscribers server-side to the **Hostinger Reach public API** (`POST https://developers.hostinger.com/api/reach/v1/profiles/{profileUuid}/contacts`).

Your Reach API key is **never** stored in Git or inside `public_html`.

## One-Time Setup on Hostinger (2 Minutes)

1. Open **Hostinger hPanel → Files → File Manager** for `aitoolsoptimizer.com`.
2. Navigate **one folder above** `public_html`: `/home/u163076614/domains/aitoolsoptimizer.com/` (the parent folder of `public_html`, NOT inside `public_html`).
3. Create a new file named `reach-config.php` with the following contents:

```php
<?php
return [
  // Paste your Hostinger API token (from hPanel -> API -> API tokens)
  'api_token' => 'YOUR_HOSTINGER_API_TOKEN_HERE',

  // Pre-configured to your AIToolsOptimizer Reach profile UUID:
  'profile_uuid' => 'ffd6ca6d-a01b-4644-a8e5-f975eab55d5f',

  // Optional: existing Reach tag UUIDs to attach to every new subscriber
  'tag_uuids' => [],
];
```

4. Set file permissions on `reach-config.php` to `600` (owner read/write only).
5. Test by submitting your own email on `https://aitoolsoptimizer.com/` — you should see `"You're in!"` and the contact will appear under **Hostinger Reach → Audience → Contacts** with `Note: Source: homepage`.

## Notes
- Because `reach-config.php` lives outside `public_html`, Git deployments that overwrite `public_html` will never delete or overwrite your API token, and visitors can never download it over HTTP.
- If you enable **Double opt-in** in Hostinger Reach settings, new contacts automatically receive Reach's confirmation email.
- Pair new contacts with a Reach Welcome Automation to send your first welcome email automatically.
