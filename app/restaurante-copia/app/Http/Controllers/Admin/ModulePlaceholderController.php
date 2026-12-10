<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\RoleAccess;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ModulePlaceholderController extends Controller
{
    public function show(Request $request, string $module): View
    {
        $modules = RoleAccess::modules();

        abort_unless(isset($modules[$module]) && $module !== 'dashboard', 404);

        $definition = $modules[$module];
        $user = $request->user();

        // Defense in depth (route middleware should already enforce this).
        if (! RoleAccess::canAccess($module, $user?->role?->slug)) {
            abort(403, 'No tienes permisos para acceder a este módulo.');
        }

        return view('admin.modules.placeholder', [
            'moduleKey' => $module,
            'module' => $definition,
            'user' => $user,
        ]);
    }
}
