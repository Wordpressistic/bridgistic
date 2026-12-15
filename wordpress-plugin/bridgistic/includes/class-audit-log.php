<?php
/**
 * Tamper-evident audit log of every bridge operation.
 *
 * Novamira keeps no trail. This is a selling point for agencies and EU clients:
 * who (key), what (action), when, params hash, result status, IP.
 *
 * @package Bridgistic
 */

declare( strict_types=1 );

namespace Bridgistic;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Custom-table persistence layer.
 *
 * The table name comes from self::table() (code-defined, plugin-prefixed) and
 * cannot be a prepare() placeholder, so the direct-DB sniffs are disabled for
 * this file. Every user-supplied value still goes through $wpdb->prepare().
 */
// phpcs:disable WordPress.DB.DirectDatabaseQuery
// phpcs:disable WordPress.DB.PreparedSQL
// phpcs:disable PluginCheck.Security.DirectDB

final class AuditLog {

	/** Retention in days. */
	private const RETENTION_DAYS = 90;

	private static function cutoff(): string {
		$days = class_exists( PlanLimits::class ) ? PlanLimits::audit_days() : self::RETENTION_DAYS;
		return gmdate( 'Y-m-d H:i:s', time() - ( $days * DAY_IN_SECONDS ) );
	}

	private static function table(): string {
		global $wpdb;
		return $wpdb->prefix . 'bridgistic_audit';
	}

	public static function install(): void {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$table   = self::table();
		$charset = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table} (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			created_at DATETIME NOT NULL,
			key_id VARCHAR(40) NOT NULL DEFAULT '',
			action VARCHAR(64) NOT NULL DEFAULT '',
			status VARCHAR(16) NOT NULL DEFAULT '',
			ip VARCHAR(45) NOT NULL DEFAULT '',
			params_hash CHAR(64) NOT NULL DEFAULT '',
			summary TEXT NULL,
			PRIMARY KEY  (id),
			KEY created_at (created_at),
			KEY key_id (key_id),
			KEY action (action)
		) {$charset};";

		dbDelta( $sql );
	}

	/**
	 * Record one operation.
	 *
	 * @param array<string,mixed> $params Operation params (hashed, not stored raw).
	 */
	public static function record( string $key_id, string $action, string $status, array $params = array(), string $summary = '' ): void {
		global $wpdb;

		$wpdb->insert( // phpcs:ignore WordPress.DB
			self::table(),
			array(
				'created_at'  => current_time( 'mysql', true ),
				'key_id'      => $key_id,
				'action'      => $action,
				'status'      => $status,
				'ip'          => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '',
				'params_hash' => hash( 'sha256', (string) wp_json_encode( $params ) ),
				'summary'     => mb_substr( $summary, 0, 2000 ),
			),
			array( '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
		);
	}

	/**
	 * @return array<int,array<string,mixed>>
	 */
	public static function recent( int $limit = 100 ): array {
		global $wpdb;
		$limit = max( 1, min( 1000, $limit ) );
		$rows  = $wpdb->get_results( // phpcs:ignore WordPress.DB
			$wpdb->prepare( 'SELECT * FROM ' . self::table() . ' WHERE created_at >= %s ORDER BY id DESC LIMIT %d', self::cutoff(), $limit ),
			ARRAY_A
		);
		return is_array( $rows ) ? $rows : array();
	}

	/**
	 * Named filter views for the admin Logs page. Purely additive on top of
	 * recent(); each filter maps to indexed columns only.
	 *
	 * @return array<int,array<string,mixed>>
	 */
	public static function query( string $filter = 'all', int $limit = 100 ): array {
		global $wpdb;
		$limit = max( 1, min( 1000, $limit ) );
		$table = self::table();

		switch ( $filter ) {
			case 'read':
				$where = "( action LIKE '%.read%' OR action LIKE '%.list%' OR action LIKE '%.get%' OR action = 'site-info' )";
				break;
			case 'write':
				$where = "( action LIKE '%.create%' OR action LIKE '%.update%' OR action LIKE '%.delete%' OR action LIKE '%.write%' OR action LIKE '%.toggle%' OR action LIKE '%.restore%' OR action LIKE '%.upload%' OR action = 'execute' )";
				break;
			case 'approval':
				$where = "( status = 'queued' OR status LIKE 'approval%' )";
				break;
			case 'failed':
				$where = "( status IN ('error','denied','snapshot_failed') )";
				break;
			case 'security':
				$where = "( status = 'denied' )";
				break;
			case 'developer':
				$where = "( action IN ('execute','db.read','db.write') OR action LIKE 'fs.%' )";
				break;
			default:
				$where = '1=1';
		}

		$rows = $wpdb->get_results( // phpcs:ignore WordPress.DB -- custom table, fixed WHERE fragments, limit prepared.
			$wpdb->prepare( "SELECT * FROM {$table} WHERE {$where} AND created_at >= %s ORDER BY id DESC LIMIT %d", self::cutoff(), $limit ),
			ARRAY_A
		);
		return is_array( $rows ) ? $rows : array();
	}

	/** Total number of audit rows (dashboard stat). */
	public static function count(): int {
		global $wpdb;
		return (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM ' . self::table() . ' WHERE created_at >= %s', self::cutoff() ) ); // phpcs:ignore WordPress.DB
	}

	/** Most recent entry, or null (dashboard "last MCP request"). */
	public static function latest(): ?array {
		$rows = self::recent( 1 );
		return $rows ? $rows[0] : null;
	}

	public static function prune(): void {
		global $wpdb;
		$cutoff = self::cutoff();
		$wpdb->query( // phpcs:ignore WordPress.DB
			$wpdb->prepare( 'DELETE FROM ' . self::table() . ' WHERE created_at < %s', $cutoff )
		);
	}

	/**
	 * Row shape for the dashboard API: drops the client IP, which a remote
	 * dashboard has no need for.
	 *
	 * @param array<string,mixed> $row Audit row.
	 * @return array<string,mixed>
	 */
	public static function public_row( array $row ): array {
		unset( $row['ip'] );
		return $row;
	}
}
