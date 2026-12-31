<?php

namespace App\Models;

use CodeIgniter\Model;

class GuideModel extends Model
{
    /** Thèmes, dans l'ordre d'affichage, avec leur icône. Libellés : Language/xx/Guides.php. */
    public const PARCOURS = ['linkedin' => 'link', 'emploi' => 'target', 'cv' => 'file', 'entretien' => 'chat', 'apprendre' => 'cap'];
    public const LANGUES  = ['fr' => 'Français', 'en' => 'English', 'ar' => 'العربية'];

    protected $table         = 'guides';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['slug', 'titre', 'resume', 'parcours', 'langue', 'contenu', 'statut', 'ordre'];
    protected $useTimestamps = true;

    /** Un guide publié par sujet, dans la langue demandée ou, à défaut, dans une autre. */
    public function published(string $locale): array
    {
        $guides = [];
        foreach ($this->where('statut', 'publie')->orderBy('ordre')->orderBy('id')->findAll() as $guide) {
            $guides[$guide['slug']][] = $guide;
        }

        return array_values(array_map(static fn (array $versions): array => self::pick($versions, $locale), $guides));
    }

    /** Version à afficher : la langue demandée, sinon le français, sinon la première disponible. */
    public static function pick(array $versions, string $locale): ?array
    {
        $byLanguage = array_column($versions, null, 'langue');

        return $byLanguage[$locale] ?? $byLanguage['fr'] ?? reset($byLanguage) ?: null;
    }
}
