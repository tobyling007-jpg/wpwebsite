<?php

namespace simply_static_pro;

use Simply_Static\Options;
use Simply_Static\Util;
use WP_Error;

/**
 * Class to handle Simply Static Studio updates.
 */
class Simply_Static_Studio_Updater {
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
	 * Returns instance of Simply_Static_Studio_Updater.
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
	 * Upload multiple files to BunnyCDN using cURL multi.
	 *
	 * @param array $files Array of file paths to upload.
	 *
	 * @return array Responses for each file or WP_Error objects on failure.
	 */
	public static function upload_files( array $files ) {
		// Get temp dir.
		$options  = Options::instance();
		$temp_dir = $options->get_archive_dir();

		$multi_handle = curl_multi_init();
		$handles      = [];
		$responses    = [];

		foreach ( $files as $file_key => $file_path ) {
			if ( ! file_exists( $file_path ) ) {
				$responses[ $file_key ] = new WP_Error( 'file_not_found', __( 'The specified file does not exist.', 'your-text-domain' ) );
				continue;
			}

			// Convert filepath to relative path.
			$relative_path = str_replace( $temp_dir, '', $file_path );
			$url           = 'https://' . SSS_STORAGE_HOST . '/' . SSS_STORAGE_ZONE . '/' . $relative_path;

			$headers = [
				'AccessKey: ' . SSS_ACCESS_KEY,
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
					sprintf( __( 'HTTP error %d: %s', 'your-text-domain' ), $http_code, $response_body )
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
		if ( count( self::$files ) == $batch_size ) {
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
	 * Delete file from Simply Static Studio.
	 *
	 * @param string $path given path to delete.
	 *
	 * @return bool
	 */
	public static function delete_file( string $path ): bool {
		// Exit if constant is not defined.
		if ( ! defined( 'SSS_STORAGE_HOST' ) || ! defined( 'SSS_STORAGE_ZONE' ) || ! defined( 'SSS_ACCESS_KEY' ) ) {
			Util::debug_log( 'Required constants missing for deployment - please contact support.' );

			return false;
		}

		$response = wp_remote_request(
			'https://' . SSS_STORAGE_HOST . '/' . SSS_STORAGE_ZONE . $path,
			array(
				'method'  => 'DELETE',
				'headers' => array( 'AccessKey' => SSS_ACCESS_KEY ),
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
	 * Purge cache on Simply Static Studio.
	 *
	 */
	public static function purge_cache() {
		// Exit if constant is not defined.
		if ( defined( 'SSS_PULL_ZONE' ) ) {
			$response = wp_remote_request(
				'https://api.static.studio/functions/v1/clear-cache',
				array(
					'method' => 'POST',
					'body'   => json_encode( array( 'pull_zone' => SSS_PULL_ZONE ) ),
				)
			);

			if ( ! is_wp_error( $response ) ) {
				if ( 200 === wp_remote_retrieve_response_code( $response ) ) {
					Util::debug_log( 'Failed to the clear the cache.' );
				} else {
					$error_message = wp_remote_retrieve_response_message( $response );
					Util::debug_log( $error_message );
				}
			} else {
				$error_message = $response->get_error_message();
				Util::debug_log( $error_message );
			}
		} else {
			Util::debug_log( 'Required constants missing for clearing cache - please contact support.' );
		}
	}
}
