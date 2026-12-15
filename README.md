<!--
  - SPDX-FileCopyrightText: 2020 Nextcloud GmbH and Nextcloud contributors
  - SPDX-License-Identifier: CC0-1.0
-->
# NUITEQ Stage integration

**This app is deprecated and no longer maintained.**
NUITEQ Stage, the whiteboard this app connects to, is no longer listed on NUITEQ's website, and you can no longer sign up for it. We cannot test the app against Stage any more, so version 1.3.1 is the last release. Version 1.3.1 can be installed only on Nextcloud 33 to 36, and there will be no newer version, so upgrading to Nextcloud 37 disables it. On these versions it may keep working while the Stage service accepts your account, but we cannot check this.

[<img src="https://raw.githubusercontent.com/nextcloud/integration_nuiteq/main/img/nuiteq.stage.logo.svg" width="200" />](https://nuiteqstage.se)

[NUITEQ Stage](https://nuiteqstage.se) creates a natural interaction between participants in a Modern Meeting by merging the experience of creating together on a whiteboard and discussing in a video call and chat.
Prepare and upload files and presentations, share them with others in the meeting. Designed for collaboration first to engage team members - NUITEQ Stage is safe, easy and efficient to use.

This app provides a simple interface in Nextcloud where you can connect to your NUITEQ account,
manage your boards and share board links to Nextcloud Talk conversations.

## Audit log

With the Auditing / Logging app (`admin_audit`) enabled, these actions are written to the audit log:

| Operation | Logged when |
| --- | --- |
| `integration_nuiteq.account.connected` | A user connects their NUITEQ Stage account (the NUITEQ login and Stage URL are logged, not the password or API key) |
| `integration_nuiteq.admin_config.updated` | An admin changes the NUITEQ Stage client key or Stage URL (setting names are logged, not their values) |
| `integration_nuiteq.user_config.updated` | A user changes their own NUITEQ Stage URL (the new URL is logged) |

## 🛠️ State of maintenance

This app is deprecated and no longer maintained. See the notice at the top.
