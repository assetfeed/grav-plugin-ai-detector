# AI Detector for Grav

Check pages for AI writing in Grav Admin, with the [AssetFeed AI content detector](https://assetfeed.com/ai-content-detector?utm_source=grav-plugin&utm_medium=readme).

## Install

1. Download `grav-ai-detector.zip` from the [latest release](https://github.com/assetfeed/grav-plugin-ai-detector/releases/latest).
2. Unpack it into `user/plugins/`. The folder name must be `ai-detector`.
3. In Admin, open **Plugins → AI Detector**, paste your [API key](https://assetfeed.com/api-keys?utm_source=grav-plugin&utm_medium=readme) and save.

## What you get

- A bar under the page editor: AI share, Recheck, marks on or off.
- Orange marks for likely AI, amber for unsure, green for likely human. Hover one for its score.
- The page file and the editor are never changed.
- The API key stays on your server.

## Tested

- Grav 1.7.53 with Admin 1.10.65 and Flex Objects, PHP 8.4, Chrome, live API.
- Grav 2.x is not supported. English text only.
- [Full test notes](https://github.com/assetfeed/ai-detector-plugins/tree/main/packages/grav#tested)

## Links

[Plans](https://assetfeed.com/pricing?utm_source=grav-plugin&utm_medium=readme) · [Privacy policy](https://assetfeed.com/privacy-policy?utm_source=grav-plugin&utm_medium=readme) · [Source and issues](https://github.com/assetfeed/ai-detector-plugins/tree/main/packages/grav)

MIT licence.
