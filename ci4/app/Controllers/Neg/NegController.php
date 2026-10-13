<?php

declare(strict_types=1);

namespace App\Controllers\Neg;

use App\Controllers\BaseController;

abstract class NegController extends BaseController
{
    /**
     * @param array<string, mixed> $data
     */
    protected function shell(string $title, string $subMenu, string $view, array $data = [], string $menu = 'neg', string $pageScript = '')
    {
        return view('layout/shell', [
            'title'      => $title,
            'menu'       => $menu,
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

    protected function errorText(): string
    {
        return 'Revise el formulario. ' . implode(' ', $this->validator->getErrors());
    }

    protected function actor(): int
    {
        return (int) session()->get('usuario');
    }
}
