<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Zimbra\Tests\Unit\AuditLog;

use OCA\Zimbra\AuditLog\Operation;
use OCP\Log\Audit\CriticalActionPerformedEvent;
use PHPUnit\Framework\TestCase;

class OperationTest extends TestCase {
	public function testOperationIdsMatchServerFormat(): void {
		foreach ((new \ReflectionClass(Operation::class))->getConstants() as $operation) {
			$this->assertMatchesRegularExpression('/^[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*$/', $operation);
			$this->assertStringStartsWith('integration_zimbra.', $operation);
		}
	}

	public function testEventCarriesMessageParametersAndOperation(): void {
		$event = Operation::event(Operation::ACCOUNT_CONNECTED, 'Action %s for %s', ['first' => 'a', 'second' => 42]);

		$this->assertSame('Action %s for %s', $event->getLogMessage());
		$this->assertSame(['first' => 'a', 'second' => 42], $event->getParameters());
		$this->assertFalse($event->getObfuscateParameters());
		$this->assertOperation(Operation::ACCOUNT_CONNECTED, $event);
	}

	public function testNullParameterBecomesEmptyString(): void {
		$event = Operation::event(Operation::ACCOUNT_CONNECTED, 'Action %s', ['value' => null]);

		$this->assertSame(['value' => ''], $event->getParameters());
	}

	private function assertOperation(string $operation, CriticalActionPerformedEvent $event): void {
		if (method_exists($event, 'getOperation')) {
			$this->assertSame($operation, $event->getOperation());
		}
	}
}
