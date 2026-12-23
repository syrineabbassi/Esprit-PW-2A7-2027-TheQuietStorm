<?php
require_once __DIR__ . '/../helpers/app.php';

/**
 * Classe parente des contrôleurs : lit l'espace (front/back), l'action demandée,
 * contrôle l'accès, puis appelle la méthode qui porte le nom de l'action.
 */
abstract class BaseController
{
    protected string $space;   // 'front' (utilisateur) ou 'back' (administrateur)
    protected string $action;
    protected int $id;         // identifiant lu dans l'URL (?id=...)
    protected int $uid;        // utilisateur connecté

    public function __construct()
    {
        requireLogin();
        $this->space = ($_GET['space'] ?? 'front') === 'back' ? 'back' : 'front';
        if ($this->space === 'back') {
            requireAdmin();
        } else {
            requireModuleAccess('evenements');
        }
        $this->uid = (int) currentUser()['id'];
        $this->action = (string) ($_GET['action'] ?? 'index');
        $this->id = (int) ($_GET['id'] ?? 0);
    }

    /** Actions autorisées pour l'espace courant. */
    abstract protected function allowedActions(): array;

    /** Point d'entrée : vérifie que l'action est autorisée puis l'exécute. */
    public function handle(): void
    {
        if (!in_array($this->action, $this->allowedActions(), true)) {
            fail(404, 'Page introuvable.');
        }
        $this->{$this->action}();
    }

    /** Vrai si le fichier courant est la page demandée (évite de lancer le contrôleur quand on l'inclut). */
    public static function isEntryPoint(string $file): bool
    {
        return realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === realpath($file);
    }
}
