<?php

declare(strict_types=1);

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Models/MenuModel.php';

class MenuController extends Controller
{
    private MenuModel $menuModel;

    public function __construct()
    {
        $this->menuModel = new MenuModel();
    }

    public function index(): void
    {
        $items = $this->menuModel->getAll();

        $this->view('menu/index', [
            'title' => 'Menu Sushi 🍣',
            'items' => $items,
        ]);
    }
}
