@extends('organizer.layouts.master')
@section('content')
<div class="container">
   <div class="page-inner">
      <div class="row">
         <div class="col-md-12">
            <!--success message-->
            @include('organizer.notification')
            <div class="card">
               <div class="card-header">
                  <div class="card-title">Edit Event</div>
               </div>
               <div class="card-body">
                  <form action="{{ route('organizer.event.update', $event_detail->id) }}" method="POST" enctype="multipart/form-data">
                     @csrf
                     <div class="row">
                        <!-- Left side -->
                        <div class="col-md-6">
                           <div class="form-group mb-3">
                              <label for="title" class="@error('title') is-invalid @enderror">Title</label>
                              <input type="text" name="title" value="{{ $event_detail->title }}" class="form-control" placeholder="Enter title">
                               @error('title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                           <div class="form-group mb-3">
                              <label for="desc" class="@error('desc') is-invalid @enderror">Description</label>
                              <textarea class="form-control" id="summernote" name="desc">{!! $event_detail->desc !!}"</textarea>
                               @error('desc')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <!-- Right side -->
                        <div class="col-md-6">
                           <div class="form-group mb-3">
                              <label for="start_date" class="@error('start_date') is-invalid @enderror">Start Date</label>
                              <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $event_detail->start_date) }}">
                                @error('start_date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                           <div class="form-group mb-3">
                              <label for="end_date" class="@error('end_date') is-invalid @enderror">End Date</label>
                              <input type="date" name="end_date" class="form-control" value="{{ old('start_date', $event_detail->end_date) }}">
                               @error('end_date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                           <div class="form-group mb-3">
                              <label for="status">Status</label>
                              <input type="status" name="status" class="form-control" selected disabled value="{{ old('status', $event_detail->status) }}">
                           </div>
                        </div>
                     </div>
                     <hr>
                     <div id="sessions">
                        @foreach($event_detail->sessions_detail as $index => $session)
                        <div class="session row mb-2">
                           <div class="col-md-4">
                              <label for="session_title">Title</label>
                              <input type="text" 
                                 name="sessions[{{ $index }}][session_title]" 
                                 value="{{ $session->session_title }}" 
                                 class="form-control" 
                                 placeholder="Session Title">
                           </div>
                           <div class="col-md-3">
                               <label for="session_start">Session Start</label>
                              <input type="time" 
                                 name="sessions[{{ $index }}][session_start]" 
                                 value="{{ $session->session_start }}" 
                                 class="form-control">
                           </div>
                           <div class="col-md-3">
                              <label for="session_end">Session End</label>
                              <input type="time" 
                                 name="sessions[{{ $index }}][session_end]" 
                                 value="{{ $session->session_end }}" 
                                 class="form-control">
                           </div>
                           <div class="col-md-2">
                              <button type="button" class="btn btn-danger remove-session">X</button>
                           </div>
                        </div>
                        @endforeach
                     </div>
                     <button type="button" id="addSession" class="btn btn-sm btn-primary">+ Add Session</button>
                     <br><br>
                     <div class="card-action">
                        <button type="submit" class="btn btn-success">Update</button>
                        <button type="reset" class="btn btn-danger">Cancel</button>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<script>
   document.getElementById('addSession').addEventListener('click', function () {
       let index = document.querySelectorAll('#sessions .session').length;
       let html = `
       <div class="session row mb-2">
           <div class="col-md-4">
               <input type="text" name="sessions[${index}][session_title]" class="form-control" placeholder="Session Title">
           </div>
           <div class="col-md-3">
               <input type="time" name="sessions[${index}][session_start]" class="form-control">
           </div>
           <div class="col-md-3">
               <input type="time" name="sessions[${index}][session_end]" class="form-control">
           </div>
           <div class="col-md-2">
               <button type="button" class="btn btn-danger remove-session">X</button>
           </div>
       </div>
       `;
       document.getElementById('sessions').insertAdjacentHTML('beforeend', html);
   });
   
   document.addEventListener('click', function(e){
       if(e.target.classList.contains('remove-session')){
           e.target.closest('.session').remove();
       }
   });
   
   
</script>
@endsection