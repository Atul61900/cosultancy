<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TestPrepExamResource;
use App\Models\TestPrepExam;
use App\Models\TestPrepSetting;
use Illuminate\Http\JsonResponse;

class TestPrepController extends Controller
{
    /**
     * Page copy and every active test, shaped for the public page.
     */
    public function index(): JsonResponse
    {
        $settings = TestPrepSetting::current();
        $exams = TestPrepExam::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json([
            'eyebrow' => $settings->eyebrow,
            'heroTitle' => $settings->hero_title,
            'heroAccent' => $settings->hero_accent,
            'description' => $settings->description,
            'heroImage' => $settings->hero_image,
            'introEyebrow' => $settings->intro_eyebrow,
            'intro' => $settings->intro,
            'disclaimerTitle' => $settings->disclaimer_title,
            'disclaimer' => $settings->disclaimer,
            'ctaTitle' => $settings->cta_title,
            'ctaText' => $settings->cta_text,
            'exams' => TestPrepExamResource::collection($exams),
        ]);
    }
}
