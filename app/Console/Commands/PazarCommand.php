<?php

namespace App\Console\Commands;

use App\Providers\FCMServiceProvider;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PazarCommand extends Command
{
    private $FCM;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:pazar';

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
        $this->FCM = new FCMServiceProvider();
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        //

        /*$days = [
          'Saturday',
          'Sunday',
          'Monday',
          'Tuesday',
          'Wednesday',
          'Thursday',
          'Friday',
        ];*/


        date_default_timezone_set('Europe/Istanbul');

        $day = date('l', strtotime(date("Y-m-d")));


        $config = DB::table('app_config')->where('id',1)->first();


        if($day == $config->close_day or (date('H:i:s') > date('H:i:s',strtotime('23:59:00')) or date('H:i:s') < date('H:i:s',strtotime("07:59:59"))) ){
            $this->FCM->closeApp(0);
            $this->FCM->closeCart(0);
            $this->FCM->closeDiff('08:00:00');
            DB::table('app_config')->where('id',1)->update(
                [
                    'app_status' => 0
                ]
            );

            DB::table('orders')->where('status',1)->update(
                [
                    'status' => 0
                ]
            );

            DB::table('new_order')->where('status',1)->update(
                [
                    'status' => 0
                ]
            );
        }else{
            $this->FCM->closeApp(1);
            $this->FCM->closeCart(1);
            $this->FCM->closeDiff();
            DB::table('app_config')->where('id',1)->update(
                [
                    'app_status' => 1
                ]
            );
        }


       /* if($day == 'Tuesday'){
            $this->FCM->closeApp(0);
            $this->FCM->closeCart(0);
            $this->FCM->closeDiff('08:00:00');
        }else{
            $this->FCM->closeApp(1);
            $this->FCM->closeCart(1);
            $this->FCM->closeDiff();
        }*/

    }
}
