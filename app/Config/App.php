<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{

    public string $permittedURIChars = 'a-z 0-9~%.:_\-';
    public bool $CSPEnabled = false;
    public array $allowedHostnames = [];

    // URL base da aplicação — ajuste conforme seu servidor
    public string $baseURL = 'http://localhost/php/codeIgniter/projetos/gymCompleto/gym-erp/public/';

    // Deixe vazio para URLs limpas com .htaccess
    public string $indexPage = '';

    public string $uriProtocol = 'REQUEST_URI';

    // Localização
    public string $defaultLocale    = 'pt-BR';
    public bool   $negotiateLocale  = false;
    public array  $supportedLocales = ['pt-BR'];
    public string $appTimezone      = 'America/Sao_Paulo';
    public string $charset          = 'UTF-8';

    public bool $forceGlobalSecureRequests = false;

    // ── Sessão ──────────────────────────────────────────────
    public string $sessionDriver            = 'CodeIgniter\Session\Handlers\FileHandler';
    public string $sessionCookieName        = 'gym_erp_session';
    public int    $sessionExpiration        = 7200;
    public string $sessionSavePath          = WRITEPATH . 'session';
    public bool   $sessionMatchIP           = false;
    public int    $sessionTimeToUpdate      = 300;
    public bool   $sessionRegenerateDestroy = false;

    // ── Cookie ──────────────────────────────────────────────
    public string $cookiePrefix   = 'gym_';
    public string $cookieDomain   = '';
    public string $cookiePath     = '/';
    public bool   $cookieSecure   = false;
    public bool   $cookieHTTPOnly = false;
    public string $cookieSameSite = 'Lax';

    // ── CSRF ────────────────────────────────────────────────
    public string $CSRFTokenName  = 'csrf_token';
    public string $CSRFHeaderName = 'X-CSRF-TOKEN';
    public string $CSRFCookieName = 'csrf_cookie';
    public int    $CSRFExpire     = 7200;
    public bool   $CSRFRegenerate = false;  // false evita token inválido em AJAX
    public bool   $CSRFRedirect   = false;  // false retorna 403 em vez de redirecionar
    public string $CSRFSameSite   = 'Lax';

    public $proxyIPs = [];
}
