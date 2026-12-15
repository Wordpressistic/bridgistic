<?php
/**
 * Snapshots: list, manual creation, restore with warning, free-limit notice.
 *
 * @package Bridgistic
 */

declare( strict_types=1 );

namespace Bridgistic\Admin;

use Bridgistic\Snapshot;
use Bridgistic\PlanLimits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class SnapshotsPage extends Page {

	protected function view(): string {
		return 'snapshots';
	}

	protected function data(): array {
		$snaps = Snapshot::list_recent( 250 );
		return array(
			'snapshots' => $snaps,
			'count'     => Snapshot::manual_count(),
			'limit'     => PlanLimits::manual_snapshot_cap(),
		);
	}
}
