<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    //Function for all events
    public function all_events() {
        //Get events
        $all_events = Event::OrderBy('ID','DESC')->get();
        return view('admin.events.all-events', compact('all_events'));
    }

    //Function for event status update
    public function update_status(Request $request) {
        //Get event status for ajax request
        $event_id = $request->id;
        $status = $request->status;
        //Update status
        $update_event_status = Event::where('id', $event_id)->update([
            'status' => $request->status,
        ]);
        //Check event status updated or not 
        if($update_event_status) {
            return back()->with('success','Event status updated successfully');
        } else {
            return back()->with('unsuccess','Opps something went wrong!');
        }
    }
}
