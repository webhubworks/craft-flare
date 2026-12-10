<?php
/**
 * Flare plugin for Craft CMS 4.x & 5.x
 *
 * Integrate Flare into Craft CMS.
 *
 * @link      https://webhub.de
 * @copyright Copyright (c) 2024 webhub GmbH
 */

/**
 * Flare config.php
 *
 * This file exists only as a template for the Flare settings.
 * It does nothing on its own.
 *
 * Don't edit this file, instead copy it to 'craft/config' as 'craft-flare.php'
 * and make your changes there to override default settings.
 *
 * Once copied to 'craft/config', this file will be multi-environment aware as
 * well, so you can have different settings groups for each environment, just as
 * you do for 'general.php'
 */

return [
    '*' => [
        // With this setting enabled, we will be sending exceptions to Flare.
        //'isEnabled' => true,

        // The Flare API key for your project.
        //'flareKey' => 'XXX',

        // With this setting enabled, the IP address of the request will be anonymized before being sent to Flare.
        //'anonymizeIp' => true,

        // With this setting enabled, only SQL exceptions messages will be reported but no queries.
        //'censorQueries' => true,

        // With this setting enabled, cookies are removed from reports. Craft's session ID and
        // identity cookie would otherwise be sent to Flare in the clear.
        //'censorCookies' => true,

        // With this setting you may define which request fields should be censored before being sent
        // to Flare. Each name is also matched up to two levels deep, so 'email' covers both 'email'
        // and 'fields[email]'. Use an explicit dot path such as 'fields.matrix.block.email' for
        // anything nested deeper. 'fields' censors every custom field that Craft, Formie, and guest
        // entry forms post. This list replaces the default, so copy the whole list when extending it.
        //'censorRequestBodyFields' => [
        //    'CRAFT_CSRF_TOKEN',
        //    'password',
        //    'newPassword',
        //    'currentPassword',
        //    'account-password',
        //    'email',
        //    'firstName',
        //    'lastName',
        //    'fullName',
        //    'name',
        //    'username',
        //    'loginName',
        //    'fields',
        //],

        // HTTP status codes of exceptions that should NOT be reported to Flare. Matching happens on
        // the status code rather than the exception class, so generic HttpException(403|404|...) throws
        // from third-party code are filtered too, not just ForbiddenHttpException / NotFoundHttpException.
        // Defaults to [403, 404]. Add e.g. 400, 401, 405 or 429 to also silence those - but note this
        // hides genuine signals too (CSRF failures are 400, rate limiting is 429).
        //'ignoredHttpStatusCodes' => [403, 404],
    ],
];
