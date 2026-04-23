<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Participant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->clearTables();

            $participants = Participant::factory(40)->create();
            $events = Event::factory(20)->create();

            foreach ($events as $event) {
                $n = random_int(3, 18);
                $ids = $participants->random(min($n, $participants->count()))->pluck('id')->all();
                $event->participants()->syncWithoutDetaching($ids);
            }
        });
    }

    private function clearTables(): void
    {
        DB::table('event_participant')->delete();
        Event::query()->delete();
        Participant::query()->delete();
    }
}
