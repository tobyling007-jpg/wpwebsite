<?php

namespace simply_static_pro;

use Simply_Static\Options;
use Simply_Static\Util;
use WP_Error;

/**
 * Class to handle BunnyCDN updates.
 */
class Bunny_Updater {
	/**
	 * Contains a list of files.
	 *
	 * @var array
	 */
	public static $files = [];

	/**
	 * Contains instance or null
	 *
	 * @var object|null
	 */
	private static $instance = null;

	/**
	 * Returns instance of Bunny_Updater.
	 *
	 * @return object
	 */
	public static function get_instance() {

		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Get current pull zone.
	 *
	 * @return bool|array
	 */
	public static function get_pull_zone() {
		$options = get_option( 'simply-static' );

		// Maybe use constant instead of options.
		if ( defined( 'SSP_BUNNYCDN' ) ) {
			$options = SSP_BUNNYCDN;
		}

		// Get pullzones.
		$response = wp_remote_get(
			'https://api.bunny.net/pullzone',
			array(
				'headers' => array(
					'AccessKey'    => $options['cdn_api_key'],
					'Accept'       => 'application/json',
					'Content-Type' => 'application/json; charset=utf-8',
				),
			)
		);

		if ( ! is_wp_error( $response ) ) {
			if ( 200 == wp_remote_retrieve_response_code( $response ) ) {
				$body       = wp_remote_retrieve_body( $response );
				$pull_zones = json_decode( $body );

				foreach ( $pull_zones as $pull_zone ) {
					if ( $pull_zone->Name === apply_filters( 'ssp_cdn_pull_zone', $options['cdn_pull_zone'] ) ) {
						return array(
							'name'       => $pull_zone->Name,
							'zone_id'    => $pull_zone->Id,
							'storage_id' => $pull_zone->StorageZoneId,
						);
					}
				}
			} else {
				$error_message = wp_remote_retrieve_response_message( $response );
				Util::debug_log( $error_message );

				return false;
			}
		} else {
			$error_message = $response->get_error_message();
			Util::debug_log( $error_message );

			return false;
		}
	}

	/**
	 * Get current storage zone.
	 *
	 * @return bool|array
	 */
	public static function get_storage_zone() {
		$options = get_option( 'simply-static' );

		// Maybe use constant instead of options.
		if ( defined( 'SSP_BUNNYCDN' ) ) {
			$options = SSP_BUNNYCDN;
		}

		// Get storage zones.
		$response = wp_remote_get(
			'https://api.bunny.net/storagezone',
			array(
				'headers' => array(
					'AccessKey'    => $options['cdn_api_key'],
					'Accept'       => 'application/json',
					'Content-Type' => 'application/json; charset=utf-8',
				),
			)
		);

		if ( ! is_wp_error( $response ) ) {
			if ( 200 === wp_remote_retrieve_response_code( $response ) ) {
				$body          = wp_remote_retrieve_body( $response );
				$storage_zones = json_decode( $body );

				foreach ( $storage_zones as $storage_zone ) {
					if ( $storage_zone->Name === apply_filters( 'ssp_cdn_storage_zone', $options['cdn_storage_zone'] ) ) {
						return array(
							'name'       => $storage_zone->Name,
							'storage_id' => $storage_zone->Id,
							'password'   => $storage_zone->Password
						);
					}
				}
			} else {
				$error_message = wp_remote_retrieve_response_message( $response );
				Util::debug_log( $error_message );

				return false;
			}
		} else {
			$error_message = $response->get_error_message();
			Util::debug_log( $error_message );

			return false;
		}
	}

	/**
	 * Upload multiple files to BunnyCDN using cURL multi.
	 *
	 * @param array $files Array of file paths to upload.
	 *
	 * @return array Responses for each file or WP_Error objects on failure.
	 */
	public static function upload_files( array $files ) {
		$options = get_option( 'simply-static' );

		// Maybe use constant instead of options.
		if ( defined( 'SSP_BUNNYCDN' ) ) {
			$options = SSP_BUNNYCDN;
		}

		// Get temp dir.
		$ss_options = Options::instance();
		$temp_dir   = $ss_options->get_archive_dir();

		$multi_handle = curl_multi_init();
		$handles      = [];
		$responses    = [];

		foreach ( $files as $file_key => $file_path ) {
			if ( ! file_exists( $file_path ) ) {
				$responses[ $file_key ] = new WP_Error( 'file_not_found', __( 'The specified file does not exist.', 'simply-static-pro' ) );
				continue;
			}

			// Convert filepath to relative path.
			$relative_path = str_replace( $temp_dir, '', $file_path );

			if ( ! empty( $ss_options->get( 'cdn_directory' ) ) ) {
				$relative_path = trailingslashit( $ss_options->get( 'cdn_directory' ) ) . $relative_path;
			}

			$url = 'https://' . $options['cdn_storage_host'] . '/' . $options['cdn_storage_zone'] . '/' . $relative_path;

			$headers = [
				'AccessKey: ' . $options['cdn_access_key'],
				'Content-Type: application/octet-stream',
			];

			// Create and configure cURL handle
			$ch = curl_init();
			curl_setopt_array( $ch, [
				CURLOPT_URL            => $url,
				CURLOPT_PUT            => true,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_HTTPHEADER     => $headers,
				CURLOPT_INFILE         => fopen( $file_path, 'rb' ),
				CURLOPT_INFILESIZE     => filesize( $file_path ),
				CURLOPT_TIMEOUT        => 60,
			] );

			curl_multi_add_handle( $multi_handle, $ch );
			$handles[ $file_key ] = $ch;
		}

		// Execute multi-handle
		do {
			$status = curl_multi_exec( $multi_handle, $running );
		} while ( $status === CURLM_CALL_MULTI_PERFORM || $running );

		// Collect responses
		foreach ( $handles as $file_key => $ch ) {
			$http_code     = curl_getinfo( $ch, CURLINFO_HTTP_CODE );
			$response_body = curl_multi_getcontent( $ch );

			if ( $http_code >= 200 && $http_code < 300 ) {
				$responses[ $file_key ] = [
					'code' => $http_code,
					'body' => $response_body,
				];
			} else {
				$responses[ $file_key ] = new WP_Error(
					'http_error',
					sprintf( __( 'HTTP error %d: %s', 'simply-static-pro' ), $http_code, $response_body )
				);
			}

			curl_multi_remove_handle( $multi_handle, $ch );
			curl_close( $ch );
		}

		// Close the multi-handle
		curl_multi_close( $multi_handle );

		return $responses;
	}

	/**
	 * Collect a batch of files and process them via cURL multibatch.
	 *
	 * @param string $file_path path in local filesystem.
	 *
	 * @return void
	 */
	public static function add_file( string $file_path, $batch_size ) {
		// Check if self::files contains a $batch_size entries.
		if ( count( self::$files ) === $batch_size ) {
			self::upload_files( self::$files );

			// clean the list for the next iteration.
			self::$files = [];

		} else {
			// Add file to $files.
			self::$files[] = $file_path;

		}
	}

	/**
	 * Add remaining files, even if they are fewer than the batch size.
	 *
	 * @return void
	 */
	public static function add_remaining_files() {
		// If there are files left, upload them.
		if ( ! empty( self::$files ) ) {
			self::upload_files( self::$files );

			// Clean up the list after processing.
			self::$files = [];
		}
	}

	/**
	 * Delete file from BunnyCDN storage.
	 *
	 * @param string $path given path to delete.
	 *
	 * @return bool
	 */
	public static function delete_file( string $path ): bool {
		$options      = get_option( 'simply-static' );
		$storage_zone = self::get_storage_zone();

		// Maybe use constant instead of options.
		if ( defined( 'SSP_BUNNYCDN' ) ) {
			$options = SSP_BUNNYCDN;
		}

		$response = wp_remote_request(
			'https://' . $options['cdn_storage_host'] . '/' . $storage_zone['name'] . $path,
			array(
				'method'  => 'DELETE',
				'headers' => array( 'AccessKey' => $options['cdn_access_key'] ),
			)
		);

		if ( ! is_wp_error( $response ) ) {
			if ( 200 === wp_remote_retrieve_response_code( $response ) ) {
				return true;
			} else {
				$error_message = wp_remote_retrieve_response_message( $response );
				Util::debug_log( $error_message );

				return false;
			}
		} else {
			$error_message = $response->get_error_message();
			Util::debug_log( $error_message );

			return false;
		}
	}

	/**
	 * Purge Zone Cache in BunnyCDN pull zone.
	 *
	 * @return bool
	 */
	public static function purge_cache(): bool {
		$options   = get_option( 'simply-static' );
		$pull_zone = self::get_pull_zone();

		// Maybe use constant instead of options.
		if ( defined( 'SSP_BUNNYCDN' ) ) {
			$options = SSP_BUNNYCDN;
		}

		$response = wp_remote_post(
			'https://api.bunny.net/pullzone/' . $pull_zone['zone_id'] . '/purgeCache',
			array(
				'headers' => array(
					'AccessKey' => $options['cdn_api_key'],
				),
			)
		);

		if ( ! is_wp_error( $response ) ) {
			if ( 200 === wp_remote_retrieve_response_code( $response ) ) {
				return true;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}
}
