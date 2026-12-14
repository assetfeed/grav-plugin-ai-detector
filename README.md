# AI Detector for Grav

Check pages for AI writing in Grav Admin, with the [AssetFeed AI content detector](https://assetfeed.com/ai-content-detector?utm_source=grav-plugin&utm_medium=readme).

## Install

1. Download `grav-ai-detector.zip` from the [latest release](https://github.com/assetfeed/grav-plugin-ai-detector/releases/latest).
2. Unpack it into `user/plugins/`. The folder name must be `ai-detector`.
3. In Admin, open **Plugins → AI Detector**, paste your [API key](https://assetfeed.com/api-keys?utm_source=grav-plugin&utm_medium=readme) and save.

## What you get

- A bar under the page editor: AI share, Recheck, marks on or off.
- Orange marks for likely AI, amber for unsure, green for likely human.
- Editor text is sent to api.assetfeed.com with your key. The key stays on the server and the plugin stores nothing.

## Grav 2 and Admin2

- Admin2 shows a **Check for AI writing** button in the page editor. The panel checks the saved Markdown of the page, in the site's default language, so save first. The server reads it; the key never reaches the browser.
- The route is `POST /ai-detector/check` with `{"route": "/blog/post"}` and needs the `api.pages.write` permission.
- Classic Admin 1.7 keeps the bar under the editor.

## Tested

- Grav 1.7.53 with Admin 1.10.65 and Flex Objects.
- Grav 2.x with Admin2: written against the API plugin and Admin2 sources, not yet run on a live Grav 2 site. English text only.
- [Full test notes](https://github.com/assetfeed/ai-detector-plugins/tree/main/packages/grav#tested)

## Links

[Plans](https://assetfeed.com/pricing?utm_source=grav-plugin&utm_medium=readme) · [Privacy policy](https://assetfeed.com/privacy-policy?utm_source=grav-plugin&utm_medium=readme) · [Source and issues](https://github.com/assetfeed/ai-detector-plugins/tree/main/packages/grav)

MIT licence.
