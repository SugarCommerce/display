<?php
/**
 * Avatars as data URIs.
 *
 * @package SugarCommerce\Display
 */

declare( strict_types=1 );

namespace SugarCommerce\Display\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use SugarCommerce\Display\Avatar;

#[CoversClass( Avatar::class )]
final class AvatarTest extends TestCase {

	public function test_an_avatar_carries_the_initials_mode(): void {
		$title = 'Trance Essentials Vol 1';

		$this->assertStringContainsString( 'T1', rawurldecode( Avatar::svg( $title ) ) );
		$this->assertStringContainsString( 'TE', rawurldecode( Avatar::svg( $title, from_start: true ) ) );
	}

	public function test_an_avatar_is_a_data_uri(): void {
		$this->assertStringStartsWith( 'data:image/svg+xml;utf8,', Avatar::svg( 'Dave Sherlock' ) );
	}

	/**
	 * A list must not reshuffle its palette as you scroll.
	 */
	public function test_the_same_name_always_gives_the_same_colour(): void {
		$this->assertSame( Avatar::hue( 'Dave' ), Avatar::hue( 'Dave' ) );
		$this->assertSame( Avatar::svg( 'Dave' ), Avatar::svg( 'Dave' ) );
		$this->assertNotSame( Avatar::hue( 'Dave' ), Avatar::hue( 'Sarah' ) );
	}

	public function test_hues_stay_in_range(): void {
		foreach ( array( 'a', 'Dave', '日本語', '', str_repeat( 'x', 500 ) ) as $name ) {
			$hue = Avatar::hue( $name );

			$this->assertGreaterThanOrEqual( 0, $hue );
			$this->assertLessThan( 360, $hue );
		}
	}

	public function test_an_avatar_contains_the_initials(): void {
		$this->assertStringContainsString( 'DS', rawurldecode( Avatar::svg( 'Dave Sherlock' ) ) );
	}

	/**
	 * The name is user data being written into markup.
	 */
	public function test_initials_are_escaped_in_the_svg(): void {
		$svg = rawurldecode( Avatar::svg( '<script>alert(1)</script> Boom' ) );

		$this->assertStringNotContainsString( '<script>', $svg );
	}

	public function test_avatar_size_is_bounded(): void {
		$this->assertStringContainsString( 'width="16"', rawurldecode( Avatar::svg( 'x', 1 ) ) );
		$this->assertStringContainsString( 'width="1024"', rawurldecode( Avatar::svg( 'x', 99999 ) ) );
	}

	public function test_colour_is_css(): void {
		$this->assertMatchesRegularExpression( '/^hsl\(\d{1,3},55%,42%\)$/', Avatar::colour( 'Dave' ) );
	}
}
