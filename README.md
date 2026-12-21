# Craft Flare plugin for Craft CMS 5.x

Flare error tracker integration for Craft CMS

![Flare overview](https://raw.githubusercontent.com/webhubworks/craft-flare/refs/heads/main/craft-flare-overview.png)

## Requirements

This plugin requires Craft CMS 5.0.0 or later, and PHP 8.2 or later.

For Craft CMS 4, use the 1.x version of this plugin, which supports Craft CMS 4.5.0 or later and PHP 8.0.2 or later.

You'll also have to provide a Flare API key.

🙏 You can create a Flare account using our affiliate link: [Flare](https://flareapp.io/?via=webhub) This helps a lot supporting the maintenance of this plugin.

## Installation

To install the plugin, follow these instructions.

1. Open your terminal and go to your Craft project:

        cd /path/to/project

2. Then tell Composer to load the plugin and install it:

        composer require "webhubworks/craft-flare" -w && php craft plugin/install craft-flare
   
        # or with DDEV
        ddev composer require "webhubworks/craft-flare" -w && ddev craft plugin/install craft-flare

## Configuration

Create a new PHP project in Flare or go to the settings page of your existing Flare project and copy your project specific Flare API key. Paste this key into the Craft Flare settings.

#### Bootstrapping (optional)
To load Flare as early as possible during the application boot up add the following line as the first entry of `bootstrap` into your `config/app.php` file:

```php
# config/app.php

'bootstrap' => [
    '\webhubworks\flare\Bootstrap', // <-- Add this line as the first entry
    // other bootstrap entries
],
```

#### Censoring request data
Before a report is sent, the plugin replaces the values of the request body fields listed in `censorRequestBodyFields` with `<CENSORED>`. By default, this covers passwords, the CSRF token, the login name, common name and email fields, and `fields`, which holds every custom field that Craft's entry forms, guest entries, and Formie post.

Each name also matches up to two levels deep, so `email` covers both `email` and `fields[email]`. For anything nested deeper, use a dot path such as `fields.matrix.block.email`, where `*` matches any key.

The list you set in `config/craft-flare.php`, or on the settings page, **replaces** the default list rather than extending it. To add a site specific field, such as `SAMLResponse` for SAML logins, copy the whole default list and append to it:

```php
# config/craft-flare.php

return [
    'censorRequestBodyFields' => [
        'CRAFT_CSRF_TOKEN',
        'password',
        'newPassword',
        'currentPassword',
        'account-password',
        'email',
        'firstName',
        'lastName',
        'fullName',
        'name',
        'username',
        'loginName',
        'fields',
        'SAMLResponse', // <-- site specific
    ],
];
```

`CRAFT_CSRF_TOKEN`, `password`, `newPassword`, `currentPassword`, `account-password`, and `loginName` stay censored even when your list leaves them out.

#### Filtering reports
`ignoredHttpStatusCodes` drops whole status codes. To drop something more specific, such as one exception message, or a 400 only when a bot sent it, listen to `FlareService::EVENT_BEFORE_REPORT` and set `isValid` to `false`. The event fires for every report: handled and unhandled exceptions, queue failures, fatal errors, and manual reports through `CraftFlare::getFlareInstance()`.

```php
use Craft;
use webhubworks\flare\events\ReportEvent;
use webhubworks\flare\services\FlareService;
use yii\base\Event;
use yii\web\BadRequestHttpException;

Event::on(
    FlareService::class,
    FlareService::EVENT_BEFORE_REPORT,
    function(ReportEvent $event) {
        // Bots requesting source maps of control panel resources
        if ($event->exception instanceof BadRequestHttpException
            && str_starts_with($event->exception->getMessage(), 'Invalid resource: ')) {
            $event->isValid = false;
        }
    }
);
```

`$event->exception` is the reported exception or error, or `null` for a message report. `$event->report` is the report as it will be sent. Register the listener in a module's `init()`. Reports for status codes in `ignoredHttpStatusCodes` never reach the event.

`FlareService::EVENT_AFTER_REPORT` fires with the same payload once a report has been accepted, for example to log `$event->report->trackingUuid`. The client sends reports when the request ends, so the event does not mean Flare has received the report yet.

If a listener throws, the plugin logs a warning and sends the report anyway, so a broken filter never hides errors.

## Usage
In general, you do not need to do anything. This plugin will report exceptions to Flare automatically.
In case you want to report manually or e.g. add context/glow, you can use `CraftFlare::getFlareInstance()`.
Example:

```php
CraftFlare::getFlareInstance()
   ->context('Order', [
         'price' => $order->price,
         'currency' => $order->currency,
    ])
   ->report(new \Exception('Test exception'));
```

## Testing Flare
In order to quickly test whether everything is set up correctly and if errors are reported to Flare, you can use the buttons in the "Testing Error-Tracking" section on the plugins settings page.
