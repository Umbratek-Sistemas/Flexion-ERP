<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseConfig
{
    /**
     * Filtros sempre ativos (globais).
     * Removemos o CSRF global para evitar conflito com
     * requisições AJAX/JSON — aplicamos manualmente nas views.
     */
    public array $globals = [
        'before' => [
            // 'honeypot',
            // 'csrf',          // ← desabilitado globalmente
            // 'invalidchars',
        ],
        'after' => [
            'toolbar',
            // 'honeypot',
            // 'secureheaders',
        ],
    ];

    /**
     * Filtros por método HTTP.
     */
    public array $methods = [];

    /**
     * Filtros por rota específica.
     */
    public array $filters = [];

    /**
     * Aliases disponíveis.
     */
    public array $aliases = [
        'csrf'         => CSRF::class,
        'toolbar'      => DebugToolbar::class,
        'honeypot'     => Honeypot::class,
        'invalidchars' => InvalidChars::class,
        'secureheaders'=> SecureHeaders::class,
    ];
}
