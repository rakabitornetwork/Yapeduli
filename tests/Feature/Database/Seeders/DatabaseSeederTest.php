<?php

namespace Tests\Feature\Database\Seeders;

use App\Models\Program;
use App\Models\Setting;
use App\Models\Statistic;
use App\Models\TeamMember;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_the_default_admin_account_that_can_log_in(): void
    {
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'info@sapujogan.my.id')->sole();
        $this->assertSame('Admin Yayasan', $admin->name);
        $this->assertTrue(Hash::check('gantengmax', $admin->password));

        $this->post(route('admin.login.store'), ['email' => 'info@sapujogan.my.id', 'password' => 'gantengmax'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_seeds_curated_content_and_copies_the_logo(): void
    {
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);

        $this->assertSame('Yayasan Peduli Lingkungan Hidup Indonesia', Setting::valueOf('site_name'));
        $this->assertCount(10, Setting::listOf('missions'));
        $this->assertSame(8, Program::query()->count());
        $this->assertSame(11, TeamMember::query()->count());
        $this->assertSame(0, Statistic::query()->count());
        Storage::disk('public')->assertExists(['branding/logo.png', 'branding/favicon.png']);
    }

    public function test_falls_back_to_the_bundled_logo_when_the_source_folder_is_missing(): void
    {
        Storage::fake('public');

        $this->runSeeder(new class extends DatabaseSeeder
        {
            protected string $sourceDirectory = 'folder-yang-tidak-ada';
        });

        $this->assertSame('branding/logo.png', Setting::valueOf('logo'));
        $this->assertSame('branding/favicon.png', Setting::valueOf('favicon'));
        $this->assertSame(
            file_get_contents(base_path('database/seeders/assets/branding/logo.png')),
            Storage::disk('public')->get('branding/logo.png'),
        );
    }

    public function test_leaves_logo_empty_when_no_logo_source_exists(): void
    {
        Storage::fake('public');

        $this->runSeeder(new class extends DatabaseSeeder
        {
            protected string $sourceDirectory = 'folder-yang-tidak-ada';

            protected string $bundledBrandingDirectory = 'folder-aset-yang-tidak-ada';
        });

        $this->assertNull(Setting::valueOf('logo'));
        Storage::disk('public')->assertMissing('branding/logo.png');
    }

    public function test_is_idempotent_when_run_twice(): void
    {
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, User::query()->count());
        $this->assertSame(8, Program::query()->count());
    }

    public function test_does_not_seed_personal_identity_numbers(): void
    {
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);

        $this->get(route('home'))->assertOk()->assertDontSee('3212080812750002');
    }

    private function runSeeder(DatabaseSeeder $seeder): void
    {
        $seeder->setContainer($this->app)->__invoke();
    }
}
