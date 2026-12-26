/**
 * Writes a static copy of the running site to site/, ready to be served as it is.
 *
 *   scripts/serve.sh                                       (in one terminal)
 *   SITE_URL=https://example.com node scripts/static.mjs   (in another)
 *
 * It follows links from Home, and takes along every file the pages use. SITE_URL is
 * where the copy will live: canonical addresses and pictures for shared links need it.
 *
 * Every style, script, font and picture gets a code made from its contents in its name.
 * A changed file has a new name, so browsers may keep the old one for good.
 *
 * What only WordPress can do is switched off: the request form's button, and the note
 * above it says so. In its place there is one more page, /try-wordpress/, which leads to
 * the working site in WordPress Playground. scripts/package.py packs that one.
 *
 * It also writes vercel.json, because its Content-Security-Policy names the codes of the
 * two small scripts inside the pages.
 */
import { createHash } from 'node:crypto';
import { mkdir, readFile, rm, writeFile } from 'node:fs/promises';
import path from 'node:path';

const FROM = 'http://127.0.0.1:9400';
const SITE = ( process.env.SITE_URL || '' ).replace( /\/$/, '' );
const ROOT = path.resolve( import.meta.dirname, '..' );
const OUT = path.join( ROOT, 'site' );

if ( ! /^https:\/\/[a-z0-9.-]+$/.test( SITE ) ) {
	throw new Error( 'Set SITE_URL to the address the copy will have, such as https://example.com' );
}

const DEMO = `${ SITE }/playground/fernhollow-demo.zip`;
// storage=temp: Playground would otherwise offer to keep the site in the browser.
const PLAYGROUND = `https://playground.wordpress.net/?storage=temp&blueprint-url=${ encodeURIComponent( DEMO ) }`;

const get = async ( url ) => {
	const answer = await fetch( FROM + url );
	return { status: answer.status, type: answer.headers.get( 'content-type' ) || '', body: Buffer.from( await answer.arrayBuffer() ) };
};

const save = async ( file, body ) => {
	const target = path.join( OUT, decodeURIComponent( file ) );
	if ( ! target.startsWith( OUT + path.sep ) ) {
		throw new Error( `Refusing to write outside the folder: ${ file }` );
	}
	await mkdir( path.dirname( target ), { recursive: true } );
	await writeFile( target, body );
};

const swap = ( html, from, to ) => {
	if ( ! from.test( html ) ) {
		throw new Error( `Not found in the page: ${ from }` );
	}
	return html.replace( from, to );
};

const pages = new Set( [ '/' ] );
const files = new Set();
const html = new Map();

/** Turns a page into one that needs no WordPress, and notes what it links to. */
const clean = ( html ) => {
	html = html
		// Notes for developers, which name files the pages don't load.
		.replace( /\n?\/\*# sourceURL=[^*]*\*\/|\n?\/\/# sourceURL=\S*/g, '' )
		.replace( /<link rel='dns-prefetch'[^>]*>\s*/g, '' )
		// Addresses only WordPress can answer.
		.replace( /<link[^>]+(?:wp-json|xmlrpc|oembed|rel=["'](?:shortlink|EditURI|https:\/\/api\.w\.org\/|alternate)["'])[^>]*>\s*/g, '' )
		.replace( /<meta name="generator"[^>]*>\s*/g, '' )
		// Emoji pictures come from wordpress.org, and this site has none.
		.replace( /<script[^>]*id="wp-emoji-settings"[\s\S]*?<\/script>\s*/g, '' )
		.replace( /<script[^>]*>(?:(?!<\/script>)[\s\S])*wp-emoji(?:(?!<\/script>)[\s\S])*<\/script>\s*/g, '' )
		.replace( /<style id=['"]wp-emoji-styles-inline-css['"][\s\S]*?<\/style>\s*/g, '' )
		// Loading pages ahead of a click asks for rules about WordPress's own addresses.
		.replace( /<script type="speculationrules">[\s\S]*?<\/script>\s*/g, '' );

	if ( html.includes( 'wp-block-fernhollow-request-form' ) ) {
		html = swap( html, /(<p class="fernhollow-form__demo">)[^<]*/, '$1This is a copy of the site without WordPress behind it, so the button is off and nothing is sent. The clinic is made up. You can <a href="/try-wordpress/">try the working form in WordPress</a>.' );
		html = swap( html, /<form method="post" action="[^"]*"/, '<form' );
		html = swap( html, /<input type="hidden"[^>]*name="fernhollow_nonce"[^>]*>/, '' );
		html = swap( html, /<button type="submit"/, '<button type="button" disabled' );
	}

	html = swap( html, /(<p class="fernhollow-footer__note[^>]*>[^<]*)/, '$1 <a href="/try-wordpress/">Try the real WordPress</a>.' );

	for ( const [ , url ] of html.matchAll( /<a [^>]*href="http:\/\/127\.0\.0\.1:9400([^"?#]*)/g ) ) {
		pages.add( url || '/' );
	}
	for ( const [ address ] of html.matchAll( /http:\/\/127\.0\.0\.1:9400\/[^\s"'<>\\)&?#]+\.[a-z0-9]{2,5}\b/g ) ) {
		files.add( address.slice( FROM.length ) );
	}
	return html;
};

for ( const url of pages ) {
	const { status, body } = await get( url );
	if ( status !== 200 ) {
		throw new Error( `${ url } answered ${ status }` );
	}
	html.set( `${ url }index.html`, clean( body.toString() ) );
}
html.set( '/404.html', clean( ( await get( '/this-page-does-not-exist/' ) ).body.toString() ) );

// The page before the working demo: the Privacy page's frame around other words.
const words = await readFile( path.join( ROOT, 'demo/try-wordpress.html' ), 'utf8' );
const about = 'The same site inside WordPress, in your browser. Change a price or a photo and see it on the page. A demo of a fictional clinic.';
let door = html.get( '/privacy/index.html' );
door = swap( door, /<main([^>]*)>(<div class="entry-content[^>]*>)[\s\S]*<\/main>/, ( _, rest, column ) => `<main${ rest }>${ column }${ words.trim().replace( 'PLAYGROUND', PLAYGROUND.replace( '&', '&amp;' ) ) }</div></main>` );
door = swap( door, /(<title>|og:title" content=")Privacy /g, '$1Try the real WordPress ' );
door = swap( door, /(<meta (?:name="description"|property="og:description") content=")[^"]*/g, `$1${ about }` );
door = swap( door, /(rel="canonical" href="|og:url" content=")http:\/\/127\.0\.0\.1:9400\/privacy\//g, `$1${ FROM }/try-wordpress/` );
door = swap( door, / aria-current="page"/g, '' );
html.set( '/try-wordpress/index.html', door );

/** Fetches a style, script, font or picture, with what it loads itself, and names it. */
const named = new Map();
const add = async ( file ) => {
	if ( named.has( file ) ) {
		return named.get( file );
	}
	let { status, type, body } = await get( file );
	if ( status !== 200 ) {
		throw new Error( `${ file } answered ${ status }` );
	}
	const loads = type.includes( 'css' )
		? /(url\(\s*["']?)(?!data:|#|https?:)([^"')?#]+)/g
		: type.includes( 'javascript' ) && /((?:from|import)\s*["'])(\.{1,2}\/[^"']+)/g;
	if ( loads ) {
		let text = body.toString();
		for ( const [ , , url ] of [ ...text.matchAll( loads ) ] ) {
			const to = await add( new URL( url, FROM + file ).pathname );
			text = text.replace( loads, ( whole, before, found ) => ( found === url ? before + to : whole ) );
		}
		body = Buffer.from( text );
	}
	const { name, ext } = path.parse( decodeURIComponent( file ) );
	const code = createHash( 'sha256' ).update( body ).digest( 'hex' ).slice( 0, 10 );
	const to = `/assets/${ name.replace( /\.min$/, '' ) }.${ code }${ ext }`;
	named.set( file, to );
	await save( to, body );
	return to;
};

await rm( OUT, { recursive: true, force: true } );
for ( const file of files ) {
	await add( file );
}

const scripts = new Set();
for ( let [ file, page ] of html ) {
	page = page
		.replace( /(<meta property="og:image" content=")http:\/\/127\.0\.0\.1:9400([^"]*)/g, ( _, before, picture ) => before + SITE + named.get( picture ) )
		.replace( /(<meta property="og:url" content="|<link rel="canonical" href=")http:\/\/127\.0\.0\.1:9400/g, `$1${ SITE }` )
		.replace( /http:\/\/127\.0\.0\.1:9400(\/[^\s"'<>\\)&?#]+\.[a-z0-9]{2,5}\b)(?:\?ver=[\w.]+)?/g, ( _, asset ) => named.get( asset ) )
		.replaceAll( FROM + '/', '/' )
		.replaceAll( FROM, '/' );
	if ( page.includes( '127.0.0.1' ) ) {
		throw new Error( `A local address is left in ${ file }` );
	}
	for ( const [ , attributes, code ] of page.matchAll( /<script([^>]*)>([\s\S]*?)<\/script>/g ) ) {
		if ( ! / src=/.test( attributes ) ) {
			scripts.add( `'sha256-${ createHash( 'sha256' ).update( code ).digest( 'base64' ) }'` );
		}
	}
	await save( file, page );
}

const picture = await get( '/favicon.ico' );
if ( picture.status === 200 ) {
	await save( '/favicon.ico', picture.body );
}
await save( '/robots.txt', `User-agent: *\nAllow: /\n\nSitemap: ${ SITE }/sitemap.xml\n` );
await save( '/sitemap.xml', `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${ [ ...pages, '/try-wordpress/' ].map( ( url ) => `\t<url><loc>${ SITE }${ url }</loc></url>\n` ).join( '' ) }</urlset>\n` );

const policy = [
	"default-src 'none'",
	`script-src 'self' ${ [ ...scripts ].sort().join( ' ' ) }`,
	// WordPress writes each block's styles into the page and into style attributes.
	"style-src 'self' 'unsafe-inline'",
	"img-src 'self' data:",
	"font-src 'self'",
	"connect-src 'self'",
	"base-uri 'none'",
	"form-action 'none'",
	"frame-ancestors 'none'",
].join( '; ' );
const header = ( key, value ) => ( { key, value } );

await writeFile( path.join( ROOT, 'vercel.json' ), JSON.stringify( {
	$schema: 'https://openapi.vercel.sh/vercel.json',
	framework: null,
	installCommand: '',
	buildCommand: '',
	outputDirectory: 'site',
	trailingSlash: true,
	headers: [
		{
			source: '/(.*)',
			headers: [
				header( 'Content-Security-Policy', policy ),
				header( 'X-Content-Type-Options', 'nosniff' ),
				header( 'Referrer-Policy', 'strict-origin-when-cross-origin' ),
				header( 'X-Frame-Options', 'DENY' ),
				header( 'Permissions-Policy', 'camera=(), geolocation=(), microphone=(), payment=(), usb=()' ),
			],
		},
		{ source: '/assets/(.*)', headers: [ header( 'Cache-Control', 'public, max-age=31536000, immutable' ) ] },
		// Only the demo may be loaded by other sites: that is how Playground gets it.
		{ source: '/playground/(.*)', headers: [ header( 'Access-Control-Allow-Origin', '*' ) ] },
	],
}, null, '\t' ) + '\n' );

console.log( `${ html.size } pages and ${ named.size } files in site/, for ${ SITE }. Now run scripts/package.py, which adds the demo.` );
