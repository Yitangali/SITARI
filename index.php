<?php
/**
 * Front controller SITARI (CodeIgniter 3).
 *
 * File ini adalah bootstrap standar CodeIgniter 3. Pastikan folder
 * `system/` (framework inti CodeIgniter 3.1.x) diletakkan sejajar dengan
 * folder `application/` ini - lihat README.md untuk instruksi instalasi.
 */

define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development');

if (defined('ENVIRONMENT')) {
	switch (ENVIRONMENT) {
		case 'development':
			error_reporting(-1);
			ini_set('display_errors', 1);
			break;
		case 'testing':
		case 'production':
			ini_set('display_errors', 0);
			if (version_compare(PHP_VERSION, '5.3', '>=')) {
				error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT & ~E_USER_NOTICE & ~E_USER_DEPRECATED);
			} else {
				error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_USER_NOTICE);
			}
			break;
		default:
			header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
			echo 'The application environment is not set correctly.';
			exit(1);
	}
}

$system_path = 'system';
$application_folder = 'application';
$view_folder = '';

/*
 * --------------------------------------------------------------------
 * Jangan ubah bagian di bawah ini kecuali Anda tahu persis apa yang
 * dilakukan (mengikuti struktur bawaan CodeIgniter 3).
 * --------------------------------------------------------------------
 */
if (!defined('BASEPATH')) {
	if (realpath($system_path) !== FALSE) {
		$system_path = realpath($system_path) . DIRECTORY_SEPARATOR;
	}
	$system_path = rtrim($system_path, '/\\') . DIRECTORY_SEPARATOR;

	if (!is_dir($system_path)) {
		header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
		echo 'Folder "system" CodeIgniter tidak ditemukan. Silakan unduh CodeIgniter 3.1.x dan letakkan folder system/ di sini. Lihat README.md.';
		exit(3);
	}

	define('SELF', pathinfo(__FILE__, PATHINFO_BASENAME));
	define('BASEPATH', $system_path);
	define('FCPATH', dirname(__FILE__) . DIRECTORY_SEPARATOR);
	define('SYSDIR', basename(BASEPATH));

	if (is_dir($application_folder)) {
		if (($_temp = realpath($application_folder)) !== FALSE) {
			$application_folder = $_temp;
		}
		define('APPPATH', $application_folder . DIRECTORY_SEPARATOR);
	} else {
		if (!is_dir(BASEPATH . $application_folder . DIRECTORY_SEPARATOR)) {
			header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
			echo 'Folder aplikasi tidak ditemukan.';
			exit(3);
		}
		define('APPPATH', BASEPATH . $application_folder . DIRECTORY_SEPARATOR);
	}

	if (!is_dir($view_folder) && !empty($view_folder)) {
		if (!is_dir(APPPATH . $view_folder . DIRECTORY_SEPARATOR)) {
			header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
			echo 'Folder view tidak ditemukan.';
			exit(3);
		}
		define('VIEWPATH', $view_folder . DIRECTORY_SEPARATOR);
	} elseif (!empty($view_folder)) {
		define('VIEWPATH', APPPATH . $view_folder . DIRECTORY_SEPARATOR);
	} else {
		define('VIEWPATH', APPPATH . 'views' . DIRECTORY_SEPARATOR);
	}
}

require_once BASEPATH . 'core/CodeIgniter.php';
