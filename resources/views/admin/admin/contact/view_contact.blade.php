@foreach($contact as $contacts)
<div class="modal fade" id="contacts-info{{$contacts->id}}">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Viewing <strong>{{$contacts->name}}</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Name" class="col-form-label">Name</label>
                            <div class="col-sm-10">
                                <p>{{$contacts->name}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Email" class="col-form-label">Email</label>
                            <div class="col-sm-10">
                                <p>{{$contacts->email}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Gender" class="col-form-label">Phone</label>
                            <div class="col-sm-10">
                                <p>{{$contacts->phone_number}}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">                    
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Message" class="col-form-label">Message</label>
                            <div class="col-sm-10">
                                <p>{{$contacts->message}}</p>
                            </div>
                        </div>
                    </div>    
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
@endforeach