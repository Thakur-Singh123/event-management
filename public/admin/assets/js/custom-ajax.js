//Delete admin page section
$(document).ready(function() {
    //Delete Event record
    $('body').on('click', '.delete_event_record', function(event) {
        event.preventDefault();
        //Get data attribute
        var event_id = $(this).data('event_id');    
        //Delete through sweet alert
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this event!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                //Call ajax
                $.ajax({
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: base_url+'/organizer/delete-event',  
                    data: { 
                        event_id: event_id 
                    },
                    //Show success message
                    success: function(response) {
                        Swal.fire({
                            title: "Deleted!",
                            text: "Event deleted successfully.",
                            icon: "success"
                        }).then(() => {
                            location.reload();
                        });
                    },
                });
            }
        });
    });

     //Approve Event
    $('body').on('click', '.approved_status', function(event) {
        event.preventDefault();
        var event_id = $(this).data('approved_id');
        var status = $(this).data('status');

        Swal.fire({
            title: "Are you sure?",
            text: "You want to approve this event!",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#28a745",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Approve it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                     headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: base_url + '/admin/update-status',
                    data: { 
                        id: event_id,
                        status: status
                    },
                    //Show success message
                    success: function(response) {
                        Swal.fire({
                            title: "Approved!",
                            text: "Event approved successfully.",
                            icon: "success"
                        }).then(() => {
                            location.reload();
                        });
                    },
                });
            }
        });
    });

    //Reject Event
    $('body').on('click', '.reject_status', function(event) {
        event.preventDefault();
        var event_id = $(this).data('reject_id');
        var status = $(this).data('status');

        Swal.fire({
            title: "Are you sure?",
            text: "You want to reject this event!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#dc3545",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Yes, Reject it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: base_url + '/admin/update-status',
                    data: { 
                        id: event_id,
                        status: status
                    },
                    //Show success message
                    success: function(response) {
                        Swal.fire({
                            title: "Rejected!",
                            text: "Event rejected successfully.",
                            icon: "success"
                        }).then(() => {
                            location.reload();
                        });
                    },
                });
            }
        });
    });
});

