<div>
    @if ($top5->followbyme == false && $top5->followrequest == 0)
        <form wire:submit.prevent="follow({{ $top5->id }})" method="post">
            <input type="submit" name="follow_unfollow_btn" class="followButton" value="Follow">
        </form>
    @elseif($top5->followbyme == false && $top5->followrequest == 2)
        <form wire:submit.prevent="unfollow({{ $top5->id }})" method="post">
            <input type="submit" name="follow_unfollow_btn" class="followButton requested" value="Requested">
        </form>
    @else
        <form wire:submit.prevent="unfollow({{ $top5->id }})" method="post">
            <input type="submit" name="follow_unfollow_btn" class="followButton following" value="Following">
        </form>
    @endif
</div>
