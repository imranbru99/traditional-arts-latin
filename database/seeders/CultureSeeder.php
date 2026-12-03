<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A cemetery on 2 November'],
            [
                'title' => 'A cemetery on 2 November',
                'happened_on' => 'The visit',
                'place' => 'Mexico and the Andes',
                'summary' => 'Families sit, eat, and play music at graves. A tourist camera is the thing most likely to be unwelcome.',
                'practice' => 'Ask, or stay at the gate.',
                'source' => 'Visitor ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Alebrije and barro negro'],
            [
                'title' => 'Alebrije and barro negro',
                'happened_on' => 'Two workshops',
                'place' => 'Oaxaca and wider Mexico',
                'summary' => 'Painted fantastical animals and black clay are different towns\' work.',
                'practice' => 'Name the town.',
                'source' => 'Craft towns',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Día de Muertos'],
            [
                'title' => 'Día de Muertos',
                'happened_on' => '1–2 November',
                'place' => 'Mexico',
                'summary' => 'Ofrendas at home and in the cemetery. 1 November is often for children, 2 November for adults. The mix is the family\'s.',
                'practice' => 'Marigold, water, salt, and the food the dead person liked. It is not Halloween.',
                'source' => 'Mexican public custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Inti Raymi'],
            [
                'title' => 'Inti Raymi',
                'happened_on' => '24 June',
                'place' => 'Cusco',
                'summary' => 'The sun festival reconstructed for the public at Sacsayhuamán. Andean communities keep their own solstice rites as well.',
                'practice' => 'The stage show is not every community\'s rite.',
                'source' => 'City of Cusco observance',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Carnival'],
            [
                'title' => 'Carnival',
                'happened_on' => 'The days before Lent',
                'place' => 'Rio, Oruro, Port of Spain',
                'summary' => 'Samba school parades, the Diablada in Oruro, and steelband in Trinidad are three Carnivals.',
                'practice' => 'Buy the year\'s calendar from that city.',
                'source' => 'City carnival boards',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Festa Junina'],
            [
                'title' => 'Festa Junina',
                'happened_on' => 'June',
                'place' => 'Brazil',
                'summary' => 'Bonfires and square dances for the June saints. São João is strong in the Northeast.',
                'practice' => 'Name the state. A São Paulo street party is not a Campina Grande night.',
                'source' => 'Brazilian June festivals',
            ]
        );
    }
}
