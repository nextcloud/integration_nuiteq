<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Nuiteq\Tests\AuditLog;

use OCA\Nuiteq\AuditLog\AuditLogger;
use OCA\Nuiteq\AuditLog\Operation;
use OCP\EventDispatcher\IEventDispatcher;
use OCP\Log\Audit\CriticalActionPerformedEvent;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class AuditLoggerTest extends TestCase {
	private IEventDispatcher&MockObject $eventDispatcher;
	private AuditLogger $auditLogger;

	protected function setUp(): void {
		parent::setUp();
		$this->eventDispatcher = $this->createMock(IEventDispatcher::class);
		$this->auditLogger = new AuditLogger($this->eventDispatcher);
	}

	public function testLog(): void {
		$this->eventDispatcher->expects($this->once())
			->method('dispatchTyped')
			->with($this->callback(function (CriticalActionPerformedEvent $event): bool {
				$this->assertSame('NUITEQ Stage admin settings changed: %s', $event->getLogMessage());
				$this->assertSame(['changedKeys' => 'base_url'], $event->getParameters());
				$this->assertFalse($event->getObfuscateParameters());
				$this->assertTrue(self::hasOperation($event, 'integration_nuiteq.admin_config.updated'));
				return true;
			}));

		$this->auditLogger->log(Operation::AdminConfigUpdated, 'NUITEQ Stage admin settings changed: %s', ['changedKeys' => 'base_url']);
	}

	/**
	 * Servers before the operation was added to CriticalActionPerformedEvent do not keep it
	 */
	private static function hasOperation(CriticalActionPerformedEvent $event, string $operation): bool {
		return !method_exists($event, 'getOperation') || $event->getOperation() === $operation;
	}
}
