<div>
    {{-- The whole world belongs to you --}}
        <?php //print_r($this->userlist); ?>    
        {{-- @if ($this->userlist->followbyme == false)
            <button wire:click.prevent="follow({{ $this->userlist->id }})" class="followButton"> Follow </button>
        @else
            <button wire:click.prevent="unfollow({{ $this->userlist->id }})" class="followButton following"> Following </button>
        @endif --}}

        {{-- @if ($this->userlist->followrequest == 0)        
            <button wire:click.prevent="follow({{ $this->userlist->id }})" class="follow_button"> Follow </button>
        @elseif($this->userlist->followrequest == 2)
            <button wire:click.prevent="unfollow({{ $this->userlist->id }})" class="follow_button"> Requested </button>
        @else
            <button wire:click.prevent="unfollow({{ $this->userlist->id }})" class="follow_button followButton following"> Following </button>
        @endif --}}






        <div>
            @if ($this->userlist->followbyme == false && $this->userlist->followrequest == 0)
                <form wire:submit.prevent="follow({{ $this->userlist->id }})" method="post">
                    <input type="submit" name="follow_unfollow_btn" class="followButton" value="Follow">
                </form>
            @elseif($this->userlist->followbyme == false && $this->userlist->followrequest == 2)
                <form wire:submit.prevent="unfollow({{ $this->userlist->id }})" method="post">
                    <input type="submit" name="follow_unfollow_btn" class="followButton requested" value="Requested">
                </form>
            @else
                <form wire:submit.prevent="unfollow({{ $this->userlist->id }})" method="post">
                    <input type="submit" name="follow_unfollow_btn" class="followButton following" value="Following">
                </form>
            @endif
        </div>
        
</div>
