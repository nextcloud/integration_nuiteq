<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Nuiteq\AuditLog;

/**
 * Operations the NUITEQ Stage integration writes to the admin audit log, in the form `app.entity.action`
 *
 * The values are matched by log consumers (filters, alert rules, SIEM imports),
 * so changing one is a breaking change for them. Case names may be renamed.
 */
enum Operation: string {
	case AccountConnected = 'integration_nuiteq.account.connected';
	case AdminConfigUpdated = 'integration_nuiteq.admin_config.updated';
	case UserConfigUpdated = 'integration_nuiteq.user_config.updated';

	/**
	 * Short description of when the operation is logged, used for the documentation
	 */
	public function description(): string {
		return match ($this) {
			self::AccountConnected => 'A user connected their NUITEQ Stage account; the NUITEQ login and the Stage URL are logged, not the password or the API key',
			self::AdminConfigUpdated => 'An admin changed the NUITEQ Stage admin settings (client key, Stage URL); the setting names are logged, not their values',
			self::UserConfigUpdated => 'A user changed their own NUITEQ Stage URL, which their requests to NUITEQ are sent to; the new URL is logged',
		};
	}
}
