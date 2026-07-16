<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ── Auth ────────────────────────────────────────────────────
$routes->get('/',       'AuthController::index');
$routes->get('/login',  'AuthController::index');
$routes->post('/login', 'AuthController::login');
$routes->get('/logout', 'AuthController::logout');

// ── Dashboard ────────────────────────────────────────────────
$routes->get('/dashboard', 'DashboardController::index');

// ── Alunos ───────────────────────────────────────────────────
$routes->group('alunos', static function ($routes) {
    $routes->get('/',                    'AlunosController::index');
    $routes->get('novo',                 'AlunosController::novo');
    $routes->post('salvar',              'AlunosController::salvar');
    $routes->get('editar/(:num)',        'AlunosController::editar/$1');
    $routes->post('atualizar/(:num)',    'AlunosController::atualizar/$1');
    $routes->get('ver/(:num)',           'AlunosController::ver/$1');
    $routes->post('excluir/(:num)',      'AlunosController::excluir/$1');
    $routes->get('buscar',              'AlunosController::buscar');
    $routes->post('registrar-acesso',   'AlunosController::registrarAcesso');
});

// ── Financeiro ───────────────────────────────────────────────
$routes->group('financeiro', static function ($routes) {
    $routes->get('/',                 'FinanceiroController::index');
    $routes->get('novo',              'FinanceiroController::novo');
    $routes->post('salvar',           'FinanceiroController::salvar');
    $routes->get('editar/(:num)',     'FinanceiroController::editar/$1');
    $routes->post('atualizar/(:num)', 'FinanceiroController::atualizar/$1');
    $routes->post('pagar/(:num)',     'FinanceiroController::pagar/$1');
    $routes->post('excluir/(:num)',   'FinanceiroController::excluir/$1');
    $routes->get('relatorio',         'FinanceiroController::relatorio');
    $routes->get('fluxo-caixa',       'FinanceiroController::fluxoCaixa');
});

// ── Treinos ──────────────────────────────────────────────────
$routes->group('treinos', static function ($routes) {
    $routes->get('/',                      'TreinosController::index');
    $routes->get('nova-ficha/(:num)',      'TreinosController::novaFicha/$1');
    $routes->post('salvar-ficha',          'TreinosController::salvarFicha');
    $routes->get('ver/(:num)',             'TreinosController::ver/$1');
    $routes->post('excluir/(:num)',        'TreinosController::excluir/$1');
    $routes->get('exercicios',             'TreinosController::exercicios');
    $routes->post('exercicios/salvar',     'TreinosController::salvarExercicio');
    $routes->get('imprimir/(:num)',        'TreinosController::imprimir/$1');
});

// ── Avaliações ───────────────────────────────────────────────
$routes->group('avaliacoes', static function ($routes) {
    $routes->get('/',                 'AvaliacoesController::index');
    $routes->get('nova/(:num)',       'AvaliacoesController::nova/$1');
    $routes->post('salvar',          'AvaliacoesController::salvar');
    $routes->get('ver/(:num)',        'AvaliacoesController::ver/$1');
    $routes->get('comparar/(:num)',   'AvaliacoesController::comparar/$1');
    $routes->post('excluir/(:num)',   'AvaliacoesController::excluir/$1');
    $routes->get('imprimir/(:num)',   'AvaliacoesController::imprimir/$1');
});

// ── Turmas ───────────────────────────────────────────────────
$routes->group('turmas', static function ($routes) {
    $routes->get('/',                 'TurmasController::index');
    $routes->get('nova',              'TurmasController::nova');
    $routes->post('salvar',          'TurmasController::salvar');
    $routes->get('editar/(:num)',     'TurmasController::editar/$1');
    $routes->post('atualizar/(:num)', 'TurmasController::atualizar/$1');
    $routes->get('ver/(:num)',        'TurmasController::ver/$1');
    $routes->post('inscrever',        'TurmasController::inscrever');
    $routes->post('remover-aluno',    'TurmasController::removerAluno');
    $routes->post('excluir/(:num)',   'TurmasController::excluir/$1');
});

// ── Acesso ───────────────────────────────────────────────────
$routes->group('acesso', static function ($routes) {
    $routes->get('/',                    'AcessoController::index');
    $routes->post('registrar',           'AcessoController::registrar');
    $routes->post('saida/(:num)',        'AcessoController::saida/$1');
    $routes->get('historico',            'AcessoController::historico');
    $routes->get('historico/(:num)',     'AcessoController::historicoAluno/$1');
    $routes->get('pendentes',            'AcessoController::pendentes');
    $routes->post('vincular',            'AcessoController::vincular');
});

// ── Webhooks de check-in (GymPass / TotalPass) ─────────────────
// Endpoints públicos chamados pelos servidores do parceiro — sem login,
// autenticidade garantida por assinatura/token validado em cada Service.
$routes->group('webhooks', static function ($routes) {
    $routes->post('gympass',   'WebhookController::gympass');
    $routes->post('totalpass', 'WebhookController::totalpass');
});

// ── CRM ──────────────────────────────────────────────────────
$routes->group('crm', static function ($routes) {
    $routes->get('/',                  'CrmController::index');
    $routes->get('aluno/(:num)',       'CrmController::aluno/$1');
    $routes->post('interacao',         'CrmController::salvarInteracao');
    $routes->get('aniversariantes',    'CrmController::aniversariantes');
    $routes->get('inativos',           'CrmController::inativos');
    $routes->get('vencimentos',        'CrmController::vencimentos');
});

// ── Produtos ─────────────────────────────────────────────────
$routes->group('produtos', static function ($routes) {
    $routes->get('/',                 'ProdutosController::index');
    $routes->get('novo',              'ProdutosController::novo');
    $routes->post('salvar',          'ProdutosController::salvar');
    $routes->get('editar/(:num)',     'ProdutosController::editar/$1');
    $routes->post('atualizar/(:num)', 'ProdutosController::atualizar/$1');
    $routes->post('excluir/(:num)',   'ProdutosController::excluir/$1');
    $routes->get('vitrine',           'ProdutosController::vitrine');
    $routes->get('vendas',            'ProdutosController::vendas');
    $routes->post('vender',          'ProdutosController::vender');
    $routes->get('estoque-baixo',     'ProdutosController::estoqueBaixo');
});

// ── Relatórios ───────────────────────────────────────────────
$routes->group('relatorios', static function ($routes) {
    $routes->get('/',          'RelatoriosController::index');
    $routes->get('alunos',     'RelatoriosController::alunos');
    $routes->get('financeiro', 'RelatoriosController::financeiro');
    $routes->get('acesso',     'RelatoriosController::acesso');
    $routes->get('turmas',     'RelatoriosController::turmas');
});

// ── Configurações ────────────────────────────────────────────
$routes->group('config', static function ($routes) {
    $routes->get('/',                       'ConfigController::index');
    $routes->post('academia',               'ConfigController::academia');
    $routes->get('planos',                  'ConfigController::planos');
    $routes->post('planos/salvar',          'ConfigController::salvarPlano');
    $routes->post('planos/excluir/(:num)',  'ConfigController::excluirPlano/$1');
    $routes->get('usuarios',               'ConfigController::usuarios');
    $routes->post('usuarios/salvar',        'ConfigController::salvarUsuario');
    $routes->get('integracoes',             'ConfigController::integracoes');
    $routes->post('integracoes/salvar/(:segment)', 'ConfigController::salvarIntegracao/$1');
});
