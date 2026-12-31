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

    public function published(): array
    {
        return $this->where('statut', 'publie')->orderBy('ordre')->orderBy('id')->findAll();
    }
}
