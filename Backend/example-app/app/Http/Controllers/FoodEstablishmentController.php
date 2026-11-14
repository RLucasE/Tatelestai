<?php

namespace App\Http\Controllers;

use App\Enums\UserState;
use App\Http\Resources\FoodEstablishmentResource;
use App\Models\FoodEstablishment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FoodEstablishmentController extends Controller
{
    public function show(int $id): JsonResponse
    {
        $establishment = FoodEstablishment::with(['establishmentType', 'user:id,email'])->find($id);

        if (! $establishment) {
            return response()->json([
                'message' => 'Establecimiento no encontrado',
            ], 404);
        }

        return response()->json([
            'data' => (new FoodEstablishmentResource($establishment))->resolve(),
        ], 200);
    }

    public function getMyEstablishment(): JsonResponse
    {
        $user = Auth::user();
        $establishment = $user->foodEstablishment()->with('establishmentType')->first();
        if (! $establishment) {
            return response()->json([
                'message' => 'No establishment found for this user.',
            ], 404);
        }

        return response()->json($establishment);
    }

    public function updateMyEstablishment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'establishment_type_id' => 'required|integer|exists:establishment_types,id',
            'phone' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $user = Auth::user();
        $establishment = $user->foodEstablishment()->with('establishmentType')->first();
        if (! $establishment) {
            return response()->json([
                'message' => 'No establishment found for this user.',
            ], 404);
        }

        // Solo exigir re-verificación administrativa si cambian campos identitarios críticos
        $requiresVerification = $establishment->name !== $validated['name']
            || $establishment->address !== $validated['address']
            || (int) $establishment->establishment_type_id !== (int) $validated['establishment_type_id'];

        $updatePayload = [
            'name' => $validated['name'],
            'address' => $validated['address'],
            'establishment_type_id' => $validated['establishment_type_id'],
        ];

        if (array_key_exists('phone', $validated)) {
            $updatePayload['phone'] = $validated['phone'];
        }
        if (array_key_exists('description', $validated)) {
            $updatePayload['description'] = $validated['description'];
        }
        if (array_key_exists('latitude', $validated) && $validated['latitude'] !== null) {
            $updatePayload['latitude'] = $validated['latitude'];
        }
        if (array_key_exists('longitude', $validated) && $validated['longitude'] !== null) {
            $updatePayload['longitude'] = $validated['longitude'];
        }

        if ($requiresVerification) {
            $updatePayload['verification_status'] = 'pending';
            $user->state = UserState::WAITING_FOR_CONFIRMATION->value;
            $user->save();
        }

        $establishment->update($updatePayload);
        $establishment->load('establishmentType');

        return response()->json([
            'message' => $requiresVerification
                ? 'Establecimiento actualizado. Requiere nueva verificación administrativa.'
                : 'Información de contacto y ubicación actualizada correctamente.',
            'requires_verification' => $requiresVerification,
            'establishment' => $establishment,
        ]);
    }
}
