@foreach($policy as $policies)
<div class="modal fade" id="policies-info{{$policies->id}}">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Viewing <strong>{{$policies->title}}</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Title" class="col-form-label">Title</label>
                            <div class="col-sm-10">
                                <p>{{$policies->title}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                        <label for="Image" class="col-sm-2 col-form-label">Image</label>
                           <div class="col-sm-10">
                             <img src="{{ asset($policies['image']) }}" width="140px"></td>
                           </div>
                        </div>                        
                    </div>
                     <div class="col-4">
                        <div class="form-group">
                            <label for="Status" class="col-form-label">Status</label>
                            <div class="col-sm-10">
                                @if($policies->status == 1)
                                    <p style="color:green">Active</p>
                                @elseif($policies->status == 0)
                                    <p style="color:red">In-active</p>
                                @endif                                
                            </div>
                        </div>
                    </div> 
                    <div class="row">
                       <div class="col-12">
                            <div class="form-group">
                                <label for="Content" class="col-form-label">Content</label>
                                <div class="col-sm-10">
                                <p>{!!$policies->content!!}</p>
                                </div>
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