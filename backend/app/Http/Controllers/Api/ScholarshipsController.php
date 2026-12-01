<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScholarshipsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $country = (string) $request->input('country', '');
        $level = (string) $request->input('level', '');
        $subject = (string) $request->input('subject', '');

        $scholarships = Scholarship::query()
            ->active()
            ->when($country !== '', fn ($query) => $query->where('country', $country))
            ->when($level !== '', fn ($query) => $query->where('study_level', $level))
            ->when($subject !== '' && strtolower($subject) !== 'any', fn ($query) => $query->where(function ($nested) use ($subject) {
                $nested->where('subject', 'Any')->orWhere('subject', $subject);
            }))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json($scholarships);
    }
}
