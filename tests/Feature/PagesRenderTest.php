<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesRenderTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function publicPageRoutesProvider(): array
    {
        return [
            'landing' => ['landing', 'Baca Materi Sekolah Jadi Seru'],
            'login' => ['login', 'Selamat Datang!'],
            'home' => ['home', 'Halo,'],
            'my-books' => ['my-books', 'Bukuku'],
            'badges' => ['badges', 'Bintang'],
            'guide' => ['guide', 'Panduan Belajar'],
            'book-preview' => ['books.preview', 'Planet di Angkasa'],
            'reader' => ['reader', 'Matahari Menghangatkan Lautan'],
            'visual-explanation' => ['reader.visual', 'Ayo Lihat Gambarnya!'],
            'quiz' => ['quiz', 'Tebak Gambar Visual'],
            'finished' => ['finished', 'Bab 3: Siklus Air Selesai!'],
            'profile' => ['profile', 'Profil Akun'],
            'profile-edit' => ['profile.edit', 'Edit Profil Anak'],
            'sidebar' => ['menu', 'Menu Akun'],
            'parents' => ['parents', 'Pendampingan'],
        ];
    }

    #[DataProvider('publicPageRoutesProvider')]
    public function test_all_public_and_student_pages_render_successfully(string $routeName, string $expectedText): void
    {
        $response = $this->get(route($routeName));

        $response->assertOk();
        $response->assertSee($expectedText);
        $response->assertSee('css/style.css', false);
        $response->assertSee('js/ceria.js', false);
    }

    public function test_teacher_page_renders_for_authenticated_teacher(): void
    {
        $this->seed();
        $teacher = User::query()->where('role', 'teacher')->firstOrFail();

        $response = $this->actingAs($teacher)->get(route('teacher'));

        $response->assertOk();
        $response->assertSee('Validator Materi Guru');
    }

    public function test_home_and_reader_include_interactive_overlay_widgets(): void
    {
        $home = $this->get(route('home'));
        $home->assertOk();
        $home->assertSee('data-overlay="sidebar-drawer"', false);
        $home->assertSee('data-overlay="book-preview-modal"', false);

        $reader = $this->get(route('reader'));
        $reader->assertOk();
        $reader->assertSee('data-overlay="visual-modal"', false);
    }
}
