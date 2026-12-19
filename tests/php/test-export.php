<?php
/**
 * @package TakumiPrivateJournal
 */

require_once __DIR__ . '/test-photos.php';

class Test_TKJournal_Export extends WP_UnitTestCase {

	public function test_round_trip_to_another_user() {
		$from = self::factory()->user->create();
		$to   = self::factory()->user->create();
		TKJournal_Entries::save(
			$from,
			'2026-10-01',
			array(
				'base_version' => 0,
				'content'      => "# 見出し\n本文 \"引用\"",
				'mood'         => 4,
				'tags'         => array( '家族', '散歩' ),
			)
		);
		TKJournal_Entries::save(
			$from,
			'2026-10-02',
			array(
				'base_version' => 0,
				'content'      => '二日目',
			)
		);
		TKJournal_Photos::store( $from, '2026-10-02', Test_TKJournal_Photos::jpeg_with_gps() );

		$zip = TKJournal_Export::build_zip( $from );
		$this->assertFileExists( $zip );

		$result = TKJournal_Export::import( $to, $zip );
		$this->assertSame( 2, $result['imported'] );
		$this->assertSame( 0, $result['skipped'] );
		$this->assertSame( 1, $result['photos'] );

		$one = TKJournal_Entries::get( $to, '2026-10-01' );
		$this->assertSame( "# 見出し\n本文 \"引用\"", $one['content'] );
		$this->assertSame( 4, $one['mood'] );
		$this->assertEqualSets( array( '家族', '散歩' ), $one['tags'] );
		$this->assertCount( 1, TKJournal_Entries::get( $to, '2026-10-02' )['photos'] );

		$again = TKJournal_Export::import( $to, $zip );
		$this->assertSame( 0, $again['imported'], 'Importing twice changes nothing.' );
		$this->assertSame( 2, $again['skipped'] );
		unlink( $zip );
	}

	public function test_cli_exports_stay_in_the_plugins_protected_uploads_folder() {
		$uploads = wp_upload_dir( null, false );
		$this->assertSame( trailingslashit( $uploads['basedir'] ) . 'takumi-private-journal', TKJournal_Photos::base_dir(), 'The folder is named after the plugin slug.' );

		$dir = TKJournal_Export::exports_dir();
		$this->assertIsString( $dir );
		$this->assertSame( TKJournal_Photos::base_dir() . '/exports', $dir );
		$this->assertFileExists( $dir . '/index.php' );
		$this->assertStringContainsString( 'Require all denied', file_get_contents( TKJournal_Photos::base_dir() . '/.htaccess' ) );

		$user = self::factory()->user->create();
		TKJournal_Entries::save(
			$user,
			'2026-10-03',
			array(
				'base_version' => 0,
				'content'      => '書き出し',
			)
		);
		$file = $dir . '/test-' . wp_generate_password( 8, false ) . '.zip';
		$this->assertSame( $file, TKJournal_Export::build_zip( $user, $file ) );
		$zip = new ZipArchive();
		$this->assertTrue( $zip->open( $file ) );
		$this->assertNotFalse( $zip->getFromName( 'entries.json' ) );
		$zip->close();
		unlink( $file );
	}

	public function test_markdown_has_yaml_header() {
		$md = TKJournal_Export::markdown(
			array(
				'date'    => '2026-10-01',
				'content' => '本文',
				'mood'    => 3,
				'tags'    => array( 'a"b' ),
				'weather' => null,
				'photos'  => array( array( 'file' => 'photos/2026-10-01-5.jpg' ) ),
			)
		);
		$this->assertStringStartsWith( "---\ndate: 2026-10-01\nmood: 3\ntags: [\"a\\\"b\"]\n---\n\n本文", $md );
		$this->assertStringContainsString( '![](../../photos/2026-10-01-5.jpg)', $md );
	}

	public function test_markdown_header_has_the_place() {
		$md = TKJournal_Export::markdown(
			array(
				'date'     => '2026-10-02',
				'content'  => '',
				'mood'     => null,
				'tags'     => array(),
				'weather'  => null,
				'location' => array(
					'lat'   => 43.6532,
					'lng'   => -79.3832,
					'label' => 'Toronto, Ontario',
				),
				'photos'   => array(),
			)
		);
		$this->assertStringStartsWith( "---\ndate: 2026-10-02\nlocation: { lat: 43.6532, lng: -79.3832, label: \"Toronto, Ontario\" }\n---", $md );
	}

	public function test_zip_paths_cannot_escape() {
		$user = self::factory()->user->create();
		$zip  = new ZipArchive();
		$path = wp_tempnam( 'evil.zip' );
		$zip->open( $path, ZipArchive::CREATE | ZipArchive::OVERWRITE );
		$zip->addFromString( '../../evil.jpg', file_get_contents( Test_TKJournal_Photos::jpeg_with_gps() ) );
		$zip->addFromString(
			'entries.json',
			wp_json_encode(
				array(
					'schema_version' => 1,
					'entries'        => array(
						array(
							'date'    => '2026-10-01',
							'content' => 'x',
							'photos'  => array( array( 'file' => '../../evil.jpg' ), array( 'file' => 'photos/../../evil.jpg' ) ),
						),
					),
				)
			)
		);
		$zip->close();

		$result = TKJournal_Export::import( $user, $path );
		$this->assertSame( 1, $result['imported'] );
		$this->assertSame( 0, $result['photos'] );
		$this->assertFileDoesNotExist( dirname( $path, 2 ) . '/evil.jpg' );
		unlink( $path );
	}

	public function test_rejects_other_files_and_newer_versions() {
		$user = self::factory()->user->create();

		$path = wp_tempnam( 'x.json' );
		file_put_contents( $path, '{"hello":"world"}' );
		$this->assertSame( 'tkjournal_import_format', TKJournal_Export::import( $user, $path )->get_error_code() );

		file_put_contents(
			$path,
			wp_json_encode(
				array(
					'schema_version' => 99,
					'entries'        => array(),
				)
			)
		);
		$this->assertSame( 'tkjournal_import_version', TKJournal_Export::import( $user, $path )->get_error_code() );
		unlink( $path );
	}
}
