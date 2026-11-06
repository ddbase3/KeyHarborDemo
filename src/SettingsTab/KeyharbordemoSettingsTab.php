<?php declare(strict_types=1);

namespace KeyHarborDemo\SettingsTab;

use UiFoundation\Settings\AbstractAdministrationSettingsTab;

/** Discoverable navigation entry; display operations authorize independently. */
final class KeyharbordemoSettingsTab extends AbstractAdministrationSettingsTab {

	public function getParentTabName(): ?string {
		return 'credentialssettingstab';
	}

	public function getDisplayName(): ?string {
		return 'keyharbordemoadmindisplay';
	}

	public function getOrder(): int {
		return 60;
	}
}
