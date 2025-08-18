@extends('organizer.layouts.master')
@section('content')
<div class="container">
   <div class="page-inner">
      <div class="row">
         <div class="col-md-12">
            <h4 class="card-title">All Events</h4>
            <div class="card">
               <div class="card-header">
                  <div class="d-flex align-items-center">
                     <!-- <h4 class="card-title">Add Row</h4> -->
                     <a href="{{ url('organizer/event-create') }}" class="btn btn-primary btn-round ms-auto"><i class="fa fa-plus"></i>  Create event</a>
                  </div>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table id="add-row" class="display table table-striped table-hover">
                        <thead>
                           <tr>
                              <th>Sr. No</th>
                              <th>Title</th>
                              <th>Description</th>
                              <th>Start Date</th>
                              <th>Ednd Date</th>
                              <th>Status</th>
                              <th style="width: 10%">Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           @php $count = 1; @endphp
                           <!--Get events-->
                           @foreach ($all_events as $event)
                           <tr>
                              <td>{{ $count++ }}.</td>
                              <td>{{ $event->title ?? '-' }}</td>
                              <td>{!! $event->desc ?? '-' !!}</td>
                              <td>
                                 {{ \Carbon\Carbon::parse($event->start_date)->format('j M Y') }}
                              </td>
                              <td>
                                 {{ \Carbon\Carbon::parse($event->end_date)->format('j M Y') }}
                              </td>
                              <td 
                                 class="
                                    @if($event->status == 'Approved') text-success 
                                    @elseif($event->status == 'Rejected') text-danger 
                                    @else text-warning 
                                    @endif
                                 ">
                                 {{ ucfirst($event->status) }}
                              </td>
                              <td>
                                 <div class="form-button-action">
                                    <a href="{{ url('organizer/edit-event', $event->id) }}" class="icon-button edit-btn custom-tooltip" data-tooltip="Edit"><i class="fa fa-edit"></i></a>
                                    <a class="icon-button delete-btn delete_event_record custom-tooltip" data-event_id="{{ $event->id }}" data-tooltip="Delete"><i class="fa fa-trash"></i></a>
                                 </div>
                              </td>
                           </tr>
                           @endforeach
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection