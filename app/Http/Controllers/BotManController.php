<?php
namespace App\Http\Controllers;

use App\Models\Ontology;
use BotMan\BotMan\BotMan;
use Illuminate\Http\Request;
use BotMan\BotMan\Messages\Incoming\Answer;

class BotManController extends Controller
{

    /**
     * Place your BotMan logic here.
     */
    public function handle()
    {
        $botman = app('botman');

        $botman->hears('{message}', function($botman, $message) {

            $searchValues = explode(" ", $message); // lọc 1 chuỗi thành các từ
            $removeEmptyArray = array_filter($searchValues, fn($value) => !is_null($value) && $value !== ''); // lọc ra các mảng có khoảng trắng
            $searchValues = array_values($removeEmptyArray); //reset key
//            dd($removeEmptyArray);
            $message = Ontology::where(function ($q) use ($searchValues) {
                foreach ($searchValues as $value) {
                    $q->where('ask','like', "%".strtolower($value)."%");
//                    $q->whereRaw('ask like N%"'.strtolower($value).'"%');
                }
            })->first();
//            $message = new Ontology();
//            foreach ($searchValues as $value) {
//                $message->whereRaw('ask like N"%'.strtolower($value).'%"');
//            }
            if ($message != null) {
//                dd($answer);
                $this->ToAnswer($botman,$message);
            }
            else{
                $botman->reply("Rất tiếc. Tôi không hiểu yêu cầu của quý khách. Hãy nhập một số câu như: Bán gì, Liên hệ, Giúp đỡ,...");
            }

        });

        $botman->listen();
    }

    /**
     * Place your BotMan logic here.
     */
    public function ToAnswer($botman,$queryAsk)
    {
        // answer cho ask
        $reply = json_decode($queryAsk->answer);
        $one_reply = $reply[rand(0, count($reply) - 1)];

        $botman->ask($one_reply, function() use ($queryAsk) {

//            $name = $answer->getText();
            // trả lời cho cái ask trong đây
            $reply = json_decode($queryAsk->answer);
            $one_reply = $reply[rand(0, count($reply) - 1)];
            $this->say($one_reply);
        });
    }
}
