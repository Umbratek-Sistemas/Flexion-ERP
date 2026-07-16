<?php

if (!function_exists('canal_badge')) {
    /**
     * Retorna um badge Bootstrap identificando o canal pelo qual o
     * acesso foi liberado (recepção, catraca, app próprio, GymPass ou TotalPass).
     */
    function canal_badge(string $canal): string
    {
        $mapa = [
            'recepcao'  => ['label' => 'Recepção',  'classe' => 'bg-secondary-subtle text-secondary', 'icone' => 'bi-person-check-fill'],
            'catraca'   => ['label' => 'Catraca',    'classe' => 'bg-secondary-subtle text-secondary', 'icone' => 'bi-door-closed-fill'],
            'app'       => ['label' => 'App',        'classe' => 'bg-info-subtle text-info',           'icone' => 'bi-phone-fill'],
            'gympass'   => ['label' => 'GymPass',    'classe' => 'bg-danger-subtle text-danger',       'icone' => 'bi-lightning-charge-fill'],
            'totalpass' => ['label' => 'TotalPass',  'classe' => 'bg-primary-subtle text-primary',     'icone' => 'bi-lightning-charge-fill'],
        ];

        $info = $mapa[$canal] ?? ['label' => ucfirst($canal), 'classe' => 'bg-light text-dark', 'icone' => 'bi-dot'];

        return '<span class="badge ' . $info['classe'] . '"><i class="bi ' . $info['icone'] . ' me-1"></i>' . $info['label'] . '</span>';
    }
}
