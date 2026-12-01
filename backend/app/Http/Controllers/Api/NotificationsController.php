<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Booking;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user('sanctum');

        $notifications = [];

        foreach (Booking::query()->where('user_id', $user->id)->where('status', '!=', Booking::STATUS_PENDING)->get() as $booking) {
            $notifications[] = [
                'id' => 'booking-'.$booking->id,
                'type' => 'booking',
                'title' => 'Consultation update',
                'message' => 'Your consultation request for '.($booking->preferred_date?->format('Y-m-d') ?? 'your chosen date').' is now '.$booking->status.'.',
                'created_at' => $booking->updated_at?->toIso8601String(),
            ];
        }

        foreach (Application::query()->where('user_id', $user->id)->where('status', '!=', Application::STATUS_SUBMITTED)->get() as $application) {
            $notifications[] = [
                'id' => 'application-'.$application->id,
                'type' => 'application',
                'title' => 'Application update',
                'message' => 'Your application'.($application->course_slug ? ' for '.$application->course_slug : '').' is now '.$application->status.'.',
                'created_at' => $application->updated_at?->toIso8601String(),
            ];
        }

        foreach (Document::query()->where('user_id', $user->id)->whereNotNull('reviewed_at')->get() as $document) {
            $notifications[] = [
                'id' => 'document-'.$document->id,
                'type' => 'document',
                'title' => 'Document review update',
                'message' => 'Your document "'.$document->document_name.'" was marked as '.str_replace('_', ' ', (string) $document->status).'.',
                'created_at' => $document->reviewed_at?->toIso8601String(),
            ];
        }

        usort($notifications, fn (array $a, array $b): int => strcmp((string) ($b['created_at'] ?? ''), (string) ($a['created_at'] ?? '')));

        return response()->json(array_slice($notifications, 0, 20));
    }
}
