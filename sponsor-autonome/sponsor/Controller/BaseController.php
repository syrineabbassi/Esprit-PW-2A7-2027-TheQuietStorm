<?php
require_once __DIR__ . '/../helpers/app.php';

abstract class BaseController
{
    protected string $space;
    protected string $action;
    protected int $id;
    protected int $uid;

    public function __construct()
    {
        requireLogin();
        $this->space = ($_GET['space'] ?? 'front') === 'back' ? 'back' : 'front';
        if ($this->space === 'back') {
            requireAdmin();
        }
        $this->uid = (int) currentUser()['id_user'];
        $this->action = (string) ($_GET['action'] ?? 'index');
        $this->id = (int) ($_GET['id'] ?? 0);
    }

    abstract protected function allowedActions(): array;

    public function handle(): void
    {
        if (!in_array($this->action, $this->allowedActions(), true)) {
            fail(404, 'Page introuvable.');
        }
        $this->{$this->action}();
    }

    public static function isEntryPoint(string $file): bool
    {
        return realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === realpath($file);
    }
}
