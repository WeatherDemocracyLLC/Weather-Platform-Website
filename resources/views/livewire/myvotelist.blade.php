<div>
    <div class="progress">
        <div class="progress-bar" role="progressbar" aria-valuenow="{{round($this->percentage,2)}}" aria-valuemin="0"
            aria-valuemax="100" style="width:{{round($this->percentage,2)}}%">
            {{round($this->percentage,2)}}%
        </div>
    </div>
    <div class="historyWeeklyWrap">
        <div class="voteHistory"> Voting History </div>
        <div class="weekly">
            {{-- <form wire:submit.prevent="submit" method="post"> --}}
                {{-- <select name="weekdays" id="wd" wire:click="changeEvent($event.target.value)"> --}}
                <select name="weekdays" id="wd" wire:model="filter">
                    <option value="0" selected>All</option>
                    <option value="1">Weekly</option>
                    <option value="2">Last 15 Days</option>
                    <option value="3">Monthly</option>
                </select>
            {{-- </form> --}}
        </div>
    </div>

    <div style="overflow-x:auto;">
        <table class="vhTable" $refresh>
            <tr class="vhTableHead">
                <th class="text-center">Date</th>
                <th class="text-center">High / Low</th>
                <th class="text-center">Temp.</th>
                <th class="text-center">Precipitation</th>
                <th class="text-center">Status</th>
            </tr>
            @foreach ($votes as $item)
                <tr class="vhTableContent">
                    <td>{{$item->weatherdate}}</td>
                    <td>{{($item->is_temp == 1) ? 'High' : 'Low' }}</td>
                    <td>{{$item->temp_value}}</td>
                    @switch($item->precipitation_id)
                        @case(1)
                            <td>No precipitation</td>
                            @break
                        @case(2)
                            <td>Rain</td>
                            @break
                        @case(3)
                            <td>Snow</td>
                            @break
                        @case(4)
                            <td>Ice</td>
                            @break
                        @case(5)
                            <td>Mixed</td>
                            @break                                            
                    @endswitch
                    @if ($item->vote_accurate == 1)
                        <td><img src="{{ env('BASE_URL') }}/happyFace.svg"></td>
                    @else
                    <td><img src="{{ env('BASE_URL') }}/sad.svg"></td>
                    @endif
                </tr>
            @endforeach
            
        </table>
    </div>
</div>
