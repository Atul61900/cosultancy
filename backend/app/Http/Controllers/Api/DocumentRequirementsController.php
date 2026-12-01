<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequirement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DocumentRequirementsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $country = (string) $request->input('country', '');
        $level = (string) $request->input('level', '');

        $requirements = DocumentRequirement::query()
            ->active()
            ->when($country !== '', fn ($query) => $query->where('country', $country))
            ->when($level !== '', fn ($query) => $query->where('study_level', $level))
            ->get();

        return response()->json($requirements);
    }
}
