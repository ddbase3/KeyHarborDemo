<?php declare(strict_types=1);

namespace Base3\KeyHarborDemo\Test\SettingsTab;

use Base3\KeyHarborDemo\SettingsTab\KeyharbordemoSettingsTab;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

final class KeyharbordemoSettingsTabTest extends TestCase {

	public function testDiscoverableSettingsTabOwnsItsFeatureAndParent(): void {
		$tab = (new ReflectionClass(KeyharbordemoSettingsTab::class))->newInstanceWithoutConstructor();
		self::assertSame('keyharbordemosettingstab', KeyharbordemoSettingsTab::getName());
		self::assertSame('credentialssettingstab', $tab->getParentTabName());
		self::assertSame('keyharbordemoadmindisplay', $tab->getDisplayName());
		self::assertSame(60, $tab->getOrder());
		self::assertSame(['group' => 'development'], $tab->getDefaultAudience());
		self::assertSame(KeyharbordemoSettingsTab::getName(), $tab->getPermissions()[0]->permission);
	}
}
