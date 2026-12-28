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
        $db = \Config\Database::connect();
        $data['unread']        = $db->table('contact_messages')->where('is_read', 0)->countAllResults();
        $data['notifications'] = $db->table('contact_messages')->select('id, nom, message, created_at')->where('is_read', 0)->orderBy('created_at', 'DESC')->limit(5)->get()->getResultArray();
        $data['content'] = view($view, $data);
        return view('admin/layouts/main', $data);
    }
}
