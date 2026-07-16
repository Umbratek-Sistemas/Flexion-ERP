<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $helpers = ['url', 'form', 'text', 'acesso'];
    protected $session;
    protected $usuarioLogado = null;

    public function initController(
        RequestInterface  $request,
        ResponseInterface $response,
        LoggerInterface   $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->session      = \Config\Services::session();
        $this->usuarioLogado = $this->session->get('usuario');
    }

    protected function requireLogin(): void
    {
        if (!$this->session->get('usuario_id')) {
            header('Location: ' . base_url('login'));
            exit;
        }
    }

    protected function hasPermission(string $perfil): bool
    {
        $user = $this->session->get('usuario');
        if (!$user) return false;
        $hierarquia = ['admin' => 4, 'financeiro' => 3, 'professor' => 2, 'recepcionista' => 1];
        $nivelUser  = $hierarquia[$user['perfil']] ?? 0;
        $nivelReq   = $hierarquia[$perfil]         ?? 99;
        return $nivelUser >= $nivelReq;
    }

    protected function jsonSuccess(array $data = [], string $msg = 'OK'): ResponseInterface
    {
        return $this->response->setJSON([
            'status'  => 'success',
            'message' => $msg,
            'data'    => $data,
        ]);
    }

    protected function jsonError(string $msg, int $code = 400): ResponseInterface
    {
        return $this->response
            ->setStatusCode($code)
            ->setJSON(['status' => 'error', 'message' => $msg]);
    }
}
