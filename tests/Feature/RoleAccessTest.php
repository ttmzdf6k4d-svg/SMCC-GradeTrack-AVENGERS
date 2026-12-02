<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_subject_teacher_cannot_open_admin_review_routes(): void
    {
        $teacher = User::create(['name'=>'Demo Teacher','email'=>'teacher@test.local','password'=>'password','role'=>'subject_teacher','is_active'=>true]);
        $this->actingAs($teacher)->post('/grade-sheets/1/approve')->assertForbidden();
    }
}
