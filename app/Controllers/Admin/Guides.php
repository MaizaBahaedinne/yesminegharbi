<?php

namespace App\Controllers\Admin;

use App\Libraries\CvTranslator;
use App\Libraries\GuideText;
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
        $groups = [];
        foreach ($this->model->orderBy('ordre')->orderBy('id')->findAll() as $guide) {
            $groups[$guide['slug']][$guide['langue']] = $guide;
        }

        return $this->render('admin/guides/index', ['title' => 'Guides', 'groups' => $groups]);
    }

    public function create()
    {
        return $this->render('admin/guides/form', ['title' => 'Nouveau guide', 'guide' => null, 'versions' => []]);
    }

    public function store()
    {
        $data   = $this->formData();
        $langue = (string) $this->request->getPost('langue');
        if (! isset(GuideModel::LANGUES[$langue])) {
            $data = 'Choisissez une langue.';
        }
        if (is_string($data)) {
            return redirect()->back()->withInput()->with('error', $data);
        }
        $data['langue'] = $langue;
        $data['slug']   = $this->uniqueSlug($this->model, NewsArticleModel::routeSlug($data['titre']) ?: 'guide');
        $id = $this->model->insert($data, true);

        return redirect()->to(base_url('admin/guides/' . $id . '/edit'))->with('success', 'Guide créé. Vous pouvez maintenant ajouter les autres langues.');
    }

    /** Ajoute une langue en brouillon : traduction automatique si le service répond, sinon copie du texte d'origine. */
    public function addLanguage(int $id, string $langue)
    {
        $source = $this->findGuide($id);
        if (! isset(GuideModel::LANGUES[$langue])) {
            throw PageNotFoundException::forPageNotFound();
        }
        $existing = $this->model->where(['slug' => $source['slug'], 'langue' => $langue])->first();
        if ($existing) {
            return redirect()->to(base_url('admin/guides/' . $existing['id'] . '/edit'));
        }

        set_time_limit(180);
        $new     = ['langue' => $langue, 'statut' => 'brouillon'] + array_intersect_key($source, array_flip(['slug', 'titre', 'resume', 'parcours', 'ordre', 'contenu']));
        $message = 'Version ajoutée en brouillon, avec le texte d’origine à traduire.';
        if (CvTranslator::isConfigured()) {
            $translate = static fn (array $texts): ?array => (new CvTranslator())->texts($texts, $source['langue'], $langue);
            $head      = $translate([$source['titre'], $source['resume'] ?: '-']);
            $contenu   = $head === null ? null : GuideText::translate($source['contenu'], $translate);
            if ($contenu !== null) {
                $new = ['titre' => mb_substr($head[0], 0, 220), 'resume' => $source['resume'] ? mb_substr($head[1], 0, 500) : '', 'contenu' => $contenu] + $new;
                $message = 'Version traduite automatiquement et enregistrée en brouillon. Relisez-la avant de la publier.';
            }
        }

        return redirect()->to(base_url('admin/guides/' . $this->model->insert($new, true) . '/edit'))->with('success', $message);
    }

    public function edit(int $id)
    {
        $guide = $this->findGuide($id);

        return $this->render('admin/guides/form', [
            'title'    => 'Modifier le guide',
            'guide'    => $guide,
            'versions' => array_column($this->model->where('slug', $guide['slug'])->findAll(), null, 'langue'),
        ]);
    }

    public function update(int $id)
    {
        $guide = $this->findGuide($id);
        $data  = $this->formData();
        if (is_string($data)) {
            return redirect()->back()->withInput()->with('error', $data);
        }
        // L'adresse de la page ne change pas : les liens déjà partagés restent valables.
        $this->model->update($id, $data);
        // Le thème et la position valent pour toutes les langues.
        $this->model->where('slug', $guide['slug'])->set(['parcours' => $data['parcours'], 'ordre' => $data['ordre']])->update();

        return redirect()->to(base_url('admin/guides/' . $id . '/edit'))->with('success', 'Guide enregistré.');
    }

    public function delete(int $id)
    {
        $this->findGuide($id);
        $this->model->delete($id);

        return redirect()->to(base_url('admin/guides'))->with('success', 'Version supprimée.');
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
        if (! isset(GuideModel::PARCOURS[$post('parcours')])) {
            return 'Choisissez un thème.';
        }

        return [
            'titre'    => mb_substr(strip_tags($post('titre')), 0, 220),
            'resume'   => mb_substr(strip_tags($post('resume')), 0, 500),
            'parcours' => $post('parcours'),
            'contenu'  => mb_substr($post('contenu'), 0, 100000),
            'statut'   => $post('statut') === 'publie' ? 'publie' : 'brouillon',
            'ordre'    => max(0, min(9999, (int) $post('ordre'))),
        ];
    }
}
