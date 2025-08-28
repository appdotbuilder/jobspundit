<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ToolsController extends Controller
{
    /**
     * Display the tools index page.
     */
    public function index()
    {
        return Inertia::render('tools/index');
    }

    /**
     * Display the specified tool.
     */
    public function show(string $tool)
    {
        // Map tool names to page components
        $toolPages = [
            'cover-letter' => 'tools/cover-letter',
            'dp-maker' => 'tools/dp-maker',
            'resume-builder' => 'tools/resume-builder',
        ];

        if (!isset($toolPages[$tool])) {
            abort(404);
        }

        return Inertia::render($toolPages[$tool]);
    }
}