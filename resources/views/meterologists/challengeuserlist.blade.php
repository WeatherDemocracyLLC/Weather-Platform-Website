@extends('layouts/meterologists')
@section('pagetitle')
    My Weather Vote
@stop
<style>
.new_userListWrap 
{
    background-color: #fff !important;
}

.search-result-wrap 
{
	padding: 20px;
    background-color: #F5F5F5;
}

.search-result-wrap input 
{
    padding: 10px;
}

.chl-user-list img {
	width: 60px;
    border-radius: 50px;
    height: 60px;
}

.chl-user-list-wrap {
    background-color: #fff;
}

.chl-user-list {
    padding: 20px 20px 20px;
    border-bottom: 1px solid #e9e9e9;
}

.chl-user-list a 
{
    display: flex;
    align-items: center;
    grid-column-gap: 10px;
	text-decoration:none;
	color:#000;
}

.chl-user-list a:hover 
{
    display: flex;
    align-items: center;
    grid-column-gap: 10px;
	text-decoration:none;
	color:#000;
}

.chl-user-list span {
    font-size: 18px;
}

div.pac-container {
    z-index: 99999999999 !important;
}
</style>
@section('content')
<div class="container m-auto">
	<h1 class="lg:text-2xl text-lg font-extrabold leading-none text-gray-900 tracking-tight mb-5"> 
		Forecast Challenge
	</h1>

	<div class="new_userListPdiv">
		@livewire('challenger-list', ['user' => $user])
	</div>
</div>
	
	
<div wire:ignore.self class="modal fade" id="myChallengeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Vote Challenge</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>		
			</div>
			<div class="modal-body">
				<div class="challenge-ipt-dtl-wrap">
					<form action="" id="challengeVote" method="POST">
					  <div class="radioButtonInline">
						<div class="addVoteInput">
							<input type="hidden" value="" id="competitor_id" name="competitor_id">
						  <div class="avisHead"> Select Temperature </div>
						  <select  name="is_temp">
							<option value="">--Select--</option>
							<option value="0"> Low </option>
							<option value="1"> High </option>
						  </select>
						</div>
						<div class="addVoteSelect">
						  <div class="avisHead"> Select City </div>
						  <input type="text" value="" id="city" placeholder="select city" name="city">
						</div>
					  </div>
					  <div class="addVoteWrapper">
						<div class="addVoteInput">
						  <div class="avisHead"> Enter temp. value </div>
						  <input type="text" value="" name="vote_temp_value" placeholder="Hint :28">
						</div>
						<div class="addVoteSelect">
						  <div class="avisHead"> Select Precipitation </div>
						  <select wire:model="precipitation_id" name="precipitation_id">
							<option value="0">--Select--</option>
							@foreach ($precipitations as $item)							
								<option value="{{$item->id}}"> {{$item->precipitation_name}} </option>
							@endforeach
						  </select>
						</div>
					  </div>
					  <div class="voteSubmitDiv">
						<button class="voteSubmit" type="submit"> Submit </button>
					  </div>
					</form>					
				
				</div>
			</div>
		</div>
	</div>
</div>	
	
@endsection
