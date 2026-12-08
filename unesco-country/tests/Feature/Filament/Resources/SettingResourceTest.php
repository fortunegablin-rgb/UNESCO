<?php

namespace Tests\Feature\Filament\Resources;

use App\Filament\Resources\SettingResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SettingResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_render_setting_resource_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(SettingResource::getUrl('index'))
            ->assertSuccessful();
    }
}
