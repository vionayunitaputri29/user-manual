<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseFilters
{
    /**
     * Alias filter
     */
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors'          => Cors::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,

        // ===== FILTER BUATAN SENDIRI =====
        'admin' => \App\Filters\AdminFilter::class,
        'kasir' => \App\Filters\KasirFilter::class,
    ];

    /**
     * Required filters
     */
    public array $required = [
        'before' => [],
        'after'  => [],
    ];

    /**
     * Global filters
     */
    public array $globals = [
        'before' => [],
        'after'  => [],
    ];

    /**
     * Method filters
     */
    public array $methods = [];

    /**
     * Route specific filters
     */
    public array $filters = [];
}
