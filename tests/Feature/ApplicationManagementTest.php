<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\ApplicationStatusLog;
use App\Models\Platform;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_application(): void
    {
        $user = User::factory()->create();
        $platform = Platform::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user);

        $application = Application::create([
            'user_id' => $user->id,
            'platform_id' => $platform->id,
            'position_title' => 'Backend Developer',
            'company_name' => 'Tech Corp',
            'application_date' => now(),
            'status' => ApplicationStatus::DRAFT,
        ]);

        $this->assertDatabaseHas('applications', [
            'position_title' => 'Backend Developer',
            'company_name' => 'Tech Corp',
            'user_id' => $user->id,
        ]);

        // Verify status log was created
        $this->assertDatabaseHas('application_status_logs', [
            'application_id' => $application->id,
            'new_status' => ApplicationStatus::DRAFT->value,
        ]);
    }

    public function test_status_change_creates_log(): void
    {
        $user = User::factory()->create();
        $application = Application::factory()->create([
            'user_id' => $user->id,
            'status' => ApplicationStatus::DRAFT,
        ]);

        $this->actingAs($user);

        $application->update(['status' => ApplicationStatus::APPLIED]);

        // Check that a new log entry was created
        $this->assertDatabaseHas('application_status_logs', [
            'application_id' => $application->id,
            'old_status' => ApplicationStatus::DRAFT->value,
            'new_status' => ApplicationStatus::APPLIED->value,
        ]);
    }

    public function test_user_can_only_view_own_applications(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $app1 = Application::factory()->create(['user_id' => $user1->id]);
        $app2 = Application::factory()->create(['user_id' => $user2->id]);

        $this->actingAs($user1);

        $applications = Application::where('user_id', $user1->id)->get();

        $this->assertTrue($applications->contains($app1));
        $this->assertFalse($applications->contains($app2));
    }

    public function test_platform_belongs_to_correct_user(): void
    {
        $user = User::factory()->create();
        $platform = Platform::factory()->create(['user_id' => $user->id]);

        $this->assertEquals($user->id, $platform->user_id);
        $this->assertTrue($user->platforms->contains($platform));
    }

    public function test_password_is_encrypted_in_platform(): void
    {
        $user = User::factory()->create();
        $platform = Platform::factory()->create([
            'user_id' => $user->id,
            'platform_password' => 'my-secret-password',
        ]);

        // Password should not be stored in plain text
        $this->assertNotEquals('my-secret-password', $platform->getAttributes()['platform_password']);
        
        // But should be decrypted when accessed
        $this->assertEquals('my-secret-password', $platform->platform_password);
    }
}
