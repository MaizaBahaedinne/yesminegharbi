<?php

namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Model;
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

    /** Slug libre : ajoute -2, -3… si le titre existe déjà. */
    protected function uniqueSlug(Model $model, string $title): string
    {
        $base = url_title($title, '-', true) ?: 'sans-titre';
        $slug = $base;
        for ($i = 2; $model->where('slug', $slug)->countAllResults() > 0; $i++) {
            $slug = $base . '-' . $i;
        }

        return $slug;
    }

    protected function render(string $view, array $data = []): string
    {
        $db = \Config\Database::connect();
        $data['unread']        = $db->table('contact_messages')->where('is_read', 0)->countAllResults();
        $data['notifications'] = $db->table('contact_messages')->select('id, nom, message, created_at')->where('is_read', 0)->orderBy('created_at', 'DESC')->limit(5)->get()->getResultArray();
        $reviews = new \App\Models\CareerReviewModel();
        $data['toReview']      = $reviews->where('status', 'pending')->countAllResults();
        $data['reviewNotes']   = $data['toReview'] ? $reviews->listing('pending', 5) : [];
        $data['content'] = view($view, $data);
        return view('admin/layouts/main', $data);
    }
}
