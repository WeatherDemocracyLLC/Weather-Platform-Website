<div>
    <div class="profileGalleryWrap">
        <?php 
            $i = 0;
        ?>

        @if (!empty($posts))
            @foreach ($posts['post'] as $image)

                @if ((pathinfo($image, PATHINFO_EXTENSION) == 'mp4'))
                    <video width="250" height="250" controls>
                        <source src="{{ env('BASE_URL') }}{{$image}}" type="video/mp4">
                    </video>
                @else
                    <img class="post-pics" src="{{ env('BASE_URL') }}{{$image}}" alt="" />
                @endif                
                <?php $i++; ?>
            @endforeach
        @else
            <span style="text-align: center">No data found.</span>
        @endif
    </div> 
</div>
