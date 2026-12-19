<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgendaTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_event_is_visible_on_agenda(): void
    {
        $event = Event::factory()->create(['title' => 'Upacara Hari Senin', 'is_published' => true]);

        $this->get(route('agenda.index'))->assertOk()->assertSee('Upacara Hari Senin');
        $this->get(route('agenda.show', $event->slug))->assertOk()->assertSee('Upacara Hari Senin');
    }

    public function test_unpublished_event_is_not_visible_on_agenda(): void
    {
        $event = Event::factory()->create(['title' => 'Rapat Internal', 'is_published' => false]);

        $this->get(route('agenda.index'))->assertOk()->assertDontSee('Rapat Internal');
        $this->get(route('agenda.show', $event->slug))->assertNotFound();
    }
}
