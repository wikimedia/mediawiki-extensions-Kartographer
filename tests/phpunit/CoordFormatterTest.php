<?php

namespace Kartographer\Tests;

use Kartographer\CoordFormatter;
use MediaWiki\MainConfigNames;
use MediaWikiIntegrationTestCase;
use Wikimedia\Parsoid\Core\DomPageBundle;
use Wikimedia\Parsoid\Ext\ParsoidExtensionAPI;
use Wikimedia\Parsoid\Mocks\MockEnv;
use Wikimedia\Parsoid\ParserTests\TestUtils;

/**
 * @covers \Kartographer\CoordFormatter
 * @group Kartographer
 * @license MIT
 */
class CoordFormatterTest extends MediaWikiIntegrationTestCase {

	/**
	 * @dataProvider provideFormatter
	 */
	public function testFormatter( string $expected, float $lat, float $lon ) {
		$result = ( new CoordFormatter( $lat, $lon ) )->format( 'en' );
		$this->assertEquals( $expected, $result );
	}

	public static function provideFormatter() {
		return [
			[ '0°0′0″N 0°0′0″E', 0, 0 ],
			[ '0°0′0″N 0°0′0″E', -0.000000000001, 0.000000000001 ],
			[ '1°0′0″S 1°0′0″W', -1, -1 ],
			[ '1°0′0″N 11°0′0″W', 0.999999999999, -10.999999999999 ],
			[ '10°20′0″N 0°0′0″E', 10.333333333333333333, 0 ],
			// Was getting 10°11′60″N 0°0′0″E here
			[ '10°12′0″N 0°0′0″E', 10.2, 0 ],
			[ '45°30′0″N 20°0′36″E', 45.5, 20.01 ],
			[ '27°46′23″N 82°38′24″W', 27.773056, -82.64 ],
			[ '29°57′31″N 90°3′54″W', 29.958611, -90.065 ],
		];
	}

	public function testLegacyMaplinkEscape(): void {
		$msgDirs = [];
		$msgDirs[] = __DIR__ . '/data/i18n';
		$this->overrideConfigValue( MainConfigNames::MessagesDirs, $msgDirs );

		$formatter = new CoordFormatter( 10, 10 );
		$res = $formatter->format( 'en', );
		$this->assertEquals( '&lt;b&gt;XSS-MARKER&lt;/b&gt; 10', $res, 'Coordinate message HTML should be escaped' );
	}

	/**
	 * @group Parsoid
	 * @dataProvider provideParsoidFormatter
	 */
	public function testParsoidFormatter( string $expected, float $lat, float $lon ) {
		$extApi = new ParsoidExtensionAPI( new MockEnv( [] ) );
		$doc = $extApi->getTopLevelDoc();
		$fragment = ( new CoordFormatter( $lat, $lon ) )->formatParsoidSpan( $extApi, 'en' );
		$actual = [];
		DomPageBundle::fromLoadedDocument(
			$doc,
			siteConfig: $extApi->getSiteConfig(),
			fragments: [ 'f' => $fragment ]
		)->toInlineAttributeHtml(
			siteConfig: $extApi->getSiteConfig(),
			options: [ 'discardDataParsoid' => true ],
			fragments: $actual
		);
		$result = TestUtils::stripParsoidIDs( $actual['f'] );
		$this->assertEquals( $expected, $result );
	}

	public static function provideParsoidFormatter() {
		return [
			[ '<span typeof="mw:I18n" data-mw-i18n=\'{"/":{"lang":"en","key":"kartographer-coord-lat-pos-lon-pos",' .
				'"params":[{"num":0},{"num":0},{"num":0},{"num":0},{"num":0},{"num":0}]}}\'></span>',
				0, 0 ],
			[ '<span typeof="mw:I18n" data-mw-i18n=\'{"/":{"lang":"en","key":"kartographer-coord-lat-pos-lon-pos",' .
				'"params":[{"num":0},{"num":0},{"num":0},{"num":0},{"num":0},{"num":0}]}}\'></span>',
				-0.000000000001, 0.000000000001 ],
			[ '<span typeof="mw:I18n" data-mw-i18n=\'{"/":{"lang":"en","key":"kartographer-coord-lat-neg-lon-neg",' .
				'"params":[{"num":1},{"num":0},{"num":0},{"num":1},{"num":0},{"num":0}]}}\'></span>',
				-1, -1 ],
			[ '<span typeof="mw:I18n" data-mw-i18n=\'{"/":{"lang":"en","key":"kartographer-coord-lat-pos-lon-neg",' .
				'"params":[{"num":1},{"num":0},{"num":0},{"num":11},{"num":0},{"num":0}]}}\'></span>',
				0.999999999999, -10.999999999999 ],
			[ '<span typeof="mw:I18n" data-mw-i18n=\'{"/":{"lang":"en","key":"kartographer-coord-lat-pos-lon-pos",' .
				'"params":[{"num":10},{"num":20},{"num":0},{"num":0},{"num":0},{"num":0}]}}\'></span>',
				10.333333333333333333, 0 ],
			// Was getting 10°11′60″N 0°0′0″E here
			[ '<span typeof="mw:I18n" data-mw-i18n=\'{"/":{"lang":"en","key":"kartographer-coord-lat-pos-lon-pos",' .
				'"params":[{"num":10},{"num":12},{"num":0},{"num":0},{"num":0},{"num":0}]}}\'></span>',
				10.2, 0 ],
			[ '<span typeof="mw:I18n" data-mw-i18n=\'{"/":{"lang":"en","key":"kartographer-coord-lat-pos-lon-pos",' .
				'"params":[{"num":45},{"num":30},{"num":0},{"num":20},{"num":0},{"num":36}]}}\'></span>',
				45.5, 20.01 ],
			[ '<span typeof="mw:I18n" data-mw-i18n=\'{"/":{"lang":"en","key":"kartographer-coord-lat-pos-lon-neg",' .
				'"params":[{"num":27},{"num":46},{"num":23},{"num":82},{"num":38},{"num":24}]}}\'></span>',
				27.773056, -82.64 ],
			[ '<span typeof="mw:I18n" data-mw-i18n=\'{"/":{"lang":"en","key":"kartographer-coord-lat-pos-lon-neg",' .
				'"params":[{"num":29},{"num":57},{"num":31},{"num":90},{"num":3},{"num":54}]}}\'></span>',
				29.958611, -90.065 ],
		];
	}
}
