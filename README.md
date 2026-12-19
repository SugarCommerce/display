# Display

Avatars, colours and small charts drawn from data, as inline SVG with no request to anybody.

## What it does

An admin list wants a face for each customer, a tile for each product with no picture, a colour somebody picked
checked for contrast, and a trend in a table cell. Each is usually a Gravatar request, a JavaScript chart library or a
hand-picked text colour that fails on half the brand colours. This draws them on the server: initials monograms that
keep their colour on every screen, WCAG contrast, and sparklines with no script or canvas.

## Features

- Draw a person or a product as an initials monogram, inline or as a data URI, the same colour on every screen
- Write the monogram as an SVG file that swaps colours on a dark screen, or a PNG for an email
- Pick pairs from a palette that all pass contrast, and clean a palette a filter hands back
- Read a hex colour leniently and write it one way, and pick black or white text for it
- Check two colours against WCAG AA
- Draw a sparkline with a fading fill as inline SVG
- Give an icon tile its two colours, keyed as CSS keys them

## Installation

```bash
composer require sugarcommerce/display
```

## Quick start

```php
use SugarCommerce\Display\Avatar;
use SugarCommerce\Display\Palette;
use SugarCommerce\Display\Sparkline;

// A person as an inline monogram: the same colour on every screen, no request to anybody.
echo Avatar::monogram( 'Ada Lovelace', 'ada@example.com', 32, array( 'class' => 'myplugin-avatar' ) );
Avatar::svg( 'Trance Essentials', 200, from_start: true );   // a data: URI placeholder for an <img>

// The same monogram as a file of its own: an SVG that swaps its two colours on a dark screen,
// or a PNG (light only) for somewhere that takes no SVG -- an email, Gravatar's d= fallback.
$letters = Avatar::initials( 'Ada Lovelace', 'ada@example.com' );
$colour  = Avatar::swatch( 'ada@example.com', 'Ada Lovelace' );
file_put_contents( $svg_path, Avatar::monogram_document( $letters, $colour ) );
file_put_contents( $png_path, Avatar::monogram_png( $letters, $colour, 256, $ttf_font ) ); // '' without GD or a font

$palette = Palette::clean( apply_filters( 'myplugin_palette', Palette::sweet() ), Palette::sweet() );

// A line with a fading fill, as inline SVG: no script, no canvas.
echo Sparkline::svg( $weekly_sales, array( 'label' => 'Up 12% on the four weeks before', 'emphasise_last' => true ) );
```

## Colour

`Color` is the one hex-colour helper of the SugarCommerce packages: fields, emails, flyouts and pdf use it rather than
keeping their own. It reads a colour leniently and writes it one way, so two rows holding the same colour hold the same
string, and anything that is not a colour -- a name, `rgb()`, `red;background:url(…)` -- is the fallback, never a guess.
Contrast is WCAG's relative luminance everywhere (not YIQ brightness, which calls `#767676` light for the wrong reason).
Core's `sanitize_hex_color()` keeps whatever spelling it was given and knows nothing of contrast, which is why this exists.

```php
use SugarCommerce\Display\Color;

Color::hex( '#E8A5C4' );                  // "#e8a5c4" -- also from "e8a5c4"; "#abc" is "#aabbcc"
Color::hex( 'red', '#2271b1' );           // "#2271b1", the fallback
Color::rgb( '#abc' );                     // [170, 187, 204], or null
Color::rgba( '#2271b1', 0.1 );            // "rgba(34, 113, 177, 0.1)", or ''
Color::contrast( $brand );                // "#000000" or "#ffffff", whichever reads on it
Color::is_light( $brand );                // true when that is black
Color::ratio( '#d0ecfb', '#0d5e8c' );     // 5.7 -- null when either is not a colour
Color::readable( $text, $background );    // WCAG AA: 4.5, or 3 with large: true
```

## Tiles

An icon or a set of initials sits on a tile, and every screen that draws one has to agree on its two colours. `Tile`
answers with them, keyed as CSS keys them; the drawing is the caller's.

```php
use SugarCommerce\Display\Tile;

Tile::colour( $term->color );             // the chosen colour and black or white on it; the neutral grey for ''
Tile::pair( Avatar::swatch( $email ) );   // a palette pair: the tint behind, the shade on top
Tile::monogram( 'Trance Essentials Vol 1', '#6d28d9', from_start: true );
// array( 'initials' => 'TE', 'background' => '#6d28d9', 'color' => '#ffffff' )
```

## Security

* `Avatar` and `Sparkline` escape every attribute and piece of text they write (Sparkline's `inside` is documented as
  markup)
* `Color::hex()` turns anything that is not a colour -- `red;background:url(…)` included -- into the fallback, so a
  stored colour can go into a style attribute

## Requirements

* PHP 8.3 or later
* WordPress 7.2 or later

## License

GPL-2.0-or-later
