@extends('layouts/user_front')
@section('pagetitle')
    Weekly Weather
@stop
@section('content')
<style>
    .weekTempHeadWrap 
    {
        display: flex;
        justify-content: space-between;
        width: 500px;
        margin: 20px auto 0;
    }
    
    .weatherDisplayWrap 
    {
        margin-top: 20px;
    }
    
    .weekdayTempShowWrap 
    {
        display: grid;
        grid-template-columns: 16% 24% 45% 15%;
        background-color: #fff;
        box-shadow: 0 0 2px 2px #c2c2c2;
        width: 500px;
        margin: 0 auto;
        padding: 10px;
        border-radius: 4px;
        align-items: center;
    }
    
    .WeekDateWrap 
    {
        display: flex;
        flex-direction: column;
        text-align: center;
        font-family: 'Poppins', sans-serif;
    }
    
    .WeekDateWrap span:first-child 
    {
        font-size: 14px;
    }
    
    .WeekDateWrap span:last-child 
    {
        font-size: 11px;
        color: #919191;
        font-family: 'Poppins', sans-serif;
    }
    
    .weather_type_wrap img 
    {
        width: 24px;
    }
    
    .weather_type_wrap 
    {
        display: flex;
        grid-column-gap: 10px;
    }
    
    .tempFarWrap span:first-child 
    {
        font-size: 24px;
    }
    
    .tempFarWrap span:last-child
    {
        font-size: 24px;
    }
    
    .weather_type_wrap 
    {
        display: flex;
        grid-column-gap: 10px;
        align-items: end;
    }
    
    .tempFarWrap span:first-child {
        font-size: 24px;
    }
    
    .tempFarWrap span:last-child {
        font-size: 12px;
        color: #919191;
        font-family: 'Poppins', sans-serif;
    }
    
    .weatherTextDetailWrap span
    {
        font-family: 'Poppins', sans-serif;
    }
    
    .humidWrap 
    {
        display: flex;
        justify-content: flex-end;
        color: #919191;
        font-family: 'Poppins', sans-serif;
    }
    
    .humidWrap span img
    {
        width:14px;
    }

    .weekdayTempShowWrap
    {
        display: grid;
        grid-template-columns: 33% 33% 33% !important;
        grid-column-gap: 0.5%;
        margin-bottom: 10px;
    }

    .weekdayTempShowWrap sup
    {
        left: 0px !important;
    }

    #power{
        color: rgb(240, 85, 20);
    }
</style>
    <div class="weekTempHeadWrap">
        <span>{{$today}} - {{$seventhdatef}} <p id="power">(Powered by Accuweather)</p></span>
    </div>
    <div class="weatherDisplayWrap">
        
    </div>
    
@endsection
