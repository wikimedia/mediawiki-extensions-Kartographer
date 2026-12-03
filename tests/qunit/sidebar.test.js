QUnit.module( 'ext.kartographer.dialog.sidebar', QUnit.newMwEnvironment( {
	config: {
		wgKartographerFallbackZoom: 13,
		wgTitle: 'Test'
	}
} ) );

[
	[ 0, '0' ],
	[ 5, '5' ],
	[ 18, '18' ],
	[ undefined, '13' ],
	[ NaN, '13' ]
].forEach( ( [ zoom, expected ] ) => {
	QUnit.test( 'formatLink uses the map zoom ' + zoom, ( assert ) => {
		const SideBar = require( 'ext.kartographer.dialog.sidebar' );
		const fakeSideBar = {
			initialMapPosition: { center: { lat: 10, lng: 20 }, zoom: zoom },
			dialog: { map: { lang: 'en' } }
		};
		assert.strictEqual(
			SideBar.prototype.formatLink.call( fakeSideBar, 'https://example.org/?z={zoom}&ll={latitude},{longitude}' ),
			'https://example.org/?z=' + expected + '&ll=10,20'
		);
	} );
} );
