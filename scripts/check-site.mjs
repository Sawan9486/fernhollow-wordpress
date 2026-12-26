/**
 * Checks site/ and vercel.json without a browser or a server: node scripts/check-site.mjs
 *
 * Every link and file exists, nothing points to a local address or loads from another
 * site, names carry the right code, the security policy knows every script in a page,
 * and the demo's address is the same everywhere.
 */
import { createHash } from 'node:crypto';
import { existsSync, readdirSync, readFileSync, statSync } from 'node:fs';
import path from 'node:path';

const root = path.resolve( import.meta.dirname, '..' );
const site = path.join( root, 'site' );
const problems = [];
const files = readdirSync( site, { recursive: true } ).filter( ( file ) => statSync( path.join( site, file ) ).isFile() );
const vercel = JSON.parse( readFileSync( path.join( root, 'vercel.json' ), 'utf8' ) );
const policy = vercel.headers[ 0 ].headers.find( ( { key } ) => key === 'Content-Security-Policy' ).value;
const home = readFileSync( path.join( site, 'index.html' ), 'utf8' ).match( /rel="canonical" href="(https:\/\/[^"/]+)\/"/ )?.[ 1 ];
const used = new Set();

const need = ( from, address ) => {
	const at = decodeURIComponent( address.replace( /[?#].*/, '' ) );
	used.add( at );
	if ( ! existsSync( path.join( site, at.endsWith( '/' ) ? `${ at }index.html` : at ) ) ) {
		problems.push( `${ from }: ${ at } is missing` );
	}
};

for ( const file of files ) {
	const body = readFileSync( path.join( site, file ) );
	if ( file.startsWith( 'assets/' ) ) {
		const code = createHash( 'sha256' ).update( body ).digest( 'hex' ).slice( 0, 10 );
		if ( ! file.includes( `.${ code }.` ) ) {
			problems.push( `${ file }: the name doesn't match the contents` );
		}
	}
	if ( ! /\.(html|css|js|svg|txt|xml)$/.test( file ) ) {
		continue;
	}
	const text = body.toString();
	if ( /127\.0\.0\.1|localhost/.test( text ) && ! file.endsWith( '.js' ) ) {
		problems.push( `${ file }: a local address` );
	}
	for ( const [ , address ] of text.matchAll( /url\(\s*["']?(\/[^"')]+)/g ) ) {
		need( file, address );
	}
	if ( ! file.endsWith( '.html' ) ) {
		continue;
	}
	for ( const [ , address ] of text.matchAll( /\s(?:href|src)=["']((?:\/|https?:)[^"']*)/g ) ) {
		if ( address.startsWith( '/' ) ) {
			need( file, address );
		}
	}
	for ( const [ , set ] of text.matchAll( /\ssrcset="([^"]+)"/g ) ) {
		set.split( ',' ).forEach( ( one ) => need( file, one.trim().split( ' ' )[ 0 ] ) );
	}
	if ( /<(?:script|img|iframe|source)[^>]+src=["'](?:https?:)?\/\//.test( text ) ) {
		problems.push( `${ file }: loads something from another site` );
	}
	for ( const [ , attributes, code ] of text.matchAll( /<script([^>]*)>([\s\S]*?)<\/script>/g ) ) {
		if ( ! / src=/.test( attributes ) && ! policy.includes( createHash( 'sha256' ).update( code ).digest( 'base64' ) ) ) {
			problems.push( `${ file }: the policy in vercel.json blocks a script` );
		}
	}
	if ( ! text.includes( '<html lang="en-CA"' ) ) {
		problems.push( `${ file }: no page language` );
	}
	if ( file === '404.html' ) {
		continue;
	}
	const own = `${ home }/${ file.replace( /index\.html$/, '' ) }`;
	const picture = text.match( /property="og:image" content="([^"]+)"/ )?.[ 1 ];
	if ( ! text.includes( `rel="canonical" href="${ own }"` ) ) {
		problems.push( `${ file }: canonical address isn't ${ own }` );
	}
	if ( ! picture?.startsWith( `${ home }/assets/` ) ) {
		problems.push( `${ file }: no picture with a full address for shared links` );
	} else {
		need( file, picture.slice( home.length ) );
	}
}

const demo = '/playground/fernhollow-demo.zip';
need( 'the demo', demo );
for ( const file of [ path.join( site, 'try-wordpress/index.html' ), path.join( root, 'README.md' ) ] ) {
	if ( ! readFileSync( file, 'utf8' ).includes( encodeURIComponent( home + demo ) ) ) {
		problems.push( `${ path.relative( root, file ) }: no link to the demo at ${ home }${ demo }` );
	}
}

if ( problems.length ) {
	console.error( [ ...new Set( problems ) ].join( '\n' ) );
	process.exit( 1 );
}
console.log( `${ files.length } files for ${ home }: no problems` );
