@extends('admin.layouts.master')
@section('content')
<div class="container">
   <div class="page-inner">
      <div class="row">
         <div class="col-md-12">
            <h4 class="card-title">All Events</h4>
            <div class="card">
               <div class="card-header">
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
                              <th>End Date</th>
                              <th>Status</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           @php $count = 1; @endphp
                           @foreach ($all_events as $event)
                           <tr id="event_row_{{ $event->id }}">
                              <td>{{ $count++ }}.</td>
                              <td>{{ $event->title ?? '-' }}</td>
                              <td>{!! $event->desc ?? '-' !!}</td>
                              <td>{{ \Carbon\Carbon::parse($event->start_date)->format('j M Y') }}</td>
                              <td>{{ \Carbon\Carbon::parse($event->end_date)->format('j M Y') }}</td>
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
                                 <button class="btn btn-success btn-sm approved_status" data-approved_id="{{ $event->id }}" data-status="Approved">Approve</button>
                                 <button class="btn btn-danger btn-sm reject_status" data-reject_id="{{ $event->id }}" data-status="Reject">Reject</button>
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