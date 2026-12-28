<?php

namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseAdminController extends Controller
{
    protected $helpers = ['url', 'form', 'text', 'admin'];

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
    }

    protected function render(string $view, array $data = []): string
    {
        $data['unread']  = \Config\Database::connect()->table('contact_messages')->where('is_read', 0)->countAllResults();
        $data['content'] = view($view, $data);
        return view('admin/layouts/main', $data);
    }
}
