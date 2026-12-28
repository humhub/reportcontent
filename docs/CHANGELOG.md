Changelog
=========

1.4.0 (Unreleased)
------------------
- Enh: The acceptance tests find the ⋮ button of posts and comments by its new markup (humhub/humhub#9027)
- Chg: Vue bundle rebuilt for the ES module runtime of the core 1.20, with its manifest (humhub/humhub#8878)
- Enh: Cards instead of Bootstrap 3 panels of the core 1.20 (humhub/humhub#8777)
- Enh #109: Compatibility with HumHub 1.20, notification ported to the new notification API
- Fix #109: "Report" entry of the comment menu restored (comment menu is a Vue component since HumHub 1.20)
- Enh #109: "Report" entry of the content menu is a menu entry, menu and icon names of the core 1.20
- Enh: The "Report" entry of the comment menu is loaded with the comments (`VueExtensions::COMMENT`, humhub/humhub#8833), also outside the stream

1.3.1 (October 13, 2026)
------------------------
- Fix #108: Unknown content, comment or report ID caused 500 errors; Report reason is now validated; Profanity filter words with special characters blocked posting

1.3.0 (June 5, 2026)
--------------------
- Enh #101: Update for HumHub 1.19
- Fix: Use `RichTextToShortHtmlConverter` for the report admin grid preview (the core `RichTextToShortTextConverter` now returns unencoded plain text — see humhub/humhub#8181)

1.2.2 (July 8, 2026)
--------------------
- Fix #105: Fix wall entry menu link
- Enh #106: Allow reviewing all reports

1.2.1 (Februrary 27, 2026)
--------------------------
- Fix #81: Update module resources path
- Enh #93: Improved Module Test GitHub Actions
- Enh #95: Implement module-coding-standards
- Fix #103: Labels encoding (see [migration guide](https://github.com/humhub/humhub/blob/master/MIGRATE-DEV.md#version-1181))

1.2.0 (July 26, 2025)
---------------------
- Enh #84: Migration to Bootstrap 5 for HumHub 1.18
- Enh #82: Set notification category "Administrative"
- Enh #83: Use PHP CS Fixer

1.1.0 (May 1, 2024)
----------------------
- Fix #75: Display only published contents
- Enh #71: Tests for `next` version
- Fix #72: Fix error on open old notification
- Fix #74: Fix memory usage on integrity check

1.0.3 (July 10, 2023)
---------------------
- Enh #69: Allow to manage reports by space moderators

1.0.2 (June 1, 2023)
--------------------
- Enh #61: Display badge with count of new reports
- Enh #60: Fix links in notifications
- Fix #59: Apply profanity filter on update content
- Fix #65: Profanity Filter - Only match whole words

1.0.1 (March 23, 2023)
----------------------
- Fix #53: Fatal Error on Guest Mode 

1.0.0 (March 21, 2023)
----------------------
- Enh: Major Refactoring
- Enh: Allow Reprting of Comments
- Enh: Added Profanity Filter
- Enh: Improved Testing

0.2.8 (April 14, 2022)
----------------------
- Enh #4823: Remove CHTML/CActiveForm usages

0.2.7  (October 18, 2020)
-----------------------
- Fix: Removed usage of legacy richtext
- Enh: Reworked report overview
- Enh: Updated translations

0.2.6  (July 2, 2018)
-----------------------
- Fix #31: Reporting a post creates HTTP500 status and breaks admin overview of reported content
- Chg: Updated min HumHub version to 1.3

0.2.5  (July 2, 2018)
-----------------------
- Fix: PHP 7.2 compatibility issues


0.2.4 -  (April 17, 2018)
----------------------
- Fix #21 Report notification not displayed
