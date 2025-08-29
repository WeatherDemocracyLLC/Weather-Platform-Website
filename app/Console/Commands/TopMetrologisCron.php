<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\weathervote as votemodel;
use App\topMeteorologist;
use DB;

class TopMetrologisCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'topMetrologist:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        \Log::info("Start top 5 metrologist cron");

        $month = date('m');
        $year = date('Y');
        $numberOfDaysInMonths = date('t');

        $totalVote = votemodel::select("user_id", DB::raw("count(*) as vote_count"))->whereMonth('created_at', '=', $month)->groupBy('user_id')->get();

        foreach ($totalVote as $key => $value) {
            topMeteorologist::insert( array(
                'user_id'                   =>  $value->user_id, 
                'number_of_votes'           =>  $value->vote_count,
                'month_year'                =>  "$year-$month",
            ));
        }

        $data = votemodel::whereMonth('created_at', '=', $month)->get();

        $a = array();
        $i=0;
        $final_array = array();
        if(!empty($data)){
            foreach ($data->toArray() as $node => $value) {
                if(isset($a[$value['user_id']])){
                    if($value['vote_accurate'] == 1){
                        $a[$value['user_id']]++;
                    }
                } else {
                    if($value['vote_accurate'] == 1){
                        $a[$value['user_id']]=1;
                    }else{
                        $a[$value['user_id']]=0;
                    }
                }                
            }

            foreach ($a as $node => $result) {
                $totalVote = topMeteorologist::where(['user_id' => $node,'month_year' => "$year-$month"])->update(['number_of_accurate_votes' => $result]);

                if ($totalVote) {
                    $data = topMeteorologist::where(['user_id' => $node,'month_year' => "$year-$month"])->first();
                    $percentage = $data->number_of_accurate_votes/$data->number_of_votes * 100;

                    $updatedata = topMeteorologist::where(['user_id' => $node,'month_year' => "$year-$month"])->update(['vote_accuracy' => $percentage]);
                }
            }

            $res = topMeteorologist::select(DB::raw('max(number_of_votes) as number_of_votes, max(number_of_accurate_votes) as number_of_accurate_votes'))
            ->first();

            if($res->number_of_votes){
                $fdata = topMeteorologist::where(['month_year' => "$year-$month",'number_of_votes' => $res->number_of_votes,'number_of_accurate_votes' => $res->number_of_accurate_votes])->orderBy('number_of_votes', 'desc')->get();
                
                if($fdata->count() > 1){
                    foreach ($fdata as $node => $result) {
                        $fdata = topMeteorologist::where(['month_year' => "$year-$month",'number_of_votes' => $res->number_of_votes,'number_of_accurate_votes' => $res->number_of_accurate_votes])->update(['is_mayor' => 1]);
                    }
                }else{
                    $fdata = topMeteorologist::where(['month_year' => "$year-$month",'number_of_votes' => $res->number_of_votes,'number_of_accurate_votes' => $res->number_of_accurate_votes])->update(['is_mayor' => 1]);
                }
            }
        }
        
        \Log::info("End Top 5 metrologist cron");
    }
}
