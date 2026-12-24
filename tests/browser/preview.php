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
    Illuminate\Support\Facades\View::composer('theme::templates.author', function ($view): void {
        if (isset($_GET['bio'])) {
            $page = $view->getData()['page'];
            $picture = Illuminate\Support\Facades\DB::table('media')->where('mime_type', 'image/jpeg')->orderBy('id')->value('id');
            $image = $picture === null ? null : new App\Domain\Site\ViewModels\ImageRef(id: $picture, alt: '', decorative: true);
            $links = array_map(fn (string $name) => new App\Domain\Site\ViewModels\ProfileLink($name, 'https://example.com/'), ['Website', 'LinkedIn']);
            $subject = new App\Domain\Site\ViewModels\Subject('author', 'Mara Linden', 'Mara writes about sleep, food and everyday movement, and turns long studies into short, plain advice.', $image, role: 'Health editor', coverage: 'Covers sleep and nutrition', links: $links);
            $view->with('page', new ($page::class)(...[...get_object_vars($page), 'subject' => $subject]));
        }
    });
    Illuminate\Support\Facades\View::composer('theme::templates.single', fn ($view) => $GLOBALS['own'] = $view->getData()['page']->title);
    // Dates and Teme's own words are worded before a page is drawn, so the language is held from the start.
    if (isset($_GET['lang'])) {
        $app->setLocale($_GET['lang']);
        $app->make('events')->listen(Illuminate\Foundation\Events\LocaleUpdated::class, function ($event) use ($app): void {
            if ($event->locale !== $_GET['lang']) {
                $app->setLocale($_GET['lang']);
            }
        });
    }
    Illuminate\Support\Facades\View::creator('theme::*', function ($view) use ($app, $slots): void {
        (fn () => $this->slots ??= $slots)->call($app->make(App\Domain\Menus\SlotMenus::class));
        if (isset($_GET['bare'])) {
            return;
        }
        // Real articles in every language, from the private design folder: ?lang=de gives every story a German title, and
        // ?text=its-slug an article that story's own title and text.
        static $texts = null, $named = [];
        $texts ??= json_decode((string) @file_get_contents(dirname(__DIR__, 2).'/design/texts.json'), true) ?: [];
        $told = array_values(array_filter($texts, fn (array $text): bool => $text['lang'] === ($_GET['lang'] ?? null)));
        $chosen = array_column($texts, null, 'slug')[$_GET['text'] ?? ''] ?? null;
        if (isset($_GET['lang'])) {
            (fn () => $this->tag = str_replace('_', '-', $_GET['lang']))->call($app->make(App\Domain\Languages\PageLanguage::class));
        }
        if ($view->name() === 'theme::partials.name' && $told !== []) {
            $title = $view->getData()['title'];
            $named[$title] ??= $title === ($GLOBALS['own'] ?? null) && $chosen !== null ? $chosen['title'] : $told[count($named) % count($told)]['title'];
            $view->with('title', $named[$title]);
        }
        if ($view->name() === 'theme::partials.body' && $chosen !== null) {
            $view->with('html', $chosen['html']);
        }
        // Writers who have said something of themselves, which balafama has none of: ?bio on an article and on a writer's page.
        if (isset($_GET['bio']) && $view->name() === 'theme::partials.author-box') {
            $face = 'data:image/svg+xml,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 8 8"><path fill="#8fb0a6" d="M0 0h8v8H0z"/><circle cx="4" cy="3" r="1.5" fill="#17473f"/><path fill="#17473f" d="M1 8a3 3 0 0 1 6 0z"/></svg>');
            $view->with('authors', [
                new App\Domain\Site\ViewModels\Person('Mara Linden', '/author/mara/', 'Mara writes about sleep, food and everyday movement. She trained as a nurse, worked on a busy ward for nine years, and now spends her time turning long studies into short, plain advice.', ['url' => $face, 'alt' => '']),
                new App\Domain\Site\ViewModels\Person('Wilhelmina Featherstonehaugh-Abernathy', '', 'Checks the facts.'),
                new App\Domain\Site\ViewModels\Person('Nobody Shown', '', null),
            ]);
        }
        // Teme keeps a page's language versions once it has found them, so they are found first and these take their place.
        static $found = null;
        if ($found === null) {
            $found = $app->make(App\Domain\Site\Alternates::class);
            $found->current();
            $versions = array_map(fn (array $l): App\Domain\Site\ViewModels\Alternate => new App\Domain\Site\ViewModels\Alternate($l[0], $l[1], url('/?lang='.$l[0]), $l[0] === str_replace('_', '-', $_GET['lang'] ?? 'en'), $l[0] === 'en'), [['en', 'English'], ['es', 'Español'], ['de', 'Deutsch'], ['pt-BR', 'Português'], ['fr', 'Français']]);
            (fn () => $this->alternates = $versions)->call($found);
        }
        $region = fn (string $html, ?int $min = null): array => ['html' => $html, 'before' => '', 'after' => '', 'start' => '', 'end' => '', 'undeclared' => false, 'minWidth' => $min];
        $box = fn (int $w, int $h): string => '<span style="display:grid;place-items:center;width:min('.$w.'px,100%);aspect-ratio:'.$w.'/'.$h.';background:#f3f4f4">'.$w.' × '.$h.'</span>';
        $made = ['ad-top' => $region($box(970, 90)), 'ad-front' => $region($box(970, 90)), 'ad-box' => $region($box(300, 250)), 'ad-beside' => $region($box(300, 600), 1181)];
        // Settings tried without saving: ?off=show_share,soft_titles switches some off, ?foot=words writes the line at the foot.
        if (isset($_GET['off']) || isset($_GET['foot'])) {
            $design = $app->make(\App\Domain\Design\SiteDesign::class);
            $design->themeSettings();
            $tried = array_fill_keys(array_filter(explode(',', $_GET['off'] ?? '')), false) + (isset($_GET['foot']) ? ['foot_note' => $_GET['foot'], 'publisher' => ''] : []);
            (fn () => $this->themeSettings = $tried + $this->themeSettings)->call($design);
        }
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
// Pages balafama has no real case of, drawn as Teme draws them: /_try/password, /_try/wrong, /_try/error,
// /_try/busy, /_try/refused (a comment sent back) and /_try/thread (a later page of comments).
$app->booted(function ($app): void {
    $draw = fn (string $kind, object $model, int $status) => App\Http\Site\PublicPage::render(new App\Domain\Themes\ViewIntent($kind), $model, $status);
    $app->make('router')->middleware('web')->get('/_try/{what}', function (string $what) use ($draw) {
        $locked = new App\Domain\Site\ViewModels\ProtectedView('Notes for subscribers', 'post', '/_try/password', null);

        $views = 'App\\Domain\\Site\\ViewModels\\';
        $form = new ($views.'CommentFormView')(action: '#', path: '/x/', parentId: null, parentName: null, askWebsite: true, signedInOnly: false, keepIpDays: 90, standalone: true, values: ['text' => 'My words are kept.', 'name' => '', 'email' => 'not an address', 'url' => ''], errors: [['field' => 'name', 'target' => 'c-name', 'message' => 'Write your name.'], ['field' => 'email', 'target' => 'c-email', 'message' => 'Write an email address like name@example.com.']]);

        return match ($what) {
            'refused' => $draw('respond', new ($views.'RespondView')(title: 'Your comment wasn’t posted', heading: 'Your comment wasn’t posted', lead: ['Fix what is marked below, then post it again.'], context: null, hint: null, echoHtml: null, keep: null, form: $form, links: [['href' => '/', 'text' => 'Back to the story']]), 422),
            'thread' => $draw('comments', new ($views.'CommentsPageView')(title: 'Vitamin D Deficiency: Causes and Treatment', url: '/', kicker: null, comments: new ($views.'CommentsView')(count: 58, open: false, current: 2, total: 3, depth: 3, items: [], pagination: new ($views.'Pagination')(2, 3, '#1', '#3', '/x/'), form: null)), 200),
            'password' => $draw('protected', $locked, 200),
            'wrong' => $draw('protected', $locked->withError('That isn’t the password. Check it and try again.'), 422),
            'busy' => $draw('error', new App\Domain\Site\ViewModels\ErrorView(429), 429),
            default => $draw('error', new App\Domain\Site\ViewModels\ErrorView(503), 503),
        };
    });
});
$app->handleRequest(Illuminate\Http\Request::capture());
