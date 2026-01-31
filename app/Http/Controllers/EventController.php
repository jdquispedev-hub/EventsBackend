<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use App\Models\Events;

use Illuminate\Http\Request;

class EventController extends Controller
{

// {
//   "id": 1,
//   "title": "Gran Concierto de Grupo 5",
//   "description": "El mejor evento de cumbia en Tacna...",
//   "date": "2026-02-14",
//   "time": "20:00",
//   "location": "Parque Perú",
//   "price": 50.00,
//   "image_url": "https://midominio.com/poster.jpg",
//   "category": "Concierto",
//   "priority": 10
// }

    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     Log::info('EventController@index');

    // }

    public function GetEvents()
    {
        Log::info('EventController:GetEvents');
        // EXTRAER EVENTOS de la tabla events 
        try {
            $events = Events::all();
            Log::info('EventController:GetEvents:events', ['events' => $events]);
            return response()->json($events);
        } catch (\Exception $e) {
            Log::error('EventController:GetEvents:error', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Log::info('request', ['request' => $request->all()]);
        try {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'datetime' => 'required',
            'location' => 'required',
            'price' => 'required',
            'image_url' => 'required',
            'category' => 'required',
            'priority' => 'required'
        ]);

        $event = new Events();
        $event->title = $request->title;
        $event->description = $request->description;
        $event->datetime = $request->datetime;
        $event->location = $request->location;
        $event->price = $request->price;
        $event->image_url = $request->image_url;
        $event->category = $request->category;
        $event->priority = $request->priority;
        $event->save();
        
        return response()->json($event);
        } catch (\Exception $e) {
            Log::error('EventController:store:error', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $request->validate([
                'title' => 'required',
                'description' => 'required',
                'datetime' => 'required',
                'location' => 'required',
                'price' => 'required',
                'image_url' => 'required',
                'category' => 'required',
                'priority' => 'required'
            ]);

            $event = Events::find($id);
            $event->title = $request->title;
            $event->description = $request->description;
            $event->datetime = $request->datetime;
            $event->location = $request->location;
            $event->price = $request->price;
            $event->image_url = $request->image_url;
            $event->category = $request->category;
            $event->priority = $request->priority;
            $event->save();
            
            return response()->json($event);
        } catch (\Exception $e) {
            Log::error('EventController:update:error', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $event = Events::find($id);
            $event->delete();
            
            return response()->json(['message' => 'Event deleted successfully']);
        } catch (\Exception $e) {
            Log::error('EventController:destroy:error', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
