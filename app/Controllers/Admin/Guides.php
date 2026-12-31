<?php

namespace App\Controllers\Admin;

use App\Models\GuideModel;
use App\Models\NewsArticleModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Guides extends BaseAdminController
{
    private GuideModel $model;

    public function __construct()
    {
        $this->model = new GuideModel();
    }

    public function index()
    {
        return $this->render('admin/guides/index', [
            'title'  => 'Guides',
            'guides' => $this->model->orderBy('ordre')->orderBy('id')->findAll(),
        ]);
    }

    public function create()
    {
        return $this->render('admin/guides/form', ['title' => 'Nouveau guide', 'guide' => null]);
    }

    public function store()
    {
        $data = $this->formData();
        if (is_string($data)) {
            return redirect()->back()->withInput()->with('error', $data);
        }
        $data['slug'] = $this->uniqueSlug($this->model, NewsArticleModel::routeSlug($data['titre']) ?: 'guide');
        $id = $this->model->insert($data, true);

        return redirect()->to(base_url('admin/guides/' . $id . '/edit'))->with('success', 'Guide créé.');
    }

    public function edit(int $id)
    {
        return $this->render('admin/guides/form', ['title' => 'Modifier le guide', 'guide' => $this->findGuide($id)]);
    }

    public function update(int $id)
    {
        $this->findGuide($id);
        $data = $this->formData();
        if (is_string($data)) {
            return redirect()->back()->withInput()->with('error', $data);
        }
        // L'adresse de la page ne change pas : les liens déjà partagés restent valables.
        $this->model->update($id, $data);

        return redirect()->to(base_url('admin/guides/' . $id . '/edit'))->with('success', 'Guide enregistré.');
    }

    public function delete(int $id)
    {
        $this->findGuide($id);
        $this->model->delete($id);

        return redirect()->to(base_url('admin/guides'))->with('success', 'Guide supprimé.');
    }

    private function findGuide(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function formData(): array|string
    {
        $post = fn (string $key): string => trim((string) $this->request->getPost($key));
        if ($post('titre') === '' || $post('contenu') === '') {
            return 'Le titre et le contenu sont obligatoires.';
        }
        if (! isset(GuideModel::PARCOURS[$post('parcours')], GuideModel::LANGUES[$post('langue')])) {
            return 'Choisissez un thème et une langue.';
        }

        return [
            'titre'    => mb_substr(strip_tags($post('titre')), 0, 220),
            'resume'   => mb_substr(strip_tags($post('resume')), 0, 500),
            'parcours' => $post('parcours'),
            'langue'   => $post('langue'),
            'contenu'  => mb_substr($post('contenu'), 0, 100000),
            'statut'   => $post('statut') === 'publie' ? 'publie' : 'brouillon',
            'ordre'    => max(0, min(9999, (int) $post('ordre'))),
        ];
    }
}
