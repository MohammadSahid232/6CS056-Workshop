<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop5SearchAndPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_course_search_or_student_data_endpoints(): void
    {
        $this->get(route('courses.search'))->assertRedirect(route('login'));
        $this->get(route('students.data'))->assertRedirect(route('login'));
    }

    public function test_course_list_page_renders_search_controls_and_csrf_meta_tag(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('<meta name="csrf-token"', false)
            ->assertSee('id="course-search"', false)
            ->assertSee('id="course-results"', false)
            ->assertSee('AbortController', false);
    }

    public function test_normal_user_can_only_search_their_own_courses(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $owner->courses()->create([
            'name' => 'Laravel Fundamentals',
            'description' => 'Intro course',
            'duration' => 6,
            'fee' => 300,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $owner->courses()->create([
            'name' => 'React Basics',
            'description' => 'Frontend course',
            'duration' => 4,
            'fee' => 250,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $otherUser->courses()->create([
            'name' => 'Laravel Advanced',
            'description' => 'Should stay hidden',
            'duration' => 8,
            'fee' => 500,
            'difficulty' => 'Hard',
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Fundamentals'])
            ->assertJsonMissing(['name' => 'Laravel Advanced'])
            ->assertJsonMissing(['name' => 'React Basics']);

        // Clearing search returns all courses belonging to the user
        $this->actingAs($owner)
            ->getJson(route('courses.search'))
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonMissing(['name' => 'Laravel Advanced']);

        $this->actingAs($owner)
            ->getJson(route('courses.search', ['search' => 'NonExistentCourse']))
            ->assertOk()
            ->assertExactJson([]);
    }

    public function test_admin_user_can_search_all_courses(): void
    {
        $admin = User::factory()->admin()->create();
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $userA->courses()->create([
            'name' => 'Laravel APIs',
            'duration' => 5,
            'fee' => 400,
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);

        $userB->courses()->create([
            'name' => 'Laravel Testing',
            'duration' => 5,
            'fee' => 450,
            'difficulty' => 'Hard',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonFragment(['name' => 'Laravel APIs'])
            ->assertJsonFragment(['name' => 'Laravel Testing']);
    }

    public function test_student_index_does_not_pre_render_students_and_exposes_fetch_controls(): void
    {
        $user = User::factory()->create();
        Student::create([
            'name' => 'Should Not Render Server Side',
            'email' => 'hidden@example.com',
            'phone' => '555-0199',
            'address' => '10 Downing',
            'date_of_birth' => '2004-01-01',
        ]);

        $this->actingAs($user)
            ->get(route('students.index'))
            ->assertOk()
            ->assertDontSee('Should Not Render Server Side')
            ->assertSee('id="student-search"', false)
            ->assertSee('id="student-table-body"', false)
            ->assertSee('id="student-previous"', false)
            ->assertSee('id="student-next"', false)
            ->assertSee('id="student-page"', false);
    }

    public function test_student_data_endpoint_paginates_and_searches_students(): void
    {
        $user = User::factory()->create();

        for ($i = 1; $i <= 5; $i++) {
            Student::create([
                'name' => sprintf('Student %02d', $i),
                'email' => sprintf('student%02d@example.com', $i),
                'phone' => sprintf('555-01%02d', $i),
                'address' => "{$i} Campus Road",
                'date_of_birth' => '2005-06-15',
            ]);
        }

        // Page 1: 2 of 5 (Next page allowed when > 2 students, e.g. 3+)
        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 3)
            ->assertJsonCount(2, 'students')
            ->assertJsonFragment(['name' => 'Student 01'])
            ->assertJsonMissing(['name' => 'Student 03']);

        // Page 3: remaining 1 of 5
        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 3]))
            ->assertOk()
            ->assertJsonPath('current_page', 3)
            ->assertJsonPath('last_page', 3)
            ->assertJsonCount(1, 'students')
            ->assertJsonFragment(['name' => 'Student 05']);

        // Search filters results and returns valid pagination metadata (3 matches -> 2 pages)
        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => 'Student 0', 'page' => 1]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 3)
            ->assertJsonCount(2, 'students');

        // Exactly 3 matching records -> last_page = 2 so Next is allowed on page 1
        Student::query()->where('name', 'Student 04')->delete();
        Student::query()->where('name', 'Student 05')->delete();

        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(2, 'students');

        // No results
        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => 'NobodyHere', 'page' => 1]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1)
            ->assertJsonCount(0, 'students');
    }
}
