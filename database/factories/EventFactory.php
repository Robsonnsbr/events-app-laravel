<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        $cities = ['São Paulo', 'Rio de Janeiro', 'Curitiba', 'Porto Alegre', 'Belo Horizonte', 'Recife', 'Brasília', 'Salvador', 'Florianópolis', 'Fortaleza'];

        return [
            'name'        => fake()->randomElement([
                'Meetup de Laravel', 'Workshop Fullstack', 'Conferência PHP', 'Encontro DevOps',
                'Semana de Tecnologia', 'Hackday Open Source', 'Palestra: Boas práticas', 'Coding Dojo',
                'Summit de Inovação', 'Feira de Carreiras', 'Lançamento de produto', 'Webinar de Segurança',
                'Masterclass de UX', 'Evento de Networking', 'Fórum de Startups', 'Demo Day', 'Jornada de Dados',
                'Bootcamp de React', 'Cloud Day', 'Agile Talks', 'Comunidade Open',
            ]).' '.fake()->numberBetween(2025, 2027),
            'description' => fake()->optional(0.86)->paragraph(),
            'date'        => fake()->dateTimeBetween('now', '+6 months'),
            'location'    => fake()->optional(0.92)->randomElement($cities),
        ];
    }
}
