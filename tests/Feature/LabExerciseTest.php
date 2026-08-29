<?php

namespace Tests\Feature;

use Tests\TestCase;

class LabExerciseTest extends TestCase
{
    /**
     * Test static page routes.
     */
    public function test_static_pages_render_successfully(): void
    {
        // Home page
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Welcome to the Student Portal');
        $response->assertSee('StudentPortal'); // Nav logo
        $response->assertSee('Student Portal. All rights reserved.'); // Footer

        // About page
        $response = $this->get('/about');
        $response->assertStatus(200);
        $response->assertSee('About the Student Portal');

        // Contact page
        $response = $this->get('/contact');
        $response->assertStatus(200);
        $response->assertSee('Contact Student Services');
    }

    /**
     * Test courses listing page and query parameter search filtering.
     */
    public function test_courses_index_and_search_filtering(): void
    {
        // View all courses
        $response = $this->get('/courses');
        $response->assertStatus(200);
        $response->assertSee('WEBDEV3');
        $response->assertSee('DBMS2');
        $response->assertSee('SE1');
        $response->assertHeader('X-Demo-Middleware', 'Executed'); // Verifies middleware ran

        // Search for WEBDEV3
        $response = $this->get('/courses?q=WEBDEV3');
        $response->assertStatus(200);
        $response->assertSee('WEBDEV3');
        $response->assertDontSee('DBMS2');

        // Search for non-existent course
        $response = $this->get('/courses?q=NONEXISTENT');
        $response->assertStatus(200);
        $response->assertSee('No courses found matching the search criteria.');
    }

    /**
     * Test course details page.
     */
    public function test_course_show_page(): void
    {
        // Valid course
        $response = $this->get('/courses/WEBDEV3');
        $response->assertStatus(200);
        $response->assertSee('Course Details: WEBDEV3');
        $response->assertSee('Web Framework Laravel Development');
        $response->assertSee('Active Course:'); // Verifies Alert class-based component renders
        $response->assertHeader('X-Demo-Middleware', 'Executed'); // Verifies middleware ran

        // Invalid course
        $response = $this->get('/courses/INVALID');
        $response->assertStatus(404);
    }

    /**
     * Test course creation form page and CSRF token presence.
     */
    public function test_course_create_page(): void
    {
        $response = $this->get('/courses/create');
        $response->assertStatus(200);
        $response->assertSee('Propose a New Course');
        $response->assertSee('_token'); // CSRF token input field name
        $response->assertHeader('X-Demo-Middleware', 'Executed'); // Verifies middleware ran
    }

    /**
     * Test RESTful placeholder methods.
     */
    public function test_courses_restful_placeholders(): void
    {
        // Store
        $response = $this->post('/courses');
        $response->assertStatus(200);
        $response->assertSee('store() — coming in Week 8');

        // Edit
        $response = $this->get('/courses/WEBDEV3/edit');
        $response->assertStatus(200);
        $response->assertSee('edit() — coming in Week 8');

        // Update
        $response = $this->put('/courses/WEBDEV3');
        $response->assertStatus(200);
        $response->assertSee('update() — coming in Week 8');

        // Destroy
        $response = $this->delete('/courses/WEBDEV3');
        $response->assertStatus(200);
        $response->assertSee('destroy() — coming in Week 8');
    }
}
