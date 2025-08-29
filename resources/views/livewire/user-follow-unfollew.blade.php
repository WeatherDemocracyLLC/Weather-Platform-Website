<div>
    {{-- The whole world belongs to you --}}
    <?php //print_r($this->user->followRequest); ?>

    @if ($this->user->followRequest == 0)        
        <button wire:click.prevent="follow({{ $this->profile->id }})" class="follow_button"> Follow </button>
    @elseif($this->user->followRequest == 2)
        <button wire:click.prevent="unfollow({{ $this->profile->id }})" class="follow_button"> Requested </button>
    @else
        <button wire:click.prevent="unfollow({{ $this->profile->id }})" class="follow_button"> Following </button>
    @endif

    {{-- @if ($this->profile->profile_status == 1 && $this->user->followRequest == 1) --}}
    @if ($this->user->followRequest == 1)
        
        @if (Auth::user()->user_type == 2)
            <a href="{{url('user/messages')}}"><button class="chat_button">Chat</button></a>
        @else
            <a href="{{url('meterologists/messages')}}"><button class="chat_button">Chat</button></a>
        @endif
    @else 
    
    @endif
</div>
