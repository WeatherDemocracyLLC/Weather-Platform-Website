<div>
    {{-- In work, do what you enjoy. --}}
{{--     @if ($this->profile->followbyloginuser == false)

        <button wire:click.prevent="follow({{ $this->profile->id }})" class="follow_button"> Follow </button>
    @else

        <button wire:click.prevent="unfollow({{ $this->profile->id }})" class="follow_button"> Following </button>

        <button class="chat_button"> Chat </button>
    @endif --}}

    @if ($this->profile->followbyloginuser == 0)        
        <button wire:click.prevent="follow({{ $this->profile->id }})" class="follow_button"> Follow </button>
    @elseif($this->profile->followbyloginuser == 2)
        <button wire:click.prevent="unfollow({{ $this->profile->id }})" class="follow_button"> Requested </button>
    @else
        <button wire:click.prevent="unfollow({{ $this->profile->id }})" class="follow_button"> Following </button>
    @endif

    {{-- @if ($this->profile->profile_status == 1 && $this->user->followRequest == 1) --}}
    @if ($this->profile->followbyloginuser == 1)
        <a href="{{url('user/messages')}}"><button class="chat_button">Chat</button></a>
    @else 
    
    @endif
</div>
