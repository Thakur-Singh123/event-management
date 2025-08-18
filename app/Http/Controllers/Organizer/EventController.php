<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventSession;
use Auth;

class EventController extends Controller
{

    //Function for create event 
    public function create_event() {
        return view('organizer.events.add-new-event');
    }

    //Organizer create event
    public function submit_event(Request $request) {
        //Validate inputs fileds
        $request->validate([
            'title' => 'required|string',
            'desc' => 'required|string',
            'start_date' => 'required|string',
            'end_date' => 'required|string',
        ]);
        $event = Event::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'desc' => $request->desc,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'Pending',
        ]);

        //Get seesion request for inputs
        foreach($request->sessions as $session) {
            //Create eventsession
            EventSession::create([
                'event_id' => $event->id,
                'session_title' => $session['session_title'],
                'session_start' => $session['session_start'],
                'session_end' => $session['session_end'],
            ]);
        }

        return redirect()->back()->with('success','Event created successfully, waiting for approval!');
    }

    //Function for all events
    public function all_events() {
        //Get events
        $all_events = Event::OrderBy('ID','DESC')->get();
        return view('organizer.events.all-events', compact('all_events'));
    }

    //Function for edit event
    public function edit_event($id) {
        //Get event
        $event_detail = Event::with('sessions_detail')->find($id);
        //echo "<pre>"; print_r($event_detail->toArray());exit;
        return view('organizer.events.edit-event', compact('event_detail'));
    }

   //Function for update event
    public function update_event(Request $request, $id) {
        //Update event
        Event::where('id', $id)->update([
            'title' => $request->title,
            'desc' => $request->desc,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'Pending',
        ]);

        //Delete old sessions
        EventSession::where('event_id', $id)->delete();
        //Check sessions exist or not
        if ($request->has('sessions')) {
            foreach ($request->sessions as $session) {
                //Create event
                EventSession::create([
                    'event_id'      => $id,
                    'session_title'  => $session['session_title'] ?? null,
                    'session_start' => $session['session_start'] ?? null,
                    'session_end'   => $session['session_end'] ?? null,
                ]);
            }
        }
        return redirect()->back()->with('success', 'Event updated successfully.');
    }

    //Function for delete event
    public function delete_event(Request $request) {
        //Get ajax request for event id
        $event_id = $request->event_id;
        //Delete event recod
        $is_delete_event = Event::where('id',$event_id)->delete();
        //Check if event deleted or not
        if ($is_delete_event) {
            //Delete event session
            EventSession::where('event_id', $event_id)->delete();
            return redirect()->back()->with('success', 'Event updated successfully.');
        } else {
            return redirect()->back()->with('unsuccess', 'Opps something went wrong!');
        }
    }
}
