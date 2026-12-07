# Logo and name

## Change the name

The name is set once, in `config/app.php` (`'name' => env('APP_NAME', ...)`). An `APP_NAME` line in `.env` overrides it. Pages, page titles, emails, the web manifest, structured data, the AI instructions and the blog (which writes `{site}` where the name goes) all read it from there.

The wordmark spells the name, so a new name needs a new wordmark (see below). Then run `php artisan brand:images`.

## Change the logo

1. Replace the SVGs in this folder: `wordmark.svg` and `wordmark-white.svg` (keep the 574 × 120 viewBox, or change `WORDMARK_RATIO` in `BrandLogo.vue`) and `logo.svg` (square, 64 × 64 viewBox).
2. Run `php artisan brand:images`. It rebuilds the PNG copies below, `public/favicon.ico` and the share image.

The file paths and colours are in `config/site.php` under `brand`. `resources/js/Shared/BrandLogo.vue` shows the logo everywhere on the site: `<BrandLogo wordmark />` for the name, with `dark` on navy or cobalt.

## How the logo was drawn

The letters are the Yellowtail font (Apache License 2.0 on Google Fonts, free to use in a logo), turned into shapes and thickened with a stroke of about 3% of the letter size. For "Le Bon Poste" the letters are set at size 112 in the 574 × 120 box, with the spaces between words cut to 62% of the font's own space. The swoosh is one tapered shape under the name, rising to the right; it stays below the letters, and a gap is cut wherever it would cross one. The icon is a Yellowtail "L" with a small swoosh on the cobalt tile. No font is loaded on the site, and the font file is not kept in the repository.

## Files

- `wordmark.svg`: the name in cobalt, for light backgrounds (footer, error page).
- `wordmark-white.svg`: the name in white, for navy and cobalt (header, sidebar, sign-in pages, share image).
- `logo.svg`: the square icon, a script L with a swoosh in white on a cobalt tile. Used as the browser icon.
- `previous/`: the logo files of the name before (`anywherejobs-wordmark.svg`, `anywherejobs-wordmark-white.svg`, `anywherejobs-logo.svg`), kept so they can be put back.
- `wordmark.png` (574 × 120): the cobalt wordmark for emails, which can't show SVG.
- `symbol.png` (512 × 512) and `symbol-192.png`: PNG copies of the icon for the web manifest and Google.
- `apple-touch-icon.png` (180 × 180): the icon on a white background for iPhone home screens.
- `og-default.png` (1200 × 630): the share image used when a page has none of its own. Its layout is `resources/views/brand/og.blade.php`.

Old links under `/brand/nextward/` redirect here.
