@foreach($meteorologistVote as $meteorologistVotes)
<div class="modal fade" id="meteorologistVotes-info{{$meteorologistVotes->id}}">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Viewing <strong>{{$meteorologistVotes->name}}</strong></h4>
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
                                <p>@if($meteorologistVotes->user) {{$meteorologistVotes->user->name}} @endif</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Voting Date" class="col-form-label">Voting Date</label>
                            <div class="col-sm-10">
                                <p>{{date('d-m-Y', strtotime($meteorologistVotes->weatherdate))}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Temperature" class="col-form-label">Temperature</label>
                            <div class="col-sm-10">
                                <p>@if($meteorologistVotes->is_temp == 1)
                                <p style="color:green">High Temp</p>
                                @elseif($meteorologistVotes->is_temp == 0)
                                <p style="color:red">Low Temp</p>
                                @endif</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">                    
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Vote Temp Value" class="col-form-label">Vote Temp Value</label>
                            <div class="col-sm-10">
                                <p>{{$meteorologistVotes->temp_value}}</p>
                            </div>
                        </div>
                    </div>  
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Precipitations" class="col-form-label">Precipitations</label>
                            <div class="col-sm-10">
                                <p>@if($meteorologistVotes->precipitation) {{$meteorologistVotes->precipitation->precipitation_name}} @endif</p>
                            </div>
                        </div>
                    </div>  
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Day Max Weather" class="col-form-label">Day Max Weather</label>
                            <div class="col-sm-10">
                                <p>{{$meteorologistVotes->max_weather}}</p>
                            </div>
                        </div>
                    </div>    
                </div>

                <div class="row">                    
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Day Min Weather" class="col-form-label">Day Min Weather</label>
                            <div class="col-sm-10">
                                <p>{{$meteorologistVotes->min_weather}}</p>
                            </div>
                        </div>
                    </div>  
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Vote Accurate" class="col-form-label">Vote Accurate</label>
                            <div class="col-sm-10">
                                <p> @if($meteorologistVotes->vote_accurate == 1)
                                <p style="color:green">Yes</p>
                                @elseif($meteorologistVotes->vote_accurate == 2)
                                <p style="color:red">No</p>
                                @endif</p>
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