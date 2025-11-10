<?php

namespace simply_static_pro;

use Mpdf\Barcode\AbstractBarcode;

class Static_File_Scanner {

	/**
	 * Current Page
	 *
	 * @var int
	 */
	public $page = 0;

	/**
	 * Per page.
	 *
	 * @var int
	 */
	public $per_page = 100;

	/**
	 * Total to scan.
	 *
	 * @var int
	 */
	public $total = null;

	/**
	 * Flag if we need more scans.
	 *
	 * @var bool
	 */
	public $has_more = false;

	/**
	 * Path to the dir where we start the scan.
	 *
	 * @var null Default is ABSPATH constant.
	 */
	public $scan_dir = null;

	/**
	 * Get Static Files Extensions we're looking for.
	 *
	 * @return mixed|null
	 */
	public function get_static_file_extensions() {

		$allowed_extensions = [
			"js",
			"css",
			"svg",
			"png",
			"jpg",
			"jpeg",
			"gif",
			"webp",
			"avif",
		];

		return apply_filters( 'simply_static_scan_themes_plugins_dir_file_extensions', $allowed_extensions );
	}

	/**
	 * Get the directory to start the scan.
	 *
	 * @return mixed|null
	 */
	public function get_directory_for_scan() {
		if ( null === $this->scan_dir ) {
			$this->scan_dir = ABSPATH;
		}
		return apply_filters( 'simply_static_scan_themes_plugins_dir_directory', $this->scan_dir );
	}

	/**
	 * Get plugins to scan.
	 *
	 * @return mixed|null
	 */
	public function get_plugins_to_scan() {

		$plugins = array_map(function ($item) {
			$path = WP_PLUGIN_DIR . DIRECTORY_SEPARATOR . $item;

			return dirname($path);
		}, get_option("active_plugins"));

		return apply_filters( 'simply_static_scan_themes_plugins_dir_plugins', $plugins );
	}

	public function disallowed_directories_to_scan() {
		return apply_filters( 'simply_static_scan_themes_plugins_dir_disallowed_directories', [
			'wp-admin',
			'node_modules'
		] );
	}

	/**
	 * Allowed directories to scan.
	 *
	 * @return mixed|null
	 */
	public function allowed_directories_to_scan() {

		$allowed_paths = [
			ABSPATH . WPINC,
			get_stylesheet_directory(),
			get_template_directory(),
		];

		$plugin_dirs   = $this->get_plugins_to_scan();
		$allowed_paths = array_unique( array_merge( $allowed_paths, $plugin_dirs ) );

		return apply_filters( 'simply_static_scan_themes_plugins_dir_allowed_directories', $allowed_paths );
	}

	/**
	 * Get the directory iterator.
	 *
	 * @return \RecursiveDirectoryIterator
	 */
	public function get_directory_iterator() {
		return new \RecursiveDirectoryIterator(
			$this->get_directory_for_scan(),
			\RecursiveDirectoryIterator::SKIP_DOTS
		);
	}

	/**
	 * Filter for the Filter Iterator.
	 *
	 * @param $current
	 * @param $key
	 * @param $iterator
	 *
	 * @return bool
	 */
	public function filter( $current, $key, $iterator ) {
		// Skip hidden files and directories.
		if ($current->getFilename()[0] === ".") {
			return false;
		}

		if ($current->isDir()) {
			$disallowed = $this->disallowed_directories_to_scan();

			if ( in_array($current->getFilename(), $disallowed, true ) ) {
				return false;
			}

			$allowed_dirs = $this->allowed_directories_to_scan();
			if ( $allowed_dirs ) {
				foreach ( $allowed_dirs as $allowed_path ) {
					if ( strpos( $current->getPathName(), $allowed_path ) === 0 ) {
						return true;
					}
				}
			}

			return false;
		}

		$ext = $current->getExtension() ?? "";

		// Only consume files of interest.
		return in_array( $ext, $this->get_static_file_extensions(), true );
	}

	/**
	 * Get the filter iterator.
	 *
	 * @return \RecursiveCallbackFilterIterator
	 */
	public function get_filter_iterator() {
		return new \RecursiveCallbackFilterIterator(
			$this->get_directory_iterator(),
			[ $this, 'filter' ]
		);
	}

	/**
	 * Get Iterator.
	 *
	 * @return \RecursiveIteratorIterator
	 */
	public function get_iterator() {
		return new \RecursiveIteratorIterator( $this->get_filter_iterator() );
	}

	protected function get_range_count() {
		// On 0, it's 0, from start.
		$min = $this->page * $this->per_page;

		// From 0 to 24 (if batch is 25).
		$max = ( $this->page + 1 ) * $this->per_page - 1;

		return [ $min, $max ];
	}

	/**
	 * Return if the file should be skipped.
	 *
	 * @param integer $order File order.
	 * @param string  $file_path File path.
	 *
	 * @return mixed|null
	 */
	protected function skip_file( $order, $file_path ) {
		$range = $this->get_range_count();

		return apply_filters( 'simply_static_scan_skip_file', $order < $range[0] || $order > $range[1], $file_path );
	}

	/**
	 * Get total file paths.
	 *
	 * @return int
	 */
	public function get_total_file_paths() {
		$iterator = $this->get_iterator();
		return iterator_count(  $iterator );
	}

	public function get_total() {
		if ( null === $this->total ) {
			$this->total = $this->get_total_file_paths();
		}

		return $this->total;
	}

	public function has_more() {
		$range = $this->get_range_count();
		var_dump($range);
		$this->has_more = $this->get_total() > ( $range[1] + 1 ); // Total needs calcuated from 1. Range is calculated from 0.
		return $this->has_more;
	}

	public function scan() {
		$file_paths = [];

		$count = 0;

		foreach( $this->get_iterator() as $file_path => $file_object ) {
			if ( $this->skip_file( $count, $file_path ) ) {
				$count++;
				continue;
			}

			$file_paths[] = $file_path;
			$count++;
		}

		$this->has_more();

		return $file_paths;
	}

}