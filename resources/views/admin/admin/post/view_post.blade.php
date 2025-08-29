@foreach($post as $posts)
<div class="modal fade" id="posts-info{{$posts->id}}">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Viewing <strong>{{$posts->name}}</strong></h4>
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
                                <p>@if($posts->user){{$posts->user->name}}@endif</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Email" class="col-form-label">Email</label>
                            <div class="col-sm-10">
                                <p>@if($posts->user){{$posts->user->email}}@endif</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label for="Description" class="col-form-label">Description</label>
                            <div class="col-sm-10">
                                <p>{{$posts->description}}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php 
                $postImages =  json_decode($posts['post'],true);
                ?>
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="Image" class="col-form-label">Image</label>
                            <div class="col-sm-10">
                                <p><?php if(count($postImages) > 0){foreach($postImages as $postImage){?>
                                    <img src="{{ url('/storage/app/'.$postImage) }}" width="280px" height="200px">
                                    <?php } }?>
                                </p>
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