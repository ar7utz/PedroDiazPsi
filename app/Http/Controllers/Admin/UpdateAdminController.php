<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UpdateAdminController extends Controller
{
    public function __invoke(Request $request, SiteContent $siteContent): RedirectResponse
    {
        $rules = [];

        foreach ($siteContent->sections() as $sectionKey => $section) {
            foreach ($section['fields'] as $fieldKey => $definition) {
                $key = "$sectionKey.$fieldKey";

                if ($definition['type'] === 'image') {
                    $rules["files.$key"] = ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'];
                    $rules["remove.$key"] = ['sometimes', 'boolean'];

                    continue;
                }

                $rules["content.$key"] = $definition['type'] === 'email'
                    ? ['nullable', 'email', 'max:254']
                    : ['nullable', 'string', 'max:10000'];
            }
        }

        $validated = $request->validate($rules);
        $changed = $siteContent->update(
            $validated['content'] ?? [],
            $request->file('files', []),
            $validated['remove'] ?? [],
        );

        return redirect()
            ->route('Admin.PainelAdmPainel')
            ->with('ok', $changed ? 'Alterações salvas.' : 'Nenhuma alteração foi necessária.');
    }
}
