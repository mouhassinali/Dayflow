<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

abstract class AppController extends Controller
{
    /**
     * Render an Inertia page.
     *
     * @param string $component
     * @param array $data
     * @return \Inertia\Response
     */
    protected function page(string $component, array $data = [])
    {
        return Inertia::render($component, $data);
    }
}
