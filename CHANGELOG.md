# v0.3.0
## 2026-12-14

1. [](#new)
    * Grav 2 and Admin2: a Check for AI panel in the page editor, backed by `POST /ai-detector/check` (needs `api.pages.write`)
    * The check goes through Grav's HTTP client, so the proxy settings of the site apply and PHP needs no curl extension
2. [](#improved)
    * The User-Agent carries the plugin version
    * Requires PHP 8.0 or newer; the dependency on the classic Admin plugin is gone, so the plugin installs on Grav 2

# v0.2.1
## 2026-12-07

1. [](#new)
    * First release in the Grav repository: a Check for AI writing bar under the page editor in Admin
2. [](#bugfix)
    * Post the check to the plugins view, so it works with Flex Objects
