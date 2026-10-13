<?php

declare(strict_types=1);

namespace App\Controllers\Core;

use App\Controllers\BaseController;

abstract class CoreController extends BaseController
{
    /**
     * @param array<string, mixed> $data
     */
    protected function shell(string $title, string $subMenu, string $view, array $data = [], string $pageScript = '')
    {
        return view('layout/shell', [
            'title'      => $title,
            'menu'       => 'core',
            'sub_menu'   => $subMenu,
            'view'       => $view,
            'data'       => $data,
            'pageScript' => $pageScript,
        ]);
    }

    protected function failBack(string $message)
    {
        return redirect()->back()->withInput()->with('eerror', $message);
    }
}
