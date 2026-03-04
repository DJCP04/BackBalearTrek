<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use App\Models\Trek;
use App\Models\Meeting;
use App\Models\Municipality;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Support\Facades\File;

class TrekSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $municipalities = Municipality::all()->keyBy('name');
        $users = User::all()->keyBy('dni');
        
        $defaultUserId = User::where('name', 'admin')->first()->id ?? 1;

        $jsonPath = database_path('data/treks.json'); // Recomendado ponerlo aquí
        if (!File::exists($jsonPath)) {
            $jsonPath = "c:\\temp\\baleartrek\\treks.json";
        }

        $jsonData = File::get($jsonPath);
        $treks = json_decode($jsonData, true);

        foreach ($treks as $trek) {
            try {
                $muniId = isset($municipalities[$trek['municipality']]) 
                          ? $municipalities[$trek['municipality']]->id 
                          : 1;

                $newTrek = Trek::firstOrCreate(
                    ['regNumber' => $trek['regNumber']],
                    [
                        'name'            => $trek['name'],
                        'status'          => 'y',
                        'municipality_id' => $muniId,
                    ]
                );

                foreach ($trek['meetings'] as $meeting) {
                    $guideId = isset($users[$meeting['DNI']]) 
                               ? $users[$meeting['DNI']]->id 
                               : $defaultUserId;

                    $newMeeting = Meeting::firstOrCreate(
                        [
                            'trek_id' => $newTrek->id,
                            'day'     => $meeting['day'],
                            'time'    => $meeting['time'],
                        ],
                        [
                            'user_id'    => $guideId,
                            'appDateIni' => Carbon::parse($meeting['day'])->subMonth(),
                            'appDateEnd' => Carbon::parse($meeting['day'])->subWeek(),
                        ]
                    );

                    foreach ($meeting['comments'] as $comment) {
                        $commenterId = isset($users[$comment['DNI']]) 
                                       ? $users[$comment['DNI']]->id 
                                       : $defaultUserId;

                        Comment::create([
                            'meeting_id' => $newMeeting->id,
                            'user_id'    => $commenterId,
                            'comment'    => $comment['comment'],
                            'score'      => $comment['score'],
                            'status'     => 'y',
                        ]);
                    }
                }
            } catch (\Exception $e) {
                $this->command->error("Error al processar trek {$trek['regNumber']}: " . $e->getMessage());
            }
        }
    }
}