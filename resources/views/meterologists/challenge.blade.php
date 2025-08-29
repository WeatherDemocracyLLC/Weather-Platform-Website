@extends('layouts.meterologists_new')
@section('pagetitle')
Setting
@stop
<style>
	p.alert-infomsg {
		padding: 10px;
		color: red;
		font-size: large;
		font-family: initial;
	}

	p.alert-success-msg {
		padding: 10px;
		color: green;
		font-size: large;
		font-family: initial;
	}

	.challegeByMeWrap {
		margin-top: 20px;
		border-bottom: 1px solid #f0f2f5;
		padding-bottom: 20px;
	}

	.challengeDetailWrap {
		display: flex;
		grid-column-gap: 20px;
	}

	.challengeProfileWrap img {
		width: 60px;
	}

	.challengeNUNWrap .unlcWrap div:before {
		content: '';
	}

	.challengeNUNWrap .unlcWrap {
		margin-top: 7px;
	}

	.challengeNUNWrap .unlcWrap sup {
		top: 6px;
		left: 0;
		font-weight: 700;
	}

	.challengeNUNWrap .unlcWrap ul {
		display: flex;
		grid-column-gap: 20px;

	}

	.challengeNUNWrap .unlcWrap li {
		position: relative;
	}

	.challengeNUNWrap .unlcWrap li:before {
		content: '';
		position: absolute;
		top: 7px;
		left: 0;
		width: 10px;
		height: 10px;
		border-radius: 50px;
		background-color: #c2c2c2;
	}

	.challengeNUNWrap .unlcWrap li .liContent {
		margin-left: 20px;
		display: flex;
	}

	.challegeByMePdiv {
		background: #fff;
		padding: 30px 20px;
		margin-top: 20px;
	}

	.challegeByMePdiv .challegeByMeWrap:first-child {
		margin-top: 0px;
	}

	.challenge_form_submit {
		margin-top: 40px;
		/* display: flex; */
		/* justify-content: center; */
		margin-bottom: 0;
	}

	.challenge_form_submit button {
		color: #fff;
		width: 22%;
		height: 55px;
		background: linear-gradient(180deg, #3279E3 0%, #32C9DB 100%);
		outline: none;
		border: none;
		border-radius: 50px;
		display: flex;
		justify-content: center;
		align-items: center;
		font-size: 17px;
	}

	.challegeByFrndWrap {
		margin-top: 20px;
		border-bottom: 1px solid #f0f2f5;
		padding-bottom: 20px;
	}

	.challegeByFrndPdiv {
		background: #fff;
		padding: 30px 20px;
		margin-top: 20px;
	}

	.challegeByFrndPdiv .challegeByMeWrap:first-child {
		margin-top: 0px;
	}

	img.compititor_image {
		height: 65px;
		width: 65px;
		border-radius: 34px;
	}

	.challenge_result {
		position: relative;
		left: 100px;
	}

	a.challenge {
		color: #007bff;
		text-decoration: none !important;
		background-color: transparent;
	}

</style>
@section('content')
<div class="container m-auto">
	<h1 class="text-2xl leading-none text-gray-900 tracking-tight mt-3"> Forecast Challenge </h1>
	<ul class="profTab">
		<li class="tablink activeProfTab" onclick="profileTab(event,'ptProfile')"><a class="challenge" href="javascript:">Challenge by me</a></li>
		<li class="tablink" onclick="profileTab(event,'ptChgPwd')"><a class="challenge" href="javascript:">Challenge by friends</a></li>
	</ul>

	<div id="ptProfile" class="ProfileMenuTab challegeByMePdiv">
		@foreach ($listofchallengesbyme as $item)
			<div class="{{($item->is_challenge_accept == 1) ? 'challegeByMeWrap' : 'challegeByMeWrap'}}" data-id={{$item->id}}>
				<div class="challengeDetailWrap">
					<div class="challengeProfileWrap">
						<a href="#">
							@if ($item->compititor['profile_image'] != null)
								<img class="compititor_image" src="{{env('BASE_URL').'/'.$item->compititor['profile_image']}}">
							@else
								<img class="" src="{{url('/').'/assets/images/no-image.png'}}">
							@endif
						</a>
					</div>

					<div class="challengeData">
						<div class="challengeNUNWrap">
							<h5> {{ $item->compititor['name']}} </h5>
							<div class="unlcWrap">
								<ul>
									<li> <span class="liContent"> {{$item->vote_temp_value}}<sup>0</sup> </span> </li>
									<li> <span class="liContent"> {{($item->precipitation) ? $item->precipitation->precipitation_name : ''}} </span></li>
									<li>
										<span class="liContent">
											<img src="https://webmobril.org/weather_platform/assets/images/location.svg">
											<span class="locSpan"> {{$item->city}} </span>
										</span>
									</li>
									<li>
										<span class="liContent"> {{$item->vote_date}} </span>
									</li>
								</ul>
							</div>
						</div>
					</div>

					<div class="challenge_result">
						@if ($date >= $item->vote_date)
							@switch($item->vote_challenge_status)
								@case(0)
									<span style="color: gray; font-weight: 500;">Not Accepted</span>
									@break
								@case(1)
									<span style="color: green; font-weight: 500;">You Won</span>
									@break
								@case(2)
									<span style="color: red; font-weight: 500;">You Lose</span>
									@break
								@case(3)
									<span style="color: gray; font-weight: 500;">Tie Breaker</span>
									@break
								@case(4)
									<span style="color: red; font-weight: 500;">Both loses</span>
									@break
								@default
									
							@endswitch
						@else
							@if ($item->is_challenge_accept == 1)
								<span>Accepted</span>
							@else
								<span>Pending</span>
							@endif
						@endif
					</div>
				</div>
			</div>
		@endforeach
		<div class="challenge_form_submit">
			<form action="{{url('meterologists/challengeuserlist')}}" method="GET">
				<button type="submit"> Challenge User </button>
			</form>
		</div>
	</div>

	<div id="ptChgPwd" class="ProfileMenuTab challegeByFrndPdiv" style="display:none">
		@foreach ($listofchallengesforme as $item)
			<div class="challegeByFrndWrap" data-id="{{$item->id}}" data-city={{$item->city}}>
				<div class="challengeDetailWrap">
					<div class="challengeProfileWrap">
						<a href="javascript:">
							{{-- <img class="" src="{{($item->profile_image != null) ? env('BASE_URL')/$item->profile_image : url('/').'/assets/images/no-image.png'}}"> --}}
							@if ($item->compititor1['profile_image'] != null)
								<img class="compititor_image" src="{{env('BASE_URL').'/'.$item->compititor1['profile_image']}}">
							@else
								<img class="" src="{{url('/').'/assets/images/no-image.png'}}">
							@endif
						</a>
					</div>

					<div class="challengeData">
						<div class="challengeNUNWrap">
							<h5> {{ $item->compititor1['name']}} </h5>
							<div class="unlcWrap">
								<ul>
									<li> <span class="liContent"> {{$item->vote_temp_value}}<sup>0</sup> </span> </li>
									<li> <span class="liContent"> {{($item->precipitation) ? $item->precipitation->precipitation_name : ''}} </span></li>
									<li>
										<span class="liContent">
											<img src="https://webmobril.org/weather_platform/assets/images/location.svg">
											<span class="locSpan"> {{$item->city}} </span>
										</span>
									</li>
									<li>
										<span class="liContent"> {{$item->vote_date}} </span>
									</li>
								</ul>
							</div>
						</div>
					</div>

					<div class="challenge_result">
						@if ($date >= $item->vote_date)
							@switch($item->vote_challenge_status)
								@case(0)
									<span style="color: gray; font-weight: 500;">Not Accepted</span>
									@break
								@case(1)
									<span style="color: green; font-weight: 500;">You Won</span>
									@break
								@case(2)
									<span style="color: red; font-weight: 500;">You Lose</span>
									@break
								@case(3)
									<span style="color: gray; font-weight: 500;">Tie Breaker</span>
									@break
								@case(4)
									<span style="color: red; font-weight: 500;">Both loses</span>
									@break
								@default
									
							@endswitch
						@else
							@if ($item->is_challenge_accept == 1)
								<span>Accepted</span>
							@else
								<span>Pending</span>
							@endif
						@endif
					</div>
				</div>
			</div>
		@endforeach
	</div>
</div>

<div class="modal fade" id="myChallengeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" style="display: none">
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
								<input type="hidden" value="" id="challenge_id" name="challenge_id">
								<div class="avisHead"> Select Temperature </div>
								<select name="is_temp_by_competitor">
									<option value="">--Select--</option>
									<option value="0"> Low </option>
									<option value="1"> High </option>
								</select>
							</div>
							<div class="addVoteSelect">
								<div class="avisHead"> Select City </div>
								<input type="text" value="" id="city" placeholder="select city" name="city" readonly>
							</div>
						</div>
						<div class="addVoteWrapper">
							<div class="addVoteInput">
								<div class="avisHead"> Enter temp. value </div>
								<input type="text" value="" name="vote_temp_value_by_competitor" placeholder="Hint :28">
							</div>
							<div class="addVoteSelect">
								<div class="avisHead"> Select Precipitation </div>
								<select id="precipitation_id" name="precipitation_id_by_competitor">
									<option value="">--Select--</option>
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


<div class="modal fade" id="myChallengeModalDetails" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" style="display: none">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Vote Details</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="challenge-ipt-dtl-wrap">
					<h5 class="detailsPopup">Challenge by you</h5>
					<div class="addVoteWrapper">
						<span><span class="temp_value"></span><sup>0</sup></span></br>
						<span><span class="is_temp">Low</span>,<span class="precipitation_name">Rain</span></span></br>
						<span class="city"></span></br>
						<span class="vote_date"></span>
					</div>
				</div>
				<div class="challenge-ipt-dtl-wrap">
					<h5 class="detailsPopup">Challenge by <span id="name_pre"></span></h5>
					<div class="addVoteWrapper">
						<span><span class="temp_value_comp"></span><sup>0</sup></span></br>
						<span><span class="is_temp_comp">Low</span>,<span class="precipitation_name_comp">Rain</span></span></br>
						<span class="city"></span></br>
						<span class="vote_date"></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection