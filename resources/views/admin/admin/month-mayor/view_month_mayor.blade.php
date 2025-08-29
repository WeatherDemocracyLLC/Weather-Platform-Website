@foreach($mayor as $mayors)
<div class="modal fade" id="mayors-info{{$mayors->id}}">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Viewing <strong>{{$mayors->name}}</strong></h4>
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
                                <p>@if($mayors->user){{$mayors->user->name}}@endif</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Email" class="col-form-label">Email</label>
                            <div class="col-sm-10">
                                <p>@if($mayors->user){{$mayors->user->email}}@endif</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Phone" class="col-form-label">Phone</label>
                            <div class="col-sm-10">
                                <p>@if($mayors->user){{$mayors->user->phone}}@endif</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                     <div class="col-4">
                        <div class="form-group">
                            <label for="City" class="colCity-form-label">City</label>
                            <div class="col-sm-10">
                                <p>@if($mayors->user){{$mayors->user->city}}@endif</p>
                            </div>
                        </div>
                    </div> 
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Month & Year" class="col-form-label">Month & Year</label>
                            <div class="col-sm-10">
                                <p>{{$mayors->month_year}}</p>
                            </div>
                        </div>
                    </div>   

                    <div class="col-4">
                        <div class="form-group">
                            <label for="No.Of Vote" class="col-form-label">No.Of Vote</label>
                            <div class="col-sm-10">
                                <p>{{$mayors->number_of_votes}}</p>
                            </div>
                        </div>
                    </div> 
                </div>

                <div class="row">
                    <div class="col-4">
                        <div class="form-group">
                            <label for="No.Of Vote Accuracy" class="col-form-label">No.Of Vote Accuracy</label>
                            <div class="col-sm-10">
                                <p>{{$mayors->number_of_accurate_votes}}</p>
                            </div>
                        </div>
                    </div> 
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Vote Accuracy" class="col-form-label">Vote Accuracy</label>
                            <div class="col-sm-10">
                                <p>{{$mayors->vote_accuracy}}%</p>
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