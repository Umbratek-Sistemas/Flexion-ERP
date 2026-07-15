<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Security extends BaseConfig
{
    // ── CSRF ────────────────────────────────────────────────
    // 'cookie' ou 'session'
    public string $csrfProtection = 'cookie';

    public bool   $tokenRandomize = false;
    public string $tokenName      = 'csrf_token';
    public string $headerName     = 'X-CSRF-TOKEN';
    public string $cookieName     = 'csrf_cookie';
    public int    $expires        = 7200;

    // false = não regenera a cada request (necessário para AJAX)
    public bool   $regenerate     = false;

    // false = retorna 403 em vez de redirecionar ao falhar
    public bool   $redirect       = false;

    public string $samesite       = 'Lax';
}
