<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function create()
    {
        return view('appointments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:appointments|max:255',
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:255',
            'region' => 'required|string|max:255',
            'message' => 'nullable|string',
            'appointment_date' => 'required|date|after:today',
            'service_type' => 'required|in:Reconversion,Transition,Développement'
        ]);

        $appointment = Appointment::create($validated);

        return redirect()->route('appointments.confirmation', $appointment)
                       ->with('success', 'Votre demande de rendez-vous a été enregistrée avec succès!');
    }

    public function confirmation(Appointment $appointment)
    {
        return view('appointments.confirmation', compact('appointment'));
    }

    public function index()
    {
        $this->authorize('admin');
        $appointments = Appointment::latest()->paginate(15);
        return view('admin.appointments.index', compact('appointments'));
    }

    public function show(Appointment $appointment)
    {
        $this->authorize('admin');
        return view('admin.appointments.show', compact('appointment'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $this->authorize('admin');
        
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
            'notes' => 'nullable|string'
        ]);

        $appointment->update($validated);
        return redirect()->route('admin.appointments.show', $appointment)
                       ->with('success', 'Rendez-vous mis à jour avec succès!');
    }

    public function destroy(Appointment $appointment)
    {
        $this->authorize('admin');
        $appointment->delete();
        return redirect()->route('admin.appointments.index')
                       ->with('success', 'Rendez-vous supprimé avec succès!');
    }
}
