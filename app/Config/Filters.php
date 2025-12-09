<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
// ADICIONAR ESTAS LINHAS:
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

// E adicione o seu próprio filtro (se ainda não estiver lá):
use App\Filters\Auth;

class Filters extends BaseFilters
{

    public array $aliases = [
        'csrf'            => CSRF::class,
        'toolbar'         => DebugToolbar::class,
        'honeypot'        => Honeypot::class,
        'invalidchars'    => InvalidChars::class,
        'secureheaders'   => SecureHeaders::class,
        'cors'            => Cors::class,
        'forcehttps'      => ForceHTTPS::class,
        'pagecache'       => PageCache::class,
        'performance'     => PerformanceMetrics::class,
        'auth'            => Auth::class, // <-- REGISTRO DO FILTRO
    ];

    // ... (propriedade $required)
    
    // ... (propriedade $globals)
    
    // ... (propriedade $methods)

    /**
     * List of filter aliases that should run on any
     * before or after URI patterns.
     *
     * @var array<string, array<string, list<string>>>
     */
    // Dentro de app/Config/Filters.php

    public array $filters = [
        // ...
        // Note a adição de 'agenda' como um item separado
        'auth' => ['before' => ['dashboard', 'agenda', 'agenda/*']]
    ];
}
