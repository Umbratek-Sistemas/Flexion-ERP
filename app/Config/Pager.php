<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Pager extends BaseConfig
{
    /**
     * Templates disponíveis para o paginador.
     */
    public array $templates = [
        'default_full'   => 'CodeIgniter\Pager\Views\default_full',
        'default_simple' => 'CodeIgniter\Pager\Views\default_simple',
        'bootstrap_full' => 'App\Views\pager\bootstrap_full',
    ];

    public int $perPage = 15;
}
