import { execFileSync } from 'node:child_process';
import { resolve } from 'node:path';

// bin/dev-site.sh e2e sets TKJOURNAL_WP to itself, so WP-CLI runs against the
// Docker site. Without it, a local "wp" is used with TKJOURNAL_SITE_PATH.
const WP_SCRIPT = process.env.TKJOURNAL_WP;
const SITE_PATH = process.env.TKJOURNAL_SITE_PATH;

export function wp( ...args: string[] ): string {
	if ( WP_SCRIPT ) {
		return execFileSync( WP_SCRIPT, [ 'wp', ...args ], { encoding: 'utf8' } ).trim();
	}
	return execFileSync( 'wp', SITE_PATH ? [ ...args, `--path=${ SITE_PATH }` ] : args, { encoding: 'utf8' } ).trim();
}

export interface LoginCookie {
	user_id: number;
	name: string;
	value: string;
}

export function loginCookie(): LoginCookie {
	return JSON.parse( wp( 'eval-file', resolve( import.meta.dirname, 'login-cookie.php' ) ) );
}

/** Runs PHP inside WordPress and returns the JSON it prints. */
export function php<T>( code: string ): T {
	return JSON.parse( wp( 'eval', code ) );
}
