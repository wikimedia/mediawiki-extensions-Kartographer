QUnit.module( 'ext.kartographer.linkbox' );

[
	[ 0, 0 ],
	[ 1, 1 ],
	[ 19, 19 ],
	[ undefined, 'auto' ],
	[ NaN, 'auto' ]
].forEach( ( [ zoom, expected ] ) => QUnit.test(
	`Link keeps the zoom ${ zoom }`,
	( assert ) => {
		const Link = require( 'ext.kartographer.linkbox' ).Link;
		const link = new Link( {
			container: document.createElement( 'div' ),
			center: [ 0, 0 ],
			zoom: zoom
		} );
		assert.strictEqual( link.zoom, expected );
	}
) );
