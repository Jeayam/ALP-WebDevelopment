<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CleanArchitectureAndGuardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_teacher_panel_to_login(): void
    {
        $this->get(route('teacher'))
            ->assertRedirect(route('login'));
    }

    public function test_student_cannot_access_teacher_panel_or_verify_material(): void
    {
        $this->seed();
        $student = User::query()->where('role', 'student')->firstOrFail();
        $material = Material::query()->where('status', 'pending')->firstOrFail();

        $this->actingAs($student)
            ->get(route('teacher'))
            ->assertForbidden();

        $this->actingAs($student)
            ->patch(route('teacher.materials.verify', $material), ['status' => 'verified'])
            ->assertForbidden();

        $this->assertDatabaseHas('materials', [
            'id' => $material->id,
            'status' => 'pending',
        ]);
    }

    public function test_teacher_can_verify_pending_material_via_policy_and_form_request(): void
    {
        $this->seed();
        $teacher = User::query()->where('role', 'teacher')->firstOrFail();
        $material = Material::query()->where('status', 'pending')->firstOrFail();

        $response = $this->actingAs($teacher)
            ->patch(route('teacher.materials.verify', $material), ['status' => 'verified']);

        $response->assertRedirect(route('teacher'));
        $this->assertDatabaseHas('materials', [
            'id' => $material->id,
            'status' => 'verified',
            'verified_by' => $teacher->id,
        ]);
    }

    public function test_login_and_register_validate_inputs_and_authenticate_user(): void
    {
        $this->seed();

        $this->post(route('login.store'), [
            'identifier' => '',
            'password' => '12',
        ])->assertSessionHasErrors(['identifier', 'password']);

        $this->post(route('login.store'), [
            'identifier' => 'ibu.sari@ceriabelajar.id',
            'password' => 'guru1234',
        ])->assertRedirect(route('teacher'));

        $this->assertAuthenticated();

        $this->post(route('logout'))
            ->assertRedirect(route('landing'));

        $this->assertGuest();
    }

    public function test_profile_update_validates_and_persists_for_authenticated_student(): void
    {
        $this->seed();
        $student = User::query()->where('role', 'student')->firstOrFail();

        $this->actingAs($student)
            ->put(route('profile.update'), [
                'nickname' => '',
                'full_name' => '',
                'grade' => 'Kelas Tidak Valid',
            ])
            ->assertSessionHasErrors(['nickname', 'full_name', 'grade']);

        $this->actingAs($student)
            ->put(route('profile.update'), [
                'nickname' => 'Bima',
                'full_name' => 'Bima Pratama',
                'birthday' => '2017-05-14',
                'grade' => 'Kelas 4 SD',
                'school' => 'SD Ceria',
                'dream' => 'Ilmuwan',
                'favorite_topics' => ['Alam & IPA', 'Tata Surya'],
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'nickname' => 'Bima',
            'grade' => 'Kelas 4 SD',
        ]);
    }

    public function test_quiz_submission_validates_option_and_awards_stars(): void
    {
        $this->seed();
        $student = User::query()->where('role', 'student')->firstOrFail();
        $initialStars = $student->stars;

        $this->actingAs($student)
            ->post(route('quiz.submit'), ['selected_option' => 'Z'])
            ->assertSessionHasErrors(['selected_option']);

        $this->actingAs($student)
            ->post(route('quiz.submit'), ['selected_option' => 'B'])
            ->assertRedirect(route('finished'));

        $this->assertSame($initialStars + 20, $student->fresh()->stars);
    }
}
