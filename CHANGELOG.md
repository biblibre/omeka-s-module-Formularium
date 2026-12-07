# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.6.0] - 2026-12-07

- Add a form component for ALTCHA, an alternative to Google ReCaptcha

## [0.5.3] - 2026-09-02

- Fix issues caused by a bad usage of formRow helper that would affect all
  subsequent calls of formRow (making them use the formularium partial instead
  of the default one)

## [0.5.2] - 2026-06-16

- Fix page block layout form when no formularium forms exist

## [0.5.1] - 2026-06-09

- Update translations
- Update documentation images and translations

## [0.5.0] - 2026-06-09

- Add form setting to hide the form behind a button click in resource page
  block
- Add form setting to change the submit button label

## [0.4.0] - 2026-06-08

- Add CreateUserAction alowwing to create users from form
- Add ActionResult and improve browse and details for form submissions.
- Update Documentation and screenshots.

## [0.3.1] - 2026-05-11

- Add form parameter "resource page block title"
- Change resource page block heading from h4 to h2

## [0.3.0] - 2026-05-11

- Add resource page blocks

## [0.2.2] - 2026-04-15

- Fix mail encoding

## [0.2.1] - 2026-03-13

- Do not use Uint8Array.prototype.toHex, which is only supported by recent browsers
- Update translations
- Update documentation screenshots

## [0.2.0] - 2026-03-12

- Make component label optional
- Fix a CKEditor-related bug when using multiple HTML components
- Clarify what 'name' is for a component
- Show help text by default and add per-component option to hide it
- Make the select's "empty option" configurable
- Fix client side admin form validation and validate component names
- Use 'email' type for UserEmail form component
- Add form component type Email
- Add "(required)" text next to required fields for accessibility
- Show form errors without using the messenger
- In submission search form, show only users that can return results
- Add ability to search by submitter email

## [0.1.1] - 2026-02-17

- Add french translation
- Add documentation

## [0.1.0] - 2026-02-11

Initial release

[0.6.0]: https://github.com/biblibre/omeka-s-module-Formularium/releases/tag/v0.6.0
[0.5.3]: https://github.com/biblibre/omeka-s-module-Formularium/releases/tag/v0.5.3
[0.5.2]: https://github.com/biblibre/omeka-s-module-Formularium/releases/tag/v0.5.2
[0.5.1]: https://github.com/biblibre/omeka-s-module-Formularium/releases/tag/v0.5.1
[0.5.0]: https://github.com/biblibre/omeka-s-module-Formularium/releases/tag/v0.5.0
[0.4.0]: https://github.com/biblibre/omeka-s-module-Formularium/releases/tag/v0.4.0
[0.3.1]: https://github.com/biblibre/omeka-s-module-Formularium/releases/tag/v0.3.1
[0.3.0]: https://github.com/biblibre/omeka-s-module-Formularium/releases/tag/v0.3.0
[0.2.2]: https://github.com/biblibre/omeka-s-module-Formularium/releases/tag/v0.2.2
[0.2.1]: https://github.com/biblibre/omeka-s-module-Formularium/releases/tag/v0.2.1
[0.2.0]: https://github.com/biblibre/omeka-s-module-Formularium/releases/tag/v0.2.0
[0.1.1]: https://github.com/biblibre/omeka-s-module-Formularium/releases/tag/v0.1.1
[0.1.0]: https://github.com/biblibre/omeka-s-module-Formularium/releases/tag/v0.1.0
