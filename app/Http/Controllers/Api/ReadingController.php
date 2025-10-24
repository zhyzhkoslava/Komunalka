<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReadingRequest;
use App\Http\Requests\UpdateReadingRequest;
use Illuminate\Http\JsonResponse;
use App\Models\{Meter, Reading};
use Illuminate\Support\Facades\Storage;

class ReadingController extends Controller
{
    public function index(Meter $meter): JsonResponse
    {
        $readings = $meter->readings()
            ->orderByDesc('date')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $readings,
        ]);
    }

    public function store(StoreReadingRequest $request, Meter $meter): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('readings', 'public');
        }

        $lastReading = $meter->readings()->latest('date')->first();
        $data['difference'] = $lastReading
            ? $data['value'] - $lastReading->value
            : 0;

        $reading = $meter->readings()->create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Показання збережено.',
            'data' => $reading,
        ], 201);
    }

    public function show(Reading $reading): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $reading,
        ]);
    }

    public function update(UpdateReadingRequest $request, Reading $reading): JsonResponse
    {
        $lastReading = Reading::where('meter_id', $reading->meter_id)
            ->orderByDesc('date')
            ->first();

        if ($reading->id !== $lastReading->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Можна редагувати лише останнє показання.',
            ], 403);
        }

        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($reading->photo) {
                Storage::disk('public')->delete($reading->photo);
            }
            $data['photo'] = $request->file('photo')->store('readings', 'public');
        }

        $reading->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Показання оновлено.',
            'data' => $reading,
        ]);
    }

    public function destroy(Reading $reading): JsonResponse
    {
        $lastReading = Reading::where('meter_id', $reading->meter_id)
            ->orderByDesc('date')
            ->first();

        if ($reading->id !== $lastReading->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Видаляти можна лише останнє показання.',
            ], 403);
        }

        if ($reading->photo) {
            Storage::disk('public')->delete($reading->photo);
        }

        $reading->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Показання видалено.',
        ]);
    }
}
