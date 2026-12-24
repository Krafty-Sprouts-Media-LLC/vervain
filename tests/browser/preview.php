<?php

// balafama wearing Vervain, to look at while building: node tests/browser/preview.mjs starts it. Read-only and GET only.
// The active theme, the menus, the languages and the made-up regions are set in this process's memory, never saved, and
// the page cache is off. ?sections=health,news fills the front page's sections with a Featured posts card for each
// category named; ?topics gives a section subsections, and ?one leaves a list one story. ?bare leaves the made-up regions and languages out; ?lang=de words the page in German.
// It uses Teme's own classes, as Livery's preview does, so a Teme update may break it. It never ships.
$root = getenv('TEME_ROOT') ?: throw new RuntimeException('Start it with tests/browser/preview.mjs.');
$theme = dirname(__DIR__, 2);
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if ($_SERVER['REQUEST_METHOD'] !== 'GET' || str_contains($path, '..')) {
    http_response_code(405);

    return;
}
$file = match (true) {
    str_starts_with($path, '/themes/vervain/') => $theme.'/public/'.substr($path, 16),
    str_starts_with($path, '/storage/') => $root.'/storage/app/public/'.substr($path, 9),
    default => $root.'/public'.$path,
};
if ($path !== '/' && is_file($file) && ! str_ends_with($file, '.php')) {
    $types = ['css' => 'text/css', 'js' => 'text/javascript', 'woff2' => 'font/woff2', 'webp' => 'image/webp', 'avif' => 'image/avif', 'svg' => 'image/svg+xml', 'png' => 'image/png', 'jpg' => 'image/jpeg'];
    header('Content-Type: '.($types[pathinfo($file, PATHINFO_EXTENSION)] ?? 'application/octet-stream'));
    readfile($file);

    return;
}
foreach (['TEME_THEME_PATHS' => $theme, 'PAGE_CACHE_ENABLED' => 'false', 'APP_URL' => 'http://'.$_SERVER['HTTP_HOST']] as $key => $value) {
    putenv("$key=$value");
    $_ENV[$key] = $_SERVER[$key] = $value;
}
chdir($root.'/public');
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $root.'/public/index.php';
define('LARAVEL_START', microtime(true));
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->booted(function ($app): void {
    $app->resolving(App\Domain\Themes\ActiveTheme::class, function ($active) use ($app): void {
        $vervain = $app->make(App\Domain\Themes\ThemeRegistry::class)->find('vervain');
        (fn () => [$this->read, $this->theme] = [true, $vervain])->call($active);
        (fn () => $this->point())->call($active);
    });
    $link = fn (string $label, string $url, ?string $network = null, array $children = []): array => ['label' => $label, 'url' => $url, 'current' => false, 'opensNewTab' => $network !== null, 'heading' => false, 'network' => $network === 'none' ? null : $network, 'children' => $children];
    $slots = [
        'primary' => ['label' => 'p', 'tree' => [$link('Health & Wellness', '/category/health/', null, [$link('Conditions', '/category/conditions/'), $link('News', '/category/news/')]), $link('Nutrition', '/category/food/'), $link('Fitness & Exercise', '/category/fitness/'), $link('Features', '/category/lifestyle/')]],
        'network' => ['label' => 'n', 'tree' => [$link('Krafty Sprouts Media', 'https://example.com/1', 'none'), $link('Home Quirer', 'https://example.com/2', 'none'), $link('Animal of Things', 'https://example.com/3', 'none')]],
        'footer' => ['label' => 'f', 'tree' => [$link('About', '/about/'), $link('Editorial policy', '/editorial/'), $link('Contact', '/contact/'), $link('Privacy policy', '/privacy/')]],
        'social' => ['label' => 's', 'tree' => [$link('Facebook', 'https://facebook.com/example', 'facebook'), $link('X', 'https://x.com/example', 'x'), $link('Pinterest', 'https://www.pinterest.com/example/', 'none')]],
    ];
    Illuminate\Support\Facades\View::creator('theme::*', function ($view) use ($app, $slots): void {
        if (isset($_GET['lang'])) {
            $app->setLocale($_GET['lang']);
        }
        (fn () => $this->slots ??= $slots)->call($app->make(App\Domain\Menus\SlotMenus::class));
        if (isset($_GET['bare'])) {
            return;
        }
        // Teme keeps a page's language versions once it has found them, so they are found first and these take their place.
        static $told = false;
        if (! $told) {
            $told = true;
            $found = $app->make(App\Domain\Site\Alternates::class);
            $found->current();
            $versions = array_map(fn (array $l): App\Domain\Site\ViewModels\Alternate => new App\Domain\Site\ViewModels\Alternate($l[0], $l[1], url('/?lang='.$l[0]), $l[0] === 'en', $l[0] === 'en'), [['en', 'English'], ['es', 'Español'], ['de', 'Deutsch']]);
            (fn () => $this->alternates = $versions)->call($found);
        }
        $region = fn (string $html, ?int $min = null): array => ['html' => $html, 'before' => '', 'after' => '', 'start' => '', 'end' => '', 'undeclared' => false, 'minWidth' => $min];
        $box = fn (int $w, int $h): string => '<span style="display:grid;place-items:center;width:min('.$w.'px,100%);aspect-ratio:'.$w.'/'.$h.';background:#f3f4f4">'.$w.' × '.$h.'</span>';
        $made = ['ad-top' => $region($box(970, 90)), 'ad-front' => $region($box(970, 90)), 'ad-box' => $region($box(300, 250)), 'ad-beside' => $region($box(300, 600), 1181)];
        // A section with subsections, and a list of one, which balafama has none of.
        if (isset($_GET['topics']) && $view->name() === 'theme::partials.topics') {
            $view->with('subject', (object) ['title' => 'Health', 'url' => '#', 'parent' => null, 'children' => array_map(fn (string $name): object => (object) ['name' => $name, 'url' => '#'], ['Disease', 'Pregnancy', 'Women', 'Conditions'])]);
        }
        if (isset($_GET['one']) && $view->name() === 'theme::partials.listing') {
            $view->with('items', array_slice(array_values(array_filter($view->getData()['items'], fn ($item): bool => $item->image !== null)), 0, 1))->with('pagination', new App\Domain\Site\ViewModels\Pagination(1, 1, null, null));
        }
        // Regions of Featured posts cards are given as published documents, so Teme draws them as it would the site's own.
        $regions = $app->make(App\Domain\Regions\Regions::class);
        $card = fn (string $id, ?string $heading, array $more): array => ['type' => 'featured-posts', 'attrs' => ['id' => $id, 'heading' => $heading, 'source' => 'latest', 'items' => [], 'type' => 'post', 'termId' => null, 'count' => 5, 'images' => true, ...$more]];
        $documents = ['beside' => [$card('01J00000000000000000000001', 'Most read', ['images' => false])], 'front-sections' => []];
        foreach (array_filter(explode(',', $_GET['sections'] ?? '')) as $i => $slug) {
            $documents['front-sections'][] = $card(sprintf('01J%023d', 10 + $i), null, ['count' => 4, 'termId' => Illuminate\Support\Facades\DB::table('terms')->where('slug', $slug)->value('id')]);
        }
        foreach ($documents as $name => $cards) {
            $key = App\Domain\Regions\RegionDeclarations::slug('vervain', $name).'|'.$app->make(App\Domain\Languages\PageLanguage::class)->stored();
            (fn () => $this->documents[$key] = $cards === [] ? null : ['type' => 'doc', 'content' => $cards])->call($regions);
        }
        (fn () => $this->drawn = $made + $this->drawn)->call($regions);
    });
});
$app->handleRequest(Illuminate\Http\Request::capture());
