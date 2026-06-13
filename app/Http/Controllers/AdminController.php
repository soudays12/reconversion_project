<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Resource;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'stats' => [
                'users'        => User::count(),
                'appointments' => Appointment::count(),
                'enrollments'  => CourseEnrollment::count(),
                'courses'      => Course::count(),
                'pending_appointments' => Appointment::pending()->count(),
                'pending_enrollments'  => CourseEnrollment::where('status', 'pending')->count(),
                'revenue'      => CourseEnrollment::where('payment_status', 'completed')->sum('paid_amount'),
            ],
            'latest_appointments' => Appointment::latest()->limit(5)->get(),
            'latest_enrollments'  => CourseEnrollment::with('course')->latest()->limit(5)->get(),
        ]);
    }

    // --- Appointments ---
    public function appointments(Request $request)
    {
        $appointments = Appointment::query()
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        return view('admin.appointments.index', compact('appointments'));
    }

    public function appointmentShow(Appointment $appointment)
    {
        return view('admin.appointments.show', compact('appointment'));
    }

    public function appointmentUpdate(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
            'notes'  => 'nullable|string',
        ]);

        $appointment->update($request->only('status', 'notes'));

        return back()->with('success', 'Rendez-vous mis à jour.');
    }

    // --- Enrollments ---
    public function enrollments(Request $request)
    {
        $enrollments = CourseEnrollment::with('course')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        return view('admin.enrollments.index', compact('enrollments'));
    }

    public function enrollmentShow(CourseEnrollment $enrollment)
    {
        return view('admin.enrollments.show', compact('enrollment'));
    }

    public function enrollmentUpdate(Request $request, CourseEnrollment $enrollment)
    {
        $request->validate([
            'status'         => 'required|in:pending,enrolled,attended,completed,cancelled',
            'payment_status' => 'required|in:pending,partial,completed',
            'paid_amount'    => 'nullable|numeric|min:0',
        ]);

        $enrollment->update($request->only('status', 'payment_status', 'paid_amount'));

        return back()->with('success', 'Inscription mise à jour.');
    }

    // --- Users ---
    public function users()
    {
        $users = User::withCount(['enrollments', 'appointments'])->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function userShow(User $user)
    {
        $user->load('enrollments.course', 'appointments');
        return view('admin.users.show', compact('user'));
    }

    // --- Courses ---
    public function courses()
    {
        $courses = Course::withCount('enrollments')->latest()->paginate(15);
        return view('admin.courses.index', compact('courses'));
    }

    public function courseCreate()
    {
        return view('admin.courses.create');
    }

    public function courseStore(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'required|string',
            'objectives'       => 'nullable|string',
            'category'         => 'required|string',
            'duration_hours'   => 'required|integer|min:1',
            'price'            => 'required|numeric|min:0',
            'level'            => 'required|in:débutant,intermédiaire,avancé',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after:start_date',
            'max_participants' => 'required|integer|min:1',
            'instructor'       => 'nullable|string|max:255',
            'location'         => 'nullable|string|max:255',
            'format'           => 'required|in:présentiel,en ligne,hybride',
            'is_active'        => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['current_participants'] = 0;
        Course::create($data);
        return redirect()->route('admin.courses')->with('success', 'Formation créée avec succès.');
    }

    public function courseEdit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    public function courseUpdate(Request $request, Course $course)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'required|string',
            'objectives'       => 'nullable|string',
            'category'         => 'required|string',
            'duration_hours'   => 'required|integer|min:1',
            'price'            => 'required|numeric|min:0',
            'level'            => 'required|in:débutant,intermédiaire,avancé',
            'max_participants' => 'required|integer|min:1',
            'instructor'       => 'nullable|string|max:255',
            'location'         => 'nullable|string|max:255',
            'format'           => 'required|in:présentiel,en ligne,hybride',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after:start_date',
            'is_active'        => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $course->update($data);
        return redirect()->route('admin.courses')->with('success', 'Formation mise à jour.');
    }

    public function courseDestroy(Course $course)
    {
        $course->delete();
        return redirect()->route('admin.courses')->with('success', 'Formation supprimée.');
    }

    // --- Services ---
    public function services()
    {
        $services = Service::orderBy('category')->orderBy('sort_order')->paginate(20);
        return view('admin.services.index', compact('services'));
    }

    public function serviceCreate()
    {
        return view('admin.services.create');
    }

    public function serviceStore(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'category'    => 'required|in:Reconversion,Transition,Développement,Organismes',
            'icon'        => 'nullable|string|max:100',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'boolean',
        ]);
        Service::create([
            'name'        => $request->name,
            'description' => $request->description,
            'category'    => $request->category,
            'icon'        => $request->icon ?? 'fa-briefcase',
            'sort_order'  => $request->sort_order ?? 0,
            'is_active'   => $request->boolean('is_active'),
        ]);
        return redirect()->route('admin.services')->with('success', 'Service créé avec succès.');
    }

    public function serviceEdit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function serviceUpdate(Request $request, Service $service)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'category'    => 'required|in:Reconversion,Transition,Développement,Organismes',
            'icon'        => 'nullable|string|max:100',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'boolean',
        ]);
        $service->update([
            'name'        => $request->name,
            'description' => $request->description,
            'category'    => $request->category,
            'icon'        => $request->icon ?? 'fa-briefcase',
            'sort_order'  => $request->sort_order ?? 0,
            'is_active'   => $request->boolean('is_active'),
        ]);
        return redirect()->route('admin.services')->with('success', 'Service mis à jour.');
    }

    public function serviceDestroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services')->with('success', 'Service supprimé.');
    }

    // --- Resources ---
    public function resources()
    {
        $resources = Resource::latest()->paginate(15);
        return view('admin.resources.index', compact('resources'));
    }

    public function resourceCreate()
    {
        return view('admin.resources.create');
    }

    public function resourceStore(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'type'          => 'required|in:guide,template,article,ebook',
            'category'      => 'required|string|max:255',
            'author'        => 'nullable|string|max:255',
            'external_link' => 'nullable|url',
            'is_free'       => 'boolean',
            'is_active'     => 'boolean',
        ]);
        Resource::create([
            'title'         => $request->title,
            'description'   => $request->description,
            'type'          => $request->type,
            'category'      => $request->category,
            'author'        => $request->author,
            'external_link' => $request->external_link,
            'download_count'=> 0,
            'is_free'       => $request->boolean('is_free'),
            'is_active'     => $request->boolean('is_active'),
        ]);
        return redirect()->route('admin.resources')->with('success', 'Ressource créée avec succès.');
    }

    public function resourceEdit(Resource $resource)
    {
        return view('admin.resources.edit', compact('resource'));
    }

    public function resourceUpdate(Request $request, Resource $resource)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'type'          => 'required|in:guide,template,article,ebook',
            'category'      => 'required|string|max:255',
            'author'        => 'nullable|string|max:255',
            'external_link' => 'nullable|url',
            'is_free'       => 'boolean',
            'is_active'     => 'boolean',
        ]);
        $resource->update([
            'title'         => $request->title,
            'description'   => $request->description,
            'type'          => $request->type,
            'category'      => $request->category,
            'author'        => $request->author,
            'external_link' => $request->external_link,
            'is_free'       => $request->boolean('is_free'),
            'is_active'     => $request->boolean('is_active'),
        ]);
        return redirect()->route('admin.resources')->with('success', 'Ressource mise à jour.');
    }

    public function resourceDestroy(Resource $resource)
    {
        $resource->delete();
        return redirect()->route('admin.resources')->with('success', 'Ressource supprimée.');
    }
}
