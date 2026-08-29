<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * The hard-coded list of courses for this week's exercise.
     *
     * @var array<int, array{code: string, title: string, units: int, description: string}>
     */
    private array $courses = [
        [
            'code' => 'WEBDEV3',
            'title' => 'Web Framework Laravel Development',
            'units' => 5,
            'description' => 'Learn web framework development using Laravel, covering Routing, MVC, Blade, Middleware, Eloquent, and validation.',
        ],
        [
            'code' => 'DBMS2',
            'title' => 'Advanced Database Systems',
            'units' => 3,
            'description' => 'Advanced concepts in relational databases, indexing, query optimization, transactions, and NoSQL databases.',
        ],
        [
            'code' => 'SE1',
            'title' => 'Software Engineering 1',
            'units' => 3,
            'description' => 'Introduction to software development life cycle, agile practices, design principles, design patterns, and unit testing.',
        ],
        [
            'code' => 'NET2',
            'title' => 'Network Administration',
            'units' => 4,
            'description' => 'Practical configuration, management, and troubleshooting of local and wide area network infrastructures.',
        ],
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->query('q', '');

        $courses = $this->courses;
        if (! empty($search)) {
            $courses = array_filter($courses, function (array $course) use ($search): bool {
                return stripos($course['code'], $search) !== false ||
                       stripos($course['title'], $search) !== false;
            });
        }

        return view('courses.index', compact('courses', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): string
    {
        return 'store() — coming in Week 8';
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $course = null;
        foreach ($this->courses as $c) {
            if ($c['code'] === $id) {
                $course = $c;
                break;
            }
        }

        abort_unless($course !== null, 404);

        return view('courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): string
    {
        return 'edit() — coming in Week 8';
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): string
    {
        return 'update() — coming in Week 8';
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): string
    {
        return 'destroy() — coming in Week 8';
    }
}
